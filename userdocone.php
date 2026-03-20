<?php 
include_once 'connection.php';
			$a="general Hospital";
			//$b="Debre Berhan referal hospital";
//session_start();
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
							<font size=+2>ID
						</th>
						<th>
							<font size=+2>Firstname
						</th>
						<th>
							<font size=+2>Lastname
						</th>      
						<th>
							<font size=+2>Specialization
						</th>
						
						<th>
							<font size=+2>Nationality
						</th>
						<th>
							<font size=+2>Hospital
						</th>
					</tr>
				</thead>
				<tbody>
			<?php
$result = mysqli_query($conn,"SELECT * FROM robe where status='active' and position='Doctor'");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td colspan='9' align='center'>";
echo"<font color='red' Size=+3>No Doctor found!</font>";
echo"</td></tr>";
}
while($row = mysqli_fetch_array($result))
  {
$dbid = $row['ID'];
$firstname=$row['firstname'];
$lastname=$row['lastname'];
$spe = $row['specialization'];
$nat=$row['nationality'];
$org=$row['organization'];
?>
<tr>
<td><font size=+2><?php echo $dbid;?></td>
<td><font size=+2><?php echo $firstname?></td>	
<td><font size=+2><?php echo $lastname;?></td>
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