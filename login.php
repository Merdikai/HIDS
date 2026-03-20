<?php
include("connection.php");
session_start();

// Clear old sessions
unset($_SESSION['SESS_MEMBER_ID'], $_SESSION['SESS_ROLE'], $_SESSION['SESS_USERNAME'], 
      $_SESSION['aid'], $_SESSION['id'], $_SESSION['mid'], $_SESSION['mor'], 
      $_SESSION['uid'], $_SESSION['name']);

if(isset($_POST['login'])) {
    $role  = trim($_POST['role']);
    $uname = trim($_POST['un']);
    $pass  = trim($_POST['pass']);

    $stmt = $conn->prepare("SELECT * FROM account WHERE username=? AND role=? LIMIT 1");
    $stmt->bind_param("ss", $uname, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 0){
        echo '<script>alert("Incorrect Username / Password / Role!");</script>';
    } else {
        $row = $result->fetch_assoc();
        $db_pass = $row['password']; // password from DB
        $r       = $row['role'];

        // Try password_verify first (for hashed passwords)
        $password_ok = false;
        if(password_verify($pass, $db_pass)){
            $password_ok = true;
        } 
        // Fallback: plain text comparison
        elseif($pass === $db_pass){
            $password_ok = true;
        }

        if(!$password_ok){
            echo '<script>alert("Incorrect Username / Password / Role!");</script>';
        } else {
            $u  = $row['username'];
            $o  = $row['ID'];
            $or = $row['org'];
            $st = $row['status'];

            if($st !== "activated"){
                echo '<script>alert("Your account is deactivated!");</script>';
            } else {
                $_SESSION['SESS_MEMBER_ID'] = $o;
                $_SESSION['SESS_ROLE']      = $r;
                $_SESSION['SESS_USERNAME']  = $u;
                $_SESSION['name']           = $u;

                if($r === "Administrator"){
                    $_SESSION['aid'] = $o;
                    header("Location: adminhome.php");
                    exit();
                } elseif($r === "Doctor"){
                    $_SESSION['id'] = $o;
                    $_SESSION['or'] = $or;
                    header("Location: doctor.php");
                    exit();
                } elseif($r === "Medical director"){
                    $_SESSION['mid'] = $o;
                    $_SESSION['mor'] = $or;
                    header("Location: medical.php");
                    exit();
                } elseif($r === "User"){
                    $_SESSION['uid'] = $o;
                    header("Location: userhome.php");
                    exit();
                }
            }
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="icon" type="image/jpg" href="images/logof.jpg"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body { font-family: 'Poppins', sans-serif; background: #f4f7fb; }
/* Navbar */
.navbar { background: #003B73; }
.navbar-brand { font-weight: 600; }
.navbar .nav-link { color: #fff; }
.navbar .nav-link.active { color: #00bfff; }
/* Hero */
.hero { background: linear-gradient(135deg, #003B73, #0074D9); color: white; text-align: center; padding: 50px 0; margin-bottom: 40px; }
.hero img { width: 180px; margin-bottom: 20px; }
/* Login Card */
.login-card { background: white; padding: 30px; border-radius: 16px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
.btn-success { background: #0074D9; border: none; }
.btn-success:hover { background: #005bb5; }
/* Footer */
footer { background: #003B73; color: white; padding: 18px; text-align: center; margin-top: 60px; }
</style>
</head>

<body>

<!-- NAVIGATION -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">HIDS</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div id="menu" class="collapse navbar-collapse">
    <ul class="navbar-nav ms-auto">

<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
<li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
<li class="nav-item"><a class="nav-link" href="help.php">Help</a></li>
<li class="nav-item"><a class="nav-link" href="indexnews.php">News</a></li>
<li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
<li class="nav-item"><a class="nav-link active" href="login.php">Login</a></li>
<ul >
<li class="nav-item"><a class="nav-link " href="MLFuture.php">Future</a></li>

</ul>

</ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
    <img src="lo.png" alt="Login">
    <h1>User Login</h1>
    <p>Access your account</p>
</section>

<!-- LOGIN FORM -->
<div class="container">
    <div class="col-lg-5 mx-auto">
        <div class="login-card">
            <form method="post" action="login.php">

                <div class="mb-3">
                    <label class="form-label">Account Type</label>
                    <select name="role" class="form-select" required>
                        <option value="">Select account type...</option>
                        <option>Administrator</option>
                        <option>Doctor</option>
                        <option>Medical director</option>
                        <option>User</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="un" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="pass" class="form-control" required>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" name="login" class="btn btn-success btn-lg">Login</button>
                </div>

                <div class="text-center mt-3">
                    <a href="forget.php">Forgot password?</a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
