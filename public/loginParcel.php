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

require_once('dB.php');
$sql = "SELECT DISTINCT(officeName)
		FROM track_office";
$result = dbQuery($sql);

?>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
    <title>Login</title>
    <link href="css/style.css" rel="stylesheet" type="text/css">
    <link href="css/mystyle.css" rel="stylesheet" type="text/css">
<link href="css/ui.css" rel="stylesheet" type="text/css">
    <script>
        <!--
        function memloginvalidate() {
            if (document.form1.txtusername.value == "") {
                alert("Please enter admin Username.");
                document.form1.txtusername.focus();
                return false;
            }
            if (document.form1.txtpassword.value == "") {
                alert("Please enter admin Password.");
                document.form1.txtpassword.focus();
                return false;
            }
        }

        //-->
    </script>
</head>
<body onLoad="document.form1.txtusername.focus();">
<a href="#cp-main" class="cp-skip">Skip to main content</a>
<table id="Outer" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" align="center" width="780">
    <tbody>
    <tr>
        <td>
            <table id="inner" border="0" cellpadding="3" cellspacing="3" height="500" align="center" width="96%">
                <tbody>
                <tr>
                    <td>
                        <link href="css/style.css" rel="stylesheet" type="text/css">
                        <style>
                            <!--
                            .style2 {
                                color: #FFFFFF
                            }

                            -->
                        </style>
                        <table border="0" cellpadding="0" cellspacing="0" width="782">
                            <tbody>
                            <tr>
                                <td colspan="15"><img src="images/trheader.jpg" height="109" width="780" alt=""></td>
                            </tr>
                            <tr>
                                <td>
                                    <div align="center">
          <span class="redtext"><strong>          
		  </strong></span><br>
                                        <br>
                                    </div>
                                    <table border="0" cellpadding="0" cellspacing="0" align="center" width="300">
                                        <tbody>
                                        <tr>
                                            <td width="18"><img src="images/boxtopleftcorner.gif" alt="" height="13"
                                                                width="18"></td>
                                            <td background="images/boxtopBG.gif" width="734"></td>
                                            <td width="18"><img src="images/boxtoprightcorner.gif" alt="" height="13"
                                                                width="18"></td>
                                        </tr>
                                        <tr>
                                            <td background="images/boxleftBG.gif"></td>
                                            <td>
                                                <table border="0" cellpadding="0" cellspacing="0" align="center"
                                                       width="98%">
                                                    <tbody>
                                                    <tr>
                                                        <td colspan="2" height="4"></td>
                                                    </tr>
                                                    <tr>
                                                        <td height="18">
                                                            <table border="0" cellpadding="0" cellspacing="0"
                                                                   width="100%">
                                                                <tbody>
                                                                <tr>
                                                                    <td colspan="3" class="smalltextgrey" width="378">
                                                                    </td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            <table class="GreenBox" border="0" cellpadding="0"
                                                                   cellspacing="0" align="center" width="300">
                                                                <tbody>
                                                                <tr>
                                                                    <form name="form1" id="form1" method="post"
                                                                          onSubmit="return memloginvalidate()">
                                                                        <td>
                                                                            <table bgcolor="#FFFFFF" border="0"
                                                                                   cellpadding="3" cellspacing="1"
                                                                                   width="100%">
                                                                                <tbody>
                                                                                <tr>
                                                                                    <td colspan="3"
                                                                                        class="smalltextgrey">&nbsp;
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td colspan="3"
                                                                                        class="smalltextgrey">
                                                                                        <div class="headtext13"
                                                                                             align="center"><strong>Administrator
                                                                                                Login Area </strong>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td colspan="3" height="10">
                                                                                        <font color="#FF0000"
                                                                                              style="font-size:12px;">
                                                                                            <?php echo e($error); ?>
                                                                                        </font>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td width="115">&nbsp;&nbsp;&nbsp;&nbsp;<label for="txtusername" style="font-size:12px;">Username</label>
                                                                                    </td>
                                                                                    <td width="3">:</td>
                                                                                    <td width="160">
                                                                                        <input name="txtusername"
                                                                                               class="forminput"
                                                                                               id="txtusername"
                                                                                               maxlength="20"
                                                                                               type="text"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>&nbsp;&nbsp;&nbsp;&nbsp;<label for="txtpassword" style="font-size:12px;">Password</label>
                                                                                    </td>
                                                                                    <td>:</td>
                                                                                    <td><input name="txtpassword"
                                                                                               class="forminput"
                                                                                               id="txtpassword"
                                                                                               maxlength="20"
                                                                                               type="password">
                                                                                        <label style="font-size:11px;"><input type="checkbox" onclick="document.getElementById('txtpassword').type = this.checked ? 'text' : 'password';"> Show</label></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>&nbsp;&nbsp;&nbsp;&nbsp;<label for="OfficeName" style="font-size:12px;">Office</label>
                                                                                    </td>
                                                                                    <td>:</td>
                                                                                    <td>
                                                                                        <select name="OfficeName" id="OfficeName">
                                                                                            <?php
                                                                                            while ($data = dbFetchAssoc($result)) {
                                                                                                ?>
                                                                                                <option value="<?php echo e($data['officeName']); ?>"><?php echo e($data['officeName']); ?></option>
                                                                                                <?php
                                                                                            }//while
                                                                                            ?>
                                                                                        </select>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>&nbsp;</td>
                                                                                    <td>&nbsp;</td>
                                                                                    <td><input name="Submit"
                                                                                               class="green-button"
                                                                                               value="Login Now"
                                                                                               type="submit"
                                                                                               style="padding:5px 10px;font-weight:bold;">
                                                                                    </td>
                                                                                </tr>
                                                                                </tbody>
                                                                            </table>
                                                                    </form>
                                                                    </td>

                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="newtext" bgcolor="#FFFFFF">
                                                            <div align="center"><img src="images/arrow_right.gif" alt=""
                                                                                     border="0" height="8" width="7">
                                                                &nbsp;<a href="index.php" class="REDLink">Return to Main
                                                                    Page</a></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td background="images/boxrightBG.gif">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="18"><img src="images/boxbtmleftcorner.gif" alt="" height="12"
                                                                width="18"></td>
                                            <td background="images/boxbtmBG.gif" width="734"></td>
                                            <td width="18"><img src="images/boxbtmrightcorner.gif" alt="" height="12"
                                                                width="18"></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <br>
                                    <br>

                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <table border="0" cellpadding="0" cellspacing="0" align="center" width="780">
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
                    </td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>
    </tbody>
</table>
</body>
</html>
<span id="cp-main" tabindex="-1"></span>
