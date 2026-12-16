<?php
require_once('session.php');
require_once('dB.php');
require_once('lib.php');
isUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Chronopost - Change Password</title>
<link href="css/mystyle.css" rel="stylesheet" type="text/css">
<link href="css/ui.css" rel="stylesheet" type="text/css">
<link href="css/style.css" rel="stylesheet" type="text/css">
<style>
<!--
.style2 {color: #FFFFFF}
-->
</style>

<script>
<!--
function Check_form() {


// Check Password 
		if ( signupForm.txtp.value == "" )
		{
			alert( "Kindly enter a password." );
			signupForm.txtp.focus( );
			return false;
		}

		if ( signupForm.txtp.value.length < 4 )
		{
			alert( "Password must be atleast 4 characters." );	
			signupForm.txtp.focus( );
			return false;
		}


		if ( signupForm.txtp.value.length > 20 )
		{
		alert( "Password must be Max 20 characters." );	
		signupForm.txtp.focus( );
		return false;
		}

		if ( signupForm.txtcp.value == "" )
		{
			alert( "Kindly enter a confirm password." );
			signupForm.txtcp.focus( );
			return false;
		}

		if ( signupForm. txtp.value != signupForm. txtcp.value )
		{
			alert( "Password and Confirm password must be same." );
			signupForm.txtp.value = "";
			signupForm.txtcp.value = "";

			signupForm.txtp.focus( );

			return false;
		}

		tmpPass = signupForm.txtp.value;

		goodPasswd = 1;

		for( var idx=0; idx< tmpPass.length; idx++ )
		{
			ch = tmpPass.charAt(idx);

			if( !((ch>='a') && (ch<='z')) && !((ch>='A') && (ch<='Z')) && !((ch>=0) && (ch <=9)) )
			{
				goodPasswd = 0;
				break;
			}
		}

		if( goodPasswd ==0 )
		{
			alert( "Password must contains only letters and digits." );
			signupForm. txtp.value="";
			signupForm. txtcp.value="";
			signupForm. txtp.focus();
			return false;
		}

	

return true;
}

//-->
</script>

</head>

<body>
<?php include("headerParcel.php"); ?>
<main id="cp-main" tabindex="-1">
<h1 class="cp-title" style="margin:8px 0;">Change Password</h1>
<table border="0" cellpadding="0" cellspacing="0" align="center" width="900">
  <tbody><tr>
    <td width="900">
	
	</td>
  </tr>
  
  <tr>
    <td bgcolor="#FFFFFF"><table border="0" cellpadding="1" cellspacing="1" align="center" width="98%">
      <tbody><tr>
        <td class="Partext1">&nbsp;</td>
      </tr>
      
      <tr>
        <td class="Partext1">&nbsp;</td>
        </tr>
      
      <tr>
        <td height="25"><div class="headtext13" align="center"><strong>Change Admin Password </strong></div></td>
        </tr>
      <tr>
        <td height="25"><div class="redtext" align="center"></div></td>
      </tr>
      <tr>
        <td><div align="center">
           <form name="signupForm" id="signupForm" method="post" action="processParcel.php?action=change-pass" onSubmit="return Check_form();"> 
            <?php echo csrfField(); ?>
            <table border="0" cellpadding="0" cellspacing="0" align="center" width="60%">
              <tbody>
              <tr>
                <td><table border="0" cellpadding="0" cellspacing="0" align="center" width="98%">
                    <tbody><tr>
                      <td colspan="2" height="4"></td>
                    </tr>
                    <tr>
                      <td height="18"><table class="newtext" border="0" cellpadding="2" cellspacing="2" align="center" width="100%">
                        <tbody><tr>
                          <td>&nbsp;</td>
                          <td>&nbsp;</td>
                        </tr>
                        <tr>
                          <td width="40%"><div align="right"><label for="txtcur">Current Password:</label> </div></td>
                          <td width="60%"><div align="left">
                              <input name="txtcur" id="txtcur" type="password">
                          </div></td>
                        </tr>
                        <tr>
                          <td width="40%"><div align="right"><label for="txtp">New Password:</label> </div></td>
                          <td width="60%"><div align="left">
                              <input name="txtp" id="txtp" type="password">
                          </div></td>
                        </tr>
                        <tr>
                          <td><div align="right"><label for="txtcp">Confirm Password:</label> </div></td>
                          <td><div align="left">
                              <input name="txtcp" id="txtcp" type="password">
                          </div></td>
                        </tr>
                        <tr>
                          <td>&nbsp;</td>
                          <td><div align="left">
                              <input name="Submit" value="Submit" type="submit">
                          </div></td>
                        </tr>
                      </tbody></table></td>
                    </tr>
                    <tr>
                      <td>&nbsp;</td>
                    </tr>
                </tbody></table></td>
              </tr>
            </tbody></table>
            </form>
        </div></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
    </tbody></table>      </td>
  </tr>
  <tr>
    <td><table border="0" cellpadding="0" cellspacing="0" align="center" width="900">
  <tbody><tr>
    <td bgcolor="#2284d5" height="40" width="476">&nbsp;</td>
    <td bgcolor="#2284d5" width="304"><div align="right"></div></td>
  </tr>
</tbody></table>
</td>
  </tr>
</main>
</body>
</html>