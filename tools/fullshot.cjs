// Full-page or viewport WebP capture of a URL with headless Edge (CDP).
// Usage: node fullshot.cjs <url> <out.webp> <width> <height> <mobile 0|1> <full 0|1> [quality] [scale]
// Hides the live-demo "Free template" badge, scrolls the page to trigger lazy images,
// and freezes animations with prefers-reduced-motion.
const { spawn } = require('child_process');
const fs = require('fs');
const os = require('os');
const path = require('path');

const [url, out, W = '1440', H = '900', M = '0', F = '1', Q = '72', S = '1'] = process.argv.slice(2);
const w = +W, h = +H, mobile = M === '1', full = F === '1', quality = +Q, scale = +S, port = 9341;
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
const EDGE = 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe';

(async () => {
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'nlshot-'));
  const edge = spawn(EDGE, ['--headless=new', `--remote-debugging-port=${port}`, `--user-data-dir=${dir}`, '--hide-scrollbars', '--no-first-run', 'about:blank'], { stdio: 'ignore' });
  try {
    let target;
    for (let i = 0; i < 60 && !target; i++) {
      try { target = await (await fetch(`http://127.0.0.1:${port}/json/new?about:blank`, { method: 'PUT' })).json(); } catch { await sleep(250); }
    }
    if (!target) throw new Error('browser not reachable');
    const ws = new WebSocket(target.webSocketDebuggerUrl);
    await new Promise((r) => ws.addEventListener('open', r, { once: true }));
    let id = 0;
    const pending = new Map();
    ws.addEventListener('message', (e) => { const m = JSON.parse(e.data); if (pending.has(m.id)) { pending.get(m.id)(m); pending.delete(m.id); } });
    const send = (method, params = {}) => new Promise((r) => { const n = ++id; pending.set(n, r); ws.send(JSON.stringify({ id: n, method, params })); });
    const evaluate = async (expr) => (await send('Runtime.evaluate', { expression: expr, awaitPromise: true, returnByValue: true })).result?.result?.value;

    await send('Page.enable');
    await send('Emulation.setDeviceMetricsOverride', { width: w, height: h, deviceScaleFactor: 1, mobile });
    if (mobile) await send('Emulation.setUserAgentOverride', { userAgent: 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1' });
    await send('Emulation.setEmulatedMedia', { features: [{ name: 'prefers-reduced-motion', value: 'reduce' }] });
    await send('Page.addScriptToEvaluateOnNewDocument', { source: "try{sessionStorage.setItem('nl-demo-badge','hidden')}catch(e){}" });
    await send('Page.navigate', { url });
    await sleep(+(process.env.WAIT || 4000));
    await evaluate("(() => { const s = document.createElement('style'); s.textContent = '#nl-demo-badge{display:none!important}'; document.head.appendChild(s); })()");

    // Scroll through to trigger lazy images, then back to the top.
    await evaluate(`(async () => { const H = document.documentElement.scrollHeight; for (let y = 0; y < H; y += ${Math.round(h * 0.8)}) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 250)); } window.scrollTo(0, 0); await new Promise(r => setTimeout(r, 800)); })()`);
    await evaluate("Promise.all([...document.images].filter(i => !i.complete).map(i => new Promise(r => { i.onload = i.onerror = r; setTimeout(r, 5000); })))");
    await sleep(1000);

    let clipH = h;
    if (full) {
      clipH = await evaluate('document.documentElement.scrollHeight');
      // Grow the viewport to the full height so fixed bars sit at the real page bottom.
      await send('Emulation.setDeviceMetricsOverride', { width: w, height: clipH, deviceScaleFactor: 1, mobile });
      await sleep(1500);
      clipH = await evaluate('document.documentElement.scrollHeight');
    }
    const shot = await send('Page.captureScreenshot', { format: out.endsWith('.jpg') ? 'jpeg' : 'webp', quality, captureBeyondViewport: true, clip: { x: 0, y: +(process.env.CLIPY || 0), width: w, height: process.env.CLIPH ? +process.env.CLIPH : clipH, scale } });
    if (!shot.result) throw new Error(JSON.stringify(shot.error));
    fs.writeFileSync(out, Buffer.from(shot.result.data, 'base64'));
    console.log(JSON.stringify({ out, width: Math.round(w * scale), height: Math.round(clipH * scale), kb: Math.round(fs.statSync(out).size / 1024) }));
    ws.close();
  } finally {
    edge.kill();
    try { fs.rmSync(dir, { recursive: true, force: true }); } catch {}
  }
})().catch((e) => { console.error(e.message); process.exit(1); });
