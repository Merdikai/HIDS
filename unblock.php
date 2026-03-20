<?php
include("connection.php");
session_start();
$oror=$_SESSION['mor'];
$pre1="ID: ";
$pre2="Usernamme: ";
$pre4="Position: ";
$pre5="Organization: ";
if(isset($_GET['ID']))
{
	$user_id=$_GET['ID'];
	
	$select_status=mysqli_query($conn,"select * from account where ID='$user_id'");
    while($line = mysqli_fetch_array($select_status)){
$s=$line['status'];  
$username=$line['username'];
$role=$line['role'];
$org=$line['org']; 
$abc="Unblock";
$a=mysqli_query($conn,"INSERT INTO report(type,sender,description,Date) VALUES
('$abc','$oror','$pre1 $user_id \n $pre2 $username \n $pre4 $role \n $pre5 $org ',NOW())");
	if($a)
	{
		header("Location:statusreport.php");
	}
	else
	{
		echo mysqli_error();
}
}
	
	
	}
?>