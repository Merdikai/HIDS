<?php
include("connection.php");
if(isset($_GET['IDD']))
{
	$user_id=$_GET['IDD'];
	$select_status=mysqli_query($conn,"select * from pending where ID='$user_id'");
	$delet=mysqli_query($conn,"DELETE FROM notification WHERE nid='$user_id'");
	if($delet)
	{
		header("Location:medialll.php");
	}
	else
	{
		echo mysqli_error();
	}
	}
?>