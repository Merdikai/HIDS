<?php
include("connection.php");
if(isset($_GET['ID']))
{
	$user_id=$_GET['ID'];
	$abc="activated";
	$select_status=mysqli_query($conn,"select * from news where id='$user_id'");
    while($line = mysqli_fetch_array($select_status)){
     $s=$line['status'];  
if($s=="active"){	 
$av="deactive";
	$update=mysqli_query($conn,"update news set status='$av' where id='$user_id'");
	if($update)
	{
		header("Location:newss.php");
	}
	else
	{
		echo mysqli_error();
	}
	}
	else if($s=="deactive"){
	$av="active";
	$update=mysqli_query($conn,"update news set status='$av' where id='$user_id'");
	if($update)
	{
		header("Location:newss.php");
	}
	else
	{
		echo mysqli_error();
	}
	}
	else{
	echo '<script type="text/javascript">alert("error !!!");</script>';
	}
	
	}
	
	
	}
?>