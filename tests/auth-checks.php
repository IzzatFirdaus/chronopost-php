<?php
// Functional checks for authentication and CSRF helpers without a database.
// The parent run re-executes itself under `php -n` (no ini, no mysqli) so the
// mysqli layer can be stubbed while the real dB.php, lib3.php and session.php
// load unmodified. Uses only core PHP.
$root = dirname(__DIR__);

if (!in_array('--stubbed', $argv, true)) {
	if (function_exists('mysqli_connect')) {
		passthru(escapeshellarg(PHP_BINARY) . ' -n ' . escapeshellarg(__FILE__) . ' --stubbed', $code);
		exit($code);
	}
}

if (!file_exists($root . '/config.php')) {
	echo 'SKIP auth checks: config.php is required (copy config.example.php)' . PHP_EOL;
	exit(0);
}

if (!function_exists('mysqli_connect')) {
	require __DIR__ . '/support/mysqli-stub.php';
}

// Child mode: logout must clear every role variable and destroy the session.
if (in_array('--logout-probe', $argv, true)) {
	session_start();
	$_SESSION = array('user_name' => 'admin', 'courier_name' => 'courier', 'customer_name' => 'customer', 'office' => 'KL');
	$_GET = array('action' => 'logOut');
	$_SERVER['REQUEST_METHOD'] = 'GET';
	require $GLOBALS['root'] . '/public/processParcel.php';
	echo 'REMAINING=' . json_encode($_SESSION) . ' STATUS=' . session_status() . PHP_EOL;
	exit(0);
}

require_once $root . '/public/session.php';
require_once $root . '/public/lib3.php';

$fail = 0;
function check($label, $ok) {
	global $fail;
	echo ($ok ? 'PASS ' : 'FAIL ') . $label . PHP_EOL;
	if (!$ok) { $fail++; }
}

// Child mode: the success path redirects and exits, so prove it in a subprocess.
if (in_array('--success', $argv, true)) {
	$hash = password_hash('secret', PASSWORD_DEFAULT);
	$GLOBALS['stubRows'] = array('admin' => array(array('cid' => 1, 'pOfficer' => 'admin', 'pOfficerPass' => $hash, 'pOffice' => 'KL')));
	checkUser('admin', 'secret');
	echo 'NO-REDIRECT';
	exit(0);
}

// Child mode: an anonymous visitor must be redirected (exit) by isUser().
if (in_array('--guard-probe', $argv, true)) {
	$_SESSION = array();
	isUser();
	echo 'NO-REDIRECT';
	exit(0);
}

// Child mode: a courier session must be rejected (exit) by the officer-only isUser().
if (in_array('--courier-probe', $argv, true)) {
	$_SESSION = array('courier_name' => 'courier');
	isUser();
	echo 'NO-REDIRECT';
	exit(0);
}

// Child mode: an officer session must be rejected (exit) by the courier-only isCourier().
if (in_array('--officer-probe', $argv, true)) {
	$_SESSION = array('user_name' => 'admin');
	isCourier();
	echo 'NO-REDIRECT';
	exit(0);
}

// Child mode: an anonymous visitor must be redirected (exit) by isStaff().
if (in_array('--staff-probe', $argv, true)) {
	$_SESSION = array();
	isStaff();
	echo 'NO-REDIRECT';
	exit(0);
}

// Child mode: drive the real processParcel.php dispatcher for mark-delivered.
// A GET request or a POST without a valid token must be rejected before any
// database write; only a POST with the session token may execute the UPDATE.
if (in_array('--delivered-probe', $argv, true)) {
	$_SESSION = array('courier_name' => 'courier', 'office' => 'Chronopost KL');
	$_GET = array('action' => 'delivered');
	$_SERVER['REQUEST_METHOD'] = in_array('--post', $argv, true) ? 'POST' : 'GET';
	$_POST = array('id' => '1');
	$_POST['csrf_token'] = in_array('--token', $argv, true) ? csrfToken() : 'wrong';
	$status = in_array('--already', $argv, true) ? 'Delivered' : 'In Transit';
	$GLOBALS['stubRows'] = array('1' => array(array('trackID' => 'CP2018DEMO02', 'pStatus' => $status)));
	require $GLOBALS['root'] . '/public/processParcel.php';
	foreach ($GLOBALS['stubSql'] as $sql) { echo 'SQL: ' . preg_replace('/\s+/', ' ', $sql) . PHP_EOL; }
	echo 'PROBE-DONE';
	exit(0);
}

// Child mode: a POST with a wrong CSRF token must be rejected (exit).
if (in_array('--csrf-probe', $argv, true)) {
	$_SERVER['REQUEST_METHOD'] = 'POST';
	$_POST = array('csrf_token' => 'wrong-token');
	csrfCheck();
	echo 'NOT-REJECTED';
	exit(0);
}

