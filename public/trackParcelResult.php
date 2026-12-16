<?php
require_once('dB.php');
require_once('lib.php');
$cons = isset($_POST['Consignment']) ? $_POST['Consignment'] : '';
$sql = "SELECT *
		FROM track_courier
		WHERE trackID = ?";
$result = dbQuery($sql, array($cons));
$no = dbNumRows($result);
$parcel = $no == 1 ? dbFetchAssoc($result) : null;
$history = array();
if ($parcel) {
	// Public history shows only status, location and time: comments can carry
	// staff-authored text (e.g. an officer's username) and are not disclosed.
	$hres = dbQuery("SELECT pStatus, pLocation, pShipTime
		FROM track_shipment
		WHERE cid = ?
		ORDER BY pShipTime ASC, id ASC", array($parcel['cid']));
	while ($row = dbFetchAssoc($hres)) {
		$history[] = $row;
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Chronopost - Tracking result</title>
<link href="css/mystyle.css" rel="stylesheet" type="text/css">
<link href="css/ui.css" rel="stylesheet" type="text/css">
</head>
<body>
<a href="#cp-main" class="cp-skip">Skip to main content</a>
<div class="cp-page">
	<header class="cp-header">
		<img src="images/trheader.jpg" alt="Chronopost">
	</header>
	<div class="cp-accent" aria-hidden="true"></div>

	<main id="cp-main" tabindex="-1" class="cp-main">
<?php if ($parcel) {
	extract($parcel, EXTR_SKIP);
?>
		<h1 class="cp-title">Tracking result</h1>

		<section class="cp-panel" aria-labelledby="parcel-heading">
			<h2 class="cp-section" id="parcel-heading">Consignment <span class="cp-consignment"><?php echo e($trackID); ?></span></h2>
			<p class="cp-status-line">Current status:
				<span class="cp-status <?php echo $pStatus === 'Delivered' || $pStatus === 'Completed' ? 'cp-status-delivered' : 'cp-status-pending'; ?>"><?php echo e($pStatus); ?></span>
			</p>
			<dl class="cp-facts">
				<dt>Shipment type</dt><dd><?php echo e($pType); ?></dd>
				<dt>Weight</dt><dd><?php echo e($pWeight); ?> kg</dd>
				<dt>Invoice no.</dt><dd><?php echo e($pInvoiceNo); ?></dd>
				<dt>Booking mode</dt><dd><?php echo e($pPay); ?></dd>
				<dt>Total freight</dt><dd><?php echo e($pFreight); ?> MYR</dd>
				<dt>Mode</dt><dd><?php echo e($pMode); ?></dd>
				<dt>Pickup date/time</dt><dd><?php echo e($pDate); ?> - <?php echo e($pTime); ?></dd>
				<dt>Sender</dt><dd><?php echo e(maskName($pShip)); ?>, <?php echo e(maskAddress($shipAdd)); ?></dd>
				<dt>Receiver</dt><dd><?php echo e(maskName($pReceive)); ?>, <?php echo e(maskAddress($pReceiveAdd)); ?></dd>
			</dl>
			<p class="cp-field-hint">Names and addresses are partially masked on the public tracking page.</p>
		</section>

		<section class="cp-panel" aria-labelledby="history-heading">
			<h2 class="cp-section" id="history-heading">Shipment history</h2>
			<?php if ($history): ?>
			<ol class="cp-timeline">
				<?php foreach ($history as $h): ?>
				<li>
					<span class="cp-timeline-status"><?php echo e($h['pStatus']); ?></span>
					<span class="cp-timeline-meta"><?php echo e($h['pShipTime']); ?> · <?php echo e($h['pLocation']); ?></span>
				</li>
				<?php endforeach; ?>
			</ol>
			<?php else: ?>
			<div class="cp-empty">No status events recorded yet for this shipment.</div>
			<?php endif; ?>
		</section>

		<p><a href="trackParcelStatus.php" class="cp-inline-link">Track another parcel</a> ·
			<a href="index.php" class="cp-inline-link">Return to main page</a></p>
<?php } else { ?>
		<section class="cp-error-state">
			<h1 class="cp-title">Tracking number not found</h1>
			<p>No shipment matches <strong><?php echo e($cons); ?></strong>. Check the number and try again.</p>
			<p><a href="trackParcelStatus.php">Try another tracking number</a> · <a href="index.php">Return to main page</a></p>
		</section>
<?php } ?>
	</main>

	<footer class="cp-footer">
		<p>Chronopost / Online Parcel Tracker: restored 2018 UTM diploma project.</p>
	</footer>
</div>
</body>
</html>
