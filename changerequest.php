<?php 
include_once 'connection.php';
//session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>schedule</title>
	<link href="style2.css" rel="stylesheet" type="text/css" media="screen"/>
    <script type="text/javascript">
		function ConfirmDelete(){
			var d = confirm('Do you really want to ignore data?');
			if(d == false){
				return false;
			}
		}

    </script>
</head>
<body >
	<div id="container">
		<div class="content" >
			<!--<?php include 'header.php'; ?>--><br/>
			<table class="pbtable" width="100">
				<thead>
					<tr>
					    <th>
							Dr.ID
						</th>
						<th>
							Dr.Name
						</th>
						<th>
							From
						</th>      
						<th>
							To
						</th>
						
						<th>
							Remark
						</th>
						<th>
							SID
						</th>
					</tr>
				</thead>
				<tbody>
							<?php
							$i=$_SESSION['mor'];
$result = mysqli_query($conn,"SELECT * FROM changeschedule where organization='$i'");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td colspan='9' align='center'>";
echo"<font color='red' Size=+3>No request found !</font>";
echo"</td></tr>";
}
while($row = mysqli_fetch_array($result))
  {
$dbid = $row['ID'];
$docname=$row['name'];
$fromdate=$row['fromdate'];
$fromentry=$row['fromentry'];
$fromexit=$row['fromexit'];
$todate=$row['todate'];
$toentry=$row['toentry'];
$toexit=$row['toexit'];
$re=$row['remark'];
$sid = $row['sid'];
$cid=$row['cid'];
?>
<tr>
<td><?php echo $dbid;?></td>
<td><?php echo $docname;?></td>
<td><?php echo $fromdate."   ".$fromentry." - ".$fromexit?></td>	
<td><?php echo $todate."   ".$toentry." - ".$toexit;?></td>
<td><?php echo $re;?></td>
<td><?php echo $sid;?></td>
<td>
						<a href="approve3.php?IDD=<?php echo $row['cid'];?>" onclick="return confirm('Are you sure you want to Approve ?');"> 
                       			 <img src="tick.png"></a></td>
<td>								 
						<a href="delete5.php?IDD=<?php echo $row['cid'];?>" onclick="return confirm('Are you sure you want to Reject ?');"> 
                       			 <img src="wrong.png"></a>						
						
						</td>
						
								</tr>
<?php
  }
print( "</table>");
?>
			</tbody>
			<br/>

		</div>
</div>
	</div>	
</body>
</html>