#!/usr/bin/env bash
# Deploy a local folder to wp-content/{plugins|themes}/<name> on the site.
# Usage: ./deploy.sh plugins bychristian-core   |   ./deploy.sh themes bychristian
#
set -e
kind="$1"; name="$2"
root=${ROOT:-/d/ClaudeCode/Northline-wp}
tools=/d/ClaudeCode/Northline-wp/tools
tmp=$tools/.build; mkdir -p "$tmp"
pkg="$tmp/$name.tar.gz"
tar -czf "$pkg" -C "$root" --exclude='.git' "$name"
remote="wp-content/uploads/nl-deploy/$name-$(date +%s).tar.gz"

link=$(novamira --site northline.chinomsowonder.com run novamira/create-upload-link --input "{\"path\":\"$remote\",\"expires_in\":300,\"overwrite\":true}" --json)
read -r url header token < <(node -e 'const r=JSON.parse(process.argv[1]);if(!r.ok){console.error(JSON.stringify(r));process.exit(1)}const d=r.data;console.log(d.upload_url,d.token_header,d.upload_token)' "$link")
node "$tools/upload.cjs" "$(cygpath -w "$pkg")" "$url" "$header" "$token"

sed -e "s|__REMOTE__|$remote|" -e "s|__KIND__|$kind|" -e "s|__NAME__|$name|" "$tools/extract.tpl.php" > "$tmp/extract.php"
"$tools/php.sh" "$tmp/extract.php"
