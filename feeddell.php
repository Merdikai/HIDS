<?php
include("connection.php");
if(isset($_GET['id']))
{
	$user_id=$_GET['id'];
	$delet=mysqli_query($conn,"DELETE FROM feed WHERE id='$user_id'");
	if($delet)
	{
		header("Location:systemfeed.php");
	}
	else
	{
		echo mysqli_error();
	}
	}
?>