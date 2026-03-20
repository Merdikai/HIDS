<?php 
include_once 'connection.php';
			$a="general Hospital";
			//$b="Debre Berhan referal hospital";
//session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>All schedule</title>
	<link href="beauty.css" rel="stylesheet" type="text/css" media="screen"/>
		<script type="text/javascript" src="js/jquery.min.js"></script>
			<link href="beauty.css" rel="stylesheet" type="text/css" media="screen"/>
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
$result = mysqli_query($conn,"SELECT * FROM schedule where organization='$a' AND block='no' and status='active' ORDER BY date");
$count=mysqli_num_rows($result);
if($count==0)
{
	echo"<tr><td colspan='9' align='center'>";
echo"<font color='red' Size=+3>No Schedule found!</font>";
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