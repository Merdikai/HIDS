<?php
include("connection.php");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>HIDS</title>
</head>
<body>
<!--Main Content-->
	<link href="beauty.css" rel="stylesheet" type="text/css" media="screen"/>
<link rel="stylesheet" type="text/css" href="aaa.css" />
<link rel="icon" type="image/png" href="images/logo.png"/>
<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
<link rel="stylesheet" type="text/css" href="css/menu.css" />
 <link href="src/facebox.css" media="screen" rel="stylesheet" type="text/css" />
 <link href="hospital.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="nivo-slider.css" type="text/css" media="screen" />
<link href="date/htmlDatepicker.css" rel="stylesheet" />
 <script src="lib/jquery.js" type="text/javascript"></script>
 <script type="text/javascript" src="js/ddsmoothmenu.js"/>
 <SCRIPT LANGUAGE="JavaScript" src="js/jquery.js"></SCRIPT>
 <SCRIPT LANGUAGE="JavaScript" src="js/script.js"></SCRIPT>
  <script src="src/facebox.js" type="text/javascript"></script>
  <link href="themes/6/js-image-slider.css" rel="stylesheet" type="text/css" />
<tr>
<td valign="top" style="height:430px;width:400px">
<form method="post">
	<div id="container">
		<div class="content" >
			<!--<?php include 'header.php'; ?>--><br/>
			<table class="pbtable"> 
				<thead>
				</thead>
				<tbody>
<tr><td>
<table>
<td><input type="text" name="un" required placeholder="Enter  ID here" required></td></tr>
<tr><td><input align="center" class="button_example"  type="submit" value="Search" name="login"></td></tr>
</table>
</tr></td>
</table>
			</tbody>
			<br/>

		</div>
</div>
	</div>	</form>
</body>
</html>
<?php
if(isset($_POST['login'])){
$id=$_POST['un'];
$b=mysqli_query($conn,"select * from schedule where ID='$id' AND status='active' AND block='no' AND organization='Debre Berhan referal hospital' ORDER BY date");
if(mysqli_num_rows($b)==0){
?><br><br><font size=+90><?php echo "Schedule not found !";?></font><?php
}
else{
?>
<form method="post">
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
while($row = mysqli_fetch_array($b))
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
	<?php
}
}
?>