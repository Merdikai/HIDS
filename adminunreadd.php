<?php
include_once 'connection.php';
include('lang.php'); // translations
session_start();

// Protect page
if(!isset($_SESSION['aid'])){
    echo "<script>alert('" . t("please_login_first") . "'); window.location='login.php';</script>";
    exit;
}

$aid = $_SESSION['aid'];

// ==============================
// Theme support
// ==============================
$currentTheme = $_SESSION['admin_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Notifications</title>
<link rel="icon" type="image/png" href="images/logo.png"/>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>

<script src="lib/jquery.js"></script>

<style>
body { font-family: 'Poppins', sans-serif; margin:0; }

/* ===== Theme ===== */
body.light { background: #f4f7fb; color: #333; }
body.dark { background: #1e1e1e; color: #f0f0f0; }
body.dark .table-container { background: #2b2b2b; color: #f0f0f0; }
body.dark table { color: #f0f0f0; }
body.dark .table-primary { background: #003B73; color: #fff; }
body.dark .table-striped > tbody > tr:nth-of-type(odd) { background-color: #3a3a3a; }
body.dark .table-striped > tbody > tr:nth-of-type(even) { background-color: #2b2b2b; }
body.dark .table-striped > tbody > tr:hover { background: #444; }

/* ===== Sidebar ===== */
.sidebar {
    height: 100vh; width: 240px; position: fixed; top:0; left:0;
    background: linear-gradient(180deg,#003B73,#0074D9);
    color:white; padding-top:20px; transition:left 0.3s; z-index:1000; overflow-y:auto;
}
.sidebar h2 { text-align:center; margin-bottom:1.5rem; font-size:1.5rem; font-weight:600; }
.sidebar a, .dropdown-btn {
    display:flex; align-items:center; justify-content:space-between;
    color:#fff; padding:12px 20px; margin:5px 10px;
    border-radius:10px; text-decoration:none; font-weight:500; cursor:pointer; transition: background 0.2s;
}
.sidebar a:hover, .sidebar a.active, .dropdown-btn.active { background:#00aaff; color:#fff; }

/* Dropdown */
.dropdown-container { display: none; flex-direction: column; padding-left: 15px; }
.dropdown-container.show { display: block; }
.dropdown-container a { padding:10px 20px; margin:3px 0; border-radius:8px; font-size:0.95rem; background: rgba(255,255,255,0.05); }
.dropdown-container a:hover { background: rgba(255,255,255,0.15); }

/* Chevron rotation */
.dropdown-btn .bi-chevron-down { transition: transform 0.3s; }
.dropdown-btn.active .bi-chevron-down { transform: rotate(180deg); }

/* Hamburger */
.sidebar-toggle { display:none; position:fixed; top:15px; left:15px; font-size:1.8rem; cursor:pointer; z-index:1100; color:#003B73; }

/* Overlay */
.overlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); z-index:999; }

/* Main content */
.main-content { margin-left:240px; padding:30px; transition:margin-left 0.3s; }

/* Table container */
.table-container { max-width:900px; margin:auto; margin-top:30px; background:#fff; padding:20px; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.08); }

/* Footer */
footer { background:#003B73; color:white; text-align:center; padding:12px; margin-top:20px; border-radius:10px; }

/* Mobile */
@media(max-width:768px){
    .sidebar { left:-240px; }
    .sidebar.active { left:0; }
    .sidebar-toggle { display:block; }
    .main-content { margin-left:0; padding:15px; }
    .overlay.active { display:block; }
}
</style>

<script>
// Sidebar toggle
function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}
function closeSidebar() {
    document.querySelector('.sidebar').classList.remove('active');
    document.querySelector('.overlay').classList.remove('active');
}

// Dropdown menus
document.addEventListener("DOMContentLoaded", function(){
    document.querySelectorAll(".dropdown-btn").forEach(function(btn){
        btn.addEventListener("click", function(){
            this.classList.toggle("active");
            const container = this.nextElementSibling;
            if(container) container.classList.toggle("show");
        });
    });

    // Select all checkboxes
    $('#select_all').on('click', function(){
        $('.checkbox').prop('checked', this.checked);
    });
    $('.checkbox').on('click', function(){
        $('#select_all').prop('checked', $('.checkbox:checked').length === $('.checkbox').length);
    });
});

// Confirm delete
function confirmDelete() {
    return confirm('Are you sure you want to delete?');
}
</script>
</head>

<body class="<?php echo $currentTheme; ?>">

<!-- Hamburger -->
<i class="bi bi-list sidebar-toggle" onclick="toggleSidebar()"></i>
<div class="overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<?php include("adminmenu.php"); ?>

<!-- Main Content -->
<div class="main-content">
    <h3 class="fw-bold mb-4 text-center">All Notifications</h3>

    <div class="table-container">
        <form method="post" onsubmit="return confirmDelete();">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-primary">
                    <tr>
                        <th style="width:40px;"><input type="checkbox" id="select_all"></th>
                        <th>Notification</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = mysqli_query($conn,"SELECT * FROM notification WHERE too='$aid' AND status='no'");
                if(mysqli_num_rows($result) === 0){
                    echo "<tr><td colspan='3' class='text-center text-danger fs-5'>No Notification found!</td></tr>";
                } else {
                    while($row = mysqli_fetch_assoc($result)){
                        echo "<tr>
                            <td><input type='checkbox' name='checked_id[]' class='checkbox' value='{$row['nid']}'></td>
                            <td>{$row['message']}</td>
                            <td>{$row['datee']}</td>
                        </tr>";
                    }
                }
                ?>
                </tbody>
            </table>
            <div class="text-end mt-3">
                <button type="submit" name="del" class="btn btn-danger">Delete Selected</button>
            </div>
        </form>
    </div>
</div>

<?php
// Mark all as read
mysqli_query($conn,"UPDATE notification SET status='yes' WHERE too='$aid'");

// Handle deletion
if(isset($_POST['del']) && !empty($_POST['checked_id'])){
    foreach($_POST['checked_id'] as $nid){
        mysqli_query($conn,"DELETE FROM notification WHERE nid='$nid'");
    }
    echo "<script>window.location.href=window.location.href;</script>";
}
?>
</body>
</html>
