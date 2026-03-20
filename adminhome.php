<?php 
include("connection.php");
session_start();
include("lang.php"); // Include translations for t()
include("appearance.php"); // <-- Added to get $currentTheme

// Only admin
if(!isset($_SESSION['SESS_MEMBER_ID']) || ($_SESSION['SESS_ROLE'] ?? '') != "Administrator") {
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit;
}

$adminId = $_SESSION['SESS_MEMBER_ID'];

// Unread counts
$qNoti = mysqli_query($conn, "SELECT nid FROM notification WHERE too='$adminId' AND status='no'");
$unreadNoti = mysqli_num_rows($qNoti);

$qMsg = mysqli_query($conn, "SELECT mid FROM message WHERE reciver='administrator' AND status='no'");
$unreadMsg = mysqli_num_rows($qMsg);
?>
<!DOCTYPE html>
<html lang="<?php echo $currentLang; ?>" dir="<?php echo in_array($currentLang,['ar'])?'rtl':'ltr'; ?>">
<head>
<meta charset="UTF-8">
<title><?php echo t("dashboard"); ?> - Admin</title>
<link rel="icon" type="image/png" href="images/logo.png"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<style>
body { 
    font-family: 'Poppins', sans-serif; 
    margin: 0; 
    background: <?php echo $currentTheme === 'dark' ? '#1e1e1e' : '#f4f7fb'; ?>; 
    color: <?php echo $currentTheme === 'dark' ? '#f0f0f0' : '#333'; ?>;
}

/* Sidebar */
.sidebar { 
    height: 100vh; width: 240px; position: fixed; top:0; left:0; 
    background: <?php echo $currentTheme === 'dark' ? '#222' : 'linear-gradient(180deg,#003B73,#0074D9)'; ?>; 
    color:white; padding-top:20px; transition:left 0.3s; z-index:1000; 
}
.sidebar a, .dropdown-btn { 
    display:flex; align-items:center; 
    color:#fff; padding:12px 20px; margin:5px 10px; border-radius:10px; 
    text-decoration:none; font-weight:500; justify-content:space-between; cursor:pointer; 
}
.sidebar a:hover, .dropdown-btn:hover, .sidebar a.active {background:#00aaff; color:#fff;}
.dropdown-container {display:none; flex-direction:column; padding-left:15px;}

/* Hamburger */
.sidebar-toggle {display:none; position:fixed; top:15px; left:15px; z-index:1100; font-size:1.8rem; cursor:pointer; color:<?php echo $currentTheme === 'dark' ? '#f0f0f0' : '#003B73'; ?>;}

/* Overlay */
.overlay {display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); z-index:999;}

/* Main content */
.main-content {margin-left:240px; padding:30px; transition:margin-left 0.3s;}

/* Dashboard cards */
.dashboard-row {display:flex; flex-wrap:wrap; gap:20px; margin-top:20px;}
.dashboard-card { 
    flex:1 1 30%; 
    background: <?php echo $currentTheme === 'dark' ? '#333' : '#fff'; ?>; 
    color: <?php echo $currentTheme === 'dark' ? '#f0f0f0' : '#555'; ?>;
    border-radius:16px; padding:25px; 
    box-shadow:0 6px 20px rgba(0,0,0,0.08); 
    text-align:center; 
    transition: transform 0.3s, box-shadow 0.3s; 
}
.dashboard-card:hover { transform: translateY(-8px); box-shadow:0 12px 30px rgba(0,0,0,0.15); }
.dashboard-card i { font-size:2.5rem; margin-bottom:15px; }
.dashboard-card h5 { margin-bottom:8px; font-weight:600; color: <?php echo $currentTheme === 'dark' ? '#fff' : '#003B73'; ?>; }
.dashboard-card p { font-size:0.95rem; margin-bottom:12px; }
.dashboard-card .btn { border-radius:50px; font-weight:500; padding:5px 18px; }

/* Footer */
footer {background: <?php echo $currentTheme === 'dark' ? '#222' : '#003B73'; ?>; color:white; text-align:center; padding:12px; margin-top:20px; border-radius:10px;}

/* Responsive */
@media(max-width:768px){
    .main-content { margin-left:0; padding:15px; }
    .dashboard-card { flex:1 1 100%; }
    .sidebar { left:-240px; }
    .sidebar.active { left:0; }
    .overlay.active { display:block; }
    .sidebar-toggle { display:block; }
}
</style>
</head>
<body class="<?php echo $currentTheme; ?>">

<!-- Hamburger & overlay -->
<i class="bi bi-list sidebar-toggle" onclick="toggleSidebar()"></i>
<div class="overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<?php include("adminmenu.php"); ?>

<div class="main-content">
    <h2 class="mb-4 fw-bold"><?php echo t("dashboard"); ?></h2>

    <!-- Dashboard cards -->
    <div class="dashboard-row">
        <div class="dashboard-card">
            <i class="bi bi-people text-primary"></i>
            <h5><?php echo t("users"); ?></h5>
            <p><?php echo t("manage_users"); ?></p>
            <a href="manage_users.php" class="btn btn-sm btn-primary"><?php echo t("go"); ?></a>
        </div>
        <div class="dashboard-card">
            <i class="bi bi-newspaper text-success"></i>
            <h5><?php echo t("news"); ?></h5>
            <p><?php echo t("view_publish_news"); ?></p>
            <a href="manage_news.php" class="btn btn-sm btn-success"><?php echo t("go"); ?></a>
        </div>
        <div class="dashboard-card">
            <i class="bi bi-bell text-warning"></i>
            <h5><?php echo t("notifications"); ?></h5>
            <p><?php echo t("unread_notifications"); ?>: <?php echo $unreadNoti; ?></p>
            <a href="notification.php" class="btn btn-sm btn-warning"><?php echo t("go"); ?></a>
        </div>
        <div class="dashboard-card">
            <i class="bi bi-envelope text-danger"></i>
            <h5><?php echo t("messages"); ?></h5>
            <p><?php echo t("unread_messages"); ?>: <?php echo $unreadMsg; ?></p>
            <a href="inbox.php" class="btn btn-sm btn-danger"><?php echo t("go"); ?></a>
        </div>
        <div class="dashboard-card">
            <i class="bi bi-hourglass-split text-info"></i>
            <h5><?php echo t("pending"); ?></h5>
            <p><?php echo t("approve_pending_accounts"); ?></p>
            <a href="pendinglist.php" class="btn btn-sm btn-info"><?php echo t("go"); ?></a>
        </div>
    </div>
</div>

<footer>&copy; 2026 <?php echo t("reserved"); ?></footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}
function closeSidebar() {
    document.querySelector('.sidebar').classList.remove('active');
    document.querySelector('.overlay').classList.remove('active');
}
</script>
</body>
</html>
