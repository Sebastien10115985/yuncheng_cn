#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""统计 nginx 日志 TOP 访问 IP，并查询城市 / 区域 / 国家。

输出列：访问次数、IP、城市、区域、国家（制表符分隔，写入 /kwg/ip_geo.txt 并打印）。
"""

import json
import re
import subprocess
from collections import Counter

LOG = '/www/wwwlogs/oversea.yunchengsoft.cn.log'
TOP_N = 250
OUT = '/kwg/ip_geo.txt'

IPV4_RE = re.compile(r'^(\d{1,3}(?:\.\d{1,3}){3})$')


def top_ips(log_path, limit):
    """统计日志中每行首个字段为 IPv4 的访问次数，返回按次数降序的 (ip, count) 列表。"""
    counter = Counter()
    with open(log_path, encoding='utf-8', errors='replace') as f:
        for line in f:
            ip = line.split(None, 1)[0] if line.strip() else ''
            if IPV4_RE.match(ip):
                counter[ip] += 1
    return counter.most_common(limit)


def lookup(ip):
    """调用 ipinfo --json 解析城市 / 区域 / 国家，失败或空值返回占位。"""
    try:
        proc = subprocess.run(
            ['ipinfo', ip, '--json', '--nocolor'],
            capture_output=True, text=True, timeout=15,
        )
        data = json.loads(proc.stdout)
        if not isinstance(data, dict):
            return ('未知', '未知', '未知')
        city = (data.get('city') or '').strip()
        region = (data.get('region') or '').strip()
        country = (data.get('country_name') or data.get('country') or '').strip()
        return (city or '未知', region or '未知', country or '未知')
    except (ValueError, OSError, subprocess.SubprocessError):
        return ('查询失败', '未知', '未知')


def main():
    rows = top_ips(LOG, TOP_N)
    lines = ['访问次数\tIP\t城市\t区域\t国家']
    for ip, count in rows:
        city, region, country = lookup(ip)
        lines.append(f'{count}\t{ip}\t{city}\t{region}\t{country}')
    result = '\n'.join(lines) + '\n'
    with open(OUT, 'w', encoding='utf-8') as out:
        out.write(result)
    print(result, end='')


if __name__ == '__main__':
    main()
