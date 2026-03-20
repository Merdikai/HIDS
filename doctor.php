<?php
include("connection.php");
session_start();

// =========================
// PROTECT PAGE
// =========================
if (!isset($_SESSION['id']) || !isset($_SESSION['or'])) {
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit;
}

// =========================
// GET DOCTOR INFO
// =========================
$docId = $_SESSION['id'];
$docOrg = $_SESSION['or'];

// Determine table based on organization
if ($docOrg == "General hospital") {
    $query = mysqli_query($conn, "SELECT * FROM robe WHERE ID='$docId'");
} else {
    $query = mysqli_query($conn, "SELECT * FROM gobaref WHERE ID='$docId'");
}

$doctor = mysqli_fetch_assoc($query);
$docName = $doctor['firstname'] ?? 'Doctor';

// =========================
// UNREAD NOTIFICATIONS & MESSAGES
// =========================
// Fix: use the correct column name for notifications (assuming 'nid')
$qNoti = mysqli_query($conn, "SELECT nid FROM notification WHERE too='$docId' AND status='no'");
$qMsg  = mysqli_query($conn, "SELECT mid FROM message WHERE reciver='".mysqli_real_escape_string($conn,$docName)."' AND status='no'");

$unreadNoti = mysqli_num_rows($qNoti);
$unreadMsg  = mysqli_num_rows($qMsg);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Dashboard</title>
<link rel="icon" type="image/png" href="images/logo.png"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="themes/6/js-image-slider.css" rel="stylesheet" type="text/css"/>
<script src="lib/jquery.js"></script>
<script src="themes/6/js-image-slider.js"></script>

<style>
body { font-family: 'Poppins', sans-serif; background: #e9f7ef; margin:0; }

/* Sidebar */
.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    top: 0; left: 0;
    background: linear-gradient(180deg, #0F9D58, #34A853);
    color: white;
    padding-top: 20px;
    transition: transform 0.3s ease;
    z-index: 1000;
}
.sidebar a, .dropdown-btn {
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #fff;
    padding: 12px 20px;
    margin: 5px 10px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    cursor: pointer;
}
.sidebar a:hover, .dropdown-btn:hover, .sidebar a.active {
    background: #1abc9c;
}

/* Dropdown container */
.dropdown-container { display: none; flex-direction: column; padding-left: 15px; }

/* Hamburger & overlay */
#menu-toggle { display: none; position: fixed; top:15px; left:15px; font-size:1.8rem; z-index:1001; color:#0F9D58; cursor:pointer; }
.overlay { display: none; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.4); z-index:999; }

/* Main content */
.main-content { margin-left: 240px; padding: 30px; transition: margin-left 0.3s; }
.slider-card, .dashboard-card { background: #fff; border-radius: 16px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); padding: 20px; margin-bottom: 30px; }
.dashboard-row { display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px; }
.dashboard-card { flex: 1 1 30%; text-align: center; transition: transform 0.2s; }
.dashboard-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
.dashboard-card i { font-size: 2rem; margin-bottom: 10px; }
footer { background: #0F9D58; color: #fff; text-align:center; padding:12px; margin-top:20px; border-radius:10px; }

/* Responsive */
@media(max-width:768px){
    .main-content { margin-left:0; padding:15px; }
    .dashboard-card { flex:1 1 100%; }
    #menu-toggle { display:block; }
    .sidebar { transform: translateX(-100%); }
}
</style>
</head>
<body>

<!-- Hamburger & overlay -->
<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<!-- Sidebar -->
<?php include("doctormenu.php"); ?>

<div class="main-content">
    <h2 class="mb-4 fw-bold">Welcome Dr. <?php echo htmlspecialchars($docName); ?></h2>

    <!-- Slider -->
    <div class="slider-card">
        <div id="sliderFrame">
            <div id="slider">
                <img src="images/p4.png" alt="Welcome"/>
                <img src="images/p6.png" alt="Welcome"/>
                <img src="images/p9.png" alt="Welcome"/>
                <img src="images/p11.png" alt="Welcome"/>
                <img src="images/p12.png" alt="Welcome"/>
                <img src="images/lab4.png" alt="Welcome"/>
            </div>
        </div>
    </div>

    <!-- Dashboard cards -->
    <div class="dashboard-row">
        <div class="dashboard-card">
            <i class="bi bi-calendar3 text-success"></i>
            <h5>My Schedule</h5>
            <p>View and manage your schedule</p>
            <a href="myschedulee.php" class="btn btn-sm btn-success">Go</a>
        </div>
        <div class="dashboard-card">
            <i class="bi bi-bell text-warning"></i>
            <h5>Notifications</h5>
            <p>Unread notifications: <?php echo $unreadNoti; ?></p>
            <a href="unreadd.php" class="btn btn-sm btn-warning">Go</a>
        </div>
        <div class="dashboard-card">
            <i class="bi bi-envelope text-primary"></i>
            <h5>Messages</h5>
            <p>Unread messages: <?php echo $unreadMsg; ?></p>
            <a href="docinboxx.php" class="btn btn-sm btn-primary">Go</a>
        </div>
    </div>
</div>

<footer>&copy; 2026 Reserved</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Sidebar mobile toggle
const menuToggle = document.getElementById('menu-toggle');
const overlay = document.getElementById('overlay');
const sidebar = document.querySelector('.sidebar');

menuToggle.addEventListener('click', () => {
    sidebar.style.transform = 'translateX(0)';
    overlay.style.display = 'block';
});
overlay.addEventListener('click', () => {
    sidebar.style.transform = 'translateX(-100%)';
    overlay.style.display = 'none';
});
document.querySelectorAll('.sidebar a').forEach(link => {
    link.addEventListener('click', () => {
        if (window.innerWidth <= 768) {
            sidebar.style.transform = 'translateX(-100%)';
            overlay.style.display = 'none';
        }
    });
});
</script>
</body>
</html>
