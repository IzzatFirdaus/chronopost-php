<a href="#cp-main" class="cp-skip">Skip to main content</a>
<div class="cp-shell-header">
	<div class="cp-shell-bar">
		<a href="<?php echo isset($_SESSION['courier_name']) ? 'courierParcelList.php' : (isset($_SESSION['user_name']) ? 'admins.php' : 'index.php'); ?>" class="cp-brand">
			<img src="images/trheader.jpg" alt="Chronopost">
		</a>
		<div class="cp-shell-account">
			<?php if (isset($_SESSION['courier_name']) || isset($_SESSION['user_name'])): ?>
			<span class="cp-shell-user"><?php
				if (isset($_SESSION['courier_name'])) { echo htmlspecialchars($_SESSION['courier_name'], ENT_QUOTES, 'UTF-8') . ' (courier)'; }
				else { echo htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') . ' (officer)'; }
			?></span>
			<a href="changeParcelPassword.php">Change password</a>
			<a href="processParcel.php?action=logOut">Logout</a>
			<?php else: ?>
			<a href="loginParcel.php">Staff login</a>
			<a href="index.php">Home</a>
			<?php endif; ?>
		</div>
	</div>
	<?php if (isset($_SESSION['courier_name']) || isset($_SESSION['user_name'])): ?>
	<nav class="cp-nav" aria-label="Main">
		<?php if (isset($_SESSION['courier_name'])): /* courier: workflow only */ ?>
		<ul class="cp-nav-group" aria-label="Shipments">
			<li class="cp-nav-label" aria-hidden="true">Shipments</li>
			<li><a href="courierParcelList.php">List / update</a></li>
			<li><a href="addParcelCourier.php">Add</a></li>
		</ul>
		<?php else: ?>
		<ul class="cp-nav-group">
			<li><a href="admins.php">Overview</a></li>
		</ul>
		<ul class="cp-nav-group" aria-label="Shipments">
			<li class="cp-nav-label" aria-hidden="true">Shipments</li>
			<li><a href="addParcelCourier.php">Add</a></li>
			<li><a href="courierParcelList.php">List / update</a></li>
			<li><a href="searchParcelEdit.php">Search</a></li>
		</ul>
		<ul class="cp-nav-group" aria-label="Reports">
			<li class="cp-nav-label" aria-hidden="true">Reports</li>
			<li><a href="deliveredParcelList.php">Delivered</a></li>
			<li><a href="chronoParcelList.php">Chronology</a></li>
			<li><a href="reportParcel.php">Report</a></li>
		</ul>
		<ul class="cp-nav-group" aria-label="Manage">
			<li class="cp-nav-label" aria-hidden="true">Manage</li>
			<li><a href="officeParcelList.php">Offices</a></li>
			<li><a href="managerParcelList.php">Managers</a></li>
			<li><a href="dispatchList.php">Couriers</a></li>
			<li><a href="userList.php">Customers</a></li>
		</ul>
		<?php endif; ?>
	</nav>
	<?php endif; ?>
</div>
<main id="cp-main" tabindex="-1">
