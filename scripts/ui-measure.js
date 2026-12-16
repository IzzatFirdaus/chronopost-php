// Rendered UI/UX measurements for the v1.1.0 audit (evidence for docs/ui-ux/audit-report.md).
//
// Portable: nothing here depends on one machine.
//   CHRONOPOST_PLAYWRIGHT  (optional) module name/path of the Playwright library (default: playwright, playwright-core)
//   CHRONOPOST_CHROMIUM    (optional) explicit Chromium executable
//   CHRONOPOST_BASE_URL    (optional) default http://127.0.0.1:8080
// Browser resolution order: CHRONOPOST_CHROMIUM -> Playwright-managed browser -> installed Chrome channel.
//
// Usage: node scripts/ui-measure.js [evidence-dir]
// Requires the app running (php -S 127.0.0.1:8080 -t public scripts/router.php) on a seeded database.
// Synthetic demo accounts only (seed.sql): admin/admin123, courier/courier123, customer/customer123.
const OUT = process.argv[2] || 'ui-evidence';
const fs = require('fs');
const path = require('path');
fs.mkdirSync(OUT, { recursive: true });

function loadPlaywright() {
  for (const c of [process.env.CHRONOPOST_PLAYWRIGHT, 'playwright', 'playwright-core'].filter(Boolean)) {
    try { return require(c); } catch (err) { /* try next */ }
  }
  console.error('Playwright library not found. Set CHRONOPOST_PLAYWRIGHT to the module path.');
  process.exit(2);
}
const { chromium } = loadPlaywright();
const BASE = process.env.CHRONOPOST_BASE_URL || 'http://127.0.0.1:8080';
const WIDTHS = [320, 390, 768, 1280, 1440, 1920];

// Route inventory with access category. Every measured route is listed here;
// exclusions are listed in EXCLUDED with a reason so nothing is silently skipped.
const ROUTES = [
  { role: 'public', path: '/', name: 'home' },
  { role: 'public', path: '/trackParcelStatus.php', name: 'track' },
  { role: 'public', path: '/loginParcel.php', name: 'staff-login' },
  { role: 'public', path: '/loginUserParcel.php', name: 'customer-login' },
  { role: 'public', path: '/addNewUser.php', name: 'register' },
  { role: 'officer', path: '/admins.php', name: 'officer-dashboard' },
  { role: 'officer', path: '/addParcelCourier.php', name: 'parcel-add' },
  { role: 'officer', path: '/courierParcelList.php', name: 'parcel-list' },
  { role: 'officer', path: '/editParcelCourier.php?cid=2', name: 'parcel-edit' },
  { role: 'officer', path: '/chronoParcelList.php', name: 'shipment-history' },
  { role: 'officer', path: '/deliveredParcelList.php', name: 'delivered-list' },
  { role: 'officer', path: '/datewiseParcelList2.php', name: 'datewise-list' },
  { role: 'officer', path: '/officeParcelList.php', name: 'office-list' },
  { role: 'officer', path: '/addParcelOffice.php', name: 'office-add' },
  { role: 'officer', path: '/managerParcelList.php', name: 'manager-list' },
  { role: 'officer', path: '/addNewManager.php', name: 'manager-add' },
  { role: 'officer', path: '/dispatchList.php', name: 'courier-list' },
  { role: 'officer', path: '/addDispatch.php', name: 'courier-add' },
  { role: 'officer', path: '/userList.php', name: 'customer-list' },
  { role: 'officer', path: '/userProfile.php', name: 'customer-profile-list' },
  { role: 'officer', path: '/userProfile2.php?id=1', name: 'customer-edit' },
  { role: 'officer', path: '/searchParcelEdit.php', name: 'search' },
  { role: 'officer', path: '/searchParcelCourier.php?Consignment=CP2018DEMO01', name: 'search-results' },
  { role: 'officer', path: '/successParcel.php', name: 'success-page' },
  { role: 'officer', path: '/reportParcel.php', name: 'report' },
  { role: 'officer', path: '/changeParcelPassword.php', name: 'password-change' },
  { role: 'courier', path: '/courierParcelList.php', name: 'courier-parcel-list' },
  { role: 'courier', path: '/addParcelCourier.php', name: 'courier-parcel-add' },
  { role: 'courier', path: '/editParcelCourier.php?cid=2', name: 'courier-parcel-edit' },
  { role: 'customer', path: '/trackParcelStatus.php', name: 'customer-track' },
];
// Present as PHP entry points but deliberately not measured, with the reason.
const EXCLUDED = [
  { path: 'processParcel.php', reason: 'POST-only dispatcher: no rendered surface; exercised by auth-checks and journeys' },
  { path: 'the 7 *Success.php confirmation pages', reason: 'shown after a redirect; reached in the 41 journeys; the same shell is measured via successParcel.php' },
  { path: 'courierParcelStatus.php', reason: 'unreferenced 2018 template kept for historical fidelity' },
  { path: 'headerParcel.php, headerUserParcel.php, lib*.php, dB.php, session.php, helper.php', reason: 'include-only components, not pages (router returns 404)' },
];

