<?php
/**
 * PHP 8.3 compatible admin page.
 * HTML is kept in this same file as requested.
 */
session_start();
ob_start();
error_reporting(0);
ini_set('display_errors', '0');

/*
 * Compatibility layer for old mysql_* code.
 * PHP 7+ removed mysql_* functions, so these wrappers use mysqli instead.
 * Your existing config.php can still call mysql_connect() / mysql_select_db().
 */
$__mysql_compat_conn = null;

if (!function_exists('mysql_connect')) {
    function mysql_connect($server = null, $username = null, $password = null) {
        global $__mysql_compat_conn;
        $server = $server ?: 'localhost';
        $__mysql_compat_conn = @mysqli_connect($server, (string)$username, (string)$password);
        return $__mysql_compat_conn;
    }
}

if (!function_exists('mysql_select_db')) {
    function mysql_select_db($database_name, $link_identifier = null) {
        global $__mysql_compat_conn;
        $conn = $link_identifier ?: $__mysql_compat_conn;
        return $conn ? @mysqli_select_db($conn, $database_name) : false;
    }
}

if (!function_exists('mysql_query')) {
    function mysql_query($query, $link_identifier = null) {
        global $__mysql_compat_conn;
        $conn = $link_identifier ?: $__mysql_compat_conn;
        return $conn ? @mysqli_query($conn, $query) : false;
    }
}

if (!function_exists('mysql_num_rows')) {
    function mysql_num_rows($result) {
        return ($result instanceof mysqli_result) ? mysqli_num_rows($result) : 0;
    }
}

if (!function_exists('mysql_fetch_array')) {
    function mysql_fetch_array($result) {
        return ($result instanceof mysqli_result) ? mysqli_fetch_array($result, MYSQLI_BOTH) : false;
    }
}

if (!function_exists('mysql_real_escape_string')) {
    function mysql_real_escape_string($string, $link_identifier = null) {
        global $__mysql_compat_conn;
        $conn = $link_identifier ?: $__mysql_compat_conn;
        return $conn ? mysqli_real_escape_string($conn, (string)$string) : addslashes((string)$string);
    }
}

if (!function_exists('mysql_error')) {
    function mysql_error($link_identifier = null) {
        global $__mysql_compat_conn;
        $conn = $link_identifier ?: $__mysql_compat_conn;
        return $conn ? mysqli_error($conn) : '';
    }
}

include "config.php";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Delivery service</title>
<link href="css/style.css" rel="stylesheet" type="text/css" /><!--[if lte IE 7]>
<style>
.content { margin-right: -1px; } /* this 1px negative margin can be placed on any of the columns in this layout with the same corrective effect. */
ul.nav a { zoom: 1; }  /* the zoom property gives IE the hasLayout trigger it needs to correct extra whiltespace between the links */
</style>
<![endif]-->
<script src="js/jquery.js"></script>
<script src="js/jquery.scrollTo.js"  type="text/javascript"></script>
<script src="js/slider.js"  type="text/javascript"></script>

</head>
       
