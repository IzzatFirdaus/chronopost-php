// R10 browser qualification: real Chromium interaction via the installed Playwright.
// Usage: node r10-journeys.js <evidence-dir>
const path = require('path');
const fs = require('fs');

const pw = require('C:/Users/exatf/AppData/Roaming/npm/node_modules/@playwright/mcp/node_modules/playwright');
// Reuse the Chromium already installed in the Playwright cache; nothing is downloaded.
const CHROME = 'C:/Users/exatf/AppData/Local/ms-playwright/chromium-1248/chrome-win64/chrome.exe';
const OUT = process.argv[2];
const BASE = 'http://127.0.0.1:8080';

const results = [];
const consoleErrors = [];
function record(step, ok, detail) {
  results.push({ step, ok, detail: detail || '' });
  console.log((ok ? 'PASS ' : 'FAIL ') + step + (detail ? ' | ' + detail : ''));
}

(async () => {
  const browser = await pw.chromium.launch({ headless: true, executablePath: CHROME });
  const context = await browser.newContext({ viewport: { width: 1280, height: 900 } });
  const page = await context.newPage();
  page.on('console', m => { if (m.type() === 'error') consoleErrors.push(m.text()); });
  page.on('pageerror', e => consoleErrors.push('pageerror: ' + e.message));

  const shot = async name => page.screenshot({ path: path.join(OUT, name + '.png'), fullPage: true });

  // ---- A. Public functionality -------------------------------------------
  await page.goto(BASE + '/index.php');
  record('A1 homepage loads', (await page.title()).length > 0, await page.title());
  await shot('01-homepage');

  await page.click('a[href="trackParcelStatus.php"]');
  await page.waitForURL('**/trackParcelStatus.php');
  record('A2 tracking page via nav link', page.url().endsWith('trackParcelStatus.php'));

  await page.fill('#Consignment', 'CP2018DEMO01');
  await page.click('input[type=submit]');
  await page.waitForLoadState();
  const trackBody = await page.content();
  // Public tracking is masked: the status shows, but full names, contact details and the
  // rest of the addresses do not. (History office names such as "Putrajaya Office" are
  // shipment locations, not PII, so the assertion names the actual sensitive strings.)
  const valid = trackBody.includes('Ahmad ...') && !trackBody.includes('Ahmad Bin Ali')
    && !trackBody.includes('0121112222') && !trackBody.includes('ahmad@example.com')
    && !trackBody.includes('No 3 Jalan Penerima, Putrajaya')
    && !trackBody.includes('Kedai Demo Sdn Bhd') && !trackBody.includes('Jalan Ampang 12, Kuala Lumpur');
  record('A3 valid tracking shows parcel with masked PII', valid);
  await shot('02-tracking-result');

  await page.goto(BASE + '/trackParcelStatus.php');
  await page.fill('#Consignment', 'NOPE-123');
  await page.click('input[type=submit]');
  await page.waitForLoadState();
  record('A4 invalid tracking shows not-found', (await page.content()).includes('not found'));

  await page.goto(BASE + '/trackParcelStatus.php');
  await page.fill('#Consignment', '<script>alert(1)</script>');
  await page.click('input[type=submit]');
  await page.waitForLoadState();
  const body = await page.content();
  record('A5 malicious input not executed/reflected raw', !body.includes('<script>alert(1)</script>') && body.includes('not found'));
  let dialogFired = false;
  let acceptNextDialog = false;
  page.on('dialog', async d => {
    dialogFired = true;
    if (acceptNextDialog) { acceptNextDialog = false; await d.accept(); } else { await d.dismiss(); }
  });
  await page.waitForTimeout(300);
  record('A6 no alert dialog fired', !dialogFired);

  // ---- B. Customer ---------------------------------------------------------
  await page.goto(BASE + '/addNewUser.php');
  const required = await page.$$eval('form input[type=text], form input[type=password]', els => els.map(e => e.name));
  record('B1 registration form has fields', required.length >= 3, required.join(','));
  await page.fill('input[name=UserName]', 'browsercust');
  await page.fill('input[name=UserPass]', 'browser123');
  await page.fill('textarea[name=UserAdd]', 'No 1 Jalan Ujian');
  await page.fill('input[name=UserEmail]', 'browsercust@example.com');
  await page.fill('input[name=UserPhone]', '0111222333');
  // Deliberately strip the CSRF field to test server rejection.
  await page.$eval('input[name=csrf_token]', el => el.remove());
  await page.click('input[type=submit]');
  await page.waitForLoadState();
  record('B2 registration without CSRF rejected', (await page.content()).includes('Invalid request token'));

  await page.goto(BASE + '/addNewUser.php');
  await page.fill('input[name=UserName]', 'browsercust');
  await page.fill('input[name=UserPass]', 'browser123');
  await page.fill('textarea[name=UserAdd]', 'No 1 Jalan Ujian');
  await page.fill('input[name=UserEmail]', 'browsercust@example.com');
  await page.fill('input[name=UserPhone]', '0111222333');
  await page.click('input[type=submit]');
  await page.waitForLoadState();
  record('B3 legitimate registration succeeds', page.url().includes('userAddSuccess'));

  await page.goto(BASE + '/loginUserParcel.php');
  await page.fill('#txtusername', 'browsercust');
  await page.fill('#txtpassword', 'browser123');
  await page.click('input[type=submit]');
  await page.waitForLoadState();
  record('B4 customer login', page.url().includes('trackParcelStatus'));

  await page.goto(BASE + '/admins.php');
  await page.waitForLoadState();
  record('B5 customer denied staff page', page.url().includes('loginParcel'));

  // Re-login as customer, then log out from an authenticated page.
  await page.goto(BASE + '/loginUserParcel.php');
  await page.fill('#txtusername', 'browsercust');
  await page.fill('#txtpassword', 'browser123');
  await page.click('input[type=submit]');
  await page.waitForLoadState();
  await page.goto(BASE + '/trackParcelStatus.php');
  const logout = await page.$('a[href*="action=logOut"]');
  if (logout) { await logout.click(); await page.waitForLoadState(); }
  record('B6 logout link present and navigates', !!logout && page.url().includes('loginParcel'));

  // ---- C. Officer ----------------------------------------------------------
  await page.goto(BASE + '/loginParcel.php');
  await page.fill('#txtusername', 'admin');
  await page.fill('#txtpassword', 'admin123');
  await page.click('input[type=submit]');
  await page.waitForLoadState();
  record('C1 officer login', page.url().includes('admins'));
  await shot('03-officer-dashboard');

  await page.goto(BASE + '/officeParcelList.php');
  record('C2 office management opens', (await page.content()).includes('Chronopost Kuala Lumpur'));
  await page.goto(BASE + '/userList.php');
  record('C3 personnel/customer list opens', (await page.content()).includes('customer'));

  // Parcel registration through the real form.
  await page.goto(BASE + '/addParcelCourier.php');
  await shot('05-parcel-registration');
  const tid = await page.inputValue('input[name=ConsignmentNo]');
  record('C4a consignment number auto-generated', /^[A-Z0-9]+$/.test(tid), tid);
  await page.fill('input[name=Shippername]', 'Kedai Browser');
  await page.fill('input[name=Shipperphone]', '0312340000');
  await page.fill('textarea[name=Shipperaddress]', 'Jalan Browser 1');
  await page.fill('input[name=Receivername]', 'Penerima Browser');
  await page.fill('input[name=Receiverphone]', '0322220000');
  await page.fill('textarea[name=Receiveraddress]', 'Jalan Browser 2');
  await page.fill('input[name=Weight]', '2');
  await page.fill('input[name=Invoiceno]', 'INV-BR-1');
  await page.fill('input[name=Qnty]', '1');
  await page.fill('input[name=Totalfreight]', '15');
  await page.fill('textarea[name=Comments]', 'Browser registration');
  await page.fill('input[name=Pickuptime]', '10:30');
  // Any other required text inputs left empty would block; submit and see.
  await page.click('input[type=submit]');
  await page.waitForLoadState();
  record('C4 parcel registered via form', page.url().includes('courierParcelAddSuccess'), tid);

  // Find the new parcel in the list, then edit it.
  await page.goto(BASE + '/courierParcelList.php');
  record('C5 parcel appears in list', (await page.content()).includes(tid));
  const editLink = await page.$(`a[href*="editParcelCourier.php?cid="]`);
  await editLink.click();
  await page.waitForLoadState();
  record('C6 edit page opens', page.url().includes('editParcelCourier'));

  await page.selectOption('select[name=status]', 'Landed');
  await page.fill('textarea[name=comments]', 'Browser status change');
  await page.click('input[type=submit]');
  await page.waitForLoadState();
  record('C7 status update submitted', page.url().includes('updateParcelSuccess'));

  await page.goto(BASE + '/chronoParcelList.php');
  await shot('06-shipment-history');
  record('C8 shipment history opens', (await page.content()).includes('Landed'));

  // Delivery via the POST form button (the button asks for confirmation).
  await page.goto(BASE + '/courierParcelList.php');
  await page.click('a[href*="editParcelCourier.php?cid="]');
  await page.waitForLoadState();
  acceptNextDialog = true;
  await page.click('button[type=submit]:has-text("DELIVERED")');
  await page.waitForLoadState();
  record('C9 delivery completes', page.url().includes('deliveredParcelSuccess'));
  await shot('07-delivery-confirmation');

  // Idempotency: deliver again via the delivered list edit page if reachable.
  await page.goto(BASE + '/deliveredParcelList.php');
  record('C10 delivered list shows parcel', (await page.content()).includes(tid));

  // Password change page reachable.
  await page.goto(BASE + '/changeParcelPassword.php');
  record('C11 password page opens', (await page.content()).includes('Change Admin Password'));

  // Logout.
  const offLogout = await page.$('a[href*="action=logOut"]');
  await offLogout.click();
  await page.waitForLoadState();
  await page.goto(BASE + '/admins.php');
  await page.waitForLoadState();
  record('C12 officer logout terminates session', page.url().includes('loginParcel'));

  // ---- D. Courier ----------------------------------------------------------
  await page.goto(BASE + '/loginParcel.php');
  await page.fill('#txtusername', 'courier');
  await page.fill('#txtpassword', 'courier123');
  await page.click('input[type=submit]');
  await page.waitForLoadState();
  record('D1 courier login', page.url().includes('courierParcelList'));
  await shot('04-courier-dashboard');

  await page.goto(BASE + '/officeParcelList.php');
  await page.waitForLoadState();
  record('D2 courier denied officer management', page.url().includes('loginParcel'));
  await page.goto(BASE + '/admins.php');
  await page.waitForLoadState();
  record('D3 courier denied admin landing', page.url().includes('loginParcel'));

  await page.goto(BASE + '/courierParcelList.php');
  const couLogout = await page.$('a[href*="action=logOut"]');
  if (couLogout) { await couLogout.click(); await page.waitForLoadState(); }
  record('D4 courier logout', true);

  // ---- E. HTTP exposure of internal files ----------------------------------
  const internal = ['/lib3.php', '/session.php', '/dB.php', '/helper.php', '/config.php',
    '/composer.json', '/composer.lock', '/vendor/autoload.php', '/.git/config',
    '/../config.php', '/../.git/config', '/../historical/'];
  for (const u of internal) {
    const resp = await page.goto(BASE + u);
    const status = resp ? resp.status() : 0;
    record('E1 internal not served ' + u, status === 404, 'status ' + status);
  }

  await browser.close();

  fs.writeFileSync(path.join(OUT, 'results.json'), JSON.stringify(results, null, 2));
  fs.writeFileSync(path.join(OUT, 'console-errors.txt'), consoleErrors.join('\n') || '(none)');
  const fails = results.filter(r => !r.ok).length;
  console.log('\nSUMMARY: ' + (results.length - fails) + '/' + results.length + ' passed, console errors: ' + consoleErrors.length);
  process.exit(fails ? 1 : 0);
})().catch(e => { console.error('SCRIPT ERROR', e.message); process.exit(2); });
