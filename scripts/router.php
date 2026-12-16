<?php
// Router for PHP's built-in server:
//   php -S 127.0.0.1:8080 -t public scripts/router.php
// Serves only files that really exist inside public/; everything else is 404.
$root = realpath(__DIR__ . '/../public');
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = $path === false ? '/' : rawurldecode($path);
// realpath() throws ValueError on a null byte in PHP 8, so reject it up front.
if (strpos($path, "\0") !== false) {
	http_response_code(404);
	echo 'Not found';
	return true;
}

if ($path === '/') {
	require $root . '/index.php';
	return true;
}

// Internal include-only components must never be requested directly over HTTP.
// They remain loadable through PHP requires from the page scripts.
$internal = array('lib.php', 'lib2.php', 'lib3.php', 'dB.php', 'session.php', 'helper.php', 'headerParcel.php', 'headerUserParcel.php');

$candidate = realpath($root . $path);
$inside = $candidate !== false && stripos($candidate, $root . DIRECTORY_SEPARATOR) === 0;
if ($inside && is_file($candidate) && !in_array(basename($candidate), $internal, true)) {
	return false;
}

http_response_code(404);
echo 'Not found';
return true;
