<?php
// Session bootstrap: hardened cookie flags plus a CSRF token helper.
if (session_status() === PHP_SESSION_NONE) {
	ini_set('session.use_strict_mode', '1');
	session_set_cookie_params(array(
		'lifetime' => 0,
		'path' => '/',
		'httponly' => true,
		'samesite' => 'Lax',
	));
	session_start();
}

function csrfToken() {
	if (empty($_SESSION['csrf_token'])) {
		$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
	}
	return $_SESSION['csrf_token'];
}

function csrfField() {
	return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken()) . '">';
}

function csrfCheck() {
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$sent = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
		if (!hash_equals(csrfToken(), $sent)) {
			http_response_code(403);
			die('Invalid request token. Please reload the form and try again.');
		}
	}
}
