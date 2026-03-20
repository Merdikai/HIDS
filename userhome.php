<?php
include("connection.php");
session_start();
include("appearance.php"); // shared user theme logic

$userId   = $_SESSION['uid'] ?? 0;
$userName = $_SESSION['name'] ?? '';

if(!$userId){
    echo "<script>alert('Please login first'); window.location='login.php';</script>";
    exit;
}

// Dashboard stats
$totalRequests = mysqli_num_rows(mysqli_query($conn,
    "SELECT id FROM user_requests WHERE user_id='$userId'"
));

$approvedRequests = mysqli_num_rows(mysqli_query($conn,
    "SELECT id FROM user_requests WHERE user_id='$userId' AND status='approved'"
));

$pendingRequests = mysqli_num_rows(mysqli_query($conn,
    "SELECT id FROM user_requests WHERE user_id='$userId' AND status='pending'"
));

// Latest news (limit)
$newsResult = mysqli_query($conn,
    "SELECT * FROM news WHERE status='active' AND block='no' ORDER BY date DESC LIMIT 3"
);

// ============================
// Theme from session
// ============================
$currentTheme = $_SESSION['user_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard - HIDS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>

<style>
body { font-family:'Poppins', sans-serif; margin:0; transition: background 0.3s, color 0.3s; }
body.light { background:#f4f7fb; color:#333; }
body.dark { background:#1e1e1e; color:#f0f0f0; }

/* Sidebar */
.sidebar {
    height:100vh;
    width:240px;
    position:fixed;
    top:0; left:0;
    background:linear-gradient(180deg,#003B73,#0074D9);
    color:white;
    padding-top:20px;
    z-index:1000;
    transition:transform 0.3s;
}

/* Main content */
.main-content {
    margin-left:240px;
    padding:30px;
    transition: background 0.3s, color 0.3s;
}

/* Dashboard cards */
.dashboard-row {
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    margin-top:20px;
}
.dashboard-card {
    flex:1 1 220px;
    background:#fff;
    border-radius:14px;
    padding:20px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    text-align:center;
    transition:0.2s, background 0.3s, color 0.3s;
}
body.dark .dashboard-card { background:#2b2b2b; color:#f0f0f0; }
.dashboard-card:hover {
    transform:translateY(-5px);
    box-shadow:0 8px 25px rgba(0,0,0,0.15);
}
.dashboard-card i { font-size:2rem; margin-bottom:10px; }

/* News preview */
.news-card {
    background:#fff;
    padding:15px;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    margin-bottom:15px;
}
body.dark .news-card { background:#2b2b2b; color:#f0f0f0; }
.news-title { font-weight:600; color:teal; }

/* Mobile */
.sidebar-toggle { display:none; position:fixed; top:15px; left:15px; font-size:1.8rem; cursor:pointer; z-index:1100; }
.overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:999; }
@media(max-width:768px){
    .sidebar { transform:translateX(-100%); }
    .sidebar.active { transform:translateX(0); }
    .main-content { margin-left:0; padding:15px; }
    .sidebar-toggle { display:block; }
    .overlay.active { display:block; }
}
</style>
</head>
<body class="<?php echo $currentTheme; ?>">

<i class="bi bi-list sidebar-toggle" onclick="toggleSidebar()"></i>
<div class="overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<?php include("usermenu.php"); ?>

<!-- Main content -->
<div class="main-content">

    <h3 class="fw-bold">Welcome, <?php echo htmlspecialchars($userName); ?> 👋</h3>
    <p class="text-muted">Here’s your dashboard overview</p>

    <!-- Dashboard cards -->
    <div class="dashboard-row">
        <div class="dashboard-card">
            <i class="bi bi-journal-medical text-primary"></i>
            <h5>Total Requests</h5>
            <h3><?php echo $totalRequests; ?></h3>
        </div>

        <div class="dashboard-card">
            <i class="bi bi-check-circle text-success"></i>
            <h5>Approved</h5>
            <h3><?php echo $approvedRequests; ?></h3>
        </div>

        <div class="dashboard-card">
            <i class="bi bi-hourglass-split text-warning"></i>
            <h5>Pending</h5>
            <h3><?php echo $pendingRequests; ?></h3>
        </div>

        <div class="dashboard-card">
            <i class="bi bi-newspaper text-info"></i>
            <h5>News</h5>
            <a href="usernews.php" class="btn btn-sm btn-info mt-2">View</a>
        </div>
    </div>

    <!-- Latest news preview -->
    <div class="mt-5">
        <h5 class="fw-bold mb-3">Latest News</h5>

        <?php if(mysqli_num_rows($newsResult)==0): ?>
            <div class="text-muted">No news available.</div>
        <?php else: ?>
            <?php while($row=mysqli_fetch_assoc($newsResult)): ?>
                <div class="news-card">
                    <div class="news-title"><?php echo htmlspecialchars($row['title']); ?></div>
                    <div class="small text-muted"><?php echo htmlspecialchars($row['date']); ?></div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

</div>

<script>
function toggleSidebar(){
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}
function closeSidebar(){
    document.querySelector('.sidebar').classList.remove('active');
    document.querySelector('.overlay').classList.remove('active');
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
