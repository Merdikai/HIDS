<?php
include("connection.php");
if(isset($_GET['ID']))
{
	$user_id=$_GET['ID'];
	$abc="activated";
	$select_status=mysqli_query($conn,"select * from account where ID='$user_id'");
    while($line = mysqli_fetch_array($select_status)){
     $s=$line['status'];  
if($s=="activated"){	 
$av="deactivated";
	$update=mysqli_query($conn,"update account set status='$av' where ID='$user_id'");
	if($update)
	{
		header("Location:all.php");
	}
	else
	{
		echo mysqli_error();
	}
	}
	else if($s=="deactivated"){
	$av="activated";
	$update=mysqli_query($conn,"update account set status='$av' where ID='$user_id'");
	if($update)
	{
		header("Location:all.php");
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