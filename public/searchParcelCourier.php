<?php
require_once('session.php');
require_once('dB.php');
require_once('lib.php');

isUser();

$cons = isset($_POST['Consignment']) ? $_POST['Consignment'] : '';

$sql = "SELECT *
		FROM track_courier
		WHERE trackID = ?";
$result = dbQuery($sql, array($cons));
$no = dbNumRows($result);
if($no == 1){
while($data = dbFetchAssoc($result)) {
extract($data);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Chronopost - Search Shipment</title>
<link href="css/mystyle.css" rel="stylesheet" type="text/css">
<link href="css/ui.css" rel="stylesheet" type="text/css">
<link href="css/style.css" rel="stylesheet" type="text/css">
<style>
.style1 {color: #FF0000}
.style3 {font-family: verdana, tohama, arial}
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
<style>
.ds_box {
	background-color: #FFF;
	border: 1px solid #000;
	position: absolute;
	z-index: 32767;
}
.ds_tbl {
	background-color: #FFF;
}
.ds_head {
	background-color: #333;

	color: #FFF;

	font-family: Arial, Helvetica, sans-serif;

	font-size: 13px;

	font-weight: bold;

	text-align: center;

	letter-spacing: 2px;

}
.ds_subhead {
	background-color: #CCC;
	color: #000;
	font-size: 12px;
	font-weight: bold;
	text-align: center;
	font-family: Arial, Helvetica, sans-serif;
	width: 32px;
}
.ds_cell {
	background-color: #EEE;
	color: #000;
	font-size: 13px;

	text-align: center;

	font-family: Arial, Helvetica, sans-serif;

	padding: 5px;

	cursor: pointer;

}
.ds_cell:hover {
	background-color: #F3F3F3;
} /* This hover code won't work for IE */
</style>
<style>
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
-->
</style>

<table class="ds_box" id="ds_conclass" style="display: none;" cellpadding="0" cellspacing="0"> 
  <tbody><tr> 
    <td id="ds_calclass"> </td> 
  </tr> 
</tbody>
</table> 
  <br>
  <table border="0" align="center" width="98%">
    <tbody><tr>
      <td class="Partext1" bgcolor="F9F5F5" align="center"><strong>Edit Shipment </strong></td>
    </tr>
  </tbody>
  </table>
  <br>
  <table bgcolor="#EEEEEE" cellpadding="2" cellspacing="2" align="center" width="75%"> 
    <tbody>
	<tr>
      <td class="Partext1" bgcolor="#FFFFFF" align="right"><div align="center">

        <table border="0" cellpadding="1" cellspacing="1" width="80%">
          <tbody><tr>
            <td width="55%"><div align="left" class="style3">Sender Name: </div></td>
            <td width="45%"><div align="left" class="style3">
              <?php echo e($pShip); ?>
            </div>
			</td>
          </tr>
          <tr>

            <td><div align="left" class="style3">Sender Phone: </div></td>
            <td><div align="left" class="style3">
              <?php echo e($phoneNo); ?>
            </div></td>
          </tr>
          <tr>
            <td><div align="left" class="style3">Sender Address : </div></td>
            <td><div align="left" class="style3">
			<?php echo e($shipAdd); ?>
			</div></td>
          </tr>
        </tbody></table>
      </div>
	  </td>
      <td class="Partext1" bgcolor="#FFFFFF">
	  <div align="center">
        <table border="0" cellpadding="1" cellspacing="1" width="80%">
          <tbody>
		  <tr>
            <td width="55%" class="style3"><div align="left">Receiver Name: </div></td>
            <td width="45%" class="style3"><div align="left"><?php echo e($pReceive); ?></div></td>
          </tr>
          <tr>

            <td class="style3"><div align="left">Receiver Phone: </div></td>
            <td class="style3"><div align="left">
			<?php echo e($pReceivePhoneNo); ?>
            </div>
			</td>
          </tr>
          <tr>
            <td class="style3"><div align="left">Receiver Address: </div></td>
            <td class="style3"><div align="left">
			<?php echo e($pReceiveAdd); ?>
            </div>
			</td>
          </tr>
        </tbody>
		</table>
      </div>
	  </td>
    </tr>
    <tr>
      <td class="Partext1" bgcolor="#FFFFFF" align="right">&nbsp;</td>
      <td class="Partext1" bgcolor="#FFFFFF">&nbsp;</td>
    </tr>
    <tr> 
      <td class="style3" bgcolor="#FFFFFF" align="right" width="336">Tracking No: </td> 
      <td class="style3" bgcolor="#FFFFFF" width="394"><font color="#FF0000"><?php echo e($trackID); ?></font>&nbsp;</td> 
    </tr> 
    <tr>
      <td class="style3" bgcolor="#FFFFFF" align="right">Shipment Type: </td>
      <td class="style3" bgcolor="#FFFFFF"><?php echo e($pType); ?>&nbsp;</td>
    </tr>
    <tr>
      <td class="style3" bgcolor="#FFFFFF" align="right">Weight: </td>
      <td class="style3" bgcolor="#FFFFFF"><?php echo e($pWeight); ?>&nbsp;kg</td>
    </tr>
    <tr>
      <td class="style3" bgcolor="#F3F3F3" align="right">Invoice no: </td>
      <td class="style3" bgcolor="#FFFFFF"><?php echo e($pInvoiceNo); ?>&nbsp;</td>
    </tr>
    <tr>
      <td class="style3" bgcolor="#F3F3F3" align="right">Booking Mode: </td>
      <td class="style3" bgcolor="#FFFFFF"><?php echo e($pPay); ?>&nbsp;</td>
    </tr>
    <tr>
      <td class="style3" bgcolor="#F3F3F3" align="right">Total freight: </td>
      <td class="style3" bgcolor="#FFFFFF"><?php echo e($pFreight); ?>&nbsp;MYR.</td>
    </tr>
    <tr>
      <td class="style3" bgcolor="#F3F3F3" align="right">Mode: </td>
      <td class="style3" bgcolor="#FFFFFF"><?php echo e($pMode); ?></td>
    </tr> 
    <tr> 
      <td class="style3" bgcolor="#FFFFFF" align="right">Pickup Date/Time: </td> 
      <td class="style3" bgcolor="#FFFFFF">
        <?php echo e($pDate); ?> -<span class="gentxt">
		<?php echo e($pTime); ?>
        </span> </td> 
    </tr> 
    <tr> 
      <td class="style3" bgcolor="#FFFFFF" align="right">Status: </td> 
      <td class="style3" bgcolor="#FFFFFF">&nbsp;<?php echo e($pStatus); ?></td> 
    </tr> 
    <tr> 
      <td class="style3" bgcolor="#FFFFFF" align="right" valign="top">Comments: </td> 
      <td class="style3" bgcolor="#FFFFFF">&nbsp;<?=e($pComment)?></td> 
    </tr> 
  </tbody>
  </table> 
  <p>&nbsp;</p></td>
  </tr>
  <tr>
    <td><table border="0" cellpadding="0" cellspacing="0" align="center" width="900">
  <tbody><tr>
    <td bgcolor="#2284d5" height="40" width="476">&nbsp;</td>
    <td bgcolor="#2284d5" width="304">&nbsp;</td>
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

<?php }//while
}//if
else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Chronopost - Search Shipment</title>
<link href="css/mystyle.css" rel="stylesheet" type="text/css">
<link href="css/ui.css" rel="stylesheet" type="text/css">
<link href="css/style.css" rel="stylesheet" type="text/css">
<style>
.style1 {color: #FF0000}
.style3 {font-family: verdana, tohama, arial}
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
<style>
.ds_box {
	background-color: #FFF;
	border: 1px solid #000;
	position: absolute;
	z-index: 32767;
}
.ds_tbl {
	background-color: #FFF;
}
.ds_head {
	background-color: #333;

	color: #FFF;

	font-family: Arial, Helvetica, sans-serif;

	font-size: 13px;

	font-weight: bold;

	text-align: center;

	letter-spacing: 2px;

}
.ds_subhead {
	background-color: #CCC;
	color: #000;
	font-size: 12px;
	font-weight: bold;
	text-align: center;
	font-family: Arial, Helvetica, sans-serif;
	width: 32px;
}
.ds_cell {
	background-color: #EEE;
	color: #000;
	font-size: 13px;

	text-align: center;

	font-family: Arial, Helvetica, sans-serif;

	padding: 5px;

	cursor: pointer;

}
.ds_cell:hover {
	background-color: #F3F3F3;
} /* This hover code won't work for IE */
</style>
<style>
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
-->
</style>
<table class="ds_box" id="ds_conclass" style="display: none;" cellpadding="0" cellspacing="0"> 
  <tbody><tr> 
    <td id="ds_calclass"> </td> 
  </tr> 
</tbody>
</table> 
  <br>
  <br>
  <table bgcolor="#EEEEEE" cellpadding="2" cellspacing="2" align="center" width="75%"> 
    <tbody><tr>
      <td class="Partext1" bgcolor="#FFFFFF" align="right"><div align="center">
  <span class="Partext1"><br>   
   </span>
  <table bgcolor="#EEEEEE" cellpadding="2" cellspacing="2" align="center" width="75%">
     <tbody><tr>
<h3 style="font-family:Verdana; font-size:12px;">Consignment Number <font color="#FF0000"><?php echo e($cons); ?></font> not found. Please verify the Number.<br/>
<a href="searchParcelEdit.php">Go Back</a> to Search Again.</h3>
       </tr>
        </tbody>
		</table>
</td>
  </tr>
  <tr>
    <td><table border="0" cellpadding="0" cellspacing="0" align="center" width="900">
  <tbody>
  <tr>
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
<?php 
}//else
?>