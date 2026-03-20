<?php
include("connection.php");
if(isset($_GET['IDD']))
{
$user_id=$_GET['IDD'];
$select=mysqli_query($conn,"select * from news where id='$user_id'");
while($row = mysqli_fetch_array($select))
  {
$title=$row['title'];
$desc=$row['description'];
$da=$row['date'];
$pi=$row['pic'];
}}
?>
<script type="text/javascript" src="jss/datepicker.js"></script>
	<link href="csss/datepicker.css" rel="stylesheet" type="text/css" />
	<script language="javascript" src="datetimepicker.js"></script>
<form  enctype="multipart/form-data" class="form-signin" method="post">
<table bgcolor="white" style="border:1px solid black; border-radius:5px;margin-top:15px;box-shadow:1px 1px 8px black;" align="center">
<tr><td>Picture :</td><td><input type="file" name="image" value="<?php  echo $pi  ?>" ></td></tr>
<tr><td>Title :</td><td><input type="text"    name="idd" size='20%' placeholder='Title' value="<?php  echo $title  ?>" /></td></tr>
<tr><td>Description:</td><td><textarea rows=10 cols=50 name="desc" ><?php  echo $desc  ?></textarea></td></tr>
<tr><td><input type='submit' value='Update' class="button_example" name="set"/></td><td><input type='reset' class="button_example" value='Clear'/></td></tr>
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
if(isset($_POST['set'])){
$location=$_FILES["image"]["name"];
$ti=$_POST['idd'];
$des=$_POST['desc'];
$abc=mysql_query("UPDATE news SET title='$ti',description='$des',pic='$location',date=Now() WHERE id='$user_id'");
if(!$abc){
echo '<script type="text/javascript">alert("unsuccessful!");</script>';
}
else{
echo '<script type="text/javascript">alert("Successful!");</script>';
echo "<script>window.location='../HIDS/newss.php';</script>";
}
}
?>