<?php
include("connection.php");
if(isset($_GET['IDD']))
{
	$user_id=$_GET['IDD'];
	$he="Hello Dr. ";
		$m=", Your schedule request for ";
	$mm="is approved by the Medical Director.";
	$st="no";
	$blo="no";
	$select_status=mysqli_query($conn,"select * from pendingschedule where sid='$user_id'");
    while($row = mysqli_fetch_array($select_status)){
$dbid =$row['ID'];
$docname=$row['docname'];
$in=$row['entry'];
$out=$row['exitt'];
$date=$row['date'];
$spe = $row['specialization'];
$nat=$row['nationality'];
$org=$row['organization'];
$sid=$row['sid'];    
}
	$query=mysqli_query($conn,"insert into schedule(ID,docname,entry,exitt,date,specialization,nationality,organization,sid,status,block)values
	('$dbid','$docname','$in','$out','$date','$spe','$nat','$org','$sid','active','$blo')");
	$noti=mysqli_query($conn,"insert into notification(too,message,status,datee) values('$dbid','$he.$docname.$m.$date .$in .$out .$mm','$st',NOW())");
	$delet=mysqli_query($conn,"DELETE FROM pendingschedule WHERE sid='$user_id'");
	if($delet&&$noti)
	{
		header("Location:pendingschedulelist.php");
	}
	else
	{
		echo mysqli_error();
	}
	}
?>