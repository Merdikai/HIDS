<?php 
include_once 'connection.php';
//session_start();
$mor=$_SESSION['mor'];

/* ===============================
   THEME (ADDED ONLY)
================================ */
$currentTheme = $_SESSION['medical_theme'] ?? 'light';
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
					$('.checkbox').each(function(){ this.checked = true; });
				}else{
					 $('.checkbox').each(function(){ this.checked = false; });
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

    <!-- ===== THEME CSS ===== -->
    <style>
	body.light{
	    font-family: 'Poppins', sans-serif;
	    background:#f4f4f9;
	    margin:0;
	    color:#333;
	}
	body.dark{
	    font-family: 'Poppins', sans-serif;
	    background:#1e1e1e;
	    margin:0;
	    color:#f0f0f0;
	}

	/* Table */
	.pbtable{
	    width:100%;
	    border-collapse: collapse;
	    margin:20px 0;
	}
	.pbtable th{
	    background:#FF6F61;
	    color:#fff;
	    padding:10px;
	    text-align:center;
	}
	body.dark .pbtable th{ background:#333; }
	.pbtable td{
	    padding:8px;
	    text-align:center;
	    background:#fff;
	}
	body.dark .pbtable td{ background:#2b2b2b; color:#f0f0f0; }

	/* Checkbox column */
	.pbtable th:first-child,
	.pbtable td:first-child{
	    width:20px;
	}

	/* Container */
	#container{ padding:20px; }

	/* Buttons */
	.button_example{
	    background:#FF6F61;
	    border:none;
	    color:#fff;
	    padding:6px 12px;
	    border-radius:5px;
	    cursor:pointer;
	}
	body.dark .button_example{ background:#444; color:#f0f0f0; }
    </style>
</head>

<body class="<?php echo $currentTheme; ?>">

<div id="container">
	<div class="content">
		<!--<?php include 'header.php'; ?>--><br/>
		<form name="alll" method="post">
		<table class="pbtable">
			<thead>
				<tr>
					<th><input type="checkbox" name="select_all" id="select_all" value=""/></th>  
					<th>Notification</th>      
					<th>Date</th>
					<th>Delete</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$result = mysqli_query($conn,"SELECT * FROM notification where too='$mor' and status='yes' ORDER BY datee DESC");
				$count=mysqli_num_rows($result);
				if($count==0){
					echo"<tr><td colspan='4' align='center'>";
					echo"<font color='red' Size=+3>No Notification found !</font>";
					echo"</td></tr>";
				}
				while($row = mysqli_fetch_array($result)){
					$msg=$row['message'];
					$nid=$row['nid'];
					$da=$row['datee'];
				?>
				<tr>
					<td><input type="checkbox" name="checked_id[]" class="checkbox" value="<?php echo $nid; ?>"/></td>
					<td><?php echo $msg?></td>	
					<td><?php echo $da ?></td>	
					<td><a href="medinotidel.php?IDD=<?php echo $nid;?>"><img src="wrong.png"></a></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
		<input type="submit" class="button_example" name="del" value="Delete">
		</form>
	</div>
</div>

<?php
if(isset($_POST['del'])){
	$box=$_POST['checked_id'];
	foreach($box as $val){
		mysqli_query($conn,"delete from notification where nid=$val");
	}
	echo "<script>window.location='../HIDS/medialll.php';</script>";
}
?>
</body>
</html>
