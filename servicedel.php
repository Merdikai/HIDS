<?php
include("connection.php");
if(isset($_GET['IDD']))
{
	$user_id=$_GET['IDD'];
	$delet=mysqli_query($conn,"DELETE FROM service WHERE id='$user_id' ");
	if($delet)
	{
		header("Location:medicalserviceall.php");
	}
	else
	{
		echo mysqli_error();
	}
}
?>