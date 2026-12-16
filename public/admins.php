<?php
require_once('session.php');
require_once('lib.php');
isUser();

// Overview figures come straight from the existing tables; nothing is invented.
$counts = array(
	'parcels' => dbFetchRow(dbQuery("SELECT COUNT(*) FROM track_courier")),
	'open' => dbFetchRow(dbQuery("SELECT COUNT(*) FROM track_courier WHERE pStatus NOT IN ('Delivered', 'Completed')")),
	'offices' => dbFetchRow(dbQuery("SELECT COUNT(*) FROM track_office")),
	'managers' => dbFetchRow(dbQuery("SELECT COUNT(*) FROM track_officer")),
	'couriers' => dbFetchRow(dbQuery("SELECT COUNT(*) FROM track_dispatch")),
	'customers' => dbFetchRow(dbQuery("SELECT COUNT(*) FROM track_user")),
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Chronopost - Overview</title>
<link href="css/mystyle.css" rel="stylesheet" type="text/css">
<link href="css/ui.css" rel="stylesheet" type="text/css">
</head>
<body>
<?php include("headerParcel.php"); ?>
<main id="cp-main" tabindex="-1">
<div class="cp-main">
	<h1 class="cp-title">Overview</h1>

	<section class="cp-panel" aria-labelledby="stats-heading">
		<h2 class="cp-section" id="stats-heading">Current records</h2>
		<ul class="cp-stats">
			<li class="cp-stat"><span class="cp-stat-value"><?php echo (int)$counts['parcels'][0]; ?></span><span class="cp-stat-label">Parcels registered</span></li>
			<li class="cp-stat"><span class="cp-stat-value"><?php echo (int)$counts['open'][0]; ?></span><span class="cp-stat-label">Still in progress</span></li>
			<li class="cp-stat"><span class="cp-stat-value"><?php echo (int)$counts['offices'][0]; ?></span><span class="cp-stat-label">Offices</span></li>
			<li class="cp-stat"><span class="cp-stat-value"><?php echo (int)$counts['managers'][0]; ?></span><span class="cp-stat-label">Managers (officers)</span></li>
			<li class="cp-stat"><span class="cp-stat-value"><?php echo (int)$counts['couriers'][0]; ?></span><span class="cp-stat-label">Couriers (dispatch)</span></li>
			<li class="cp-stat"><span class="cp-stat-value"><?php echo (int)$counts['customers'][0]; ?></span><span class="cp-stat-label">Customers</span></li>
		</ul>
	</section>

	<div class="cp-grid-2">
		<section class="cp-panel" aria-labelledby="shipments-heading">
			<h2 class="cp-section" id="shipments-heading">Shipments</h2>
			<ul class="cp-action-list">
				<li><a href="addParcelCourier.php">Register a new shipment</a><span class="cp-field-hint">consignment number generated automatically</span></li>
				<li><a href="courierParcelList.php">List shipments</a><span class="cp-field-hint">update status, mark delivered</span></li>
				<li><a href="searchParcelEdit.php">Search a shipment</a><span class="cp-field-hint">find by consignment number and edit</span></li>
			</ul>
		</section>

		<section class="cp-panel" aria-labelledby="reports-heading">
			<h2 class="cp-section" id="reports-heading">Reports</h2>
			<ul class="cp-action-list">
				<li><a href="deliveredParcelList.php">Delivered shipments</a></li>
				<li><a href="chronoParcelList.php">Shipment chronology</a><span class="cp-field-hint">full history of status events</span></li>
				<li><a href="reportParcel.php">Report</a></li>
			</ul>
		</section>

		<section class="cp-panel" aria-labelledby="manage-heading">
			<h2 class="cp-section" id="manage-heading">Records</h2>
			<ul class="cp-action-list">
				<li><a href="officeParcelList.php">Offices</a> · <a href="addParcelOffice.php">add</a></li>
				<li><a href="managerParcelList.php">Managers</a> · <a href="addNewManager.php">add</a></li>
				<li><a href="dispatchList.php">Couriers (dispatch)</a> · <a href="addDispatch.php">add</a></li>
				<li><a href="userList.php">Customers</a> · <a href="addNewUser.php">add</a></li>
			</ul>
		</section>

		<section class="cp-panel" aria-labelledby="account-heading">
			<h2 class="cp-section" id="account-heading">Account</h2>
			<ul class="cp-action-list">
				<li><a href="changeParcelPassword.php">Change my password</a></li>
				<li><a href="processParcel.php?action=logOut">Log out</a></li>
			</ul>
		</section>
	</div>
</div>
<footer class="cp-footer">
	<p>Chronopost / Online Parcel Tracker: restored 2018 UTM diploma project.</p>
</footer>
</main>
</body>
</html>
