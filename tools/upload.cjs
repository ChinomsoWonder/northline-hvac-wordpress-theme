// node upload.js <local file> <url> <header> <token>
const [file, url, header, token] = process.argv.slice(2);
fetch(url, { method: 'PUT', headers: { [header]: token, 'content-type': 'application/octet-stream' }, body: require('fs').readFileSync(file) })
  .then(async r => { const t = await r.text(); if (r.status >= 300) { console.error('upload failed', r.status, t.slice(0, 300)); process.exit(1); } })
  .catch(e => { console.error(e); process.exit(1); });
