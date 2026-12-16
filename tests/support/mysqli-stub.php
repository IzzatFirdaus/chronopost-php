<?php
// Minimal mysqli stand-ins for tests/auth-checks.php. Included only when the
// mysqli extension is not loaded (i.e. under `php -n`), so the real dB.php,
// lib3.php and session.php can run without a database server. Declarations are
// conditional so this file also lints cleanly on a normal PHP build.

if (!function_exists('mysqli_connect')) {
	$GLOBALS['stubRows'] = array();
	$GLOBALS['stubBound'] = array();
	$GLOBALS['stubResult'] = array();
	$GLOBALS['stubSql'] = array();

	function mysqli_connect($host, $user, $pass, $db, $port = null) { return new stdClass(); }
	function mysqli_set_charset($conn, $charset) { return true; }
	function mysqli_prepare($conn, $sql) { $GLOBALS['stubSql'][] = $sql; return 'stmt'; }
	function mysqli_stmt_bind_param($stmt, $types, ...$params) { $GLOBALS['stubBound'] = $params; }
	function mysqli_stmt_execute($stmt) {
		$key = isset($GLOBALS['stubBound'][0]) ? $GLOBALS['stubBound'][0] : '';
		$GLOBALS['stubResult'] = isset($GLOBALS['stubRows'][$key]) ? $GLOBALS['stubRows'][$key] : array();
		// Emulate the conditional delivery UPDATE: 0 rows when the parcel is
		// already Delivered/Completed, 1 otherwise. Anything else: 1.
		$GLOBALS['stubAffected'] = 1;
		$sql = end($GLOBALS['stubSql']);
		if (is_string($sql) && stripos($sql, 'UPDATE') === 0) {
			$status = isset($GLOBALS['stubRows'][$key][0]['pStatus']) ? $GLOBALS['stubRows'][$key][0]['pStatus'] : '';
			if (in_array($status, array('Delivered', 'Completed'), true)) {
				$GLOBALS['stubAffected'] = 0;
			}
		}
		return true;
	}
	function mysqli_stmt_get_result($stmt) { return 'result'; }
	function mysqli_fetch_assoc($result) { return array_shift($GLOBALS['stubResult']); }
	function mysqli_query($conn, $sql) { return true; }
	function mysqli_affected_rows($conn) { return isset($GLOBALS['stubAffected']) ? $GLOBALS['stubAffected'] : 0; }
	function mysqli_stmt_affected_rows($stmt) { return isset($GLOBALS['stubAffected']) ? $GLOBALS['stubAffected'] : 0; }
	function mysqli_insert_id($conn) { return 0; }
	function mysqli_num_rows($result) { return is_array($result) ? count($result) : 0; }
	function mysqli_fetch_array($result, $type = null) { return false; }
	function mysqli_fetch_row($result) { return false; }
	function mysqli_free_result($result) { return true; }
	function mysqli_select_db($conn, $db) { return true; }
}
