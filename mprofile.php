<?php


// Set theme (light by default)
$currentTheme = $_SESSION['medical_theme'] ?? 'light';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Profile Update</title>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>

<!-- Custom CSS -->
<link rel="stylesheet" href="css/style.css" type="text/css"/>
<link rel="stylesheet" href="css/menu.css" type="text/css"/>

<style>
/* THEMES */
body.light { background:#f4f4f9; color:#333; font-family:'Poppins',sans-serif; }
body.dark  { background:#1e1e1e; color:#f0f0f0; font-family:'Poppins',sans-serif; }

/* Table & container styling */
table { border-radius:20px; margin-top:15px; box-shadow:1px 1px 15px 1px #1e1e1e; }
body.dark table { box-shadow:1px 1px 15px 1px #1e1e1e; }
input[readonly] { background: #1e1e1e; border:1px solid #ccc; }
body.dark input[readonly] { background:#1e1e1e; color:#f0f0f0; border:1px solid #555; color:#f0f0f0; }
.button_example { background-color: #FF6F61; color: white; border:none; padding:8px 20px; border-radius:5px; cursor:pointer; font-weight:500; }
.button_example:hover { background-color:#FF3B30; }
</style>
</head>
<body class="<?php echo $currentTheme; ?>">

<form method="post"><br><br>
<?php
include("connection.php");
//session_start();
$ididid=$_SESSION['mid'];
$orgorg=$_SESSION['mor'];
$usernamee=mysqli_query($conn,"select * from account where ID='$ididid'");
while($j = mysqli_fetch_array($usernamee)) { $username = $j['username']; }

if($orgorg=="Goba referal hospital"){
    $fr=mysqli_query($conn,"select * from gobaref where ID='$ididid'");
    while($j = mysqli_fetch_array($fr)) {
        $ididi = $j['ID'];
        $docdoc=$j['firstname'];
        $dblnae=$j['lastname'];
        $po=$j['position'];
        $spsp=$j['specialization'];
        $natnat=$j['nationality'];
        $ororor=$j['organization'];
    }
    $tableBg = 'white';
    $tableBorder = 'teal';
} else {
    $fr=mysqli_query($conn,"select * from robe where ID='$ididid'");
    while($j = mysqli_fetch_array($fr)) {
        $ididi = $j['ID'];
        $docdoc=$j['firstname'];
        $dblnae=$j['lastname'];
        $po=$j['position'];
        $spsp=$j['specialization'];
        $natnat=$j['nationality'];
        $ororor=$j['organization'];
    }
    $tableBg = 'white';
    $tableBorder = 'black';
}
?>

<center>
<table bgcolor="<?php echo $tableBg; ?>" style="border:1px solid <?php echo $tableBorder; ?>; border-radius:20px;margin-top:15px;box-shadow:8px 15px 8px teal;" width="530px" height="250px">
<tr><td colspan=2><center><img src="pro.png" width="200" height="200"></center></td></tr>
<tr><td>ID : </td><td><input type="text" value="<?php echo $ididi; ?>" readonly></td></tr>
<tr><td>FirstName : </td><td><input type="text" value="<?php echo $docdoc; ?>" readonly></td></tr>
<tr><td>LastName : </td><td><input type="text" value="<?php echo $dblnae; ?>" readonly></td></tr>
<tr><td>Position : </td><td><input type="text" value="<?php echo $po; ?>" readonly></td></tr>
<?php if($orgorg=="Goba referal hospital"){ ?>
<tr><td>Specialization : </td><td><input type="text" value="<?php echo $spsp; ?>" readonly></td></tr>
<?php } ?>
<tr><td>Nationality : </td><td><input type="text" value="<?php echo $natnat; ?>" readonly></td></tr>
<tr><td>Organization : </td><td><input type="text" value="<?php echo $ororor; ?>" readonly></td></tr>
<tr><td>Username : </td><td><input type="text" value="<?php echo $username; ?>" name="uname"></td></tr>
<tr><td></td><td><input type='submit' value='Update'  class="button_example" name='abcd'></td></tr>
</table>
</center>

</form>

<?php
if(isset($_POST['abcd'])){
    $azsx=$_POST['uname'];
    $upup=mysqli_query($conn,"UPDATE account SET username='$azsx' WHERE ID='$ididid'");
    if($upup){
        echo '<script type="text/javascript">alert("Successful !");</script>';
        echo "<script>window.location='../HIDS/mprofilee.php';</script>";
    } else {
        echo '<script type="text/javascript">alert("Unsuccessful !");</script>';
    }
}
?>
</body>
</html>