const ACCOUNTS = {
  officer: ['admin', 'admin123'],
  courier: ['courier', 'courier123'],
  customer: ['customer', 'customer123'],
};

// ---------------------------------------------------------------------------
// Contrast: WCAG 2.2 relative luminance (sRGB threshold 0.04045) and ratio.
// Executed inside the page for real computed styles, and below for fixtures.
// ---------------------------------------------------------------------------
function contrastInternals() {
  const channel = v => { v /= 255; return v <= 0.04045 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); };
  const luminance = c => 0.2126 * channel(c.r) + 0.7152 * channel(c.g) + 0.0722 * channel(c.b);
  const ratio = (a, b) => { const la = luminance(a), lb = luminance(b); return (Math.max(la, lb) + 0.05) / (Math.min(la, lb) + 0.05); };
  const parse = str => {
    if (!str || str === 'transparent') return { r: 0, g: 0, b: 0, a: 0 };
    const parts = (str.match(/[\d.]+%?/g) || ['0', '0', '0']).map(v => parseFloat(v));
    const asUnit = v => Math.min(1, v > 1 ? v / 100 : v); // alpha given as 0-255-ish or as a percentage
    return { r: parts[0], g: parts[1], b: parts[2], a: parts.length > 3 ? asUnit(parts[3]) : 1 };
  };
  const composite = (top, bottom) => ({ r: top.r * top.a + bottom.r * (1 - top.a), g: top.g * top.a + bottom.g * (1 - top.a), b: top.b * top.a + bottom.b * (1 - top.a), a: 1 });
  return { luminance, ratio, parse, composite };
}

function runFixtures() {
  const { ratio, parse, composite } = contrastInternals();
  const white = parse('rgb(255,255,255)'), black = parse('rgb(0,0,0)');
  const results = [];
  const near = (name, got, want, tol) => results.push({ name, got: Math.round(got * 100) / 100, want, pass: Math.abs(got - want) <= tol });
  near('black on white is 21:1', ratio(black, white), 21, 0.01);
  near('ratio is symmetric', ratio(white, parse('rgb(34,132,213)')), ratio(parse('rgb(34,132,213)'), white), 0.0001);
  near('#767676 on white is ~4.54:1 (known WCAG minimum grey)', ratio(parse('rgb(118,118,118)'), white), 4.54, 0.05);
  near('white on #2284d5 is ~3.94:1 (measured header blue)', ratio(white, parse('rgb(34,132,213)')), 3.94, 0.02);
  near('#4358A4 on #99CCFF is ~3.92:1 (2018 header link)', ratio(parse('rgb(67,88,164)'), parse('rgb(153,204,255)')), 3.92, 0.02);
  // Transparency: 50% black over white equals solid #808080 on white.
  const halfBlack = composite(parse('rgba(0,0,0,0.5)'), white);
  near('50% black text over white equals #808080', ratio(halfBlack, white), ratio(parse('rgb(128,128,128)'), white), 0.05);
  // Layering: transparent white over #eee over white canvas equals #eee.
  const layered = composite(parse('rgba(255,255,255,0)'), composite(parse('rgb(238,238,238)'), white));
  near('transparent layer over #eee keeps #eee', ratio(layered, white), ratio(parse('rgb(238,238,238)'), white), 0.0001);
  const failed = results.filter(r => !r.pass);
  console.log('contrast fixtures: ' + (results.length - failed.length) + '/' + results.length + ' passed' + (failed.length ? ' FAILED ' + JSON.stringify(failed) : ''));
  return failed.length === 0;
}

