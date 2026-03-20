<?php
include("connection.php");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head runat="server">
<title>HIDS</title>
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
<script type="text/javascript">
    jQuery(document).ready(function($) {
      $('a[rel*=facebox]').facebox({
        loadingImage : 'src/loading.gif',
        closeImage   : 'src/closelabel.png'
      })
    })
  </script>
  <script type="text/javascript">

ddsmoothmenu.init({
	mainmenuid: "top_nav", //menu DIV id
	orientation: 'h', //Horizontal or vertical menu: Set to "h" or "v"
	classname: 'ddsmoothmenu', //class added to menu's outer DIV
	//customtheme: ["#1c5a80", "#18374a"],
	contentsource: "markup" //"markup" or ["container_id", "path_to_menu_file"]
})

</script>
</head>
<body style="background:url(images/bg2.JPG) repeat-x left top;margin-top:20px; ">
<table style="margin-top:30px" id="tabt" align='center'>
<tr>
<th id="thh"><font  size='2'>ID</th>
<th id="thh"><font  size='2'>FirstName</th>
<th id="thh"><font  size='2'>LastName</th>
<th id="thh"><font  size='2'>Organization</th>
<th id="thh"><font  size='2'>Position</th>
</tr>  
<?php
$result = mysqli_query($conn,"SELECT * FROM Pending");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td id='tdd' colspan='7'>";
echo"<font color='red'>No entry!</font>";
echo"</td></tr>";
}
while($row = mysqli_fetch_array($result))
  {
$dbid =$row['ID'];
$fname=$row['Firstname'];
$lname=$row['Lastname'];
$org=$row['organization'];
$pos=$row['position'];
?>
<tr>
<td id="tdd"><?php echo $row['ID'];?></td>
<td id="tdd"><?php echo $fname;?></td>
<td id="tdd"><?php echo $lname?></td>	
<td id="tdd"><?php echo $org;?></td>
<td id="tdd"><?php echo $pos;?></td>
						<td id='tdd'>
						<a href="delete.php?ID=<?php echo $row['ID'];?>" onclick="return confirm('Are you sure you want to Delete(<?php echo $fname?>)?');"> 
                       			 <input type="button" value="Delete"></a>						
						
						</td>
						<td id='tdd'>
						<a href="approve.php?ID=<?php echo $row['ID'];?>" onclick="return confirm('Are you sure you want to Approve(<?php echo $fname?>)?');"> 
                       			 <input type="button" value="Approve"></a>
                        
						
						
						</td>
						
						
		</tr>
<?php
  }
print( "</table>");
?>
<!--End Of Main Content-->
<!--Footer-->
<tr>
<td colspan="2" style="height:50px;text-align:center;" bgcolor="#87CEEB">
<font color="#fff"> Copyright &copy; 2020 Reserved.
</td>
</tr>
<!--End of Footer-->
</body>
</html>