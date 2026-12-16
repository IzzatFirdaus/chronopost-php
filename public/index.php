<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Chronopost - Online Parcel Tracker</title>
<meta name="description" content="Track a Chronopost parcel by consignment number.">
<link href="css/aalpha.css" rel="stylesheet" type="text/css">
<link href="css/ui.css" rel="stylesheet" type="text/css">
</head>

<body>
<a href="#cp-main" class="cp-skip">Skip to main content</a>
<div class="cp-page">
	<header class="cp-header">
		<img src="images/trheader.jpg" alt="Chronopost">
	</header>
	<nav class="cp-nav" aria-label="Main">
		<ul class="cp-nav-group">
			<li><a href="index.php">Home</a></li>
			<li><a href="trackParcelStatus.php">Track a parcel</a></li>
			<li><a href="loginUserParcel.php">Customer login</a></li>
			<li><a href="addNewUser.php">Register</a></li>
			<li><a href="loginParcel.php">Staff login</a></li>
		</ul>
	</nav>
	<div class="cp-accent" aria-hidden="true"></div>

	<main id="cp-main" tabindex="-1" class="cp-main">
		<h1 class="cp-title">Track your parcel</h1>
		<section class="cp-home-hero" aria-labelledby="track-heading">
			<h2 class="cp-section" id="track-heading">Enter your consignment number</h2>
			<form action="trackParcelResult.php" method="post" class="cp-track-form">
				<label for="Consignment" class="cp-visually-hidden">Consignment number</label>
				<input name="Consignment" id="Consignment" class="cp-track-input" maxlength="50" type="text" required aria-describedby="consignment-hint" placeholder="Ex: IXM53533553">
				<input name="Submit" type="submit" value="Track now">
				<span class="cp-field-hint" id="consignment-hint">The consignment number is printed on your receipt.</span>
			</form>
		</section>

		<div class="cp-grid-2">
			<section class="cp-panel" aria-labelledby="customers-heading">
				<h2 class="cp-section" id="customers-heading">For customers</h2>
				<ul class="cp-action-list">
					<li><a href="loginUserParcel.php">Sign in</a> to your account</li>
					<li><a href="addNewUser.php">Create an account</a></li>
				</ul>
			</section>
			<section class="cp-panel" aria-labelledby="staff-heading">
				<h2 class="cp-section" id="staff-heading">For staff and couriers</h2>
				<ul class="cp-action-list">
					<li><a href="loginParcel.php">Sign in</a> to the management system</li>
				</ul>
			</section>
		</div>

		<section class="cp-panel cp-home-about" aria-labelledby="about-heading">
			<h2 class="cp-section" id="about-heading">About this application</h2>
			<p>Chronopost is an online parcel tracking and courier management system: public tracking by consignment number, plus staff tools for registering shipments, recording their history and managing offices, couriers and customers.</p>
			<p class="cp-field-hint">Restored from the 2018 UTM diploma project (DDWC3723, Group 12) by Izzat Firdaus. The 2018 homepage text, logos and footer imagery are preserved in the v1.0.0 release and in the historical archive.</p>
		</section>
	</main>

	<footer class="cp-footer">
		<p>Chronopost / Online Parcel Tracker: restored 2018 UTM diploma project.</p>
	</footer>
</div>
</body>
</html>
