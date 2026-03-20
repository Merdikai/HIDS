<?php
include("connection.php");

if(isset($_POST['create'])) {
    $fname = trim($_POST['fn']);
    $lname = trim($_POST['ln']);
    $idd   = trim($_POST['id']);
    $orgg  = trim($_POST['org']);
    $poss  = trim($_POST['pos']); // role/position
    $email = trim($_POST['email']);
    $que   = trim($_POST['squestion']);
    $ans   = trim($_POST['sanswer']);
    $pass  = trim($_POST['pass']); // password

    $pending_status = "pending";
    $notif_status  = "no";

    // Hash password and security answer
    $pass_hashed = password_hash($pass, PASSWORD_DEFAULT);
    $ans_hashed  = password_hash($ans, PASSWORD_DEFAULT);

    // Check pending or existing account
    $stmt_pending = $conn->prepare("SELECT ID FROM pending WHERE ID=?");
    $stmt_pending->bind_param("s", $idd);
    $stmt_pending->execute();
    $res_pending = $stmt_pending->get_result();

    $stmt_account = $conn->prepare("SELECT ID FROM account WHERE ID=?");
    $stmt_account->bind_param("s", $idd);
    $stmt_account->execute();
    $res_account = $stmt_account->get_result();

    if($res_pending->num_rows != 0){
        echo '<script>alert("You were registered before. Please wait for approval.");</script>';
    } elseif($res_account->num_rows != 0){
        echo '<script>alert("You already have an account. Cannot register again!");</script>';
    } else {
        // Insert into pending table with hashed password
        $stmt_insert = $conn->prepare("INSERT INTO pending(ID, Lastname, Firstname, email, questionn, answerr, organization, position, pending, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("ssssssssss", $idd, $lname, $fname, $email, $que, $ans_hashed, $orgg, $poss, $pending_status, $pass_hashed);
        $stmt_insert->execute();

        // Notify admin
        $msg_full = "Hello Admin, $poss $fname wants to create account. Check it on pending schedule.";
        $admin = "admin";
        $stmt_notif = $conn->prepare("INSERT INTO notification(too, message, status, datee) VALUES (?, ?, ?, NOW())");
        $stmt_notif->bind_param("sss", $admin, $msg_full, $notif_status);
        $stmt_notif->execute();

        echo '<script>alert("Registration Successful! Please wait for admin approval."); window.location="login.php";</script>';
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="icon" type="image/jpg" href="images/logof.jpg"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<script>
function validateNumber(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    return !(charCode > 31 && (charCode < 48 || charCode > 57));
}
function validateLetter(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    return !(charCode >= 48 && charCode <= 57);
}
</script>

<style>
body { font-family: 'Poppins', sans-serif; background: #f4f7fb; }
/* Navbar */
.navbar { background: #003B73; }
.navbar-brand { font-weight: 600; letter-spacing: 0.5px; }
.navbar .nav-link { color: #ffffff; font-weight: 500; transition: 0.2s; }
.navbar .nav-link:hover, .navbar .nav-link.active { color: #00bfff; text-decoration: underline; }
/* Hero section */
.hero {
    background: linear-gradient(135deg, #003B73, #0074D9);
    color: white;
    text-align: center;
    padding: 60px 0;
    border-bottom-left-radius: 20px;
    border-bottom-right-radius: 20px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.2);
    margin-bottom: 40px;
}
.hero img { width: 300px; max-width: 80%; height: auto; margin-bottom: 20px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
/* Form card */
.form-card {
    background: #fff;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: 0.3s;
}
.form-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
.required { color: red; }
/* Footer */
footer {
    background: #003B73;
    color: white;
    padding: 18px 0;
    text-align: center;
    margin-top: 60px;
    border-radius: 12px;
}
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
<li class="nav-item"><a class="nav-link active" href="login.php">Register</a></li>
<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
<ul >
<li class="nav-item"><a class="nav-link" href="MLFuture.php">Future</a></li>

</ul>

</ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <img src="header.PNG" alt="Register" />
        <h1 class="fw-bold">Create Your Account</h1>
        <p class="mt-2">Fill in the information below to request access</p>
    </div>
</section>

<!-- FORM -->
<div class="container mb-5">
    <div class="col-lg-6 mx-auto">
        <div class="form-card">
            <h3 class="text-center mb-3 fw-bold">Register</h3>
            <p class="text-center text-muted mb-4">Fields marked with <span class="required">*</span> are required.</p>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">ID <span class="required">*</span></label>
                    <input type="text" name="id" class="form-control" onkeypress="return validateNumber(event)" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">First Name <span class="required">*</span></label>
                    <input type="text" name="fn" class="form-control" onkeypress="return validateLetter(event)" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Last Name <span class="required">*</span></label>
                    <input type="text" name="ln" class="form-control" onkeypress="return validateLetter(event)" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Organization <span class="required">*</span></label>
                    <select name="org" class="form-select" required>
                        <option value="">Select...</option>
                        <option>General hospital</option>
                        <option>Referral Hospital</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Position <span class="required">*</span></label>
                    <select name="pos" class="form-select" required>
                        <option value="">Select...</option>
                        <option>User</option>
                        <option>Doctor</option>
                        <option>Medical director</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Security Question <span class="required">*</span></label>
                    <select name="squestion" class="form-select" required>
                        <option value="">Select...</option>
                        <option>Favourite food ?</option>
                        <option>Where did you learn highschool ?</option>
                        <option>Year of birth ?</option>
                        <option>Where did your parents meet ?</option>
                    </select>
                </div>
                <div class="mb-3">
    <label class="form-label">Password <span class="required">*</span></label>
    <input type="password" name="pass" class="form-control" required>
</div>

                <div class="mb-3">
                    <label class="form-label">Security Answer <span class="required">*</span></label>
                    <input type="text" name="sanswer" class="form-control" required>
                </div>

                <div class="d-flex justify-content-center gap-3 mt-4">
                    <button type="submit" name="create" class="btn btn-success px-4">Submit</button>
                    <button type="reset" class="btn btn-secondary px-4">Clear</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer>
    © 2025 Reserved
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
