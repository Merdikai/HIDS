<?php 
include_once 'connection.php';
session_start();
$mor=$_SESSION['mor'];
?>
<!DOCTYPE html>
<html>
<head>
	<title>Block report</title>
	<link href="style2.css" rel="stylesheet" type="text/css" media="screen"/>
		<script type="text/javascript" src="js/jquery.min.js"></script>
<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
    <script type="text/javascript">
		function ConfirmDelete(){
			var d = confirm('Do you really want to ignore data?');
			if(d == false){
				return false;
			}
		}

    </script>
	<script type="text/javascript">
function delete_confirm(){
	var result = confirm("Are you sure to delete?");
	if(result){
		return true;
	}else{
		return false;
	}
}

$(document).ready(function(){
    $('#select_all').on('click',function(){
        if(this.checked){
            $('.checkbox').each(function(){
                this.checked = true;
            });
        }else{
             $('.checkbox').each(function(){
                this.checked = false;
            });
        }
    });
	
	$('.checkbox').on('click',function(){
		if($('.checkbox:checked').length == $('.checkbox').length){
			$('#select_all').prop('checked',true);
		}else{
			$('#select_all').prop('checked',false);
		}
	});
});
</script>
    <script type="text/javascript">
		function ConfirmDelete(){
			var d = confirm('Do you really want to ignore data?');
			if(d == false){
				return false;
			}
		}

    </script>
</head>
<body ><table bgcolor="bluegreen" align="center" style="border:1px 1px 1px 1px solid teal; border-radius:25px;margin-top:15px;box-shadow:1px 10px 10px 12px teal;" width="800px" height="750px">
<tr><td>
<?php include("medicalmenu.php");?>
</td></tr>
<tr>
<td valign="top" style="height:430px;width:400px">
	&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
		&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp

	<div class="dropdown">
<button class="dropbtn">New report</button>
      <div class="dropdown-content" >
	
	<a href="newaccreport.php" >New account</a></li>
        <a href="blockreport.php" >Block / Unblock</a></li>	
		<a href="removereport.php" >Remove </a></li>
      </div>
    </div>
	<div id="container">
		<div class="content" >
			<!--<?php include 'header.php'; ?>--><br/>
			<table class="pbtable"><form name="alll" method="post">
				<thead>
					<tr>
					    <th>
							Username
						</th>
						<th>
							Position
						</th>      
						<th>
							ID
						</th>
						<th>
						Block
						</th>
					</tr>
				</thead>
				<tbody>
			<?php
$result = mysqli_query($conn,"SELECT * FROM account where org='$mor' and role='Doctor'");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td colspan='4' align='center'>";
echo"<font color='red' Size=+3>No Notification found !</font>";
echo"</td></tr>";
}
while($row = mysqli_fetch_array($result))
  {
$msg=$row['ID'];
$user=$row['username'];
$ro=$row['role'];
$sta=$row['status'];
?>
<tr>
<td><?php echo $user?></td>	
<td><?php echo $ro ?></td>	
<td><?php echo $msg ?></td>	
<td><a href="block.php?ID=<?php echo $row['ID'];?>" > 
<img src="deactivate.png"> Block</a>				
</td><td>
<a href="unblock.php?ID=<?php echo $row['ID'];?>"> 
<img src="activate.png">Unblock</a>				
</td>
</tr>

<?php
  }
?>
 </table>
			</tbody>
			<br/>

		</div>
</div>
	</div>	
	</td></tr>
	<tr>
<td colspan="2" style="height:50px;text-align:center;" bgcolor="teal">
<font color="white"> Copyright &copy; 2020 Reserved.
</td>
</tr></table>
</body>
  <?php
if(isset($_POST['del'])){
$box=$_POST['checked_id'];
while(list ($key,$val) = @each ($box)){
$z=mysqli_query($conn,"delete from notification where nid=$val");
}
echo "<script>window.location='../HIDS/blockreport.php';</script>";
?>
<script type="text/javascript">
window.location.href=window.location.href;
</script>
<?php
}
?>
</html>