<body bgcolor="#000066">
<?php
if(isset($_GET["logout"]))
{
	session_unset();
	session_destroy();
}
?>
<table width="1149" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="#990000">  <!-- #996666"> -->
  <!--DWLayoutTable-->
  <tr> 
    <td width="55" height="20">&nbsp;</td>
    <td width="1035">&nbsp;</td>

    <td width="59">&nbsp;</td>
  </tr>
  <tr>
    <td height="890">&nbsp;</td>
    <td valign="top" align="center">
    
    <center>
    <table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="#D6D6D6">
        <!--DWLayoutTable-->
       <tr> 
          <td width="1" height="14"></td>
          <td width="15"></td>

          <td width="115"></td>
          <td width="16"></td>
          <td width="20"></td>
          <td width="417"></td>
          <td width="35"></td>
          <td width="340"></td>
          <td width="62"></td>
          <td width="14"></td>
        </tr>

        <tr> 
          <td height="45">&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td colspan="2" rowspan="3" valign="top"><table width="100%" border="0" cellpadding="0" cellspacing="0">
              <!--DWLayoutTable-->
              <!--<tr> 
                <td width="452" height="250" valign="top"><img src="images/9.jpg" width="452" height="250"></td>

              </tr>
              <tr> 
                <td height="1"></td>
              </tr>
            </table></td>
          <td rowspan="3" valign="top"><table width="100%" border="0" cellpadding="0" cellspacing="0">
              <!--DWLayoutTable
              <tr> 
                <td width="340" height="251" valign="top"><img src="images/4.jpg" width="340" height="251"></td>
              </tr>

            </table></td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
        <tr> 
          <td height="135">&nbsp;</td>
          <td>&nbsp;</td>
          <td valign="top"><table width="100%" border="0" cellpadding="0" cellspacing="0">
              <!--DWLayoutTable

              <tr> 
                <td width="115" height="135" valign="top"><img src="images/1.jpg" width="115" height="135"></td>
              </tr>
            </table></td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>

        <tr> 
          <td height="71">&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>

        <tr> 
          <td height="16"></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>

          <td></td>
          <td></td>
        </tr>
        <tr> 
          <td height="608"></td>
          <td colspan="8" valign="top">-->
          
          
          
          
          <center>
          <table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
              <!--DWLayoutTable-->
              <tr> 
                <td height="27">&nbsp;</td>
                <td colspan="4" valign="top" align="center">
               <?php
				if(isset($_SESSION["admin"]))
				{
				?> 
                <center>
                <table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#9999FF" align="center">
                  <!--DWLayoutTable-->
                  <tr> 
                    <td height="27" align="center">
                      
                      <font size="4"><strong>
                        
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>" style="text-decoration:none;">&nbsp;&nbsp;&nbsp;Home</a>&nbsp;&nbsp;&nbsp; 
                        <font face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;l&nbsp;&nbsp;&nbsp;</font>&nbsp;&nbsp;&nbsp;
                        
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?submit_a_detail" style="text-decoration:none;">Submit client detail</a>
                        
                        <font face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;l&nbsp;&nbsp;&nbsp;</font>&nbsp;&nbsp;&nbsp;
                        
                         <a href="send/index.php" style="text-decoration:none;" target="_blank">SMS</a>
                        
                        <font face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;l&nbsp;&nbsp;&nbsp;</font>&nbsp;&nbsp;&nbsp; 
						
						<a href="email-alert.php" style="text-decoration:none;" target="_blank">Email</a>
                        
                        <font face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;l&nbsp;&nbsp;&nbsp;</font>&nbsp;&nbsp;&nbsp; 
						
						<a href="delete-new-location.php" style="text-decoration:none;" target="_blank">Delete Location</a>
                        
                        
                        <font face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;l&nbsp;&nbsp;&nbsp;</font>&nbsp;&nbsp;&nbsp; 
                        
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?change_password" style="text-decoration:none;">Change Password</a>
						
                        
                        
                        <font face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;l&nbsp;&nbsp;&nbsp;</font>&nbsp;&nbsp;&nbsp;
                        
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?logout" style="text-decoration:none;">Logout</a>
                        <!--
                        <font face="Arial, Helvetica, sans-serif">l</font>
                        
                        <a href="service.html" style="text-decoration:none;">Service</a> 
                        <font face="Arial, Helvetica, sans-serif">l</font> 
                        
                        <a href="about us.html" style="text-decoration:none;">About Us</a>
                        <font face="Arial, Helvetica, sans-serif">l</font> 
                        
                        <a href="contact us.html" style="text-decoration:none;">Contact Us</a> 
                        <font face="Arial, Helvetica, sans-serif">l</font>
                        
                       <a href="help.html" style="text-decoration:none;">Help</a>
                       -->
                        </strong></font>                    </td>
                    <td width="37"></td>
                    </tr>
                </table>
                </center>
                <?php
				}
				?>
                
                </td>
              </tr>
             
              <tr> 
              <td colspan="5">
