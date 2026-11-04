"""Build the distributable download:
  dist/northline.zip                       installable theme (root folder "northline/")
  dist/Northline-<version>-package.zip     theme zip + Documentation + Licensing + Source + README + Changelog
Usage: python tools/package.py
"""
import io
import os
import re
import zipfile

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
THEME = os.path.join(ROOT, 'northline')
PKG = os.path.join(ROOT, 'package')
DIST = os.path.join(ROOT, 'dist')
SKIP = {'.DS_Store', 'Thumbs.db', 'desktop.ini', '.gitkeep'}

version = re.search(r'^Version:\s*(\S+)', io.open(os.path.join(THEME, 'style.css'), encoding='utf-8').read(), re.M).group(1)
os.makedirs(DIST, exist_ok=True)


def add_tree(zf, src, prefix):
    count = 0
    for dp, dirs, files in os.walk(src):
        dirs[:] = sorted(d for d in dirs if not d.startswith('.') and d != 'node_modules')
        for f in sorted(files):
            if f in SKIP or f.startswith('.') or f.endswith('.map'):
                continue
            path = os.path.join(dp, f)
            arc = prefix + '/' + os.path.relpath(path, src).replace(os.sep, '/')
            zf.write(path, arc)
            count += 1
    return count


theme_zip = os.path.join(DIST, 'northline.zip')
with zipfile.ZipFile(theme_zip, 'w', zipfile.ZIP_DEFLATED, compresslevel=9) as zf:
    n_theme = add_tree(zf, THEME, 'northline')

pkg_zip = os.path.join(DIST, f'Northline-{version}-package.zip')
top = f'Northline-{version}'
with zipfile.ZipFile(pkg_zip, 'w', zipfile.ZIP_DEFLATED, compresslevel=9) as zf:
    zf.write(theme_zip, f'{top}/northline.zip')
    n_pkg = add_tree(zf, PKG, top) + 1

for z in (theme_zip, pkg_zip):
    with zipfile.ZipFile(z) as zf:
        assert zf.testzip() is None
        assert all('\\' not in n for n in zf.namelist())
print(f'version {version}')
print(f'{os.path.relpath(theme_zip, ROOT)}: {n_theme} files, {os.path.getsize(theme_zip) / 1048576:.2f} MB')
print(f'{os.path.relpath(pkg_zip, ROOT)}: {n_pkg} files, {os.path.getsize(pkg_zip) / 1048576:.2f} MB')
