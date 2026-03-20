<?php
include("connection.php");
//session_start();
$ididid=$_SESSION['mid'];
$orgorg=$_SESSION['mor'];
$oi=mysqli_query($conn,"select * from account where ID='$ididid'");
while($j = mysqli_fetch_array($oi)) {
    $username = $j['username'];
    $pass     = $j['password'];
}

// Add theme variable
$currentTheme = $_SESSION['medical_theme'] ?? 'light';
?>
<html>
<body class="<?php echo $currentTheme; ?>">

<style>
/* Light/Dark Theme Support */
body.light { background:#f4f4f9; color:#333; }
body.dark  { background:#1e1e1e; color:#f0f0f0; }

/* Optional: style table text color for dark theme */
body.dark table { color:#f0f0f0; }
body.dark a { color:#FF9472; }
body.dark input { background:#333; color:#f0f0f0; border:1px solid #555; }
</style>

<form method='POST'>
<table bgcolor="white" style="border:1px solid teal; border-radius:20px;margin-top:15px;box-shadow:1px 1px 15px 1px teal;" width="530px" height="250px" align="center">
<tr><td colspan=2><center><img src="ps.png" width="200" height="200"></center></td></tr>
<tr>
<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Old password :</td>
<td><input type="password" name="oldpass" required></td>
</tr>
<tr>
<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;New password :</td>
<td><input type="password" name="newpass" required></td>
</tr>
<tr>
<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Confirm new password :</td>
<td><input type="password" name="confnew" required></td>
</tr>
<tr>
<td></td>
<td><input type="submit" class="button_example" name="uppa" value="Change"></td>
</tr>
<tr>
<td><a href="csecc.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;change security Q&A ?</a></td>
<td></td>
</tr>
</table>
</form>

<?php
if(isset($_POST['uppa'])){
    $old=$_POST['oldpass'];
    $new=$_POST['newpass'];
    $neww=$_POST['confnew'];

    if($pass != $old){
        echo '<script>alert("Incorrect password !");</script>';
    }
    else if($new != $neww){
        echo '<script>alert("Password not much !");</script>';
    }
    else if($pass == $old && $new == $neww){
        $upup=mysqli_query($conn,"UPDATE account SET password='$new' WHERE ID='$ididid'");
        if($upup){
            echo '<script>alert("Successfull!");</script>';
            echo "<script>window.location='../HIDS/medchangepasss.php';</script>";
        }
        else{
            echo '<script>alert("UnSuccessfull!");</script>';
        }
    }
}
?>
</body>
</html>