<?php
if(isset($_SESSION["admin"]))
{
?>
<center>                
<table width="100%" border="0" cellpadding="0" cellspacing="0">
<!--DWLayoutTable-->

<tr> 
  <td height="190" valign="top">
    
    <fieldset>
<?php echo "<font color=\"#0000FF\" size=\"3\">Welcome ".$_SESSION["admin"]."</font>"; ?>   
  <?php
if(isset($_GET["submit_a_detail"]))
{
	if($_POST["submitted"] == "1")
	{
		function genTrackingNumber() 
		{
			$length = 7;
			$charactersa = "mRdxIU2r3dxa1B2c3D4e5F6g7H8i9Jqk1L2m13N1oF5P6qW7R1Ls9T20u21V2w3X4y2Z2x6";
			$real_string_legntha = strlen($charactersa) - 1;
			$stringa=rand(9876, 12345);
			for ($oluvica = 0; $oluvica < $length; $oluvica++)
			{
				$stringa .= $charactersa[mt_rand(0, $real_string_legntha)];
			}
			return $stringa;
		}
		$detail = strip_tags($_POST["detail"]);
		function no_magic_quotes($detail) 
		{
			$details = explode("\\",$detail);
			$cleaneddetails = implode("",$details);
			return $cleaneddetails;
		}
		$stringae = rand(127395, 928576);
		$id1 = IDN;
		$id = $id1.$stringae;
		//$id = strip_tags($_POST["id"]);
		$sender_name = strip_tags($_POST["sender_name"]);
		$tracknum1 = TRA;
		$tracknum = $tracknum1.$stringae;
		//$tracknum = strip_tags($_POST["tracknum"]);
		$item = strip_tags($_POST["item"]);
		$weight = strip_tags($_POST["weight"]);
		$service_type = strip_tags($_POST["service_type"]);
		$activity = strip_tags($_POST["activity"]);
		$origin = strip_tags($_POST["origin"]);
		$date_time = strip_tags($_POST["date_time"]);
		
		$statusx = strip_tags($_POST["statusx"]);
		$location = strip_tags($_POST["location"]);
		$date_timex = strip_tags($_POST["date_timex"]);
		$statusxx = strip_tags($_POST["statusxx"]);
		$destination = strip_tags($_POST["destination"]);
		$date_timexx = strip_tags($_POST["date_timexx"]);
		$statusxxx = strip_tags($_POST["statusxxx"]);
		$cleared = strip_tags($_POST["cleared"]);
		$sender_address = strip_tags($_POST["sender_address"]);
		$sender_phone = strip_tags($_POST["sender_phone"]);
		$receiver_name = strip_tags($_POST["receiver_name"]);
		$receiver_address = strip_tags($_POST["receiver_address"]);
		$receiver_phone = strip_tags($_POST["receiver_phone"]);
		$submitted_details_table = "details";
		
		$tchecki = mysql_query("select * from details where id = '$id'");
		$tcheczi = mysql_query("select * from details where tracknum = '$tracknum'");
		$tchecni = mysql_query("select * from details where receiver_phone = '$receiver_phone'");
		
		if($id == "")
		{
			$error = '<div style="text-align:center; color:red">Please enter ID</div>';
		}
		elseif($sender_name == "")
		{
			$error = '<div style="text-align:center; color:red">Please enter the full name of the sender</div>';
		}
		elseif($tracknum == "")
		{
		    $error = '<div style="text-align:center; color:red">Please enter tracking number</div>';
		}
		elseif($item == "")
		{
		    $error = '<div style="text-align:center; color:red">Please enter the item</div>';
		}
		elseif($service_type == "")
		{
		    $error = '<div style="text-align:center; color:red">Please select the service type of the client from the list below</div>';
		}
		
		
		elseif(mysql_num_rows($tchecki) > 0)
		{
		    $error = '<div style="text-align:center; color:red">ID already taken</div>';
		}
		elseif(mysql_num_rows($tcheczi) > 0)
		{
		    $error = '<div style="text-align:center; color:red">Tracking number already taken</div>';
		}
		elseif(mysql_num_rows($tchecni) > 0)
		{
	        $error = '<div style="text-align:center; color:red">Receiver phone number already taken</div>';
		}
		  
		  
		else
		{
			if(mysql_query("insert into `$submitted_details_table` values('".mysql_real_escape_string($id)."', '".mysql_real_escape_string($sender_name)."', '".mysql_real_escape_string($tracknum)."', '".mysql_real_escape_string($item)."', '".mysql_real_escape_string($weight)."', '".mysql_real_escape_string($service_type)."', '".mysql_real_escape_string($activity)."', '".mysql_real_escape_string($origin)."', '".mysql_real_escape_string($date_time)."', '".mysql_real_escape_string($statusx)."', '".mysql_real_escape_string($location)."', '".mysql_real_escape_string($date_timex)."', '".mysql_real_escape_string($statusxx)."', '".mysql_real_escape_string($destination)."', '".mysql_real_escape_string($date_timexx)."', '".mysql_real_escape_string($statusxxx)."', '".mysql_real_escape_string($cleared)."', '".mysql_real_escape_string($sender_address)."', '".mysql_real_escape_string($sender_phone)."', '".mysql_real_escape_string($receiver_name)."', '".mysql_real_escape_string($receiver_address)."', '".mysql_real_escape_string($receiver_phone)."')"))
			{
				
				$insertrz = mysql_query("INSERT INTO `detailsz` (id, date_timex, location, statusxx)  
                    SELECT id, date_timex, location, statusxx
                    FROM `details`
                    WHERE `id` = '".mysql_real_escape_string($id)."'");
					
					
				$success_status = "<div style='text-align:center; color:blue'>The detail of ".$sender_name." has been saved successfully</div>";
			}
			else
			{
				$success_status = "<div style='text-align:center; color:red'>The detail of ".$sender_name." could not be saved at the moment. Please try again or contact the site developer if this problem persist.</div>";
				
			}
		}
	
	}
	?>  
      
      <?php
	$query = strip_tags($_POST["detail"]);
	function no_magic_quotesquery($query) 
	{
		$data = explode("\\",$query);
		$cleaned = implode("",$data);
		return $cleaned;
	}
	?>	 
    <div class="error" align="left"><font size="5">Details Submission</font></div>
      <div align="center">Please complete the form provided below to add shipment activity or a new client detail to the system</div><br />
      <center>
      <?php echo $error; ?><?php echo $success_status; ?>
        <table align="center" style="width:400px;">
          
          <form id="regForm" action="<?php echo $_SERVER['PHP_SELF']; ?>?submit_a_detail" method="post">
            
            <tr>
              <td align="left" colspan="2">
			  
                
                <div class="form-row">
                  <div class="form-property form-required">Sender name:</div>
                  <div class="form-value"><input name="sender_name" id="sender_name" type="text" value="<?php echo $sender_name; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
      
                  
                  <div class="form-row">
                  <div class="form-property form-required">Item:</div>
                  <div class="form-value"><input name="item" id="item" type="text" value="<?php echo $item; ?>" size="50" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				  
				  <div class="form-row">
                  <div class="form-property form-required">Weight:</div>
                  <div class="form-value"><input name="weight" id="weight" type="text" value="<?php echo $weight; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Origin:</div>
                  <div class="form-value"><input name="origin" id="origin" type="text" value="<?php echo $origin; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Date and time:</div>
                  <div class="form-value"><input name="date_time" id="date_time" type="text" value="<?php echo $date_time; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Status:</div>
                  <div class="form-value"><input name="statusx" id="statusx" type="text" value="<?php echo $statusx; ?>" size="100" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">New location:</div>
                  <div class="form-value"><input name="location" id="location" type="text" value="<?php echo $location; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Date and time:</div>
                  <div class="form-value"><input name="date_timex" id="date_timex" type="text" value="<?php echo $date_timex; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Status:</div>
                  <div class="form-value"><input name="statusxx" id="statusxx" type="text" value="<?php echo $statusxx; ?>" size="100" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Destination:</div>
                  <div class="form-value"><input name="destination" id="destination" type="text" value="<?php echo $destination; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Date and time:</div>
                  <div class="form-value"><input name="date_timexx" id="date_timexx" type="text" value="<?php echo $date_timexx; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Status:</div>
                  <div class="form-value"><input name="statusxxx" id="statusxxx" type="text" value="<?php echo $statusxxx; ?>" size="100" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				  
				  <div class="form-row">
                  <div class="form-property form-required">Cleared:</div>
                  <div class="form-value"><input name="cleared" id="cleared" type="text" value="<?php echo $cleared; ?>" size="100" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				  
				  <div class="form-row">
                  <div class="form-property form-required">Sender address:</div>
                  <div class="form-value"><input name="sender_address" id="sender_address" type="text" value="<?php echo $sender_address; ?>" size="50" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				  
				  <div class="form-row">
                  <div class="form-property form-required">Sender phone:</div>
                  <div class="form-value"><input name="sender_phone" id="sender_phone" type="text" value="<?php echo $sender_phone; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				  
				  <div class="form-row">
                  <div class="form-property form-required">Receiver name:</div>
                  <div class="form-value"><input name="receiver_name" id="receiver_name" type="text" value="<?php echo $receiver_name; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				  
				  <div class="form-row">
                  <div class="form-property form-required">Receiver address:</div>
                  <div class="form-value"><input name="receiver_address" id="receiver_address" type="text" value="<?php echo $receiver_address; ?>" size="50" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                
                
                <div class="form-row">
                  <div class="form-property form-required">Receiver phone:</div>
                  <div class="form-value"><input name="receiver_phone" id="receiver_phone" type="text" value="<?php echo $receiver_phone; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  
                  <div class="form-row">
                  <div class="form-property form-required">Activity</div>
                  <div class="form-value">
                    <select name="activity" style="width:230px;" class="text">
                      <option value="">Select activity</option>
                      <option value="Onhold" <?php if($_POST["activity"] == "Onhold") echo "selected"; ?>>Onhold</option>
                      <option value="Processed" <?php if($_POST["activity"] == "Processed") echo "selected"; ?>>Processed</option>
                      <option value="In transit" <?php if($_POST["activity"] == "In transit") echo "selected"; ?>>In transit</option>
                      <option value="Awaiting for payment" <?php if($_POST["activity"] == "Awaiting for payment") echo "selected"; ?>>Awaiting for payment</option>
                      </select>
                    
                    </div>
                  <div class="clearer"></div>
                  </div>
                  
                
                <div class="form-row">
                  <div class="form-property form-required">Service Type</div>
                  <div class="form-value">
                    <select name="service_type" style="width:230px;" class="text">
                      <option value="">Select service type</option>
                      <option value="International" <?php if($_POST["service_type"] == "International") echo "selected"; ?>>International</option>
                      <option value="Domestic" <?php if($_POST["service_type"] == "Domestic") echo "selected"; ?>>Domestic</option>
                      
                      </select>
                    
                    </div>
                  <div class="clearer"></div>
                  </div>
                  
                
                <div class="form-row">
                  <div class="form-property form-required">&nbsp;</div>
                  <div class="form-value">
                    
                    <input type="hidden" name="submitted" value="1" />
                    <input type="submit" value="   Submit Detail   " />
                    
                    </div>
                  <div class="clearer">&nbsp;</div>
                  </div>
                
                </td>
              </tr>
            </form>
          </table>
        </center>
      
  <?php
} 
elseif(isset($_GET["change_password"]))
{
?>
    <fieldset>
<?php include "authentication.php"; ?>
<div class="error" align="left"><font size="5">Change Password</font></div>
<center>
<table align="center" style="width:400px;">
<form id="regForm" action="<?php echo $_SERVER['PHP_SELF']; ?>?change_password&change_password_now" method="post">

<tr>
  <td align="left" colspan="2"> 
      <?php echo $invalid_info; ?>
      If you wish to change your current password, simple enter your old password, new password of your choice and verify the new password then click on the change password button to have your old or current password changed.<br><br>
      
       <div class="form-row">
      <div class="form-property form-required">Old Password:</div>
      <div class="form-value"><input name="old" type="password" value="<?php echo $_POST["old"]; ?>" size="32" class="text" /></div>
      <div class="clearer"></div>
      </div>
      
       <div class="form-row">
      <div class="form-property form-required">New Password:</div>
      <div class="form-value"><input name="new" type="password" value="<?php echo $_POST["new"]; ?>" size="32" class="text" /></div>
      <div class="clearer"></div>
      </div>
      
       <div class="form-row">
      <div class="form-property form-required">Verify New Password:</div>
      <div class="form-value"><input name="verify" type="password" value="<?php echo $_POST["verify"]; ?>" size="32" class="text" /></div>
      <div class="clearer"></div>
      </div>
      
    <div class="form-row">
      <div class="form-property form-required">&nbsp;</div>
      <div class="form-value">
        <input type="submit" value="   Change Password   " />
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <a href="admin.php" style="text-decoration:none;"><font color="blue">Back to Home</font></a>
        
       </div>
      <div class="clearer">&nbsp;</div>
      </div>
    </td>
  </tr>
</form>
</table>
</center>
</fieldset>
    
<?php
}
else
{
	?>
	<div class="error" align="left"><font size="5">Clients Details</font></div>
    
    
    <table align="center" style="width:950px;" cellpadding="1" cellspacing="3" border="1">
	<?php
	$submitted_details_table = "details";
	$check_details = mysql_query("select * from `$submitted_details_table` order by `id` asc");
	if(mysql_num_rows($check_details) < 1)
	{
		?>
		<tr>
        <td align="left" colspan="11">
        <div class="notice">Currently, there are no clients details to display at the moment.</div>
        </td>
        </tr>
		<?php
	}
	else
	{
		if(isset($_GET["id"]))
		{
			$check_detail = mysql_query("select * from `$submitted_details_table` where `id` = '".mysql_real_escape_string($_GET["id"])."'");
			$get_detail = mysql_fetch_array($check_detail);
			if($_POST["submitted"] == "1")
			{
				$date_timexx = strip_tags($_POST["date_timexx"]);
				$statusxxx = strip_tags($_POST["statusxxx"]);
				$cleared = strip_tags($_POST["cleared"]);
				$sender_address = strip_tags($_POST["sender_address"]);
				$sender_phone = strip_tags($_POST["sender_phone"]);
				$receiver_name = strip_tags($_POST["receiver_name"]);
				$receiver_address = strip_tags($_POST["receiver_address"]);
				$receiver_phone = strip_tags($_POST["receiver_phone"]);
				$location = strip_tags($_POST["location"]);
		
				if(mysql_query("update `$submitted_details_table` set `sender_name` = '".mysql_real_escape_string(strip_tags($_POST["sender_name"]))."', `tracknum` = '".mysql_real_escape_string(strip_tags($_POST["tracknum"]))."', `item` = '".mysql_real_escape_string(strip_tags($_POST["item"]))."', `weight` = '".mysql_real_escape_string(strip_tags($_POST["weight"]))."', `service_type` = '".mysql_real_escape_string(strip_tags($_POST["service_type"]))."', `activity` = '".mysql_real_escape_string(strip_tags($_POST["activity"]))."', `origin` = '".mysql_real_escape_string(strip_tags($_POST["origin"]))."', `date_time` = '".mysql_real_escape_string(strip_tags($_POST["date_time"]))."', `statusx` = '".mysql_real_escape_string(strip_tags($_POST["statusx"]))."', `location` = '".mysql_real_escape_string($location)."', `date_timex` = '".mysql_real_escape_string(strip_tags($_POST["date_timex"]))."', `statusxx` = '".mysql_real_escape_string(strip_tags($_POST["statusxx"]))."', `destination` = '".mysql_real_escape_string(strip_tags($_POST["destination"]))."', `date_timexx` = '".mysql_real_escape_string($date_timexx)."', `statusxxx` = '".mysql_real_escape_string($statusxxx)."', `cleared` = '".mysql_real_escape_string($cleared)."', `sender_address` = '".mysql_real_escape_string($sender_address)."', `sender_phone` = '".mysql_real_escape_string($sender_phone)."', `receiver_name` = '".mysql_real_escape_string($receiver_name)."', `receiver_address` = '".mysql_real_escape_string($receiver_address)."', `receiver_phone` = '".mysql_real_escape_string($receiver_phone)."' where `id` = '".mysql_real_escape_string($_GET["id"])."'"))
				{
					
					$usr_location=$get_detail['location'];
	       		if($usr_location!=$location) 
			    {		
					$insertrz = mysql_query("INSERT INTO `detailsz` (id, date_timex, location, statusxx)  
                    SELECT id, date_timex, location, statusxx
                    FROM `details`
                    WHERE `id` = '".mysql_real_escape_string($_GET["id"])."'");
					
					}			
			   else
			   {
			   }	
					
			        $success_statuss = "<div style='text-align:center; color:blue'>".$get_detail["sender_name"]."'s details have been updated successfully</div>";
				}
				else
				{
			        $success_statuss = "<div style='text-align:center; color:red'>".$get_detail["sender_name"]."'s details could not be updated at the moment. Please try again or contact the site developer if the problem persist.</div>";
				}
			}
		?>
        <tr>
	    <td colspan="11" align="center" valign="top"><br>
      <div align="center">Please complete the form provided below to add shipment activity to the system</div><br />
      <center>
      <?php echo $success_statuss; ?>
        <table align="center" style="width:400px;">
          
          <form id="regForm" action="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $_GET["id"]; ?>" method="post">
            
            <tr>
              <td align="left" colspan="2">
              
               
                  <div class="form-row">
                  <div class="form-property form-required"></div>
                  <div class="form-value"><font size="2">Serial code:&nbsp;&nbsp;<b><?php echo $get_detail["tracking_number"]; ?></b></font></div>
                  <div class="clearer">&nbsp;</div>
                  </div>
				  
				  <div class="form-row">
                  <div class="form-property form-required">Sender name:</div>
                  <div class="form-value"><input name="sender_name" id="sender_name" type="text" value="<?php echo $get_detail["sender_name"]; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                <div class="form-row">
                  <div class="form-property form-required">Tracking number:</div>
                  <div class="form-value"><input name="tracknum" id="tracknum" type="text" value="<?php echo $get_detail["tracknum"]; ?>" size="32" class="text" readonly/></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Item:</div>
                  <div class="form-value"><input name="item" id="item" type="text" value="<?php echo $get_detail["item"]; ?>" size="50" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				  
				   <div class="form-row">
                  <div class="form-property form-required">Weight:</div>
                  <div class="form-value"><input name="weight" id="weight" type="text" value="<?php echo $get_detail["weight"]; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Origin:</div>
                  <div class="form-value"><input name="origin" id="origin" type="text" value="<?php echo $get_detail["origin"]; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Date and time:</div>
                  <div class="form-value"><input name="date_time" id="date_time" type="text" value="<?php echo $get_detail["date_time"]; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Status:</div>
                  <div class="form-value"><input name="statusx" id="statusx" type="text" value="<?php echo $get_detail["statusx"]; ?>" size="100" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">New location:</div>
                  <div class="form-value"><input name="location" id="location" type="text" value="<?php echo $get_detail["location"]; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Date and time:</div>
                  <div class="form-value"><input name="date_timex" id="date_timex" type="text" value="<?php echo $get_detail["date_timex"]; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Status:</div>
                  <div class="form-value"><input name="statusxx" id="statusxx" type="text" value="<?php echo $get_detail["statusxx"]; ?>" size="100" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Destination:</div>
                  <div class="form-value"><input name="destination" id="destination" type="text" value="<?php echo $get_detail["destination"]; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                  
                  <div class="form-row">
                  <div class="form-property form-required">Date and time:</div>
                  <div class="form-value"><input name="date_timexx" id="date_timexx" type="text" value="<?php echo $get_detail["date_timexx"]; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                
                 <div class="form-row">
                  <div class="form-property form-required">Status:</div>
                  <div class="form-value"><input name="statusxxx" id="statusxxx" type="text" value="<?php echo $get_detail["statusxxx"]; ?>" size="100" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				  
				  <div class="form-row">
                  <div class="form-property form-required">Cleared:</div>
                  <div class="form-value"><input name="cleared" id="cleared" type="text" value="<?php echo $get_detail["cleared"]; ?>" size="100" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				 
				   <div class="form-row">
                  <div class="form-property form-required">Sender address:</div>
                  <div class="form-value"><input name="sender_address" id="sender_address" type="text" value="<?php echo $get_detail["sender_address"]; ?>" size="50" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				  
				   <div class="form-row">
                  <div class="form-property form-required">Sender phone:</div>
                  <div class="form-value"><input name="sender_phone" id="sender_phone" type="text" value="<?php echo $get_detail["sender_phone"]; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				  
				   <div class="form-row">
                  <div class="form-property form-required">Receiver name:</div>
                  <div class="form-value"><input name="receiver_name" id="receiver_name" type="text" value="<?php echo $get_detail["receiver_name"]; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				  
				   <div class="form-row">
                  <div class="form-property form-required">Receiver address:</div>
                  <div class="form-value"><input name="receiver_address" id="receiver_address" type="text" value="<?php echo $get_detail["receiver_address"]; ?>" size="50" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
				  
				   <div class="form-row">
                  <div class="form-property form-required">Receiver phone:</div>
                  <div class="form-value"><input name="receiver_phone" id="receiver_phone" type="text" value="<?php echo $get_detail["receiver_phone"]; ?>" size="32" class="text" /></div>
                  <div class="clearer"></div>
                  </div>
                
                
                <div class="form-row">
                  <div class="form-property form-required">Activity</div>
                  <div class="form-value">
                    <select name="activity" style="width:230px;" class="text">
                      <option value="<?php echo $get_detail["activity"]; ?>" <?php echo "selected"; ?>><?php echo $get_detail["activity"]; ?></option>
                      <option value="Onhold" <?php if($_POST["activity"] == "Onhold") echo "selected"; ?>>Onhold</option>
                      <option value="Processed" <?php if($_POST["activity"] == "Processed") echo "selected"; ?>>Processed</option>
                      <option value="In transit" <?php if($_POST["activity"] == "In transit") echo "selected"; ?>>In transit</option>
                      <option value="Awaiting for payment" <?php if($_POST["activity"] == "Awaiting for payment") echo "selected"; ?>>Awaiting for payment</option>
                      </select>
                    
                    </div>
                  <div class="clearer"></div>
                  </div>
                  
                   <div class="form-row">
                  <div class="form-property form-required">Service Type</div>
                  <div class="form-value">
                    <select name="service_type" style="width:230px;" class="text">
                    <option value="<?php echo $get_detail["service_type"]; ?>" <?php echo "selected"; ?>><?php echo $get_detail["service_type"]; ?></option>
                      <option value="International" <?php if($_POST["service_type"] == "International") echo "selected"; ?>>International</option>
                      <option value="Domestic" <?php if($_POST["activity"] == "Domestic") echo "selected"; ?>>Domestic</option>
                      </select>
                    
                    </div>
                  <div class="clearer"></div>
                  </div>
                
                
                
                <div class="form-row">
                  <div class="form-property form-required">&nbsp;</div>
                  <div class="form-value">
                    
                    <input type="hidden" name="submitted" value="1" />
                    <input type="submit" value="   Save Changes   " />&nbsp;&nbsp;&nbsp;
                    <a href="<?php echo $_SERVER['PHP_SELF']; ?>" style="text-decoration:none;"><font color="blue">Exit Editor</font></a>
                    </div>
                  <div class="clearer">&nbsp;</div>
                  </div>
                
                
                </td>
              </tr>
          
            </form>
          </table>
        </center>
        
        </td>
        </tr>    
        <?php
		}
		if(isset($_GET["deleteid"]) && isset($_GET["deletename"]))
		{
			if(mysql_query("delete from `$submitted_details_table` where `id` = '".mysql_real_escape_string($_GET["deleteid"])."'"))
			{
				$success_statusd = "<div class=\"success\">".$_GET["deletename"]."'s details have been deleted successfully</div>";
			}
			else
			{
				$success_statusd = "<div class=\"success\">".$_GET["deletename"]."'s details could not be deleted at the moment. Please try again or contact the site developer if the problem persist.</div>";
			}
		}
		?>
        <center>
        <?php echo $success_statusd; ?>
        </center>
        
        <tr bgcolor="#FFF6BF">
        <td width="80" align="center"><font size="2">Sender name</font></td>
        <td width="80" align="center"><font size="2">Tracking number</font></td>
		<td width="80" align="center"><font size="2">Item</font></td>
		<td width="80" align="center"><font size="2">Weight</font></td>
        <td width="80" align="center"><font size="2">Service Type</font></td>
        <td width="120" align="center"><font size="2">Activity</font></td>
        <td width="80" align="center"><font size="2">Origin</font></td>
        <td width="80" align="center"><font size="2">Date and time</font></td>
        <td width="80" align="center"><font size="2">Status</font></td>
        <td width="80" align="center"><font size="2">New location</font></td>
        <td width="80" align="center"><font size="2">Date and time</font></td>
        <td width="80" align="center"><font size="2">Status</font></td>
        <td width="80" align="center"><font size="2">Destination</font></td>
        <td width="80" align="center"><font size="2">Date and time</font></td>
        <td width="80" align="center"><font size="2">Status</font></td>
		<td width="80" align="center"><font size="2">Cleared</font></td>
        <td width="80" align="center"><font size="2">Sender address</font></td>
        <td width="80" align="center"><font size="2">Sender phone</font></td>
		<td width="80" align="center"><font size="2">Receiver name</font></td>
		<td width="80" align="center"><font size="2">Receiver address</font></td>
		<td width="80" align="center"><font size="2">Receiver phone</font></td>
        <td width="120" align="center"><font size="2">ID</font></td>
        <td width="80" align="center"><font size="2">Edit</font></td>
        <td width="60" align="center"><font size="2">Delete</font></td>
        </tr>
        <?php
		while($get_all_details = mysql_fetch_array($check_details))
		{
	?>
	
	<tr>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["sender_name"]; ?></font></td>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["tracknum"]; ?></font></td>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["item"]; ?></font></td>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["weight"]; ?></font></td>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["service_type"]; ?></font></td>
	<td width="120" align="center"><font size="2"><?php echo $get_all_details["activity"]; ?></font></td>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["origin"]; ?></font></td>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["date_time"]; ?></font></td>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["statusx"]; ?></font></td>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["location"]; ?></font></td>
    <td width="80" align="center"><font size="2"><?php echo $get_all_details["date_timex"]; ?></font></td>
    <td width="80" align="center"><font size="2"><?php echo $get_all_details["statusxx"]; ?></font></td>
    <td width="80" align="center"><font size="2"><?php echo $get_all_details["destination"]; ?></font></td>
    <td width="80" align="center"><font size="2"><?php echo $get_all_details["date_timexx"]; ?></font></td>
    <td width="80" align="center"><font size="2"><?php echo $get_all_details["statusxxx"]; ?></font></td>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["cleared"]; ?></font></td>
    <td width="80" align="center"><font size="2"><?php echo $get_all_details["sender_address"]; ?></font></td>
    <td width="80" align="center"><font size="2"><?php echo $get_all_details["sender_phone"]; ?></font></td>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["receiver_name"]; ?></font></td>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["receiver_address"]; ?></font></td>
	<td width="80" align="center"><font size="2"><?php echo $get_all_details["receiver_phone"]; ?></font></td>
	<td width="120" align="center"><font size="2"><?php echo $get_all_details["id"]; ?></font></td>
	<td width="80" align="center"><?php echo "<a href=\"".$_SERVER['PHP_SELF']."?id=".$get_all_details["id"]."\" style='text-decoration:none;'><font size='2' color='blue'>Edit</font></a>"; ?></td>
	<td width="60" align="center"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?deleteid=<?php echo $get_all_details["id"]; ?>&deletename=<?php echo $get_all_details["sender_name"]; ?>" style='text-decoration:none;'><font size='2' color='blue'>Delete</font></a></td>
	</tr>
	<?php
		}
	}
	?>
	</table>
	<?php
}
?>
  </fieldset>
  

  </td>
         </tr>
        </table>
        </center>

<?php
}
else
{
	if(isset($_GET["forgot_password"]))
	{
	?>
    <fieldset>
<?php include "authentication.php"; ?>
<div class="error" align="left"><font size="5">Administrator's Password Request</font></div>
<center>
<table align="center" style="width:400px;">
<form id="regForm" action="<?php echo $_SERVER['PHP_SELF']; ?>?forgot_password&password_reset" method="post">

<tr>
  <td align="left" colspan="2"> 
      <?php echo $invalid_info; ?>
      If you have lost your password and can no longer access the admin control panel then enter your account email address below and we will send a new password to your email box.<br><br>
       <div class="form-row">
      <div class="form-property form-required">Email Address:</div>
      <div class="form-value"><input name="email" type="text" value="<?php echo $_POST["email"]; ?>" size="32" class="text" /></div>
      <div class="clearer"></div>
      </div>
    <div class="form-row">
      <div class="form-property form-required">&nbsp;</div>
      <div class="form-value">
        <input type="submit" value="   Submit   " />
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <a href="admin.php" style="text-decoration:none;"><font color="blue">Back to Login</font></a>
        
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <a href="admin.php" style="text-decoration:none;"><font color="blue">Back to Main</font></a></div>
      <div class="clearer">&nbsp;</div>
      </div>
    </td>
  </tr>
</form>
</table>
</center>
</fieldset>
    
    <?php
	}
	else
	{
		?>
<fieldset>
<?php include "authentication.php"; ?>
<div class="error" align="left"><font size="5">Administrator's Login</font></div>
<center>
<table align="center" style="width:400px;">
<form id="regForm" action="<?php echo $_SERVER['PHP_SELF']; ?>?login" method="post">

<tr>
  <td align="left" colspan="2"> 
      <?php echo $invalid_info; ?>
    <div class="form-row">
      <div class="form-property form-required">Admin Email:</div>
      <div class="form-value"><input name="username" type="text" value="<?php echo $_POST["username"]; ?>" size="32" class="text" /></div>
      <div class="clearer"></div>
      </div>
       <div class="form-row">
      <div class="form-property form-required">Admin Password:</div>
      <div class="form-value"><input name="password" type="password" value="<?php echo $_POST["password"]; ?>" size="32" class="text" /></div>
      <div class="clearer"></div>
      </div>
    <div class="form-row">
      <div class="form-property form-required">&nbsp;</div>
      <div class="form-value">
        <input type="submit" value="   Login   " />
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <a href="admin.php?forgot_password" style="text-decoration:none;"><font color="blue">Forgot Password?</font></a>
        
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <a href="admin.php" style="text-decoration:none;"><font color="blue">Back to Main</font></a></div>
      <div class="clearer">&nbsp;</div>
      </div>
    </td>
  </tr>
</form>
</table>
</center>
</fieldset>
<?php
	}
}
?>

        </td>
      </tr>
    </table>
    
</center>     
    </td>
  <td>&nbsp;</td>
</tr>
<tr> 
  <td height="15"></td>

          <td></td>
          <td></td>
          <td></td>
          <td colspan="2" valign="top"><table width="100%" border="0" cellpadding="0" cellspacing="0">
              <!--DWLayoutTable-->
              <tr> 
                <td width="26" height="15"></td>
                <!--<td width="389" valign="top"><font size="2">All copyright world courier </font></td>-->
                <td width="17"></td>

              </tr>
            </table></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
      </table>
      </center>
      
      </td>
    <td>&nbsp;</td>

  </tr>
  <tr>
    <td height="20">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
<!--</body>-->


  
    <!-- end .content --></div>
  <div class="footer">
    <p style="margin-left:250px; font-size:11px;color: #000000;">
    Copyright 2022, Delivery Service. ALL RIGHT RESERVED.<br />
    <!-- <a href="about.php">About us</a> | <a href="jobapplication.php">Apply for job</a> |<a href="contact.php"> Contact Us</a> --> 
    </p>
    <!-- end .footer --></div>
  <!-- end .container --></div>
</body>

</html>