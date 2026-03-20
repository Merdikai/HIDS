<?php 
include 'db_connect.php';
session_start();
$serser=$_SESSION['ididid'];
?>
<!DOCTYPE html>
<html>
<head>
	<title>All schedule</title>
	<link href="beauty.css" rel="stylesheet" type="text/css" media="screen"/>
</head>
<body ><form method="post">
	<div id="container">
		<div class="content" >
			<!--<?php include 'header.php'; ?>--><br/>
			<table class="pbtable"> 
				<thead>
					<tr>
						<th>
							<font size=+2>Dr.Name
						</th>
						<th>
							<font size=+2>Entry
						</th>      
						<th>
							<font size=+2>Exit
						</th>
						
						<th>
							<font size=+2>Date
						</th>
						<th>
							<font size=+2>Spe.
						</th>
						<th>
							<font size=+2>Citizen
						</th>
						<th>
							<font size=+2>Hospital
					</tr>
					</tr>
				</thead>
				<tbody>
			<?php

$result = mysql_query("SELECT * FROM schedule WHERE ID='$serser'");
$count=mysql_num_rows($result);
if($count==0)
{
	echo"<tr><td colspan='9' align='center'>";
echo"<font color='red' Size=+3>No Schedule found!</font>";
echo"</td></tr>";
}
while($row = mysql_fetch_array($result))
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
<td><font size=+2><?php echo $docname;?></td>
<td><font size=+2><?php echo $in?></td>	
<td><font size=+2><?php echo $out;?></td>
<td><font size=+2><?php echo $date;?></td>
<td><font size=+2><?php echo $spe;?></td>
<td><font size=+2><?php echo $nat;?></td>	
<td><font size=+2><?php echo $org;?></td>
</tr>
  <?php
  }
print( "</table>");
?>
			</tbody>

		</div>
</div>
	</div>	
</body>
</html>