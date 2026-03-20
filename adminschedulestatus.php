<?php
include("connection.php");
if(isset($_GET['ID']))
{
	$user_id=$_GET['ID'];
	$select_status=mysqli_query($conn,"select * from schedule where sid='$user_id'");
    while($line = mysqli_fetch_array($select_status)){
     $s=$line['block'];  
if($s=="yes"){	 
$av="no";
	$update=mysqli_query($conn,"update schedule set block='$av' where sid='$user_id'");
	if($update)
	{
		header("Location:adminscheduleall.php");
	}
	else
	{
		echo mysqli_error();
	}
	}
	else if($s=="no"){
	$av="yes";
	$update=mysqli_query($conn,"update schedule set block='$av' where sid='$user_id'");
	if($update)
	{
		header("Location:adminscheduleall.php");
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