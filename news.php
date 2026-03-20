<?php 
include_once 'connection.php';
//session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>News</title>	<link href="style2.css" rel="stylesheet" type="text/css" media="screen"/>
		<script type="text/javascript" src="js/jquery.min.js"></script>
<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
	<link href="style2.css" rel="stylesheet" type="text/css" media="screen"/>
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
</head>
<body ><form method="post">
	<div id="container">
		<div class="content" >
			<!--<?php include 'header.php'; ?>--><br/>
			<table class="pbtable"> 
				<thead>
					<tr>
					<th><input type="checkbox" name="select_all" id="select_all" value=""/></th>   
						<th>
							Title
						</th>
						<th>
							Picture
						</th>      
						<th>
							Description
						</th>          
																		<th>
							Status
						</th>
												<th>
							Block
						</th>
					</tr>
					</tr>
				</thead>
				<tbody>
			<?php
			$i=$_SESSION['mor'];
$result = mysqli_query($conn,"SELECT * FROM news where fromm='$i'");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td colspan='7' align='center'>";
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
$sta=$row['status'];
$staa=$row['block'];
?>
<tr>
<td><input type="checkbox" name="checked_id[]" class="checkbox" value="<?php echo $row['id']; ?>"/></td>
<td><textarea rows=10 cols=50 readonly><?php echo $title;?></textarea></td>
<td><?php echo '<img src="../HIDS/pictures/images'.$row['pic'].'" width="100" height="100">';?></td>	
<td><textarea rows=10 cols=0 readonly><?php echo $desc;?></textarea><br><br>Date : <?php echo $da;?></td>
<td>
<?php
if($sta=="active"){
?>
<a href="newstatus.php?ID=<?php echo $row['id'];?>" onclick="return confirm('Are you sure you want to Approve (<?php echo " ".$fname." "?>)?');"> 
<img src="activate.png"></a>				
</td>
<?php
}
else if($sta=="deactive"){
?>
<a href="newstatus.php?ID=<?php echo $row['id'];?>" onclick="return confirm('Are you sure you want to Approve (<?php echo " ".$fname." "?>)?');"> 
<img src="deactivate.png"></a>				
</td>
<?php
}
?>
</td>
<td>
<?php
if($staa=="no"){
?>
<img src="activate.png"></a>				
</td>
<?php
}
else if($staa=="yes"){
?>
<img src="deactivate.png"></a>				
</td>
<?php
}
?>
</td>
<td>		
<a href="newsupp.php?IDD=<?php echo $row['id'];?>"> 
<img src="edit.jpg"></a>						
<br><br>	
<a href="newsdel.php?IDD=<?php echo $row['id'];?>" onclick="return confirm('Are you sure you want to Delete ?');"> 
<img src="wrong.png"></a>						
</td>
</tr>
<?php
  }
  ?>
   <tr><td><input type="submit" class="button_example" name="del" value="Delete"></td></tr>
  <?php
print( "</table>");
?>
<br><br><center><input type='submit' class="button_example" value='Add' name='add'/></center><br>
			</tbody>
			<br/>

		</div>
</div>
	</div>	</form>
</body>
</html>
<?php
if(isset($_POST['add'])){
echo "<script>window.location='../HIDS/otherinfo.php';</script>";
}
?>
  <?php
if(isset($_POST['del'])){
$box=$_POST['checked_id'];
while(list ($key,$val) = @each ($box)){
$z=mysqli_query($conn,"delete from news where id=$val");
}
echo "<script>window.location='../HIDS/newss.php';</script>";
?>
<script type="text/javascript">
window.location.href=window.location.href;
</script>
<?php
}
?>