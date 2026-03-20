<?php
include("connection.php");
if(isset($_GET['ID']))
{
	$user_id=$_GET['ID'];
	
	$select_status=mysqli_query($conn,"select * from pending where ID='$user_id'");
	while($row=mysqli_fetch_object($select_status))
	{
		$st=$row->user_id;
	

	$delet=mysqli_query($conn,"DELETE FROM pending WHERE ID='$user_id' ");
	if($delet)
	{
		header("Location:pendinglist.php");
	}
	else
	{
		echo mysqli_error();
	}
	}
}
?>