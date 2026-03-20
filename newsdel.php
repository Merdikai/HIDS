<?php
include("connection.php");
if(isset($_GET['IDD']))
{
	$user_id=$_GET['IDD'];
	$delet=mysqli_query($conn,"DELETE FROM news WHERE id='$user_id' ");
	if($delet)
	{
		header("Location:newss.php");
	}
	else
	{
		echo mysqli_error();
	}
}
?>