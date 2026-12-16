<?php
// Database connection configuration.
// Values come from config.php, which lives outside the public document root.
require_once dirname(__DIR__) . '/config.php';

try {
	$dbConn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName, isset($dbPort) ? (int)$dbPort : 3306);
} catch (mysqli_sql_exception $e) {
	$dbConn = false;
}
if (!$dbConn) {
	die('Database connection failed. Check config.php.');
}
mysqli_set_charset($dbConn, 'utf8');

function dbQuery($sql, $params = array())
{
	global $dbConn;
	if ($params) {
		$stmt = mysqli_prepare($dbConn, $sql);
		if (!$stmt) {
			die('Query preparation failed.');
		}
		mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);
		if (!mysqli_stmt_execute($stmt)) {
			die('Query failed.');
		}
		// Connection-level mysqli_affected_rows() is unreliable after prepared statements.
		$GLOBALS['dbLastAffected'] = mysqli_stmt_affected_rows($stmt);
		return mysqli_stmt_get_result($stmt) ?: $stmt;
	}
	$result = mysqli_query($dbConn, $sql);
	if ($result === false) {
		die('Query failed.');
	}
	$GLOBALS['dbLastAffected'] = mysqli_affected_rows($dbConn);
	return $result;
}

function dbAffectedRows()
{
	return isset($GLOBALS['dbLastAffected']) ? $GLOBALS['dbLastAffected'] : 0;
}

function dbFetchArray($result, $resultType = MYSQLI_NUM) {
	return mysqli_fetch_array($result, $resultType);
}

function dbFetchAssoc($result)
{
	return mysqli_fetch_assoc($result);
}

function dbFetchRow($result)
{
	return mysqli_fetch_row($result);
}

function dbFreeResult($result)
{
	return mysqli_free_result($result);
}

function dbNumRows($result)
{
	return mysqli_num_rows($result);
}

function dbSelect($dbName)
{
	global $dbConn;
	return mysqli_select_db($dbConn, $dbName);
}

function dbInsertId()
{
	global $dbConn;
	return mysqli_insert_id($dbConn);
}
