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
<td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspOld password : </td><td><input type="password" name="oldpass"></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspNew password : </td><td><input type="password" name="newpass"></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspConfirm new password : </td><td><input type="password" name="confnew"></td></tr>
<tr><td></td><td><input type="submit" class="button_example" name="uppa" value="Change"></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="securityc.php">change security Q&A ?</a></td><td></td></tr>
</table></body></html>
<?php
if(isset($_POST['uppa'])){
$old=$_POST['oldpass'];
$new=$_POST['newpass'];
$neww=$_POST['confnew'];
if($pass != $old){
echo '<script type="text/javascript">alert("Incorrect password !");</script>';
}
else if($new != $neww){
echo '<script type="text/javascript">alert("Password not much !");</script>';
}
else if($pass == $old && $new == $neww){
$upup=mysqli_query($conn,"UPDATE account SET password='$new' WHERE ID='$ididid'");
if($upup){
echo '<script type="text/javascript">alert("Successfull!");</script>';
echo "<script>window.location='../HIDS/docchangepasss.php';</script>";
}
else{
echo '<script type="text/javascript">alert("UnSuccessfull!");</script>';
}

}}
?>