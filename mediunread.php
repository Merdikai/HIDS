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

	<!-- Theme CSS -->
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

	/* Container */
	#container{ padding:20px; }

	/* Buttons / confirm */
	</style>

	<script type="text/javascript">
	function ConfirmDelete(){
		var d = confirm('Do you really want to ignore data?');
		if(d == false){
			return false;
		}
	}
	</script>

</head>
<body class="<?php echo $currentTheme; ?>">

	<div id="container">
		<div class="content" >
			<!--<?php include 'header.php'; ?>--><br/>
			<table class="pbtable">
				<thead>
					<tr>
						<th>Notification</th>      
						<th>Date</th>  
					</tr>
				</thead>
				<tbody>
			<?php
			$i=$_SESSION['mid'];
			$result = mysqli_query($conn,"SELECT * FROM notification where too='$mor' and status='no' ORDER BY datee DESC");
			$count=mysqli_num_rows($result);
			if($count==0)
			{
				echo"<tr><td align='center' colspan=2>";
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
				<td><?php echo $msg?></td>	
				<td><?php echo $da?></td>	
			</tr>
			<?php
			}
			$chan=mysqli_query($conn,"update notification set status='yes' where too='$mor'");
			?>
			</tbody>
			</table>
			<br/>
		</div>
	</div>

</body>
</html>