// Runs inside the page.
function measureInPage() {
  const { ratio, parse, composite } = (function () {
    const channel = v => { v /= 255; return v <= 0.04045 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); };
    const luminance = c => 0.2126 * channel(c.r) + 0.7152 * channel(c.g) + 0.0722 * channel(c.b);
    const ratio = (a, b) => { const la = luminance(a), lb = luminance(b); return (Math.max(la, lb) + 0.05) / (Math.min(la, lb) + 0.05); };
    const parse = str => { const m = (str.match(/[\d.]+/g) || [0, 0, 0]).map(Number); return { r: m[0], g: m[1], b: m[2], a: m.length > 3 ? m[3] : 1 }; };
    const composite = (top, bottom) => ({ r: top.r * top.a + bottom.r * (1 - top.a), g: top.g * top.a + bottom.g * (1 - top.a), b: top.b * top.a + bottom.b * (1 - top.a), a: 1 });
    return { ratio, parse, composite };
  })();

  // Walks ancestors compositing every translucent layer (never stopping at the
  // first transparent one); element opacity multiplies into the layer alpha.
  // A background-image in the chain means the backdrop is not a verified solid.
  const backdrop = el => {
    const layers = [];
    let needsManual = false;
    let inheritedOpacity = 1; // opacity compounds: each ancestor multiplies its descendants
    for (let n = el; n; n = n.parentElement) {
      const cs = getComputedStyle(n);
      inheritedOpacity *= parseFloat(cs.opacity);
      if (cs.backgroundImage && cs.backgroundImage !== 'none') needsManual = true;
      const c = parse(cs.backgroundColor);
      if (c.a > 0) layers.push({ ...c, a: c.a * inheritedOpacity });
      if (c.a >= 1) break;
    }
    let bg = { r: 255, g: 255, b: 255, a: 1 }; // canvas
    for (let i = layers.length - 1; i >= 0; i--) bg = composite(layers[i], bg);
    // Element opacity groups are approximated, so any translucent ancestor is flagged.
    if (inheritedOpacity < 1) needsManual = true;
    return { bg, needsManual, opacity: inheritedOpacity };
  };

  const unnamed = [];
  document.querySelectorAll('input,select,textarea').forEach(el => {
    const type = (el.getAttribute('type') || '').toLowerCase();
    if (['hidden', 'submit', 'button', 'reset', 'image'].includes(type)) return;
    // A name counts only when it carries meaningful text: an empty label is no label.
    const label = el.id ? document.querySelector('label[for="' + el.id + '"]') : null;
    const wrapped = el.closest('label');
    const aria = (el.getAttribute('aria-label') || '').trim();
    const labelledBy = el.getAttribute('aria-labelledby');
    const refText = labelledBy ? labelledBy.split(/\s+/).map(id => { const t = document.getElementById(id); return t ? t.textContent.trim() : ''; }).join(' ').trim() : '';
    const named = (label && label.textContent.trim() !== '')
      || (wrapped && wrapped.textContent.trim() !== '')
      || aria !== '' || refText !== '';
    if (!named) unnamed.push((type || el.tagName.toLowerCase()) + ':' + (el.name || el.id || '?'));
  });

  const smallTargets = [];
  document.querySelectorAll('a,button,input,select,textarea').forEach(el => {
    const type = (el.getAttribute('type') || '').toLowerCase();
    if (type === 'hidden') return;
    const r = el.getBoundingClientRect();
    if (r.width === 0 && r.height === 0) return;
    if (r.width < 24 || r.height < 24) {
      // WCAG 2.5.8 exceptions: inline links in a sentence are the "inline" exception.
      const cs = getComputedStyle(el);
      const inlineInText = el.tagName === 'A' && cs.display === 'inline' && el.parentElement && (el.parentElement.textContent || '').trim().length > (el.textContent || '').trim().length + 10;
      smallTargets.push({ el: (el.textContent || el.value || el.name || el.tagName).trim().slice(0, 20), w: Math.round(r.width), h: Math.round(r.height), exception: inlineInText ? 'inline' : null });
    }
  });

  const textContrast = [];
  const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
  let node;
  while ((node = walker.nextNode())) {
    if (!node.textContent.trim()) continue;
    const el = node.parentElement;
    if (!el || el.getBoundingClientRect().width === 0) continue;
    const cs = getComputedStyle(el);
    if (cs.visibility === 'hidden' || cs.display === 'none') continue;
    const { bg, needsManual, opacity } = backdrop(el);
    const fgRaw = parse(cs.color);
    const fg = composite({ ...fgRaw, a: fgRaw.a * opacity }, bg);
    const size = parseFloat(cs.fontSize);
    const large = size >= 24 || (size >= 18.66 && parseInt(cs.fontWeight, 10) >= 700);
    const r = ratio(fg, bg);
    const need = large ? 3 : 4.5;
    textContrast.push({ text: node.textContent.trim().slice(0, 24), ratio: Math.round(r * 100) / 100, need, pass: r >= need, needsManual });
  }
  textContrast.sort((a, b) => a.ratio - b.ratio);

  // Non-text contrast (WCAG 1.4.11): the boundary of a control against what surrounds it.
  // A filled control is bounded by its fill; an outline-only control by its border.
  const controlContrast = [];
  document.querySelectorAll('input:not([type=hidden]):not([type=checkbox]):not([type=radio]),select,textarea').forEach(el => {
    const r = el.getBoundingClientRect();
    if (r.width === 0 || r.height === 0) return;
    const cs = getComputedStyle(el);
    const fill = parse(cs.backgroundColor);
    // A border only bounds the control when it is actually drawn.
    const hasBorder = cs.borderTopStyle !== 'none' && parseFloat(cs.borderTopWidth) > 0;
    const border = hasBorder ? parse(cs.borderTopColor) : { r: 0, g: 0, b: 0, a: 0 };
    let surface = el.parentElement;
    while (surface && parse(getComputedStyle(surface).backgroundColor).a === 0) surface = surface.parentElement;
    const around = surface ? (function () { // backdrop of the parent, excluding the element itself
      const layers = [];
      for (let n = surface; n; n = n.parentElement) {
        const c = parse(getComputedStyle(n).backgroundColor);
        if (c.a > 0) layers.push(c);
        if (c.a >= 1) break;
      }
      let bg = { r: 255, g: 255, b: 255, a: 1 };
      for (let i = layers.length - 1; i >= 0; i--) bg = composite(layers[i], bg);
      return bg;
    })() : { r: 255, g: 255, b: 255, a: 1 };
    // A drawn border is the boundary; the fill only bounds the control when no border exists.
    const edge = border.a > 0 ? composite(border, around) : composite(fill, around);
    const cr = ratio(edge, around);
    controlContrast.push({ el: el.name || el.id || el.tagName, ratio: Math.round(cr * 100) / 100, pass: cr >= 3 });
  });

  const clipped = [];
  document.querySelectorAll('td,div,p,span,h1,h2,h3,label,li,button').forEach(el => {
    // Screen-reader-only utilities are clipped on purpose (1px box): not a defect.
    if (el.clientHeight <= 1 || el.clientWidth <= 1) return;
    if (el.scrollHeight > el.clientHeight + 2 && el.clientHeight > 0) {
      const cs = getComputedStyle(el);
      if (cs.overflow === 'hidden' && cs.overflowY === 'hidden') clipped.push(el.textContent.trim().slice(0, 20));
    }
  });

  return {
    overflowX: document.documentElement.scrollWidth - window.innerWidth,
    unnamed,
    smallTargets,
    contrastFailures: textContrast.filter(t => !t.pass).slice(0, 5),
    contrastManual: textContrast.filter(t => t.needsManual).length,
    contrastChecked: textContrast.length,
    controlContrastFails: controlContrast.filter(c => !c.pass).slice(0, 5),
    controlContrastChecked: controlContrast.length,
    clipped: clipped.slice(0, 5),
  };
}

