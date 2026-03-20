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
							Dr.Name
						</th>
						<th>
							Entry
						</th>      
						<th>
							Exit
						</th>
						
						<th>
							Date
						</th>
						<th>
							Specialization
						</th>
						<th>
							Citizen
						</th>
					</tr>
					</tr>
				</thead>
				<tbody>
			<?php
$result = mysqli_query($conn,"SELECT * FROM schedule ORDER BY specialization");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td colspan='9' align='center'>";
echo"<font color='red' Size=+3>No Schedule!</font>";
echo"</td></tr>";
}
while($row = mysqli_fetch_array($result))
  {
$dbid = $row['ID'];
$docname=$row['docname'];
$in=$row['entry'];
$out=$row['exitt'];
$date=$row['date'];
$spe = $row['specialization'];
$nat=$row['nationality'];
$org=$row['organization'];
$sid=$row['sid'];
$sta=$row['status'];
$staa=$row['block'];
?>
<tr>
<td><?php echo $docname;?></td>
<td><?php echo $in?></td>	
<td><?php echo $out;?></td>
<td><?php echo $date;?></td>
<td><?php echo $spe;?></td>
<td><?php echo $nat?></td>	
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