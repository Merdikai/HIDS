<?php
session_start();
include("connection.php");

/* ===============================
   AUTH CHECK
================================ */
if(!isset($_SESSION['mid'])){
    echo "<script>alert('Please login first'); window.location='login.php';</script>";
    exit;
}

/* ===============================
   THEME (ADDED ONLY)
================================ */
$currentTheme = $_SESSION['medical_theme'] ?? 'light';

/* ===============================
   SESSION DATA
================================ */
$me       = $_SESSION['mid'];
$hospital = $_SESSION['mor'] ?? '';

/* ===============================
   DOCTOR TABLE BY HOSPITAL
================================ */
$doctorTable = ($hospital == "Bale Robe General hospital") ? "robe" : "gobaref";

/* ===============================
   DASHBOARD QUERIES
================================ */

/* Services */
$totalServices   = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM service"));
$activeServices  = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM service WHERE status='active'"));
$blockedServices = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM service WHERE block='yes'"));

/* Doctors */
$totalDoctors = mysqli_num_rows(
    mysqli_query($conn,"SELECT ID FROM $doctorTable WHERE position='Doctor'")
);

/* User Requests */
$pendingRequests  = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM user_requests WHERE status='pending'"));
$approvedRequests = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM user_requests WHERE status='approved'"));

/* Inbox */
$unreadMessages = mysqli_num_rows(
    mysqli_query($conn,"SELECT mid FROM message WHERE status='no' AND reciver LIKE '%Medical%'")
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Medical Director Dashboard</title>

<link rel="icon" type="image/png" href="assets/img/logo.png">

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* ===============================
   THEME STYLES (ADDED ONLY)
================================ */
body.light{
    background:#f4f6f9;
    color:#333;
}
body.dark{
    background:#1e1e1e;
    color:#f0f0f0;
}

.main-content{
    margin-left:260px;
    padding:30px;
}

/* Cards */
body.light .card{
    background:#ffffff;
    color:#333;
}
body.dark .card{
    background:#2b2b2b;
    color:#f0f0f0;
}

/* Buttons */
body.dark .btn-outline-primary,
body.dark .btn-outline-success,
body.dark .btn-outline-danger{
    color:#f0f0f0;
    border-color:#666;
}
body.dark .btn-outline-primary:hover,
body.dark .btn-outline-success:hover,
body.dark .btn-outline-danger:hover{
    background:#0d6efd;
    color:#fff;
}

/* Icons */
.card i{
    font-size:40px;
}
</style>
</head>

<body class="<?php echo $currentTheme; ?>">

<!-- ===============================
     SIDEBAR
================================ -->
<?php include("medicalmenu.php"); ?>

<!-- ===============================
     MAIN CONTENT
================================ -->
<div class="main-content">

<h2 class="fw-bold mb-4">Dashboard Overview</h2>

<div class="row g-4">

    <div class="col-md-3">
        <div class="card shadow border-0 rounded-4 text-center p-3">
            <i class="bi bi-hospital text-primary"></i>
            <h6 class="mt-2">Total Services</h6>
            <h2><?= $totalServices ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 rounded-4 text-center p-3">
            <i class="bi bi-check-circle text-success"></i>
            <h6 class="mt-2">Active Services</h6>
            <h2><?= $activeServices ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 rounded-4 text-center p-3">
            <i class="bi bi-x-circle text-danger"></i>
            <h6 class="mt-2">Blocked Services</h6>
            <h2><?= $blockedServices ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 rounded-4 text-center p-3">
            <i class="bi bi-person-badge text-warning"></i>
            <h6 class="mt-2">Doctors</h6>
            <h2><?= $totalDoctors ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 rounded-4 text-center p-3">
            <i class="bi bi-clock-history text-warning"></i>
            <h6 class="mt-2">Pending Requests</h6>
            <h2><?= $pendingRequests ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 rounded-4 text-center p-3">
            <i class="bi bi-check2-all text-success"></i>
            <h6 class="mt-2">Approved Requests</h6>
            <h2><?= $approvedRequests ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 rounded-4 text-center p-3">
            <i class="bi bi-envelope-exclamation text-danger"></i>
            <h6 class="mt-2">Unread Messages</h6>
            <h2><?= $unreadMessages ?></h2>
        </div>
    </div>

</div>

<!-- QUICK ACTIONS -->
<div class="row mt-5 g-3">
    <div class="col-md-4">
        <a href="medicalservices.php" class="btn btn-outline-primary w-100">
            <i class="bi bi-hospital"></i> Manage Services
        </a>
    </div>
    <div class="col-md-4">
        <a href="medicaluserrequestsapproval.php" class="btn btn-outline-success w-100">
            <i class="bi bi-check2-square"></i> Approve Requests
        </a>
    </div>
    <div class="col-md-4">
        <a href="medicalinbox.php" class="btn btn-outline-danger w-100">
            <i class="bi bi-envelope"></i> Open Inbox
        </a>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
