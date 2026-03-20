<?php 
include_once 'connection.php';
			$a="General Hospital ";
			$b="Addis Abeba referal hospital";
//session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>All schedule</title>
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
<body ><form method="post">
	<div id="container">
		<div class="content" >
			<!--<?php include 'header.php'; ?>--><br/>
			<table class="pbtable"> 
				<thead>
					<tr>
					<th style='width:20px'><input type="checkbox" name="select_all" id="select_all" value=""/></th>  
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
							Spe.
						</th>
						<th>
							Citizen
						</th>
						<th>
							Hospital
							</th>
													<th>
							Block
						</th>
					</tr>
					</tr>
				</thead>
				<tbody>
			<?php
$result = mysqli_query($conn,"SELECT * FROM schedule where organization='$a' ORDER BY date");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td colspan='9' align='center'>";
echo"<font color='red' Size=+3>No Schedule found from $a!</font>";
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
<td><input type="checkbox" name="checked_id[]" class="checkbox" value="<?php echo $row['sid']; ?>"/></td>
<td><?php echo $docname;?></td>
<td><?php echo $in?></td>	
<td><?php echo $out;?></td>
<td><?php echo $date;?></td>
<td><?php echo $spe;?></td>
<td><?php echo $nat;?></td>	
<td><?php echo $org;?></td>
<td><?php
if($staa=="no"){
?>
<a href="adminschedulestatus.php?ID=<?php echo $row['sid'];?>"> 
<img src="images/activate.png"></a>				
</td>
<?php
}
else if($staa=="yes"){
?>
<a href="adminschedulestatus.php?ID=<?php echo $row['sid'];?>"> 
<img src="images/deactivate.png"></a>				
</td>
<?php
}
?>
<td>			
<a href="adminscheduledel.php?IDD=<?php echo $row['sid'];?>" onclick="return confirm('Are you sure you want to Delete ?');"> 
<img src="images/wrong.png"></a>						
</td>
</tr>
<?php
  }
      ?>
   <tr><td><input type="submit" class="button_example" name="del" value="Delete"></td></tr>
  <?php
print( "</table>");
?>
<br><br><br><br>
<table class="pbtable"> 
				<thead>
					<tr>
					<th style='width:20px'><input type="checkbox" name="select_all" id="select_all" value=""/></th>  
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
							Spe.
						</th>
						<th>
							Citizen
						</th>
						<th>
							Hospital
							</th>
													<th>
							Block
						</th>
					</tr>
					</tr>
				</thead>
				<tbody>
			<?php
$result = mysqli_query($conn,"SELECT * FROM schedule where organization='$b' ORDER BY date");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td colspan='9' align='center'>";
echo"<font color='red' Size=+3>No Schedule found from $b!</font>";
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
<td><input type="checkbox" name="checked_id[]" class="checkbox" value="<?php echo $row['sid']; ?>"/></td>
<td><?php echo $docname;?></td>
<td><?php echo $in?></td>	
<td><?php echo $out;?></td>
<td><?php echo $date;?></td>
<td><?php echo $spe;?></td>
<td><?php echo $nat;?></td>	
<td><?php echo $org;?></td>
<td><?php
if($staa=="no"){
?>
<a href="adminschedulestatus.php?ID=<?php echo $row['sid'];?>"> 
<img src="images/activate.png"></a>				
</td>
<?php
}
else if($staa=="yes"){
?>
<a href="adminschedulestatus.php?ID=<?php echo $row['sid'];?>"> 
<img src="images/deactivate.png"></a>				
</td>
<?php
}
?>
<td>			
<a href="adminscheduledel.php?IDD=<?php echo $row['sid'];?>" onclick="return confirm('Are you sure you want to Delete ?');"> 
<img src="images/wrong.png"></a>						
</td>
</tr>
<?php
  }
      ?>
   <tr><td><input type="submit" class="button_example" name="del" value="Delete"></td></tr>
  <?php
print( "</table>");
?>
			</tbody>
			<br/>

		</div>
</div>
	</div>	
</body>
</html>
  <?php
if(isset($_POST['del'])){
$box=$_POST['checked_id'];
while(list ($key,$val) = @each ($box)){
$z=mysqli_query($conn,"delete from schedule where sid=$val");
}
echo "<script>window.location='../HIDS/adminscheduleall.php';</script>";
?>
<script type="text/javascript">
window.location.href=window.location.href;
</script>
<?php
}
?>