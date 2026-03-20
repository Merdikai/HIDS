<?php
include("connection.php");
session_start();
if(isset($_GET['IDD']))
{
$user_id=$_GET['IDD'];
$select_status=mysqli_query($conn,"select * from message where mid='$user_id'");
while($row = mysqli_fetch_array($select_status))
{
$resss=$row['reciver'];
$sen=$row['sender'];
$midd=$row['mid'];
}
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>HIDS</title>
<link rel="icon" type="image/jpg" href="images/logof.jpg"/>
<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
<link rel="stylesheet" type="text/css" href="css/menu.css" />
 <link href="src/facebox.css" media="screen" rel="stylesheet" type="text/css" />
<link href="themes/6/js-image-slider.css" rel="stylesheet" type="text/css" />
    <script src="themes/6/mcVideoPlugin.js" type="text/javascript"></script>
    <script src="themes/6/js-image-slider.js" type="text/javascript"></script>
    <link href="generic.css" rel="stylesheet" type="text/css" />
 <script src="lib/jquery.js" type="text/javascript"></script>
  <script src="src/facebox.js" type="text/javascript"></script>
 <script type="text/javascript">
function validate(evt){
var check=(evt.which) ? 
evt.which : event.check
if((check >= 48 && check <= 57)||check==46||check==8)
return true;
return false;
}
function for_letter(q)
{
var letter=(q.which) ? q.which :event.keyCode
if((letter >=48)&&(letter<=57))
{
return false;
return true;
}
}
function validate1(evt){
var check=(evt.which) ? 
evt.which : event.check
if((check >= 48 && check <= 57)||check==8)
return true;
return false;
}
</script>
</head>
<body>
<table bgcolor="bluegreen" align="center" style="border:1px 1px 1px 1px solid teal; border-radius:25px;margin-top:15px;box-shadow:1px 10px 10px 12px teal;" width="800px" height="750px">
<tr>
<td>
<?php include("medicalmenu.php"); ?>
</td>
</tr>
<!--Main Content-->
<tr>
<td valign="top" style="height:430px;width:400px">
<form  method='POST'  onsubmit='return formValidation()' enctype="multipart/form-data">
<table bgcolor="white" style="border:1px solid teal; border-radius:5px;margin-top:15px;box-shadow:1px 1px 15px 1px teal;" width="350" height="50px" align="center">
<tr><td colspan=2><center><img src="msgg.png" width="200" height="200"></td></tr>
<tr><td>Subject :</td><td><input type="text" name="sub" required></td></tr>
<tr><td>Message :</td><td><textarea name="mainn"  cols=20 rows=10 required></textarea></td></tr>
<tr><td colspan="2" align="center"><input type='submit' class="button_example" value='Send' name='create' Onclick="return check(this.form);"/>
<input type='reset' class="button_example" value='clear'/></td></tr>
</form>
</fieldset>
</table>

</td>
<br>
<br>
<br>
</td>
</tr>
<!--End Of Main Content-->
<!--Footer-->
<tr>
<td colspan="2" style="height:50px;text-align:center;" bgcolor="teal">
<font color="white"> Copyright &copy; 2020 Reserved.
</td>
</tr>
<!--End of Footer-->
</body></table>
</html>
<?php
if(isset($_POST['create'])){
$su=$_POST['sub'];
$msg=$_POST['mainn'];
$ss="no";
$noti=mysqli_query($conn,"insert into message(sender,reciver,subj,message,status,datee) values ('$resss','$sen','$su','$msg','$ss',NOW())");
echo '<script type="text/javascript">alert("Sent !");</script>';
if($noti)
	{
	echo "<script>window.location='../HIDS/medinboxx.php';</script>";
	}
	else
	{
		echo mysqli_error();
	}
}
?>
</body></html>