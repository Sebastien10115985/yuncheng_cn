#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""nginx 访问日志分析：区分真人浏览器 / 搜索引擎 / AI 爬虫 / 扫描器 / 命令行工具。

用法：
    python3 log-analyzer.py [日志路径] [--top N] [--exclude IP1,IP2]

默认读取海外站 nginx 日志，输出 UA 分类占比、明确爬虫清单、TOP IP、
请求路径、按天分布与状态码分布。纯标准库，无第三方依赖。
"""

import argparse
import re
import sys
from collections import Counter

DEFAULT_LOG = '/www/wwwlogs/oversea.yunchengsoft.cn.log'
IPV4_RE = re.compile(r'^(\d{1,3}(?:\.\d{1,3}){3})$')

# UA 关键词按优先级分类（先匹配更具体的）
BOT_GROUPS = {
    '搜索引擎': ['googlebot', 'bingbot', 'baiduspider', 'sogou', 'yandexbot',
                 'duckduckbot', 'slurp', 'exabot', 'facebookexternalhit',
                 'bingpreview', 'oai-searchbot'],
    'AI爬虫': ['gptbot', 'claudebot', 'ccbot', 'perplexitybot', 'bytespider',
               'anthropic-ai', 'google-extended', 'reflectionbot', 'applebot-extended'],
    '扫描/探测': ['censys', 'leakix', 'l9scan', 'zgrab', 'nmap', 'masscan',
                  'recordedfuture', 'netsystemsresearch', 'shodan', 'wpbot'],
    '命令行/程序': ['curl/', 'wget/', 'go-http-client', 'python-urllib',
                    'python-requests', 'httpclient', 'okhttp', 'axios',
                    'wordpress/', 'java/', 'libwww-perl'],
}

BROWSER_KEYS = ['mozilla/5.0', 'applewebkit', 'chrome/', 'firefox/', 'safari/', 'edg/']

# 常见的漏洞探测 / 后台爆破路径
PROBE_PATH_RE = re.compile(
    r'wp-login\.php|xmlrpc\.php|/\.env|/\.git/config|setup-config\.php|'
    r'/cgi-bin/|/goform/|/flupl/|/wp-admin/admin-ajax\.php', re.I
)


def parse_line(line):
    """解析 nginx combined 日志，返回 (ip, path, ua, status) 或 None。"""
    parts = line.split('"')
    if len(parts) < 6:
        return None
    ip = line.split(None, 1)[0] if line.strip() else ''
    if not IPV4_RE.match(ip):
        return None
    request = parts[1].split()
    path = request[1] if len(request) >= 2 else ''
    ua = parts[5].strip()
    rest = parts[2].split()
    status = rest[0] if rest else ''
    return ip, path, ua, status


def classify_ua(ua):
    """返回 (大类, 细分标签)。

    浏览器 UA 再按是否含 Gecko 细分：
    - 含 Gecko（如 "(KHTML, like Gecko)" 或 "Gecko/20100101"）：完整浏览器 UA，认定为真人
    - 缺 Gecko：精简/伪造 UA，认定为伪装脚本
    """
    if not ua or ua == '-':
        return '无UA', '-'
    low = ua.lower()
    for group, keys in BOT_GROUPS.items():
        for k in keys:
            if k in low:
                return '爬虫/工具', group
    if any(k in low for k in BROWSER_KEYS):
        if 'gecko' in low:
            return '真人(完整浏览器UA)', '真人'
        return '伪装(缺Gecko精简UA)', '伪装/脚本'
    return '其它/未知', '-'


def main():
    ap = argparse.ArgumentParser(description='nginx 日志访问来源分析')
    ap.add_argument('log', nargs='?', default=DEFAULT_LOG, help='nginx 日志路径')
    ap.add_argument('--top', type=int, default=15, help='TOP N 展示条数（默认 15）')
    ap.add_argument('--exclude', default='', help='排除的 IP，逗号分隔（如自己的出口 IP）')
    args = ap.parse_args()

    exclude = set(x.strip() for x in args.exclude.split(',') if x.strip())

    cat = Counter()
    sub = Counter()
    ua_counter = Counter()
    ip_counter = Counter()
    path_counter = Counter()
    day_counter = Counter()
    status_counter = Counter()
    human_ips = Counter()   # 真人 IP 的请求次数
    probe = 0
    total = 0
    day_re = re.compile(r'\[(\d{2}/[A-Za-z]{3}/\d{4})')

    with open(args.log, encoding='utf-8', errors='replace') as f:
        for line in f:
            rec = parse_line(line)
            if not rec:
                continue
            ip, path, ua, status = rec
            if ip in exclude:
                continue
            total += 1
            big, small = classify_ua(ua)
            cat[big] += 1
            sub[small] += 1
            ua_counter[ua] += 1
            ip_counter[ip] += 1
            path_counter[path] += 1
            status_counter[status] += 1
            if big == '真人(完整浏览器UA)':
                human_ips[ip] += 1
            if PROBE_PATH_RE.search(path):
                probe += 1
            m = day_re.search(line)
            if m:
                day_counter[m.group(1)] += 1

    def pct(n):
        return f'{n / total * 100:.1f}%' if total else '0.0%'

    print(f'日志：{args.log}')
    print(f'总请求（已排除 {len(exclude)} 个 IP）：{total}\n')

    print('=== 1. UA 大类占比 ===')
    for k, v in cat.most_common():
        print(f'  {k:24s} {v:7d}  {pct(v)}')

    print('\n=== 2. 细分标签 ===')
    for k, v in sub.most_common():
        print(f'  {k:16s} {v:7d}  {pct(v)}')

    human_pv = cat['真人(完整浏览器UA)']
    print('\n=== 2b. 真人访问量估算（含 Gecko 的完整浏览器 UA）===')
    print(f'  真人请求数(PV)：{human_pv}  ({pct(human_pv)})')
    print(f'  去重真人 IP 数(UV 估算)：{len(human_ips)}')
    if human_ips:
        print(f'  人均请求数：{human_pv / len(human_ips):.1f}')
        print(f'  仅访问 1 次的 IP：{sum(1 for v in human_ips.values() if v == 1)}')
        print('  真人 TOP IP：')
        for ip, v in human_ips.most_common(args.top):
            print(f'    {v:6d}  {ip}')
    print('  注：同一 IP 可能是多人（NAT/运营商），或一人多 IP；UV 为粗略估算。')

    print('\n=== 3. 明确爬虫/工具 UA（TOP 15）===')
    for ua, v in ua_counter.most_common():
        big, small = classify_ua(ua)
        if big == '爬虫/工具':
            print(f'  {v:6d}  [{small}] {ua[:110]}')

    print(f'\n=== 4. TOP {args.top} IP ===')
    for ip, v in ip_counter.most_common(args.top):
        print(f'  {v:7d}  {ip}')

    print(f'\n=== 5. TOP {args.top} 请求路径 ===')
    for path, v in path_counter.most_common(args.top):
        print(f'  {v:7d}  {path[:100]}')
    print(f'  其中后台/漏洞探测类请求：{probe}  ({pct(probe)})')

    print('\n=== 6. 按天分布 ===')
    for d, v in sorted(day_counter.items()):
        print(f'  {d:14s} {v:7d}')

    print('\n=== 7. 状态码分布 ===')
    for s, v in status_counter.most_common():
        print(f'  {s:8s} {v:7d}  {pct(v)}')


if __name__ == '__main__':
    main()
