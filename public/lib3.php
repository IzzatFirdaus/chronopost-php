<?php
require_once __DIR__ . '/dB.php';
require_once __DIR__ . '/session.php';

// Output escaping for every value printed from request or database data.
function e($value) {
	return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Public tracking shows status, not identities: keep the first word/segment only.
// Masking always redacts: it never returns the input unchanged, even when the
// value has no space or comma to cut at.
function maskName($name) {
	$name = trim((string)$name);
	$pos = strpos($name, ' ');
	if ($pos !== false) {
		return substr($name, 0, $pos) . ' ...';
	}
	return mb_substr($name, 0, 3, 'UTF-8') . '...';
}

function maskAddress($addr) {
	$addr = trim((string)$addr);
	$pos = strpos($addr, ',');
	if ($pos !== false) {
		return substr($addr, 0, $pos) . ', ...';
	}
	return mb_substr($addr, 0, 12, 'UTF-8') . '...';
}

// Staff login. Passwords are stored with password_hash() in track_officer.
function checkUser($usern, $password) {
	if ($usern === '' || $password === '') {
		return 'Please enter your username and password.';
	}
	$sql = "SELECT cid, pOfficer, pOfficerPass, pOffice FROM track_officer WHERE pOfficer = ?";
	$result = dbQuery($sql, array($usern));
	$row = dbFetchAssoc($result);
	if ($row && password_verify($password, $row['pOfficerPass'])) {
		session_regenerate_id(true);
		$_SESSION['user_name'] = $row['pOfficer'];
		$_SESSION['officer_id'] = $row['cid'];
		$_SESSION['office'] = $row['pOffice'];
		$_SESSION['user_type'] = 'officer';
		header('Location: admins.php');
		exit;
	}
	return 'Your credentials are not valid. Please try again.';
}

// Customer login against track_user; customers see their profile page.
function checkCustomer($usern, $password) {
	if ($usern === '' || $password === '') {
		return 'Please enter your username and password.';
	}
	$sql = "SELECT id, userName, userPass FROM track_user WHERE userName = ?";
	$result = dbQuery($sql, array($usern));
	$row = dbFetchAssoc($result);
	if ($row && password_verify($password, $row['userPass'])) {
		session_regenerate_id(true);
		$_SESSION['customer_name'] = $row['userName'];
		$_SESSION['customer_id'] = $row['id'];
		header('Location: trackParcelStatus.php');
		exit;
	}
	return 'Your credentials are not valid. Please try again.';
}

// Courier (dispatch) login against track_dispatch.
function checkCourier($usern, $password) {
	if ($usern === '' || $password === '') {
		return 'Please enter your username and password.';
	}
	$sql = "SELECT cid, pDispatch, pDispatchPass, pDispatchOffice FROM track_dispatch WHERE pDispatch = ?";
	$result = dbQuery($sql, array($usern));
	$row = dbFetchAssoc($result);
	if ($row && password_verify($password, $row['pDispatchPass'])) {
		session_regenerate_id(true);
		$_SESSION['courier_name'] = $row['pDispatch'];
		$_SESSION['courier_id'] = $row['cid'];
		$_SESSION['office'] = $row['pDispatchOffice'];
		header('Location: courierParcelList.php');
		exit;
	}
	return 'Your credentials are not valid. Please try again.';
}

function isUser(){
	// Staff officer session only. Couriers use isStaff()/isCourier() and must
	// not reach officer-only management pages through a shared check.
	if (!isset($_SESSION['user_name'])) {
		header('Location: loginParcel.php');
		exit;
	}
}

function isStaff(){
	// Shipment-operation pages: an officer or a courier may use them.
	if (!isset($_SESSION['user_name']) && !isset($_SESSION['courier_name'])) {
		header('Location: loginParcel.php');
		exit;
	}
}

function isCourier(){
	if (!isset($_SESSION['courier_name'])) {
		header('Location: loginParcel.php');
		exit;
	}
}

function isCustomer(){
	if(!isset($_SESSION['customer_name'])){
		header('Location: loginUserParcel.php');
		exit;
	}
}