(async () => {
  const fixturesPass = runFixtures();
  if (!fixturesPass) {
    console.error('contrast fixtures failed: the measurement algorithm is not trustworthy, aborting');
    process.exit(1);
  }
  const browser = await chromium.launch(
    process.env.CHRONOPOST_CHROMIUM ? { executablePath: process.env.CHRONOPOST_CHROMIUM }
      : { channel: 'chrome' } // managed browser may be absent; the installed Chrome channel always exists
  ).catch(async () => chromium.launch()); // fall back to the managed browser when no Chrome channel is installed

  const report = [];
  const manifest = []; // one entry per screenshot: file, page, path, role, viewport
  const contexts = {};
  for (const [role, [user, pass]] of Object.entries(ACCOUNTS)) {
    const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 } });
    const page = await ctx.newPage();
    await page.goto(BASE + (role === 'customer' ? '/loginUserParcel.php' : '/loginParcel.php'));
    await page.fill('#txtusername', user);
    await page.fill('#txtpassword', pass);
    await Promise.all([page.waitForLoadState(), page.click('input[type=submit]')]);
    if (/login(Parcel|UserParcel)\.php/.test(page.url())) {
      console.error('login failed for ' + role + '; aborting rather than measuring anonymous pages');
      process.exit(1);
    }
    contexts[role] = ctx;
    await page.close();
  }

  for (const route of ROUTES) {
    for (const width of WIDTHS) {
      const ctx = route.role === 'public' ? await browser.newContext() : contexts[route.role];
      const page = await ctx.newPage();
      await page.setViewportSize({ width, height: 900 });
      const res = await page.goto(BASE + route.path);
      await page.waitForLoadState();
      const redirected = route.role !== 'public' && /login(Parcel|UserParcel)\.php/.test(page.url());
      if (!res || res.status() !== 200 || redirected) {
        report.push({ route: route.name, role: route.role, path: route.path, width, status: 'not-measured', reason: redirected ? 'redirected to login' : 'HTTP ' + (res ? res.status() : 'no response') });
      } else {
        const m = await page.evaluate(measureInPage);
        report.push({ route: route.name, role: route.role, path: route.path, width, status: 'measured', ...m });
        if ([320, 390, 768, 1280, 1440, 1920].includes(width)) {
          const shotName = route.name + '-' + width + '.png';
          await page.screenshot({ path: path.join(OUT, shotName) });
          manifest.push({ file: shotName, page: route.name, path: route.path, role: route.role, width });
        }
      }
      await page.close();
      if (route.role === 'public') await ctx.close();
    }
  }

  // Keyboard: focus order, visibility, and the skip link actually moving focus.
  const keyboard = [];
  for (const [p, role] of [['/', 'public'], ['/loginParcel.php', 'public'], ['/admins.php', 'officer'], ['/addParcelCourier.php', 'officer'], ['/trackParcelStatus.php', 'public'], ['/loginUserParcel.php', 'public']]) {
    const ctx = role === 'public' ? await browser.newContext() : contexts[role];
    const page = await ctx.newPage();
    await page.setViewportSize({ width: 1280, height: 900 });
    await page.goto(BASE + p);
    await page.keyboard.press('Tab');
    const first = await page.evaluate(() => (document.activeElement.textContent || '').trim().slice(0, 30));
    await page.keyboard.press('Enter');
    await page.waitForTimeout(100);
    const after = await page.evaluate(() => {
      const el = document.activeElement;
      const r = el ? el.getBoundingClientRect() : null;
      // The skip link must land on the main landmark itself, with its start on screen.
      const isMain = !!el && (el.matches('main, #cp-main') || !!el.closest('main'));
      return { target: (el.textContent || el.tagName || '').slice(0, 16), top: r ? Math.round(r.top) : null, onMain: isMain, startVisible: r ? r.top >= -2 && r.top < window.innerHeight : false };
    });
    const seen = [];
    for (let i = 0; i < 8; i++) {
      await page.keyboard.press('Tab');
      seen.push(await page.evaluate(() => {
        const el = document.activeElement;
        if (!el || el === document.body) return null;
        const r = el.getBoundingClientRect();
        const cs = getComputedStyle(el);
        // Focus-ring contrast: the ring colour against the element's surrounding surface
        // must reach 3:1 (WCAG 1.4.11). Two-colour rings pass if either ring does.
        const toRGB = str => { const m = (str.match(/[\d.]+/g) || [0, 0, 0]).map(Number); return { r: m[0], g: m[1], b: m[2], a: m.length > 3 ? m[3] : 1 }; };
        const lum = c => { const f = v => { v /= 255; return v <= 0.04045 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); }; return 0.2126 * f(c.r) + 0.7152 * f(c.g) + 0.0722 * f(c.b); };
        const ratio = (a, b) => { const la = lum(a), lb = lum(b); return (Math.max(la, lb) + 0.05) / (Math.min(la, lb) + 0.05); };
        const surfaceOf = node => {
          const layers = [];
          for (let n = node; n; n = n.parentElement) {
            const c = toRGB(getComputedStyle(n).backgroundColor);
            if (c.a > 0) layers.push(c);
            if (c.a >= 1) break;
          }
          let bg = { r: 255, g: 255, b: 255, a: 1 };
          for (let i = layers.length - 1; i >= 0; i--) {
            const t = layers[i];
            bg = { r: t.r * t.a + bg.r * (1 - t.a), g: t.g * t.a + bg.g * (1 - t.a), b: t.b * t.a + bg.b * (1 - t.a), a: 1 };
          }
          return bg;
        };
        const surface = surfaceOf(el.parentElement || el);
        const outline = cs.outlineColor && cs.outlineStyle !== 'none' ? ratio(toRGB(cs.outlineColor), surface) : 0;
        const shadowMatch = (cs.boxShadow.match(/rgb\([^)]+\)/g) || []);
        const shadow = shadowMatch.length ? Math.max(...shadowMatch.map(c => ratio(toRGB(c), surface))) : 0;
        return { visible: r.width > 0 && r.height > 0, inViewport: r.top >= 0 && r.bottom <= window.innerHeight, outline: cs.outlineStyle !== 'none' && parseFloat(cs.outlineWidth) > 0, ringContrast: Math.max(outline, shadow) };
      }));
    }
    const ok = seen.filter(Boolean);
    keyboard.push({ page: p, firstFocus: first, skipTarget: after, focusVisible: ok.length > 0 && ok.every(s => s.visible && s.inViewport), focusOutlined: ok.length > 0 && ok.every(s => s.outline), focusRingContrast: ok.length > 0 && ok.every(s => s.ringContrast >= 3), worstRingContrast: ok.length ? Math.round(Math.min(...ok.map(s => s.ringContrast)) * 100) / 100 : null });
    await page.close();
    if (role === 'public') await ctx.close();
  }

  // Focus-ring contrast on each surface class (WCAG 1.4.11 on the indicator).
  const ringSurfaces = [];
  {
    const ctx = contexts.officer;
    const page = await ctx.newPage();
    await page.setViewportSize({ width: 1280, height: 900 });
    await page.goto(BASE + '/admins.php');
    const probe = await page.evaluate(() => {
      const toRGB = str => { const m = (str.match(/[\d.]+/g) || [0, 0, 0]).map(Number); return { r: m[0], g: m[1], b: m[2], a: m.length > 3 ? m[3] : 1 }; };
      const lum = c => { const f = v => { v /= 255; return v <= 0.04045 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); }; return 0.2126 * f(c.r) + 0.7152 * f(c.g) + 0.0722 * f(c.b); };
      const ratio = (a, b) => { const la = lum(a), lb = lum(b); return (Math.max(la, lb) + 0.05) / (Math.min(la, lb) + 0.05); };
      const surfaceOf = node => {
        const layers = [];
        for (let n = node; n; n = n.parentElement) { const c = toRGB(getComputedStyle(n).backgroundColor); if (c.a > 0) layers.push(c); if (c.a >= 1) break; }
        let bg = { r: 255, g: 255, b: 255, a: 1 };
        for (let i = layers.length - 1; i >= 0; i--) { const t = layers[i]; bg = { r: t.r * t.a + bg.r * (1 - t.a), g: t.g * t.a + bg.g * (1 - t.a), b: t.b * t.a + bg.b * (1 - t.a), a: 1 }; }
        return bg;
      };
      const ringOf = el => {
        const cs = getComputedStyle(el);
        const surface = surfaceOf(el.parentElement || el);
        const outline = cs.outlineStyle !== 'none' ? ratio(toRGB(cs.outlineColor), surface) : 0;
        const shadows = (cs.boxShadow.match(/rgb\([^)]+\)/g) || []).map(c => ratio(toRGB(c), surface));
        return { best: Math.round(Math.max(outline, ...shadows) * 100) / 100, surface: 'rgb(' + Math.round(surface.r) + ',' + Math.round(surface.g) + ',' + Math.round(surface.b) + ')' };
      };
      const out = {};
      const navLink = document.querySelector('.cp-nav a');
      if (navLink) { navLink.focus(); out['navy navigation'] = ringOf(navLink); }
      const brand = document.querySelector('.cp-brand');
      if (brand) { brand.focus(); out['dark header'] = ringOf(brand); }
      const panelLink = document.querySelector('.cp-action-list a');
      if (panelLink) { panelLink.focus(); out['white panel'] = ringOf(panelLink); }
      const stat = document.querySelector('.cp-stat');
      if (stat) {
        // Measure the interactive element on that surface, not the inert container.
        const inside = stat.querySelector('a, button, input');
        const probeEl = inside || stat;
        if (inside) { inside.focus(); out['grey stat surface'] = ringOf(probeEl); }
      }
      const submit = document.querySelector('input[type=submit], button');
      if (submit) { submit.focus(); out['form button'] = ringOf(submit); }
      const input = document.querySelector('input[type=text]');
      if (input) { input.focus(); out['text input'] = ringOf(input); }
      document.activeElement && document.activeElement.blur();
      return out;
    });
    for (const [surface, r] of Object.entries(probe)) {
      ringSurfaces.push({ surface, contrast: r.best, surfaceColor: r.surface, pass: r.best >= 3 });
    }
    await page.close();
  }

  for (const ctx of Object.values(contexts)) await ctx.close();
  await browser.close();

  const measured = report.filter(r => r.status === 'measured');
  const result = {
    date: new Date().toISOString(),
    baseUrl: BASE,
    widths: WIDTHS,
    routerInventory: ROUTES.map(r => ({ route: r.name, role: r.role, path: r.path })),
    excluded: EXCLUDED,
    coverage: {
      routes: ROUTES.length,
      widths: WIDTHS.length,
      combinations: ROUTES.length * WIDTHS.length,
      measured: measured.length,
      notMeasured: report.length - measured.length,
    },
    fixturesPass,
    report,
    keyboard,
    ringSurfaces,
    manifest,
  };
  fs.writeFileSync(path.join(OUT, 'measurements.json'), JSON.stringify(result, null, 1));
  fs.writeFileSync(path.join(OUT, 'manifest.json'), JSON.stringify(manifest, null, 1));

  for (const r of report) {
    if (r.status !== 'measured') { console.log(`${r.route} @${r.width}px NOT-MEASURED (${r.reason})`); continue; }
    console.log(`${r.route} @${r.width}px overflow=${r.overflowX} unnamed=${r.unnamed.length}${r.unnamed.length ? ' ' + JSON.stringify(r.unnamed.slice(0, 3)) : ''} smallTargets=${r.smallTargets.filter(t => !t.exception).length}${r.smallTargets.some(t => t.exception) ? '(inline+ ' + r.smallTargets.filter(t => t.exception).length + ')' : ''} contrastFails=${r.contrastFailures.length}/${r.contrastChecked}${r.contrastFailures.length ? ' worst=' + r.contrastFailures[0].ratio + ':' + JSON.stringify(r.contrastFailures[0].text) : ''} manualBg=${r.contrastManual} controlFails=${r.controlContrastFails.length}/${r.controlContrastChecked} clipped=${r.clipped.length}`);
  }
  for (const k of keyboard) {
    console.log(`keyboard ${k.page}: first=${JSON.stringify(k.firstFocus)} skip->${JSON.stringify(k.skipTarget)} visible=${k.focusVisible} outlined=${k.focusOutlined} ringContrast=${k.worstRingContrast}`);
  }
  for (const r of ringSurfaces) {
    console.log(`focus ring on ${r.surface} (${r.surfaceColor}): ${r.contrast}:1 ${r.pass ? 'PASS' : 'FAIL'}`);
  }
  console.log(`coverage: ${measured.length}/${ROUTES.length * WIDTHS.length} route x viewport combinations measured (${ROUTES.length} routes x ${WIDTHS.length} widths), fixtures ${fixturesPass ? 'PASS' : 'FAIL'}`);

  // Qualification gate: any defect makes the run fail. A report is not a pass.
  const failures = [];
  const notMeasured = report.filter(r => r.status !== 'measured');
  if (notMeasured.length) failures.push(notMeasured.length + ' route x viewport combinations not measured: ' + notMeasured.map(r => r.route + '@' + r.width + ' (' + r.reason + ')').join(', '));
  for (const r of measured) {
    const where = r.route + '@' + r.width + 'px';
    if (r.overflowX > 0) failures.push(where + ': horizontal overflow ' + r.overflowX + 'px');
    if (r.unnamed.length) failures.push(where + ': unnamed controls ' + JSON.stringify(r.unnamed));
    const badTargets = r.smallTargets.filter(t => !t.exception);
    if (badTargets.length) failures.push(where + ': targets under 24px ' + JSON.stringify(badTargets));
    if (r.contrastFailures.length) failures.push(where + ': text contrast ' + JSON.stringify(r.contrastFailures));
    // Text over an unverifiable backdrop (background image, opacity group) is not a pass.
    if (r.contrastManual > 0) failures.push(where + ': ' + r.contrastManual + ' text nodes need manual contrast review (unverifiable backdrop)');
    if (r.controlContrastFails.length) failures.push(where + ': control contrast ' + JSON.stringify(r.controlContrastFails));
    if (r.clipped.length) failures.push(where + ': clipped content ' + JSON.stringify(r.clipped));
  }
  for (const k of keyboard) {
    if (!k.skipTarget.onMain) failures.push('keyboard ' + k.page + ': skip link does not land on main');
    if (!k.skipTarget.startVisible) failures.push('keyboard ' + k.page + ': skip target start not visible');
    if (!k.focusVisible) failures.push('keyboard ' + k.page + ': focused element not visible in viewport');
    if (!k.focusOutlined) failures.push('keyboard ' + k.page + ': focused element has no outline');
    if (!k.focusRingContrast) failures.push('keyboard ' + k.page + ': focus ring contrast below 3:1 on at least one surface');
  }
  for (const r of ringSurfaces) {
    if (!r.pass) failures.push('focus ring on ' + r.surface + ': ' + r.contrast + ':1');
  }
  if (failures.length) {
    fs.writeFileSync(path.join(OUT, 'failures.txt'), failures.join('\n'));
    console.error('\nQUALIFICATION FAILED (' + failures.length + '):\n' + failures.slice(0, 20).join('\n'));
    process.exit(1);
  }
  // A passing run must not leave an earlier run's failures file behind as evidence.
  try { fs.unlinkSync(path.join(OUT, 'failures.txt')); } catch (err) { /* none */ }
  console.log('QUALIFICATION PASSED');
})().catch(e => { console.error('MEASURE ERROR', e.message); process.exit(2); });
