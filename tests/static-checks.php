<?php
// Self-contained checks that run without a database server.
// Scoped to the active application: historical material (originals, archives,
// bundled XAMPP/UniServerZ copies) is deliberately excluded because it is
// preserved evidence, not maintained code.
$root = dirname(__DIR__);
$skipSegments = array('vendor', 'historical', 'docs', 'xampp', '__xampp', 'UniServerZ',
	'UniserverZ_exatf', 'SOFTDEV Folder', 'SoftDev_UTM-Final-Year-Project_(Chronopost)',
	'Software Notes', 'Sprint 3', 'Print and Add Documentation');

$fail = 0;
function check($label, $ok) {
	global $fail;
	echo ($ok ? 'PASS ' : 'FAIL ') . $label . PHP_EOL;
	if (!$ok) { $fail++; }
}

function isActivePath($path, $skipSegments) {
	$parts = preg_split('~[\\\\/]~', $path);
	foreach ($parts as $p) {
		if (in_array($p, $skipSegments, true)) { return false; }
	}
	return true;
}

// 1. Every active application PHP file parses.
$files = array();
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $f) {
	if ($f->isFile() && $f->getExtension() === 'php' && isActivePath($f->getPathname(), $skipSegments)) {
		$files[] = $f->getPathname();
	}
}
$parseErrors = array();
foreach ($files as $path) {
	exec('php -l ' . escapeshellarg($path) . ' 2>&1', $out, $code);
	if ($code !== 0) { $parseErrors[] = $path; }
	$out = array();
}
check('all ' . count($files) . ' active app PHP files parse', count($parseErrors) === 0);
foreach ($parseErrors as $p) { echo '  parse error: ' . $p . PHP_EOL; }

// 2. No plaintext credential literals remain in active app code.
$hits = '';
foreach ($files as $path) {
	$src = file_get_contents($path);
	if (preg_match('~gmail\.com|smtp\.gmail|2102[0-9]{4,}~i', $src)) { $hits .= $path . PHP_EOL; }
}
check('no hardcoded SMTP credentials in active app', $hits === '');

// 3. Password columns are wide enough for password_hash() output.
$schema = file_get_contents($root . '/database/schema.sql');
check('password columns are varchar(255)', substr_count($schema, 'varchar(255)') >= 3);

// 4. Config template has no real password.
$dbPass = null;
require $root . '/config.example.php';
check('config template has placeholder password', $dbPass === 'CHANGE_ME');

// 5. The schema defines all six historical tables and their primary keys.
foreach (array('track_courier', 'track_dispatch', 'track_office', 'track_officer', 'track_shipment', 'track_user') as $t) {
	check("schema defines $t", strpos($schema, "CREATE TABLE `$t`") !== false);
}
check('schema keeps six primary keys', substr_count($schema, 'ADD PRIMARY KEY') === 6);

// 6. Seed data is synthetic only.
$seed = file_get_contents($root . '/database/seed.sql');
check('seed uses example.com addresses', strpos($seed, 'example.com') !== false && strpos($seed, 'gmail') === false);

// 7. dbFetchArray default constant exists on this PHP build.
check('MYSQLI_NUM defined', defined('MYSQLI_NUM'));

// 8. Authentication functions are defined exactly once in the active app.
$authDefs = array();
foreach ($files as $path) {
	$src = file_get_contents($path);
	if (preg_match_all('~function\s+(checkUser|isUser|isStaff|isCourier|checkCustomer|checkCourier|isCustomer)\s*\(~', $src, $m)) {
		foreach ($m[1] as $fn) { $authDefs[$fn][] = $path; }
	}
}
foreach ($authDefs as $fn => $paths) {
	check("$fn defined exactly once", count($paths) === 1);
}

// 9. The unreferenced 2018 bypass file is not part of the active app.
check('lib4.php excluded from active app', !file_exists($root . '/lib4.php'));

// 10. Every state-changing form carries a CSRF field.
$formsWithoutCsrf = array();
foreach ($files as $path) {
	$src = file_get_contents($path);
	if (preg_match_all('~<form[^>]*action="processParcel\.php[^"]*"[^>]*>(.{0,400})~s', $src, $m)) {
		foreach ($m[1] as $body) {
			if (strpos($body, 'csrfField()') === false) { $formsWithoutCsrf[] = $path; }
		}
	}
}
check('all POST forms to processParcel.php include csrfField()', count($formsWithoutCsrf) === 0);
foreach ($formsWithoutCsrf as $p) { echo '  missing csrf: ' . $p . PHP_EOL; }

// 11. processParcel.php enforces the CSRF token.
$pp = file_get_contents($root . '/public/processParcel.php');
check('processParcel.php calls csrfCheck()', strpos($pp, 'csrfCheck()') !== false);

// 12. The parcel registration persists the sender/receiver e-mail columns.
check('addCons persists shipEmail and receiveEmail', strpos($pp, 'shipEmail') !== false && strpos($pp, 'receiveEmail') !== false);

// 13. Session bootstrap hardens the cookie.
$sess = file_get_contents($root . '/public/session.php');
check('session cookie is HttpOnly with SameSite', strpos($sess, "'httponly' => true") !== false && strpos($sess, "'samesite' => 'Lax'") !== false);

// 14. Mark-delivered is a POST-only operation, never a state-changing GET link.
check('markDelivered requires POST', strpos($pp, "\$_SERVER['REQUEST_METHOD'] !== 'POST'") !== false);
$getDelivered = array();
foreach ($files as $path) {
	if (preg_match('~href="[^"]*action=delivered~', file_get_contents($path))) { $getDelivered[] = $path; }
}
check('no GET link performs mark-delivered', count($getDelivered) === 0);

// 15. The notification log cannot be downloaded from the web root.
$helper = file_get_contents($root . '/public/helper.php');
check('notification log defaults outside web root', strpos($helper, "dirname(__DIR__) . '/chronopost-notifications.log'") !== false);

// 16. Officer-only pages do not fall back to the courier session.
$officerOnly = array('admins.php', 'userList.php', 'officeParcelList.php', 'managerParcelList.php',
	'dispatchList.php', 'addDispatch.php', 'addNewManager.php', 'addParcelOffice.php', 'reportParcel.php');
$leaky = array();
foreach ($officerOnly as $page) {
	$src = file_get_contents($root . '/public/' . $page);
	if (strpos($src, 'isStaff()') !== false) { $leaky[] = $page; }
}
check('management pages stay officer-only', count($leaky) === 0);
foreach ($leaky as $p) { echo '  officer-only page admits courier: ' . $p . PHP_EOL; }

echo PHP_EOL . ($fail === 0 ? 'ALL CHECKS PASSED' : "$fail CHECK(S) FAILED") . PHP_EOL;
exit($fail === 0 ? 0 : 1);
