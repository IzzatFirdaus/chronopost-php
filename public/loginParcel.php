<?php
require_once('session.php');
require_once('dB.php');
require_once('lib.php');
$error = "";
if (isset($_POST['txtusername'])) {
    $error = checkUser($_POST['txtusername'], $_POST['txtpassword']);
    if ($error !== '') {
        // Not an officer: try courier (dispatch) credentials.
        $error = checkCourier($_POST['txtusername'], $_POST['txtpassword']);
    }
}//if

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Chronopost - Staff and courier login</title>
<link href="css/mystyle.css" rel="stylesheet" type="text/css">
<link href="css/ui.css" rel="stylesheet" type="text/css">
<script>
	function memloginvalidate() {
		if (document.form1.txtusername.value == "") {
			alert("Please enter your username.");
			document.form1.txtusername.focus();
			return false;
		}
		if (document.form1.txtpassword.value == "") {
			alert("Please enter your password.");
			document.form1.txtpassword.focus();
			return false;
		}
	}
</script>
</head>
<body>
<a href="#cp-main" class="cp-skip">Skip to main content</a>
<div class="cp-page">
	<header class="cp-header">
		<img src="images/trheader.jpg" alt="Chronopost">
	</header>
	<div class="cp-accent" aria-hidden="true"></div>

	<main id="cp-main" tabindex="-1" class="cp-main">
		<div class="cp-narrow">
			<section class="cp-panel" aria-labelledby="login-heading">
				<h1 class="cp-title" id="login-heading">Staff / courier login</h1>

				<?php if ($error !== ''): ?>
				<div class="cp-alert cp-alert-error" role="alert"><?php echo e($error); ?></div>
				<?php endif; ?>

				<form name="form1" id="form1" method="post" onSubmit="return memloginvalidate()">
					<div class="cp-field">
						<label for="txtusername">Username</label>
						<input name="txtusername" class="forminput" id="txtusername" maxlength="20" type="text" required>
					</div>
					<div class="cp-field">
						<label for="txtpassword">Password</label>
						<input name="txtpassword" class="forminput" id="txtpassword" maxlength="20" type="password" required>
						<label class="cp-field-hint"><input type="checkbox" onclick="document.getElementById('txtpassword').type = this.checked ? 'text' : 'password';"> Show password</label>
					</div>
					<div class="cp-form-actions">
						<input name="Submit" value="Login Now" type="submit">
						<a href="index.php" class="cp-inline-link">Return to main page</a>
					</div>
				</form>
			</section>
		</div>
	</main>

	<footer class="cp-footer">
		<p>Chronopost / Online Parcel Tracker: restored 2018 UTM diploma project.</p>
	</footer>
</div>
</body>
</html>
