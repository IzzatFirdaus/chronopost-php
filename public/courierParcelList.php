<?php
require_once('session.php');
require_once('dB.php');
require_once('lib.php');
isStaff();
$sql = "SELECT cid, trackID, pShip, pReceive, pDate, pTime, pStatus
		FROM track_courier
		ORDER BY cid DESC 
		LIMIT 0, 20";
$result = dbQuery($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Chronopost - Shipment List</title>
    <link href="css/mystyle.css" rel="stylesheet" type="text/css">
<link href="css/ui.css" rel="stylesheet" type="text/css">
    <link href="css/style.css" rel="stylesheet" type="text/css">

    <script src="static/sorttable.js"></script>
    <style>
        <!--
        .style2 {
            color: #FFFFFF
        }

        -->
    </style>
</head>
<body>
<?php include("headerParcel.php"); ?>
<main id="cp-main" tabindex="-1">
<table border="0" cellpadding="0" cellspacing="0" align="center" width="900">
    <tbody>
    <tr>
        <td width="900">

        </td>
    </tr>
    <tr>
        <td bgcolor="#FFFFFF">
            <script>
                var checkflag = "false";

                function check(field) {
                    if (checkflag == "false") {
                        for (i = 0; i < field.length; i++) {
                            if (field[i].type == "checkbox" && field[i].name != "chkAll") {
                                field[i].checked = true;
                            }
                        }
                        checkflag = "true";
                    }
                    else {
                        for (i = 0; i < field.length; i++) {
                            if (field[i].type == "checkbox" && field[i].name != "chkAll") {
                                field[i].checked = false;
                            }
                        }
                        checkflag = "false";
                    }

                }

                function confirmDel(field, msg) {
                    count = 0;
                    for (i = 0; i < field.length; i++) {
                        if (field[i].type == "checkbox" && field[i].name != "chkAll" && field[i].checked == true) {
                            count++;
                        }
                    }

                    if (count == 0) {
                        alert("Select any one record to delete!");
                        return false;
                    }
                    else {
                        return confirm(msg);
                    }
                }
            </script>
            <table border="0" align="center" width="80%">
                <tbody>
                <tr>
                    <td class="LargeBlue" bgcolor="#FFFFFF" align="left">&nbsp;</td>
                </tr>
                <tr>
                    <td class="LargeBlue" bgcolor="#FFFFFF" align="left">
                        <h1 class="cp-title" style="text-align:center;margin:0;">Update Shipment</h1>
                    </td>
                </tr>
                </tbody>
            </table>
            <table border="0" cellpadding="1" cellspacing="1" align="center" width="95%">
                <tbody>
                <tr>
                    <td>
                    </td>
                </tr>
                </tbody>
            </table>
            <table class="sortable" border="0" cellpadding="1" cellspacing="1" align="center" width="95%">
                <tbody>
                <tr class="BoldRED" bgcolor="#FFFFFF" style="height:20px;">
                    <td class="newtext" bgcolor="#EDEDED" width="6%">
                        <div align="center">Edit</div>
                    </td>
                    <td class="newtext" bgcolor="#EDEDED" width="10%">Tracking Number</td>
                    <td class="newtext" bgcolor="#EDEDED" width="7%">Sender</td>
                    <td class="newtext" bgcolor="#EDEDED" width="11%">Receiver</td>
                    <td class="newtext" bgcolor="#EDEDED" width="11%">Pickup Date/Time</td>
                    <td class="newtext" bgcolor="#EDEDED" width="9%">Status</td>
                </tr>
                <?php
                while ($data = dbFetchAssoc($result)) {
                    extract($data);
                    ?>
                    <tr onMouseOver="this.bgColor='gold';" onMouseOut="this.bgColor='#FFFFFF';" bgcolor="#FFFFFF">

                        <td class="gentxt" align="center">
                            <a href="editParcelCourier.php?cid=<?php echo e($cid); ?>">
                                <img src="images/edit_icon.gif" border="0" height="20" width="20" alt=""></a>
                        </td>
                        <td class="gentxt"><?php echo e($trackID); ?></td>
                        <td class="gentxt"><?php echo e($pShip); ?></td>
                        <td class="gentxt"><?php echo e($pReceive); ?></td>
                        <td class="gentxt"><?php echo e($pDate); ?> - <?php echo e($pTime); ?></td>
                        <td class="gentxt"><?php echo e($pStatus); ?></td>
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
        <td>
            <table border="0" cellpadding="0" cellspacing="0" align="center" width="900">
                <tbody>
                <tr>
                    <td bgcolor="#2284d5" height="40" width="476">&nbsp;</td>
                    <td bgcolor="#2284d5" width="304">
                        <div align="right"></div>
                    </td>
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