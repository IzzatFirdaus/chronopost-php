// Rendered UI/UX measurements for the v1.1.0 audit (before/after evidence).
// Headless Chromium via the installed Playwright library, same setup as r10-journeys.js.
const OUT = process.argv[2];
const fs = require('fs');
const path = require('path');
fs.mkdirSync(OUT, { recursive: true });
const { chromium } = require('C:/Users/exatf/AppData/Roaming/npm/node_modules/@playwright/mcp/node_modules/playwright');
const BASE = 'http://127.0.0.1:8080';
const VIEWPORTS = [320, 390, 768, 1280];
const PAGES = ['/', '/trackParcelStatus.php', '/loginParcel.php', '/loginUserParcel.php', '/addNewUser.php'];

function luminance(c) {
  const [r, g, b] = c.map(v => { v /= 255; return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); });
  return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}
function contrast(a, b) {
  const la = luminance(a), lb = luminance(b);
  return (Math.max(la, lb) + 0.05) / (Math.min(la, lb) + 0.05);
}

(async () => {
  const browser = await chromium.launch({
    executablePath: 'C:/Users/exatf/AppData/Local/ms-playwright/chromium-1248/chrome-win64/chrome.exe',
  });
  const report = [];
  for (const p of PAGES) {
    for (const w of VIEWPORTS) {
      const page = await browser.newPage({ viewport: { width: w, height: 800 } });
      await page.goto(BASE + p);
      await page.waitForLoadState();
      const m = await page.evaluate(() => {
        const de = document.documentElement;
        // Accessible-name check: input has a label[for], an ancestor label, aria-label or is a button with value.
        const unnamed = [];
        document.querySelectorAll('input,select,textarea').forEach(el => {
          const type = (el.getAttribute('type') || '').toLowerCase();
          if (['hidden', 'submit', 'button', 'checkbox', 'radio', 'image'].includes(type)) return;
          const has = (el.id && document.querySelector('label[for="' + el.id + '"]'))
            || el.closest('label') || el.getAttribute('aria-label') || el.getAttribute('aria-labelledby');
          if (!has) unnamed.push(el.name || el.id || el.tagName);
        });
        // Contrast of body text over its actual background.
        const rgb = el => {
          const c = getComputedStyle(el); let bg = c.backgroundColor; let n = el;
          while (bg === 'rgba(0, 0, 0, 0)' && n.parentElement) { n = n.parentElement; bg = getComputedStyle(n).backgroundColor; }
          const m = v => (v.match(/[\d.]+/g) || [0, 0, 0]).slice(0, 3).map(Number);
          return { fg: m(c.color), bg: m(bg) };
        };
        const sample = rgb(document.body);
        const links = Array.from(document.querySelectorAll('a')).slice(0, 30).map(a => rgb(a));
        return {
          overflowX: de.scrollWidth - window.innerWidth,
          unnamed,
          bodyContrast: [sample, ...links],
          tables: document.querySelectorAll('table').length,
        };
      });
      const worst = m.bodyContrast.reduce((acc, s) => {
        const c = ((l1, l2) => { const f = v => { const [r,g,b]=v.map(x=>{x/=255;return x<=0.03928?x/12.92:Math.pow((x+0.055)/1.055,2.4);}); return 0.2126*r+0.7152*g+0.0722*b; }; const a=f(l1), b=f(l2); return (Math.max(a,b)+0.05)/(Math.min(a,b)+0.05); })(s.fg, s.bg);
        return Math.min(acc, c);
      }, 21);
      report.push({ page: p, width: w, overflowX: m.overflowX, unnamedInputs: m.unnamed.length, unnamedSample: m.unnamed.slice(0, 5), worstTextContrast: Math.round(worst * 100) / 100, layoutTables: m.tables });
      if (w === 390) await page.screenshot({ path: path.join(OUT, (p.replace(/[\/.?=]/g, '_') || 'home') + '-390.png') });
      if (w === 1280) await page.screenshot({ path: path.join(OUT, (p.replace(/[\/.?=]/g, '_') || 'home') + '-1280.png') });
      await page.close();
    }
  }
  await browser.close();
  fs.writeFileSync(path.join(OUT, 'measurements.json'), JSON.stringify(report, null, 1));
  for (const r of report) console.log(`${r.page} @${r.width}px overflow=${r.overflowX} unnamed=${r.unnamedInputs}${r.unnamedSample.length ? ' ' + JSON.stringify(r.unnamedSample) : ''} worstContrast=${r.worstTextContrast} tables=${r.layoutTables}`);
})().catch(e => { console.error('MEASURE ERROR', e.message); process.exit(2); });
