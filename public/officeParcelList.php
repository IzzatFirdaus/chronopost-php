<?php
require_once('session.php');
require_once('dB.php');
require_once('lib.php');
isUser();
$sql = "SELECT *
		FROM track_office";
$result = dbQuery($sql);		
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Chronopost - Office List</title>
<link href="css/mystyle.css" rel="stylesheet" type="text/css">
<link href="css/ui.css" rel="stylesheet" type="text/css">
<link href="css/style.css" rel="stylesheet" type="text/css">
<style>
<!--
.style2 {color: #FFFFFF}
-->
</style>
</head>
<body>
<?php include("headerParcel.php"); ?>
<main id="cp-main" tabindex="-1">
<table border="0" cellpadding="0" cellspacing="0" align="center" width="900">
  <tbody><tr>
    <td width="900">

	</td>
  </tr>
  
  <tr>
    <td bgcolor="#FFFFFF">
	<script>
var checkflag = "false";

function check(field) {
if (checkflag == "false")
 {
	for (i = 0; i < field.length; i++) {
	if(field[i].type=="checkbox" && field[i].name!="chkAll")
	{
	field[i].checked=true;	
	}
	}
	checkflag = "true";
}
else
{
	for (i = 0; i < field.length; i++) {
	if(field[i].type=="checkbox" && field[i].name!="chkAll")
	{
	field[i].checked=false;
	}
	}
	checkflag = "false";
}

}
function confirmDel(field,msg)
{
	count=0;
	for (i = 0; i < field.length; i++) {
	if(field[i].type=="checkbox" && field[i].name!="chkAll" && field[i].checked==true)
	{
	count++;
	}
	}
	
	if(count == 0)
	{
		alert("Select any one record to delete!");
		return false;
	}
	else
	{
		return confirm(msg);
	}
}
</script>
<table border="0" align="center" width="80%">
    <tbody><tr>
      <td class="LargeBlue" bgcolor="#FFFFFF" align="left">&nbsp;</td>
    </tr>
    <tr>
      <td class="LargeBlue" bgcolor="#FFFFFF" align="left"><h1 class="cp-title" style="text-align:center;margin:0;">View All Office Details</h1></td>
    </tr>
  </tbody>
  </table>
  <table border="0" cellpadding="1" cellspacing="1" align="center" width="95%">
    <tbody>
	<tr>
    <td>
	</td>
    </tr>
  </tbody></table>
  <div class="cp-table-wrap">
  <table class="cp-table">
    <caption class="cp-visually-hidden">All office details</caption>
    <thead><tr>
      <th scope="col" style="width:20%">Office Name</th>
      <th scope="col" style="width:20%">Address</th>
      <th scope="col" style="width:10%">City</th>
      <th scope="col" style="width:15%">Phone Number</th>
      <th scope="col" style="width:20%">Office Timing</th>
      <th scope="col" style="width:15%">Contact Person</th>
    </tr></thead>
    <tbody>
	<?php
	$any = false;
	while($data = dbFetchAssoc($result)){
	$any = true;
	extract($data);
	?>
      <tr>
      <td><?php echo e($officeName); ?></td>
      <td><?php echo e($pAdd); ?></td>
      <td><?php echo e($pCity); ?></td>
      <td><?php echo e($pContact); ?></td>
      <td><?php echo e($pOfficeTime); ?></td>
	  <td><?php echo e($pPersonContact); ?></td>
    </tr>
    <?php
	}//while
	if (!$any) {
		echo '<tr><td colspan="6" class="cp-empty">No offices recorded yet. <a href="addParcelOffice.php">Add the first office</a>.</td></tr>';
	}
	?>
	</tbody>
  </table>
  </div>
  <br>
	
    </td>
  </tr>
</tbody>
</table>
</main>
</body>
</html>