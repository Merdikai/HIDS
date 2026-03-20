<?php 
include_once 'connection.php';
//session_start();
$aid=$_SESSION['aid'];
?>
<!DOCTYPE html>
<html>
<head>
	<title>All schedule</title>
<link href="style2.css" rel="stylesheet" type="text/css" media="screen"/>
	<script type="text/javascript" src="js/jquery.min.js"></script>
<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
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
			<table class="pbtable"><form name="alll" method="post">
				<thead>
					<tr>
						<th style='width:20px'><input type="checkbox" name="select_all" id="select_all" value=""/></th> 
						<th>
							Notification
						</th>      
									<th>
							Date
						</th>   
					</tr>
				</thead>
				<tbody>
			<?php
			$i=$_SESSION['aid'];
			
$result = mysqli_query($conn,"SELECT * FROM notification where too='$aid' and status='no'");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td align='center' colspan=3>";
echo"<font color='red' Size=+3>No Notification found !</font>";
echo"</td></tr>";
}
while($row = mysqli_fetch_array($result))
  {
$msg=$row['message'];
$nid=$row['nid'];
$da=$row['datee'];
?>
<tr>
<td><input type="checkbox" name="checked_id[]" class="checkbox" value="<?php echo $row['nid']; ?>"/></td>
<td><?php echo $msg?></td>	
<td><?php echo $da?></td>	
</tr>
<?php
  }
    ?>
      <tr><td><input type="submit" class="button_example" name="del" value="Delete"></td></tr>
  <?php
  $chan=mysqli_query($conn,"update notification set status='yes' where too='$aid'");
print( "</table>");
?>
			</tbody>
			<br/>

		</div>
</div>
	</div>	
  <?php
if(isset($_POST['del'])){
$box=$_POST['checked_id'];
while(list ($key,$val) = @each ($box)){
$z=mysqli_query($conn,"delete from notification where nid=$val");
}
echo "<script>window.location='../HIDS/adminunreadd.php';</script>";
?>
<script type="text/javascript">
window.location.href=window.location.href;
</script>
<?php
}
?>
</form></body>
</html>