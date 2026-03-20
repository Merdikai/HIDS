<?php
include("connection.php");
if(isset($_GET['IDD']))
{
	$user_id=$_GET['IDD'];
	$select_status=mysqli_query($conn,"select * from pending where ID='$user_id'");
	$delet=mysqli_query($conn,"DELETE FROM message WHERE mid='$user_id'");
	if($delet)
	{
		header("Location:admininboxx.php");
	}
	else
	{
		echo mysqli_error();
	}
	}
?>
