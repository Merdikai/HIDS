<?php
include("connection.php");
//session_start();
$ididid=$_SESSION['id'];
$orgorg=$_SESSION['or'];
$oi=mysqli_query($conn,"select * from account where ID='$ididid'");
while($j = mysqli_fetch_array($oi))
  {
$username = $j['username'];
$pass = $j['password'];
}
?>
<html><body><form  method='POST'>
<table bgcolor="white" style="border:1px solid teal; border-radius:20px;margin-top:15px;box-shadow:1px 1px 15px 1px teal;" width="530px" height="250px" align="center"><tr>
<tr><td colspan=2><center><img src="ps.png" width="200" height="200"></td></tr>
<td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspYour password : </td><td><input type="password" name="oldpass"></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspSecurity question : </td><td><select name="q" required>
<option></option>
<option>Favourite food ?</option>
<option>where did you learn highschool ?</option>
<option>Year of birth ?</option>
<option>Where did your parents meet ?</option>
</select></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspSecurity answer : </td><td><input type="text" name="a"  required size='20%'  id="answer" /><br><br></td></tr>
<tr><td></td><td><input type="submit" class="button_example" name="uppa" value="Change"></td></tr>
</table></body></html>
<?php
if(isset($_POST['uppa'])){
$old=$_POST['oldpass'];
$quee=$_POST['q'];
$anss=$_POST['a'];
if($pass != $old){
echo '<script type="text/javascript">alert("Incorrect password !");</script>';
}
else if($pass == $old){
$upup=mysqli_query($conn,"UPDATE account SET squestion='$quee',sanswer='$anss' WHERE ID='$ididid'");
if($upup){
echo '<script type="text/javascript">alert("Successfull!");</script>';
echo "<script>window.location='../HIDS/securityc.php';</script>";
}
else{
echo '<script type="text/javascript">alert("UnSuccessfull!");</script>';
}
}
else{
echo '<script type="text/javascript">alert("Failed!");</script>';
}

}
?>