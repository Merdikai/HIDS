<?php
include("connection.php");
if(isset($_GET['IDD']))
{
	$user_id=$_GET['IDD'];
	$delet=mysqli_query($conn,"DELETE FROM schedule WHERE sid='$user_id' ");
	if($delet)
	{
		header("Location:adminscheduleall.php");
	}
	else
	{
		echo mysqli_error();
	}
}
?>