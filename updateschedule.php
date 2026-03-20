<?php
include("connection.php");
if(isset($_GET['IDD']))
{
$user_id=$_GET['IDD'];
$select=mysqli_query($conn,"select * from schedule where sid='$user_id'");
while($row = mysqli_fetch_array($select))
  {
 $docid= $row['ID'];
 $name=$row['docname'];
 $olddate=$row['date'];
 $oldin=$row['entry'];
 $oldout=$row['exitt'];
 
}}
?>
<script type="text/javascript" src="jss/datepicker.js"></script>
	<link href="csss/datepicker.css" rel="stylesheet" type="text/css" />
	<script language="javascript" src="datetimepicker.js"></script>
<form  method='POST'>
<table style="border:1px solid black; border-radius:10px;margin-top:15px;box-shadow:1px 1px 8px black;" width="700px" height="250px" align="center">
<tr><td>
<font color='red'> * </font> <font color='black'>ID :</td>
<td><?php echo $docid ?></td></tr>
<tr><td>
<font color='red'> * </font> <font color='black'>Dr. Name :</td>
<td><?php echo $name ?></td></tr>
<tr><td><font color='red'> * </font><font color='black'>Date :
	</td><td> 
<span style="margin-right: 5px;"  >
 <input type="text" class="w8em format-y-m-d highligssht-days-67 range-low-today" 
 
 placeholder="Date"  required name="datee" id="sd" value=""  readonly 
 
 style="width:180px; margin-left:10px; border: 1px double #CCCCCC; padding:5px 10px;"/></span><br></td></tr>
	<br>
<tr>
<tr><td>
<font color='red'> * </font> <font color='black'>Entry time:</td>
<td>
<select name="entryhour" required>
<option></option>
<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>
<option>6</option>
<option>7</option>
<option>8</option>
<option>9</option>
<option>10</option>
<option>11</option>
<option>12</option>
</select>
<select name="entrymin" required>
<option></option>
<option>00</option>
<option>05</option>
<option>10</option>
<option>15</option>
<option>20</option>
<option>25</option>
<option>30</option>
<option>35</option>
<option>40</option>
<option>45</option>
<option>50</option>
<option>55</option>
</select>
<select name="entrytype" required>
<option></option>
<option>Am</option>
<option>Pm</option>
</select>
</td></tr>
<tr><td>
<font color='red'> * </font> <font color='black'>Exit time :</td>
<td>
<select name="exithour" required>
<option></option>
<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>
<option>6</option>
<option>7</option>
<option>8</option>
<option>9</option>
<option>10</option>
<option>11</option>
<option>12</option>
</select>
<select name="exitmin" required>
<option></option>
<option>00</option>
<option>05</option>
<option>10</option>
<option>15</option>
<option>20</option>
<option>25</option>
<option>30</option>
<option>35</option>
<option>40</option>
<option>45</option>
<option>50</option>
<option>55</option>
</select>
<select name="exittype" required>
<option></option>
<option>Am</option>
<option>Pm</option>
</select></td></tr>
<tr><td colspan="2" align="center"><input type='submit' class="button_example" value='Update' name='update'/>
<input type='reset' class="button_example" value='Clear'/></td></tr>
</form>
</fieldset>
</table>
<?php
if(isset($_POST['update'])){
	$he="Hello Dr. "; 
		$m=", Your schedule on ";
		$ttt=" is changed to";
	$st="no";
$newdatee=$_POST['datee'];
$neweh=$_POST['entryhour'];
$newem=$_POST['entrymin'];
$newet=$_POST['entrytype'];
$newexh=$_POST['exithour'];
$newexm=$_POST['exitmin'];
$newext=$_POST['exittype'];
$nin="$neweh:$newem:$newet";
$nou="$newexh:$newexm:$newext";
$result = mysqli_query($conn,"SELECT * FROM schedule where ID='$docid'and entry='$nin'and exitt='$nou'and date='$newdatee' and status='active'");
if(mysqli_num_rows($result)!=0){
?>
  <script type="text/javascript">
      alert("Dr. <?php echo $name ?>,already have schedule on <?php echo $newdatee." ".$nin." - ".$nou?> ");
  </script>
<?php
}
else if($nin == $nou){
?>
  <script type="text/javascript">
    alert("Entry and Exit time can't be the same !!!");
  </script>
<?php
}
else{
$noti=mysqli_query($conn,"insert into notification(too,message,status,datee) values('$docid','$he $name $m $olddate $oldin - $oldout $ttt $newdatee $nin - $nou','$st',NOW())");
$aaaaa=mysqli_query($conn,"update schedule set entry='$neweh:$newem:$newet',exitt='$newexh:$newexm:$newext',date='$newdatee',status='active' where sid='$user_id'");
	if($aaaaa)
	{
echo '<script type="text/javascript">alert("Successfully Updated !");</script>';
echo "<script>window.location='../HIDS/allschedulelist.php';</script>";
	}
	else
	{
		echo '<script type="text/javascript">alert("Failed to update!");</script>';
		echo "<script>window.location='../HIDS/allschedulelist.php';</script>";
	}}}
?>