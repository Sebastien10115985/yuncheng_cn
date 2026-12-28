#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""分析 nginx 访问日志中的恶意攻击行为，增量将新攻击 IP 加入 ufw deny 封禁列表。

用法（在服务器上执行）：
    python3 /kwg/ban-attackers.py              # 默认 dry-run，只分析并打印待封禁 IP
    python3 /kwg/ban-attackers.py --apply      # 实际执行 ufw deny from <IP>，仅新增未封禁的 IP
    python3 /kwg/ban-attackers.py --log /www/wwwlogs/oversea.yunchengsoft.cn.log --apply

可选参数：
    --log PATH         nginx 日志路径
    --apply            真正执行封禁（默认仅预览，不改动防火墙）
    --exclude IP[,IP]  额外排除的 IP（如自己的出口 IP、服务器自身 IP）
    --allow-file PATH  白名单文件（默认脚本同目录下的 ban-attackers.allow）
    --min-hits N       触发封禁的恶意请求次数阈值（默认 5）
    --no-auto-exclude  不自动排除本机出口 IP 与服务器自身 IP

设计要点：
    - 只依据「攻击行为」判定，不按请求量误封搜索引擎 / AI 爬虫 / 真人。
    - 白名单文件 + ufw 现有规则双重去重，可反复执行（幂等）。
    - 仅使用 Python 标准库，无第三方依赖；封禁命令逐条校验 IPv4 后调用 ufw。
