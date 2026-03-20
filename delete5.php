<?php
include("connection.php");
if(isset($_GET['IDD']))
{
	$user_id=$_GET['IDD'];
	$he="Hello Dr. ";
		$m=", Your request to change schedule from ";
		$mmm=" to ";
	$mm="is rejected by the Medical Director.";
	$st="no";
	$select_status=mysqli_query($conn,"select * from changeschedule where cid='$user_id'");
	    while($row = mysqli_fetch_array($select_status)){
$dbid = $row['ID'];
$docname=$row['name'];
$fromdate=$row['fromdate'];
$fromentry=$row['fromentry'];
$fromexit=$row['fromexit'];
$todate=$row['todate'];
$toentry=$row['toentry'];
$toexit=$row['toexit'];
$sid = $row['sid'];
$oldd="$fromdate $fromentry - $fromexit";
$neww="$todate $toentry - $toexit";
$noti=mysqli_query($conn,"insert into notification(too,message,status,datee) values('$dbid','$he $docname $m $oldd $mmm $neww $mm','$st',NOW())");
$delet=mysqli_query($conn,"DELETE FROM changeschedule WHERE cid='$user_id' ");
	if($delet)
	{
		header("Location:allrequest.php");
	}
	else
	{
		echo mysqli_error();
	}
	}}
?>