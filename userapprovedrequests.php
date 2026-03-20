<?php
// approvedrequests.php - Shows approved requests for logged-in users
include("connection.php");
if (!isset($_SESSION)) session_start();

// ==========================
// User info & theme
// ==========================
$userId   = $_SESSION['uid'] ?? 0;
$userName = $_SESSION['name'] ?? '';
$currentTheme = $_SESSION['user_theme'] ?? 'light'; // Apply user theme
$bodyClass = $currentTheme;

// Ensure user is logged in
if (!$userId) {
    echo "<script>alert('You must be logged in to view this page.'); window.location='login.php';</script>";
    exit;
}

// Fetch approved requests for this user
$requests = mysqli_query($conn, "
    SELECT ur.id, ur.hospital, ur.service, ur.assigned_doctor, ur.schedule_date, ur.start_time, ur.end_time
    FROM user_requests ur
    WHERE ur.user_id = '$userId' AND ur.status='approved'
    ORDER BY ur.schedule_date ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Approved Requests</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
/* ===== Theme-aware body ===== */
body.light { background:#f4f7fb; color:#333; }
body.dark  { background:#1e1e1e; color:#f0f0f0; }

/* ===== Sidebar ===== */
body.light .sidebar { background: linear-gradient(180deg,#003B73,#0074D9); color:white; }
body.dark  .sidebar  { background:#1e1e1e; color:#f0f0f0; }

body.light .sidebar a,
body.light .dropdown-btn { color:white; }
body.dark  .sidebar a,
body.dark  .dropdown-btn { color:#f0f0f0; }

body.light .sidebar a:hover,
body.light .dropdown-btn:hover,
body.light .sidebar a.active { background: #00aaff; }
body.dark  .sidebar a:hover,
body.dark  .dropdown-btn:hover,
body.dark  .sidebar a.active { background: #444; }

body.light .dropdown-container a { background: rgba(255,255,255,0.1); color:white; }
body.dark  .dropdown-container a { background: rgba(255,255,255,0.05); color:#f0f0f0; }

body { font-family: 'Poppins', sans-serif; transition: background 0.3s, color 0.3s; display:flex; margin:0; }

/* Sidebar styling */
.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    top:0;
    left:0;
    padding-top:20px;
    z-index:1000;
    display:flex;
    flex-direction: column;
    transition: background 0.3s, color 0.3s, left 0.3s;
}
.sidebar a, .dropdown-btn {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:12px 20px;
    margin:5px 10px;
    border-radius:10px;
    text-decoration:none;
    cursor:pointer;
    font-weight:500;
    transition: background 0.3s, color 0.3s;
}
.dropdown-container { display:none; flex-direction: column; padding-left:15px; margin-bottom:5px; }
.dropdown-btn .bi-caret-down-fill { transition: transform 0.3s; }
.dropdown-btn.active .bi-caret-down-fill { transform: rotate(180deg); }

/* Mobile toggle */
.sidebar-toggle { display:none; position: fixed; top:15px; left:15px; font-size:1.8rem; cursor:pointer; z-index:1100; color:#0074D9; }
.overlay { display:none; position: fixed; inset:0; background: rgba(0,0,0,0.4); z-index:999; }

/* Main content */
.container {
    margin-left: 240px;
    padding: 20px;
    flex:1;
    transition: background 0.3s, color 0.3s;
}
body.light .container { background:#f4f7fb; color:#333; }
body.dark  .container { background:#1e1e1e; color:#f0f0f0; }

h2 { color: teal; margin-bottom: 20px; }
table { width: 100%; border-collapse: collapse; }
th, td { border:1px solid teal; padding:8px; text-align:center; }
th { background: teal; color:white; }
body.dark th { background:#333; color:#f0f0f0; border-color:#555; }
td { background: #f4f4f4; }
body.dark td { background:#2b2b2b; color:#f0f0f0; border-color:#555; }
.no-data { text-align:center; padding:20px; color:#555; }

@media(max-width:768px){
    .sidebar { left:-240px; }
    .sidebar.active { left:0; }
    .sidebar-toggle { display:block; }
    .overlay.active { display:block; }
    .container { margin-left:0; padding:15px; }
}
</style>
</head>

<body class="<?php echo $bodyClass; ?>">

<!-- Mobile Sidebar Toggle -->
<i class="bi bi-list sidebar-toggle" onclick="toggleSidebar()"></i>
<div class="overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<?php include("usermenu.php"); ?>

<!-- Main Content -->
<div class="container">
    <h2>My Approved Requests</h2>

    <?php if(mysqli_num_rows($requests) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Hospital</th>
                    <th>Service</th>
                    <th>Assigned Doctor</th>
                    <th>Scheduled Date</th>
                    <th>Entry Time</th>
                    <th>Exit Time</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $i = 1;
                while($row = mysqli_fetch_assoc($requests)): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($row['hospital']); ?></td>
                        <td><?php echo htmlspecialchars($row['service']); ?></td>
                        <td><?php echo htmlspecialchars($row['assigned_doctor']); ?></td>
                        <td><?php echo htmlspecialchars($row['schedule_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['start_time']); ?></td>
                        <td><?php echo htmlspecialchars($row['end_time']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="no-data">You currently have no approved requests.</div>
    <?php endif; ?>
</div>

<script>
// Sidebar mobile toggle
function toggleSidebar(){
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}
function closeSidebar(){
    document.querySelector('.sidebar').classList.remove('active');
    document.querySelector('.overlay').classList.remove('active');
}

// Dropdown toggle
document.querySelectorAll('.dropdown-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        btn.classList.toggle('active');
        const container = btn.nextElementSibling;
        if(container){
            container.style.display = (container.style.display === "flex") ? "none" : "flex";
        }
    });
});
</script>

</body>
</html>
