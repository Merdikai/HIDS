<html><title>New news</title><body>
<?php
include("connection.php");
//session_start();
$av="active";
$ab="no";
$ididid=$_SESSION['mid'];
$orgorg=$_SESSION['mor'];
if($orgorg=="general Hospital"){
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

<form  enctype="multipart/form-data" class="form-signin" method="post" action='otherinfo.php'>
<table style="border:1px solid black; border-radius:5px;margin-top:15px;box-shadow:1px 1px 8px black;" align="center">
<tr><td>Picture :</td><td><input type="file" name="image" ></td></tr>
<tr><td>Title :</td><td><input type="text"    name="id" size='80%' placeholder='Title ' required /></td></tr>
<tr><td>Description:</td><td><textarea rows=10 cols=50 required name="desc"></textarea></td></tr>
<tr><td><input type='submit' value='Add' name="set" class="button_example" /></td><td><input type='reset' class="button_example" value='Clear'/></td></tr>
</form>
</table>
<?php	
if (!isset($_FILES['image']['tmp_name'])) {
echo "";
}
else
{
$file=$_FILES['image']['tmp_name'];
$image= addslashes(file_get_contents($_FILES['image']['tmp_name']));
$image_name= addslashes($_FILES['image']['name']);
$image_size= getimagesize($_FILES['image']['tmp_name']);
if ($image_size==FALSE) {
echo "That's not an image!";
}
else
{
move_uploaded_file($_FILES["image"]["tmp_name"],"../HIDS/pictures/images" . $_FILES["image"]["name"]);
}
}
?>
<?php
if(isset($_POST['set']))
{
$location=$_FILES["image"]["name"];
$ti=$_POST['id'];
$des=$_POST['desc'];
$sql=mysqli_query($conn,"insert into news(title,description,date,pic,fromm,status,block)VALUES('$ti','$des',Now(),'$location','$orgorg','$av','$ab')");
if($sql){
echo '<script type="text/javascript">alert("Successful !");</script>';
echo "<script>window.location='../HIDS/newss.php';</script>";
}  
else{
echo '<script type="text/javascript">alert("Unsuccessful");</script>';
}

}
?>