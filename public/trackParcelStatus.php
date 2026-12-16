<?php require_once __DIR__ . '/session.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Chronopost - Track a parcel</title>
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
		<?php if (isset($_SESSION['customer_name'])): ?>
		<p class="cp-field-hint">Logged in as <?php echo htmlspecialchars($_SESSION['customer_name'], ENT_QUOTES, 'UTF-8'); ?> |
			<a href="processParcel.php?action=logOut">Logout</a></p>
		<?php endif; ?>

		<section class="cp-panel" aria-labelledby="track-heading">
			<h1 class="cp-title" id="track-heading">Track and Trace your Cargo/Courier</h1>
			<form action="trackParcelResult.php" method="post" name="form" id="form" class="cp-form">
				<div class="cp-field">
					<label for="Consignment">Tracking number</label>
					<input name="Consignment" class="gentxt" id="Consignment" maxlength="50" type="text"
						required aria-describedby="consignment-hint">
					<span class="cp-field-hint" id="consignment-hint">Ex: IXM53533553</span>
				</div>
				<div class="cp-form-actions">
					<input name="Submit" type="submit" class="gentxt" value="Track now">
					<a href="index.php" class="cp-inline-link">Return to main page</a>
				</div>
			</form>
		</section>
	</main>

	<footer class="cp-footer">
		<p>Chronopost / Online Parcel Tracker: restored 2018 UTM diploma project.</p>
	</footer>
</div>
</body>
</html>