"""

import argparse
import os
import re
import subprocess
import sys
from collections import Counter, defaultdict

DEFAULT_LOG = '/www/wwwlogs/oversea.yunchengsoft.cn.log'
DEFAULT_ALLOW_FILE = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'ban-attackers.allow')
IPV4_RE = re.compile(r'^(\d{1,3}(?:\.\d{1,3}){3})$')
DAY_RE = re.compile(r'\[(\d{2}/[A-Za-z]{3}/\d{4})')

# 合法爬虫 / AI 爬虫 UA（仅凭这些 UA 的正常访问不会触发封禁；
# 若同一 IP 出现 POST 爆破或注入 payload，仍会被判定为伪造 UA 的攻击）
GOOD_BOT_KEYS = [
    'googlebot', 'bingbot', 'baiduspider', 'sogou', 'yandexbot',
    'duckduckbot', 'slurp', 'bingpreview', 'oai-searchbot',
    'gptbot', 'claudebot', 'ccbot', 'perplexitybot', 'anthropic-ai',
    'google-extended', 'applebot-extended', 'let\'s encrypt',
    'recordedfuture', 'bt-panel',
]

# 恶意行为规则：(类别, 正则，仅限方法 POST? None 表示不限方法)
# 每条匹配即记一次恶意请求；按类别累计用于判定与输出原因。
MALICIOUS_RULES = [
    # XML-RPC 爆破 / DDoS 放大
    ('XMLRPC-POST', re.compile(r'/xmlrpc\.php', re.I), 'POST'),
    # wp-login 暴力破解
    ('LOGIN-BRUTE', re.compile(r'/wp-login\.php', re.I), 'POST'),
    # REST batch 放大攻击（XML-RPC 的替代入口）
    ('REST-BATCH', re.compile(r'rest_route=/batch/v1|/batch/v1', re.I), 'POST'),
    # 远程代码执行 / 注入 payload
    ('RCE-INJECT', re.compile(
        r'eval-stdin\.php|base64_decode|shell_exec|passthru\(|'
        r'<\?php|phpinfo\(\)|c99|wso|assert\(|system\(', re.I), None),
    # 配置文件 / 凭证 / 备份 / 数据库泄露探测
    ('SENSITIVE-FILE', re.compile(
        r'/(?:\.env|\.git/|\.svn/|\.s3cfg|wp-config\.php[~.]|'
        r'wp-config\.php\.(?:bak|old|save|backup|swp)|'
        r'setup-config\.php|database\.sql|dump\.sql|www\.sql|'
        r'wwwroot\.zip|debug\.log|vertex-ai.*\.json|credentials\.json|'
        r'vue/config\.json|wlwmanifest\.xml)', re.I), None),
    # 常见漏洞路径 / 扫描器特征
    ('VULN-SCAN', re.compile(
        r'/\.well-known/.*\.(?:php|jsp|py|zip|sql|bak)|'
        r'\.\./|%2e%2e|/cgi-bin/|/goform/|/flupl/|'
        r'/wp-content/plugins/[^/]+/readme\.txt', re.I), None),
]

# 单次出现即可直接判定为恶意的类别（正常用户/爬虫绝不会触发）
# 注意：LOGIN-BRUTE 不在此列，因为真人登录一次也是 POST /wp-login.php，
# 必须累计达到 min-hits 才判定为暴力破解。
HARD_CATEGORIES = {'RCE-INJECT', 'XMLRPC-POST', 'REST-BATCH'}


def parse_line(line):
    """解析 nginx combined 日志，返回 (ip, method, path, ua) 或 None。"""
    parts = line.split('"')
    if len(parts) < 6:
        return None
    ip = line.split(None, 1)[0] if line.strip() else ''
    if not IPV4_RE.match(ip):
        return None
    req = parts[1].split()
    if len(req) < 2:
        return None
    method, path = req[0].upper(), req[1]
    ua = parts[5].strip()
    return ip, method, path, ua


def is_good_bot(ua):
    low = (ua or '').lower()
    return any(k in low for k in GOOD_BOT_KEYS)


def ufw_denied_ips():
    """读取当前 ufw 封禁的 IPv4 列表（含 CIDR 原样返回用于匹配）。"""
    try:
        out = subprocess.run(
            ['ufw', 'status'], capture_output=True, text=True, timeout=20
        ).stdout
    except (OSError, subprocess.SubprocessError) as e:
        print(f'[!] 读取 ufw status 失败：{e}', file=sys.stderr)
        return set()
    denied = set()
    for line in out.splitlines():
        if 'DENY' not in line:
            continue
        token = line.split()[-1]
        if IPV4_RE.match(token) or re.match(r'^\d{1,3}(?:\.\d{1,3}){3}/\d{1,2}$', token):
            denied.add(token)
    return denied


def local_and_server_ips():
    """自动获取本机出口 IP（可选）与服务器本机 IP 段，避免误封。"""
    ips = set()
    try:
        out = subprocess.run(
            ['curl', '-s', '--max-time', '8', 'https://ipinfo.io/ip'],
            capture_output=True, text=True, timeout=10
        ).stdout.strip()
        if IPV4_RE.match(out):
            ips.add(out)
    except (OSError, subprocess.SubprocessError):
        pass
    try:
        out = subprocess.run(
            ['hostname', '-I'], capture_output=True, text=True, timeout=10
        ).stdout.split()
        for tok in out:
            if IPV4_RE.match(tok) or re.match(r'^\d{1,3}(?:\.\d{1,3}){3}/\d{1,2}$', tok):
                ips.add(tok)
    except (OSError, subprocess.SubprocessError):
        pass
    return ips


def load_allow_file(path):
    """读取白名单文件：每行一个 IP 或 CIDR，# 后为注释。"""
    result = set()
    if not path or not os.path.isfile(path):
        return result
    with open(path, encoding='utf-8', errors='replace') as f:
        for line in f:
            item = line.split('#', 1)[0].strip()
            if item and (IPV4_RE.match(item) or re.match(r'^\d{1,3}(?:\.\d{1,3}){3}/\d{1,2}$', item)):
                result.add(item)
    return result


def is_excluded(ip, exclude_set):
    """支持精确 IP 与 CIDR 网段排除。"""
    if ip in exclude_set:
        return True
    import ipaddress
    try:
        addr = ipaddress.ip_address(ip)
        for item in exclude_set:
            if '/' in item:
                try:
                    if addr in ipaddress.ip_network(item, strict=False):
                        return True
                except ValueError:
                    continue
    except ValueError:
        return False
    return False


