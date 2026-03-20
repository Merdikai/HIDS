<?php
include("connection.php");
if(isset($_GET['ID']))
{
	$user_id=$_GET['ID'];
	$abc="activated";
	$select_status=mysqli_query($conn,"select * from pending where ID='$user_id'");
    while($line = mysqli_fetch_array($select_status)){
     $dbuname=$line['username'];
     $dbpassword=$line['password'];
     $dbposition=$line['position'];
	 $que=$line['questionn'];
     $ans=$line['answerr'];
     $dbid=$line['ID'];     
	 $org=$line['organization'];
	$insert=mysqli_query($conn,"insert into account(username,password,role,ID,org,squestion,sanswer,status) 
	values ('$dbid','$dbid','$dbposition','$dbid','$org','$que','$ans','$abc')");
	$delet=mysqli_query($conn,"DELETE FROM pending WHERE ID='$user_id'");
	if($delet)
	{
		header("Location:pendinglist.php");
	}
	else
	{
		echo mysqli_error();
	}
	}}
?>