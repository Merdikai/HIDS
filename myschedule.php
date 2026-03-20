<?php 
include_once 'connection.php';
//session_start();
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
							Entry Time
						</th>      
						<th>
							Exit Time
						</th>
						
						<th>
							Date
						</th>
												<th>
							SID
						</th>
					</tr>
				</thead>
				<tbody>
			<?php
			$i=$_SESSION['id'];
$result = mysqli_query($conn,"SELECT * FROM schedule where ID='$i' and status='active' ORDER BY date ");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td colspan='7' align='center'>";
echo"<font color='red' Size=+3>No Schedule!</font>";
echo"</td></tr>";
}
while($row = mysqli_fetch_array($result))
  {
$in=$row['entry'];
$out=$row['exitt'];
$date=$row['date'];
$sid=$row['sid'];
?>
<tr>

<td><?php echo $in?></td>	
<td><?php echo $out;?></td>
<td><?php echo $date;?></td>
<td><?php echo $sid;?></td>
<td>			
<a href="docupdateschedulee.php?IDD=<?php echo $row['sid'];?>"> 
<img src="edit.jpg"></a>						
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