<?php
include("connection.php");
if(isset($_GET['IDD']))
{
$user_id=$_GET['IDD'];
$select=mysqli_query($conn,"select * from service where id='$user_id'");
while($row = mysqli_fetch_array($select))
  {
 $serv= $row['typee'];
 $pri=$row['price'];
}}
?>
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
<script type="text/javascript" src="jss/datepicker.js"></script>
	<link href="csss/datepicker.css" rel="stylesheet" type="text/css" />
	<script language="javascript" src="datetimepicker.js"></script>
<form  method='POST'>
<table bgcolor="white" style="border:1px solid black; border-radius:5px;margin-top:15px;box-shadow:1px 1px 8px black;" align="center">
<tr><td>Service Name :</td><td><input type="text"    name="idd" size='20%' required value="<?php  echo   $serv;  ?>" onkeypress="return for_letter(event,this);" /></td></tr>
<tr><td>Price:</td><td><input type="text"    name="desc" size='20%'  required value="<?php  echo   $pri;  ?>" onkeypress="return validate(event,this);"  /></td></tr>
<tr></tr><tr></tr><tr></tr>
<tr><td><input type='submit' class="button_example" value='Update' name="set"/></td><td><input type='reset' class="button_example" value='Clear'/></td></tr>
</form>
</table>
<?php
if(isset($_POST['set'])){
$ti=$_POST['idd'];
$des=$_POST['desc'];
$abc=mysqli_query($conn,"UPDATE service SET typee='$ti',price='$des' WHERE id='$user_id'");
if(!$abc){
echo '<script type="text/javascript">alert("unsuccessful!");</script>';
}
else{
echo '<script type="text/javascript">alert("Successful!");</script>';
echo "<script>window.location='../HIDS/medicalserviceall.php';</script>";
}
}
?>