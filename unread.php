<?php 
include_once 'connection.php';
//session_start();
$docid=$_SESSION['id'];
?>
<!DOCTYPE html>
<html>
<head>
	<title>All schedule</title>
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
			<table class="pbtable">
				<thead>
					<tr>
					
						<th>
							Notification
						</th>
					
						<th>
							Date
						</th>    						
					</tr>
				</thead>
				<tbody>
			<?php
			$i=$_SESSION['id'];
			
$result = mysqli_query($conn,"SELECT * FROM notification where too='$docid' and status='no'");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr ><td align='center'colspan=2 >";
echo"<font color='red' Size=+3>No Notification found !</font>";
echo"</td></tr>";
}
while($row = mysqli_fetch_array($result))
  {
$msg=$row['message'];
$nid=$row['nid'];
$da=$row['datee'];
?>
<tr>
<td><?php echo $msg?></td>	
<td><?php echo $da?></td>	
</tr>
<?php
  }
  $chan=mysqli_query($conn,"update notification set status='yes' where too='$docid'");
print( "</table>");
?>
			</tbody>
			<br/>

		</div>
</div>
	</div>	
</body>
</html>