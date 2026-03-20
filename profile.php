<html><body><form method="post"><br><br>
<?php
include("connection.php");
//session_start();
$ididid=$_SESSION['id'];
$orgorg=$_SESSION['or'];
$usernamee=mysqli_query($conn,"select * from account where ID='$ididid'");
while($j = mysqli_fetch_array($usernamee))
  {
$username = $j['username'];
}
if($orgorg=="Goba referal hospital"){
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
?>
<center>
<table bgcolor="white" style="border:1px solid teal; border-radius:20px;margin-top:15px;box-shadow:1px 1px 15px 1px teal;" width="530px" height="250px" align="center"><tr>
<tr><td colspan=2><center><img src="pro.png" width="200" height="200"></td></tr>
<td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspID : </td><td><input type="text" value="<?php echo $ididi; ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspFirstName : </td><td><input type="text" value="<?php echo $docdoc;  ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspLastName : </td><td><input type="text" value="<?php echo $dblnae;  ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspPosition : </td><td><input type="text" value="<?php echo $po;  ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspSpecialization : </td><td><input type="text" value="<?php echo $spsp;  ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspNationality : </td><td><input type="text" value="<?php echo $natnat;  ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspOrganization : </td><td><input type="text" value="<?php echo $ororor;  ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspUsername : </td><td><input type="text" value="<?php echo $username;  ?>" name="uname"></td></tr>
<tr><td></td><td><input type='submit' class="button_example" value='Update' name='abcd'></input></td></tr>

<?php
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
}
?>
<center>
<table bgcolor="white" style="border:1px solid teal; border-radius:20px;margin-top:15px;box-shadow:1px 1px 15px 1px teal;" width="530px" height="250px" align="center"><tr>
<tr><td colspan=2><center><img src="pro.png" width="200" height="200"></td></tr>
<td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspID : </td><td><input type="text" value="<?php echo $ididi; ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspFirstName : </td><td><input type="text" value="<?php echo $docdoc;  ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspLastName : </td><td><input type="text" value="<?php echo $dblnae;  ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspPosition : </td><td><input type="text" value="<?php echo $po;  ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspSpecialization : </td><td><input type="text" value="<?php echo $spsp;  ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspNationality : </td><td><input type="text" value="<?php echo $natnat;  ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspOrganization : </td><td><input type="text" value="<?php echo $ororor;  ?>" readonly></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspUsername : </td><td><input type="text" value="<?php echo $username;  ?>" name="uname"></td></tr>
<tr><td></td><td><input type='submit' class="button_example" value='Update' name='abcd'></input></td></tr>
</center>
<?php
}
?>
</form>
<?php
if(isset($_POST['abcd'])){
$azsx=$_POST['uname'];
$upup=mysqli_query($conn,"UPDATE account SET username='$azsx' WHERE ID='$ididid'");
if($upup){
echo '<script type="text/javascript">alert("Successful !");</script>';
echo "<script>window.location='../HIDS/profilee.php';</script>";
}
else{
echo '<script type="text/javascript">alert("Unuccessful !");</script>';
}
}
?>
</table>
</body>
</html>
