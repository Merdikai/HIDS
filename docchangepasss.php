<?php
include("connection.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Password</title>

<link rel="icon" type="image/png" href="images/logo.png"/>

<!-- Fonts & Icons -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>

<!-- Keep legacy styles needed by docchangepass.php -->
<link rel="stylesheet" href="aaa.css"/>
<link rel="stylesheet" href="css/style.css"/>
<link rel="stylesheet" href="hospital.css"/>

<style>
body{
    font-family:'Poppins',sans-serif;
    background:#e9f7ef;
    margin:0;
}

/* Main content */
.main-content{
    margin-left:240px;
    padding:30px;
    min-height:100vh;
    transition:margin-left .3s;
}

/* Card wrapper */
.pass-card{
    background:#fff;
    border-radius:20px;
    padding:25px;
    box-shadow:0 5px 20px rgba(0,0,0,.1);
}

/* Mobile */
@media(max-width:768px){
    .main-content{
        margin-left:0;
        padding:15px;
    }
}
</style>
</head>

<body>

<!-- Hamburger & overlay (controlled by doctormenu.php JS) -->
<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<!-- Sidebar -->
<?php include("doctormenu.php"); ?>

<!-- Main Content -->
<div class="main-content">

    <h2 class="fw-bold mb-4">Change Password</h2>

    <div class="pass-card">
        <?php include("docchangepass.php"); ?>
    </div>

</div>



<!-- Scripts (NO sidebar JS here) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

</body>
</html>