def analyze(log_path, min_hits, exclude_set):
    """返回待封禁列表 [(ip, hits, reason_str, total)] 与统计信息。"""
    cat_by_ip = defaultdict(Counter)
    total_by_ip = Counter()
    ua_by_ip = defaultdict(Counter)
    day_counter = Counter()

    with open(log_path, encoding='utf-8', errors='replace') as f:
        for line in f:
            rec = parse_line(line)
            if not rec:
                continue
            ip, method, path, ua = rec
            total_by_ip[ip] += 1
            ua_by_ip[ip][ua] += 1
            m = DAY_RE.search(line)
            if m:
                day_counter[m.group(1)] += 1
            for cat, pattern, only_method in MALICIOUS_RULES:
                if only_method and method != only_method:
                    continue
                if pattern.search(path):
                    cat_by_ip[ip][cat] += 1

    candidates = []
    for ip, cats in cat_by_ip.items():
        if is_excluded(ip, exclude_set):
            continue
        hits = sum(cats.values())
        hard = bool(set(cats) & HARD_CATEGORIES)
        login_brute = cats['LOGIN-BRUTE'] >= min_hits
        # 只有合法爬虫 UA 且没有硬证据/登录爆破 -> 跳过
        only_good_bot = all(is_good_bot(ua) for ua in ua_by_ip[ip])
        if only_good_bot and not hard and not login_brute:
            continue
        if not hard and not login_brute and hits < min_hits:
            continue
        reason = ', '.join(f'{k}={v}' for k, v in cats.most_common())
        candidates.append((ip, hits, reason, total_by_ip[ip]))

    candidates.sort(key=lambda x: -x[1])
    return candidates, day_counter, total_by_ip


def main():
    ap = argparse.ArgumentParser(description='分析 nginx 日志恶意行为并增量封禁攻击 IP')
    ap.add_argument('--log', default=DEFAULT_LOG, help='nginx 日志路径')
    ap.add_argument('--apply', action='store_true', help='实际执行 ufw deny（默认仅预览）')
    ap.add_argument('--exclude', default='', help='额外排除的 IP/CIDR，逗号分隔')
    ap.add_argument('--allow-file', default=DEFAULT_ALLOW_FILE, help='白名单文件路径')
    ap.add_argument('--min-hits', type=int, default=5, help='恶意请求次数阈值（默认 5）')
    ap.add_argument('--no-auto-exclude', action='store_true', help='不自动排除本机出口 IP 与服务器 IP')
    args = ap.parse_args()

    excluded = load_allow_file(args.allow_file)
    excluded |= set(x.strip() for x in args.exclude.split(',') if x.strip())
    if not args.no_auto_exclude:
        excluded |= local_and_server_ips()

    denied = ufw_denied_ips()
    candidates, day_counter, total_by_ip = analyze(args.log, args.min_hits, excluded)

    # 仅保留尚未封禁的新 IP
    new_ips = []
    for ip, hits, reason, total in candidates:
        if is_excluded(ip, denied):
            continue
        new_ips.append((ip, hits, reason, total))

    print(f'日志：{args.log}')
    print(f'日志时间跨度：{", ".join(sorted(day_counter)) or "未知"}')
    print(f'当前已封禁条目：{len(denied)}  自动排除：{", ".join(sorted(excluded)) or "无"}')
    print(f'命中恶意行为的 IP：{len(candidates)}  待新增封禁：{len(new_ips)}')
    print()

    if not new_ips:
        print('没有新的攻击 IP 需要封禁。')
        return

    print('=== 待封禁的新攻击 IP ===')
    for ip, hits, reason, total in new_ips:
        print(f'  {ip:18s} 恶意 {hits:5d} / 总 {total:5d}  [{reason}]')

    if not args.apply:
        print('\n[dry-run] 未执行封禁。确认无误后加 --apply 执行。')
        return

    print('\n=== 执行 ufw deny from <IP> ===')
    ok = 0
    for ip, _, _, _ in new_ips:
        try:
            proc = subprocess.run(
                ['ufw', 'deny', 'from', ip],
                capture_output=True, text=True, timeout=20
            )
            if proc.returncode == 0:
                print(f'  OK    {ip}')
                ok += 1
            else:
                print(f'  FAIL  {ip}: {proc.stderr.strip() or proc.stdout.strip()}')
        except (OSError, subprocess.SubprocessError) as e:
            print(f'  FAIL  {ip}: {e}')
    print(f'\n完成：新增封禁 {ok}/{len(new_ips)} 条。')


if __name__ == '__main__':
    main()