// --- checkUser (staff) -------------------------------------------------------
$hash = password_hash('secret', PASSWORD_DEFAULT);
$GLOBALS['stubRows'] = array('admin' => array(array('cid' => 1, 'pOfficer' => 'admin', 'pOfficerPass' => $hash, 'pOffice' => 'KL')));

check('checkUser rejects empty password', checkUser('admin', '') !== '');
check('checkUser rejects wrong password', checkUser('admin', 'wrong') !== '');
check('checkUser rejects unknown user', checkUser('nobody', 'secret') !== '');

exec(escapeshellarg(PHP_BINARY) . ' -n ' . escapeshellarg(__FILE__) . ' --stubbed --success 2>&1', $probeOut);
check('checkUser accepts correct password (redirects, no fall-through)', strpos(implode("\n", $probeOut), 'NO-REDIRECT') === false);

// --- CSRF helpers ------------------------------------------------------------
$token = csrfToken();
check('csrfToken is 64 hex chars', (bool)preg_match('/^[0-9a-f]{64}$/', $token));
check('csrfToken is stable within a session', csrfToken() === $token);
check('csrfField embeds the token', strpos(csrfField(), $token) !== false);

$_SERVER['REQUEST_METHOD'] = 'GET';
$_POST = array('csrf_token' => 'garbage');
csrfCheck();
check('csrfCheck ignores GET requests', true);

// --- Guards: role separation ---------------------------------------------------
function guardAdmits($fn, $session) {
	$_SESSION = $session;
	ob_start();
	$fn();
	ob_end_clean();
	return true;
}
check('isUser admits an officer session', guardAdmits('isUser', array('user_name' => 'admin')));
check('isStaff admits an officer session', guardAdmits('isStaff', array('user_name' => 'admin')));
check('isStaff admits a courier session', guardAdmits('isStaff', array('courier_name' => 'courier')));
check('isCourier admits a courier session', guardAdmits('isCourier', array('courier_name' => 'courier')));

$probes = array(
	'isUser redirects an anonymous visitor' => array('--guard-probe', 'NO-REDIRECT'),
	'isUser rejects a courier session (no officer privileges)' => array('--courier-probe', 'NO-REDIRECT'),
	'isCourier rejects an officer session' => array('--officer-probe', 'NO-REDIRECT'),
	'isStaff redirects an anonymous visitor' => array('--staff-probe', 'NO-REDIRECT'),
);
foreach ($probes as $label => $probe) {
	exec(escapeshellarg(PHP_BINARY) . ' -n ' . escapeshellarg(__FILE__) . ' --stubbed ' . $probe[0] . ' 2>&1', $out);
	check($label, strpos(implode("\n", $out), $probe[1]) === false);
	$out = array();
}

// --- Mark-delivered endpoint ---------------------------------------------------
function runDeliverProbe($flags) {
	exec(escapeshellarg(PHP_BINARY) . ' -n ' . escapeshellarg(__FILE__) . ' --stubbed --delivered-probe ' . $flags . ' 2>&1', $out);
	return implode("\n", $out);
}
$getText = runDeliverProbe('');
check('GET cannot mark a parcel delivered', strpos($getText, 'SQL:') === false);

$noToken = runDeliverProbe('--post');
check('POST without a valid token cannot mark delivered', strpos($noToken, 'SQL:') === false);

$valid = runDeliverProbe('--post --token');
check('valid POST updates the shipment status', strpos($valid, 'SQL: UPDATE track_courier SET pStatus') !== false);
check('valid POST records delivery in tracking history', strpos($valid, 'SQL: INSERT INTO track_shipment') !== false);

$already = runDeliverProbe('--post --token --already');
check('duplicate delivery does not update again', strpos($already, 'SQL: UPDATE') === false);
check('duplicate delivery does not record history again', strpos($already, 'SQL: INSERT') === false);

// --- Session termination --------------------------------------------------------
exec(escapeshellarg(PHP_BINARY) . ' -n ' . escapeshellarg(__FILE__) . ' --stubbed --logout-probe 2>&1', $logoutOut);
$logoutText = implode("\n", $logoutOut);
check('logout clears every role variable', strpos($logoutText, 'REMAINING=[]') !== false);
check('logout destroys the session', strpos($logoutText, 'STATUS=1') !== false);

exec(escapeshellarg(PHP_BINARY) . ' -n ' . escapeshellarg(__FILE__) . ' --stubbed --csrf-probe 2>&1', $csrfOut);
check('csrfCheck rejects a POST with a wrong token', strpos(implode("\n", $csrfOut), 'NOT-REJECTED') === false);

echo PHP_EOL . ($fail === 0 ? 'ALL CHECKS PASSED' : "$fail CHECK(S) FAILED") . PHP_EOL;
exit($fail === 0 ? 0 : 1);
