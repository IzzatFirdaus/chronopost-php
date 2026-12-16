<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Chronopost - Success</title>
<link href="css/ui.css" rel="stylesheet" type="text/css">
<style>
.style1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-weight: bold;
}
</style>
</head>
<body>
<a href="#cp-main" class="cp-skip">Skip to main content</a>
<div class="cp-page">
<main id="cp-main" tabindex="-1" class="cp-main">
	<div class="cp-alert cp-alert-success" role="status">
		<span class="style1">Successfull  <?php echo htmlspecialchars(isset($_GET['cid']) ? $_GET['cid'] : '', ENT_QUOTES, 'UTF-8');?></span>
	</div>
	<p><a href="admins.php">Back to the overview</a></p>
</main>
</div>
</body>
</html>
