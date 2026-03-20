<?php
include("connection.php");
if (!isset($_SESSION)) session_start();

// ==========================
// User info & theme
// ==========================
$accountId   = $_SESSION['uid'] ?? 0;
$accountName = $_SESSION['name'] ?? '';
$currentTheme = $_SESSION['user_theme'] ?? 'light'; // <-- Apply user theme
$bodyClass = $currentTheme;

// Verify account exists and is a regular user
$accountCheck = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM account WHERE ID='$accountId' AND role='User' AND status='activated'"));
if (!$accountCheck) {
    echo "<script>alert('You are not authorized to submit requests!'); window.location='index.php';</script>";
    exit;
}

// Handle form submission
if (isset($_POST['submit'])) {
    $hospital = mysqli_real_escape_string($conn, $_POST['hospital']);
    $service  = mysqli_real_escape_string($conn, $_POST['service']);

    $insert = mysqli_query($conn, "INSERT INTO user_requests (user_id, hospital, service, status) 
                                   VALUES ('$accountId','$hospital','$service','pending')");

    if ($insert) {
        echo "<script>alert('Request submitted successfully! The hospital will assign your schedule.'); window.location='userhome.php';</script>";
    } else {
        $error = mysqli_error($conn);
        echo "<script>alert('Failed to submit request! Error: $error');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Request Treatment / Schedule</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>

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

body { font-family: 'Poppins', sans-serif; transition: background 0.3s, color 0.3s; }

/* ===== Sidebar layout ===== */
.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 20px;
    z-index: 1000;
    display:flex;
    flex-direction: column;
    transition: background 0.3s, color 0.3s, transform 0.3s;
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

/* Mobile */
.sidebar-toggle { display:none; position:fixed; top:15px; left:15px; font-size:1.8rem; cursor:pointer; z-index:1100; }
.overlay { display:none; position:fixed; inset:0; background: rgba(0,0,0,0.4); z-index:999; }

/* Main content */
.main-content { margin-left: 240px; padding:30px; }

/* Request form */
.request-form {
    max-width:500px;
    margin:0 auto;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    transition: background 0.3s, color 0.3s;
}
body.light .request-form { background:#fff; color:#333; }
body.dark  .request-form { background:#2b2b2b; color:#f0f0f0; }

.request-form h2 { text-align:center; margin-bottom:20px; }
.request-form label { display:block; margin:10px 0 5px; }
.request-form select, .request-form input[type="submit"] {
    width:100%; padding:8px; border-radius:5px; border:1px solid #ccc; margin-bottom:15px;
    background:inherit; color:inherit; transition: background 0.3s, color 0.3s;
}
.request-form input[type="submit"] { background:#003B73; color:#fff; border:none; cursor:pointer; }

/* Responsive */
@media(max-width:768px){
    .sidebar { left:-240px; }
    .sidebar.active { left:0; }
    .sidebar-toggle { display:block; }
    .main-content { margin-left:0; padding:15px; }
    .overlay.active { display:block; }
}
</style>
</head>

<body class="<?php echo $bodyClass; ?>">

<!-- Hamburger & overlay -->
<i class="bi bi-list sidebar-toggle" onclick="toggleSidebar()"></i>
<div class="overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<?php include("usermenu.php"); ?>

<!-- Main content -->
<div class="main-content">
    <div class="request-form">
        <h2>Request Treatment / Schedule</h2>
        <form method="post">
            <label for="hospital">Select Hospital:</label>
            <select name="hospital" id="hospital" required>
                <option value="">--Select Hospital--</option>
                <option value="General Hospital">General Hospital</option>
                <option value="Referral Hospital">Referral Hospital</option>
            </select>

            <label for="service">Select Service:</label>
            <select name="service" id="service" required>
                <option value="">--Select Service--</option>
                <?php
                $services = mysqli_query($conn, "SELECT * FROM service WHERE status='active' AND block='no' ORDER BY hospital, typee");
                while ($row = mysqli_fetch_assoc($services)) {
                    echo "<option value='" . $row['typee'] . "'>" . $row['typee'] . " (" . $row['hospital'] . ")</option>";
                }
                ?>
            </select>

            <input type="submit" name="submit" value="Submit Request">
        </form>
    </div>
</div>

<script>
// Mobile sidebar toggle
function toggleSidebar(){
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}
function closeSidebar(){
    document.querySelector('.sidebar').classList.remove('active');
    document.querySelector('.overlay').classList.remove('active');
}

// Dropdown menus
var dropdowns = document.getElementsByClassName("dropdown-btn");
for (var i = 0; i < dropdowns.length; i++) {
    dropdowns[i].addEventListener("click", function () {
        this.classList.toggle("active");
        var container = this.nextElementSibling;
        if (container) {
            container.style.display =
                container.style.display === "block" ? "none" : "block";
        }
    });
}
</script>

</body>
</html>
