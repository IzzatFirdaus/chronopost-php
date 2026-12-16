<?php
require_once('session.php');
require_once('lib.php');
isUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
<title>Courier / Cargo Tracking Script in PHP - Ver 0.97</title>
<link href="css/mystyle.css" rel="stylesheet" type="text/css">
<link href="css/ui.css" rel="stylesheet" type="text/css">
<link href="css/style.css" rel="stylesheet" type="text/css">
</head>


<body>
<?php
include("headerParcel.php");
?>
  <tr>
    <td bgcolor="#FFFFFF"><div align="center"> <br>
        <br>
        <table bgcolor="#ECECEC" border="0" cellpadding="2" cellspacing="2" align="center" width="50%">
        <tbody><tr>
          <td class="Partext1" bgcolor="#EEEEEE"><div align="left"><strong>Parcel Tracker Management System </strong></div></td>
        </tr>
        <tr>
          <td class="newtext" bgcolor="#FFFFFF"><div align="left"> <img src="images/arrow_right.gif" border="0" height="8" width="7" alt=""> &nbsp;<a href="addParcelCourier.php" class="REDLink">Add Shipment</a></div></td>
        </tr>
                <tr>
          <td class="newtext" bgcolor="#FFFFFF"><div align="left"> <img src="images/arrow_right.gif" border="0" height="8" width="7" alt=""> &nbsp;<a href="courierParcelList.php" class="REDLink">List Shipment</a></div></td>
        </tr>
		 <tr>
          <td class="newtext" bgcolor="#FFFFFF"><div align="left"> <img src="images/arrow_right.gif" border="0" height="8" width="7" alt=""> &nbsp;<a href="userList.php" class="REDLink">Customer Details</a></div></td>
        </tr>
        <tr>
          <td class="newtext" bgcolor="#FFFFFF"><div align="left"> <img src="images/arrow_right.gif" border="0" height="8" width="7" alt=""> &nbsp;<a href="reportParcel.php" class="REDLink">Report</a></div></td>
        </tr>
        <tr>
          <td class="newtext" bgcolor="#FFFFFF"><div align="left"> <img src="images/arrow_right.gif" border="0" height="8" width="7" alt=""> &nbsp;<a href="processParcel.php?action=logOut" class="REDLink">Logout</a></div></td>
        </tr>
      </tbody></table>
            <br>
          <br>
          <br>      
          <br>
    </div></td>
  </tr>
  <tr>
    <td>
	<table border="0" cellpadding="0" cellspacing="0" align="center" width="900">
  <tbody><tr>
    <td bgcolor="#2284d5" height="40" width="476">&nbsp;</td>
    <td bgcolor="#2284d5" width="304">
	</td>
  </tr>
</tbody></table>
</body>
</html>