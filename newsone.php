<?php
include("connection.php");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>HIDS</title>
<link href="beauty.css" rel="stylesheet" type="text/css" media="screen"/>
</head>
<body>
<!--Main Content-->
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
			<?php
$result = mysqli_query($conn,"SELECT * FROM news WHERE fromm='Bale Robe general Hospital' AND status='active' AND block='no' ORDER BY date DESC");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td colspan='4' align='center'>";
echo"<font color='red' Size=+3>No News found !</font>";
echo"</td></tr>";
}
while($row = mysqli_fetch_array($result))
  {
$dbid = $row['id'];
$title=$row['title'];
$desc=$row['description'];
$da=$row['date'];
$pi=$row['pic'];
$fr=$row['fromm'];
?>
<tr><td>
<table> <center>
<tr><td><?php echo '<img src="../HIDS/pictures/images'.$row['pic'].'" width="700" height="500">';?></td></tr>
<tr><td><i><font size=+7 color="teal"><u><?php echo $title;?></i></u></td></tr>
<tr><td><font size=7><i><?php echo $desc;?></i><br><br></td></tr>
<tr><td><font size=10>Posted by : <?php echo $fr;?></td></tr>
<tr><td><font size=10>Date: <?php echo $da;?></i></td><br><br><br><br><br><br><br><br></tr></font></center></table>
</tr></td>
<?php
  }
print( "</table>");
?>
			</tbody>
			<br/>

		</div>
</div>
	</div>	</form>
</body>
</html>
