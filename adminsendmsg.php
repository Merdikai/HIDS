<?php
include("connection.php");
session_start();

/* =========================
   PROTECT PAGE - ADMIN
========================= */
if (!isset($_SESSION['aid']) || $_SESSION['SESS_ROLE'] !== 'Administrator') {
    echo "<script>alert('Please login first as Administrator!'); window.location='login.php';</script>";
    exit;
}

$adminName = $_SESSION['name'] ?? 'Administrator';

// ==============================
// THEME SUPPORT
// ==============================
$currentTheme = $_SESSION['admin_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>New Message - Admin</title>

<link rel="icon" type="image/png" href="images/logo.png"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>

<style>
body{
    font-family:'Poppins',sans-serif;
    margin:0;
    background:#f4f7fb;
}

/* =========================
   DARK THEME
========================= */
body.dark {
    background: #1e1e1e;
    color: #f0f0f0;
}
body.dark .card-custom { background: #2b2b2b; color: #f0f0f0; }
body.dark input, body.dark select, body.dark textarea { background: #3a3a3a; color: #f0f0f0; border-color: #555; }
body.dark .form-control:focus, body.dark .form-select:focus, body.dark textarea:focus { box-shadow: none; border-color: #0074D9; }

/* =========================
   SIDEBAR
========================= */
.sidebar{
    height:100vh;
    width:240px;
    position:fixed;
    top:0;
    left:0;
    background:linear-gradient(180deg,#003B73,#0074D9);
    color:#fff;
    padding-top:20px;
    transition:left .3s;
    z-index:1000;
}
.sidebar a,.dropdown-btn{
    display:flex;
    align-items:center;
    justify-content:space-between;
    color:#fff;
    padding:12px 20px;
    margin:5px 10px;
    border-radius:10px;
    text-decoration:none;
    font-weight:500;
    cursor:pointer;
}
.sidebar a:hover,
.dropdown-btn:hover,
.sidebar a.active{
    background:#00aaff;
    color:#fff;
}
.dropdown-container{
    display:none;
    flex-direction:column;
    padding-left:15px;
}

/* HAMBURGER */
.sidebar-toggle{
    display:none;
    position:fixed;
    top:15px;
    left:15px;
    font-size:1.8rem;
    cursor:pointer;
    z-index:1100;
    color:#003B73;
}

/* OVERLAY */
.overlay{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,.4);
    z-index:999;
}

/* MAIN CONTENT */
.main-content{
    margin-left:240px;
    padding:30px;
    transition:margin-left .3s;
}

.card-custom{
    background:#fff;
    border-radius:16px;
    padding:30px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.button-custom{
    background:#0074D9;
    color:#fff;
    border:none;
    border-radius:10px;
    padding:10px 30px;
    font-weight:500;
}
.button-custom:hover{
    background:#00aaff;
}

/* MOBILE */
@media(max-width:768px){
    .sidebar{left:-240px}
    .sidebar.active{left:0}
    .sidebar-toggle{display:block}
    .main-content{margin-left:0;padding:20px}
    .overlay.active{display:block}
}
</style>
</head>

<body class="<?php echo $currentTheme; ?>">

<!-- HAMBURGER & OVERLAY -->
<i class="bi bi-list sidebar-toggle" onclick="toggleSidebar()"></i>
<div class="overlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<?php include("adminmenu.php"); ?>

<!-- MAIN CONTENT -->
<div class="main-content">

    <h2 class="fw-bold mb-4 text-center">
        <i class="bi bi-envelope-plus me-2"></i>New Message
    </h2>

    <div class="card-custom">

        <p class="text-muted mb-4">
            <strong>From:</strong> <?php echo htmlspecialchars($adminName); ?>
        </p>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label fw-medium">Select Hospital</label>
                <select name="hospital" class="form-select" required>
                    <option value="">Select Hospital</option>
                    <option>General Hospital</option>
                    <option>Referral Hospital</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium">Send To (Position)</label>
                <select name="position" class="form-select" required>
                    <option value="">Select Position</option>
                    <option>User</option>
                    <option>Doctor</option>
                    <option>Administrator</option>
                    <option>Medical director</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium">Subject</label>
                <input type="text" name="sub" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-medium">Message</label>
                <textarea name="mainn" rows="6" class="form-control" required></textarea>
            </div>

            <div class="text-end">
                <button type="submit" name="send" class="button-custom">
                    <i class="bi bi-send me-1"></i> Send
                </button>
            </div>

        </form>
    </div>
</div>

<?php
if (isset($_POST['send'])) {

    $hospital = $_POST['hospital'];
    $position = $_POST['position'];
    $subject  = mysqli_real_escape_string($conn, $_POST['sub']);
    $msg      = mysqli_real_escape_string($conn, $_POST['mainn']);
    $status   = "no";

    $receiver = $hospital." - ".$position;

    $insert = mysqli_query($conn,"
        INSERT INTO message (sender,reciver,subj,message,status,datee)
        VALUES ('$adminName','$receiver','$subject','$msg','$status',NOW())
    ");

    if($insert){
        echo "<script>alert('Message sent successfully');</script>";
    }else{
        echo "<script>alert('Failed to send message');</script>";
    }
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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

</body>
</html>
