<html><body>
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
<?php
include("connection.php");
//session_start();
$aa="active";
$bb="no";
$ididid=$_SESSION['mid'];
$orgorg=$_SESSION['mor'];
if($orgorg=="Bale Robe general Hospital"){
$fr=mysqli_query($conn,"select * from gobaref where ID='$ididid'");
while($j = mysqli_fetch_array($fr))
  {
$ididi = $j['ID'];
$docdoc=$j['firstname'];
$dblnae=$j['lastname'];
$po=$j['position'];
$spsp=$j['specialization'];
$natnat=$j['nationality'];
$ororor=$j['organization'];
}
}
else{
$fr=mysqli_query($conn,"select * from robe where ID='$ididid'");
while($j = mysqli_fetch_array($fr))
  {
$ididi = $j['ID'];
$docdoc=$j['firstname'];
$dblnae=$j['lastname'];
$po=$j['position'];
$spsp=$j['specialization'];
$natnat=$j['nationality'];
$ororor=$j['organization'];
}}
?>
</body>
</html>
<form  method='POST' action='serviceinfoo.php'>
<table bgcolor="white" style="border:1px solid black; border-radius:5px;margin-top:15px;box-shadow:1px 1px 8px black;" align="center">
<tr><td>Service Name :</td><td><input type="text"    name="id" size='20%' placeholder='Service Name' required " /></td></tr>
<tr><td>Price:</td><td><input type="text"    name="desc" size='20%' placeholder='Price' required onkeypress="return validate(event,this);"  /></td></tr>
<tr></tr><tr></tr><tr></tr>
<tr><td><input type='submit' value='Add' class="button_example" name="set"/></td><td><input type='reset' class="button_example" value='Clear'/></td></tr>
</form>
</table>
<?php
if(isset($_POST['set'])){
$ti=$_POST['id'];
$des=$_POST['desc'];
$ty="service";
$g=mysqli_query($conn,"select * from service where typee='$ti'");
$rere=mysqli_num_rows($g);
if($rere!= 0){
echo '<script type="text/javascript">alert("Already exist!");</script>';
}
else{
$abc=mysqli_query($conn,"insert into service(typee,price,hospital,status,block) values ('$ti','$des','$orgorg','$aa','$bb')");
if(!$abc){
echo '<script type="text/javascript">alert("unsuccessful!");</script>';
}
else{
echo '<script type="text/javascript">alert("Successful!");</script>';
echo "<script>window.location='../HIDS/medicalserviceall.php';</script>";
}
}}
?>