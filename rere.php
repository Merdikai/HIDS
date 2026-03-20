<?php 
include_once 'connection.php';
//session_start();
$mor=$_SESSION['mor'];
if($mor=='General hospital'){
$re="robe";
}
else if($mor=='Referal Hospital'){
$re="gobaref";
}
else{
echo "None";
}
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
<body >
	<div id="container">
		<div class="content" >
			<!--<?php include 'header.php'; ?>--><br/>
			<table class="pbtable"><form name="alll" method="post">
				<thead>
					<tr>
					<th style='width:20px'><input type="checkbox" name="select_all" id="select_all" value=""/></th>  
						<th>
							Name
						</th>      
							<th>
							Feedback
						</th> 
												<th>
							Date
						</th>
						<th>
							Email
						</th>
					</tr>
				</thead>
				<tbody>
			<?php
$result = mysqli_query($conn,"SELECT * FROM feed where too='$re' ORDER BY date DESC");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td colspan='5' align='center'>";
echo"<font color='red' Size=+3>No Feedback found !</font>";
echo"</td></tr>";
}
while($row = mysqli_fetch_array($result))
  {
$name=$row['name'];
$msg=$row['msg'];
$email=$row['email'];
$datee=$row['date'];
$fid=$row['id'];
?>
<tr>
<td><input type="checkbox" name="checked_id[]" class="checkbox" value="<?php echo $row['id']; ?>"/></td>
<td><?php echo $name ?></td>	
<td><?php echo $msg?></td>	
<td><?php echo $datee ?></td>	
<td><?php echo $email?></td>	

<td>			
<a href="feeddel.php?id=<?php echo $row['id'];?>"> 
<img src="wrong.png"></a></td>
</tr>

<?php
  }
?>
 <tr><td><input type="submit" class="button_example" name="del" value="Delete"></td></tr>
 </table>
			</tbody>
			<br/>

		</div>
</div>
	</div>	
</body>
  <?php
if(isset($_POST['del'])){
$box=$_POST['checked_id'];
while(list ($key,$val) = @each ($box)){
$z=mysqli_query($conn,"delete from feed where id=$val");
}
echo "<script>window.location='../HIDS/report.php';</script>";
?>
<script type="text/javascript">
window.location.href=window.location.href;
</script>
<?php
}
?>
</html>