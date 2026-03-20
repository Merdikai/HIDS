<?php


// Protect page
if(!isset($_SESSION['aid'])){
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit;
}
$aid = $_SESSION['aid'];

// ==============================
// THEME SUPPORT
// ==============================
$currentTheme = $_SESSION['admin_theme'] ?? 'light';

include("connection.php");

// Fetch current user info
$stmt = $conn->prepare("SELECT username, password FROM account WHERE ID=?");
$stmt->bind_param("i", $aid);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

$username = $user['username'];
$pass = $user['password'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Password</title>
<link rel="icon" type="image/png" href="images/logo.png"/>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>

<script src="lib/jquery.js"></script>

<style>
body { font-family: 'Poppins', sans-serif; margin:0; background:#f4f7fb; }

/* DARK THEME */
body.dark { background:#1e1e1e; color:#f0f0f0; }

/* Form container */
.password-container {
    max-width:500px;
    margin:50px auto;
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}
body.dark .password-container { background:#2b2b2b; color:#f0f0f0; }

.password-container img { display:block; margin:0 auto 20px; }

.password-container label { font-weight:500; }
.password-container input { margin-bottom:15px; }

.button_example {
    width:100%;
    padding:10px;
    border:none;
    border-radius:8px;
    background:#0074D9;
    color:#fff;
    font-weight:500;
    cursor:pointer;
    transition: background 0.2s;
}
.button_example:hover { background:#005bb5; }

body.dark .button_example { background:#00aaff; color:#000; }
body.dark .button_example:hover { background:#0088cc; }
</style>
</head>

<body class="<?php echo $currentTheme; ?>">

<div class="password-container">
    <form method="post">
        <img src="ps.png" width="150" height="150" alt="Password Icon">
        
        <label for="oldpass">Old Password:</label>
        <input type="password" class="form-control" name="oldpass" id="oldpass" required>

        <label for="newpass">New Password:</label>
        <input type="password" class="form-control" name="newpass" id="newpass" required>

        <label for="confnew">Confirm New Password:</label>
        <input type="password" class="form-control" name="confnew" id="confnew" required>

        <input type="submit" class="button_example" value="Update" name="abcd">
    </form>
</div>

<?php
if(isset($_POST['abcd'])){
    $old = $_POST['oldpass'];
    $new = $_POST['newpass'];
    $conf = $_POST['confnew'];

    if($pass !== $old){
        echo '<script>alert("Incorrect password!");</script>';
    } else if($new !== $conf){
        echo '<script>alert("Passwords do not match!");</script>';
    } else {
        $stmt = $conn->prepare("UPDATE account SET password=? WHERE ID=?");
        $stmt->bind_param("si", $new, $aid);
        if($stmt->execute()){
            echo '<script>alert("Password updated successfully!"); window.location.href="adminchangepass.php";</script>';
        } else {
            echo '<script>alert("Update failed!");</script>';
        }
        $stmt->close();
    }
}
?>
</body>
</html>
