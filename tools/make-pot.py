"""Build languages/northline.pot from gettext calls in the theme (single-quoted literals, 'northline' domain).
Usage: python make-pot.py <theme-dir>
"""
import datetime
import io
import os
import re
import sys

BS = chr(92)  # backslash
root = sys.argv[1]
call = re.compile(r"\b(__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(\s*'((?:[^'\\]|\\.)*)'\s*,\s*'northline'\s*\)")
found = {}
for dp, _, files in os.walk(root):
    for f in sorted(files):
        if not f.endswith('.php'):
            continue
        path = os.path.join(dp, f)
        rel = os.path.relpath(path, root).replace(os.sep, '/')
        for n, line in enumerate(io.open(path, encoding='utf-8').read().split('\n'), 1):
            for m in call.finditer(line):
                s = m.group(2).replace(BS + "'", "'")
                found.setdefault(s, []).append(f'{rel}:{n}')


def q(s):
    return '"' + s.replace(BS, BS + BS).replace('"', BS + '"') + '"'


nl = BS + 'n'
out = [
    '# Copyright (C) 2026 Chinomso Wonder',
    '# This file is distributed under the GPL v2 or later.',
    'msgid ""',
    'msgstr ""',
    f'"Project-Id-Version: Northline 1.0.0{nl}"',
    f'"POT-Creation-Date: {datetime.date.today()} 00:00+0000{nl}"',
    f'"MIME-Version: 1.0{nl}"',
    f'"Content-Type: text/plain; charset=UTF-8{nl}"',
    f'"Content-Transfer-Encoding: 8bit{nl}"',
    f'"X-Domain: northline{nl}"',
    '',
]
for s, refs in found.items():
    out.append('#: ' + ' '.join(refs))
    if '%' in s:
        out.append('#, php-format')
    out += ['msgid ' + q(s), 'msgstr ""', '']
os.makedirs(os.path.join(root, 'languages'), exist_ok=True)
io.open(os.path.join(root, 'languages', 'northline.pot'), 'w', encoding='utf-8', newline='\n').write('\n'.join(out))
print(len(found), 'strings')
