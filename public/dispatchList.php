<?php
require_once('session.php');
require_once('dB.php');
require_once('lib.php');
isUser();
$sql = "SELECT *
		FROM track_dispatch";
$result = dbQuery($sql);		
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Chronopost - Courier List</title>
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
<h1 class="cp-title" style="margin:8px 0;">Courier List</h1>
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
      <td class="LargeBlue" bgcolor="#FFFFFF" align="left"><div class="Partext1" align="center"><strong>View All Dispatch Details </strong></div></td>
    </tr>
  </tbody></table>

 
  <table border="0" cellpadding="1" cellspacing="1" align="center" width="95%">
    <tbody>
	<tr>
    <td>
	</td>
    </tr>
  </tbody></table>
  <table class="blackbox" border="0" cellpadding="1" cellspacing="1" align="center" width="95%">
    <tbody><tr class="BoldRED" bgcolor="#FFFFFF" style="height:20px;">
      <td class="newtext" bgcolor="#EDEDED" width="20%">Dispatch Name </td>
	  <td class="newtext" bgcolor="#EDEDED" width="20%">Email</td>
      <td class="newtext" bgcolor="#EDEDED" width="15%">Phone Number</td>
      <td class="newtext" bgcolor="#EDEDED" width="25%">Office Name </td>
	  <td class="newtext" bgcolor="#EDEDED" width="25%">Type of Transport </td>
    
    </tr>
	<?php
	
	while($data = dbFetchAssoc($result)){
	extract($data);	
	?>
      <tr onMouseOver="this.bgColor='gold';" onMouseOut="this.bgColor='#FFFFFF';" bgcolor="#FFFFFF" style="height:20px;">
	
      <td class="gentxt"><?php echo e($pDispatch); ?></td>
      <td class="gentxt"><?php echo e($pDispatchEmail); ?></td>
      <td class="gentxt"><?php echo e($pDispatchPhone); ?></td>
      <td class="gentxt"><?php echo e($pDispatchOffice); ?></td>
	  <td class="gentxt"><?php echo e($pDispatchTransport); ?></td>
	  
    </tr>
    <?php
	}//while
	?>
	  </tbody>
	  </table>
  <br>
	
    </td>
  </tr>
  <tr>
    <td><table border="0" cellpadding="0" cellspacing="0" align="center" width="900">
  <tbody><tr>
    <td bgcolor="#2284d5" height="40" width="476">&nbsp;</td>
    <td bgcolor="#2284d5" width="304"><div align="right"></div></td>
  </tr>
</tbody>
</table>
</td>
  </tr>
</tbody>
</table>
</main>
</body>
</html>