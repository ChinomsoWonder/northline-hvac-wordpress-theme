#!/usr/bin/env bash
# Run a PHP snippet file on the site: ./php.sh file.php
set -e
f="$1"
node -e 'const fs=require("fs");fs.writeFileSync(process.argv[2],JSON.stringify({code:fs.readFileSync(process.argv[1],"utf8")}))' "$f" "$f.json"
novamira --site northline.chinomsowonder.com --timeout "${NM_TIMEOUT:-240000}" run novamira/execute-php --input "@$(cygpath -w "$f.json")" --yes --json > "$f.out.json" || true
node -e 'const r=JSON.parse(require("fs").readFileSync(process.argv[1],"utf8"));if(!r.ok){console.log("CLI ERROR",JSON.stringify(r.error));process.exit(1)}const d=r.data;if(!d.success)console.log("PHP ERROR",d.error_class,d.error_message);if(d.output)console.log("OUTPUT:",d.output);if(d.errors&&d.errors.length)console.log("NOTICES:",JSON.stringify(d.errors).slice(0,1500));console.log(JSON.stringify(d.return_value,null,1))' "$f.out.json"
rm -f "$f.json"
