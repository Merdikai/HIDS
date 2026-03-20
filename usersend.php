<?php
include("connection.php");
if (!isset($_SESSION)) session_start();

/* =========================
   PROTECT PAGE
========================= */
if (!isset($_SESSION['uid'])) { 
    echo "<script>alert('Please login first'); window.location='login.php';</script>";
    exit;
}

/* =========================
   LOGGED-IN USER INFO
========================= */
$userId = $_SESSION['uid'];
$userName = $_SESSION['name'] ?? '';
$currentTheme = $_SESSION['user_theme'] ?? 'light';
$bodyClass = $currentTheme;

// Fetch unread messages count
$qmsg = mysqli_query($conn, "SELECT * FROM message WHERE reciver='$userName' AND status='no'");
$inn = mysqli_num_rows($qmsg);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>New Message</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet"/>
<style>
/* ===== Theme-aware body ===== */
body.light { background:#f0f4f7; color:#333; }
body.dark  { background:#1e1e1e; color:#f0f0f0; }

/* ===== Sidebar ===== */
body.light .sidebar { background: linear-gradient(180deg,#003B73,#0074D9); color:white; }
body.dark  .sidebar { background:#1e1e1e; color:#f0f0f0; }
body.light .sidebar a, body.light .dropdown-btn { color:white; }
body.dark  .sidebar a, body.dark .dropdown-btn { color:#f0f0f0; }
body.light .sidebar a:hover, body.light .dropdown-btn:hover, body.light .sidebar a.active { background:#00aaff; }
body.dark .sidebar a:hover, body.dark .dropdown-btn:hover, body.dark .sidebar a.active { background:#444; }
body.light .dropdown-container a { background: rgba(255,255,255,0.1); color:white; }
body.dark .dropdown-container a { background: rgba(255,255,255,0.05); color:#f0f0f0; }

body { font-family:'Poppins',sans-serif; display:flex; margin:0; transition: background 0.3s, color 0.3s; }

/* Sidebar styling */
.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 20px;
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
.dropdown-container { display:none; flex-direction: column; padding-left: 15px; margin-bottom:5px; }
.dropdown-btn .bi-caret-down-fill { transition: transform 0.3s; }
.dropdown-btn.active .bi-caret-down-fill { transform: rotate(180deg); }

/* Mobile toggle */
.sidebar-toggle { display:none; position: fixed; top:15px; left:15px; font-size:1.8rem; cursor:pointer; z-index:1100; color:#0074D9; }
.overlay { display:none; position: fixed; inset:0; background: rgba(0,0,0,0.4); z-index:999; }

/* Main content */
.main-content { margin-left:240px; padding:30px; flex:1; transition: background 0.3s, color 0.3s; }
body.light .main-content { background:#f0f4f7; color:#333; }
body.dark  .main-content { background:#1e1e1e; color:#f0f0f0; }

.card-custom { background:#fff; border-radius:16px; padding:25px; box-shadow:0 5px 20px rgba(0,0,0,.08); max-width:600px; margin:auto; transition: background 0.3s, color 0.3s; }
body.dark .card-custom { background:#2b2b2b; color:#f0f0f0; box-shadow:0 5px 20px rgba(0,0,0,0.3); }

.button-custom { background:#007bff; color:#fff; border:none; border-radius:8px; padding:10px 20px; cursor:pointer; }
.button-custom:hover { background:#0056b3; }

@media(max-width:768px){
    .sidebar { left:-240px; }
    .sidebar.active { left:0; }
    .sidebar-toggle { display:block; }
    .overlay.active { display:block; }
    .main-content { margin-left:0; padding:15px; }
}
</style>
</head>

<body class="<?php echo $bodyClass; ?>">

<!-- Sidebar toggle for mobile -->
<i class="bi bi-list sidebar-toggle" onclick="toggleSidebar()"></i>
<div class="overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<?php include("usermenu.php"); ?>

<!-- Main Content -->
<div class="main-content">
    <h2 class="fw-bold mb-4 text-center">New Message</h2>

    <div class="card-custom">
        <p class="text-muted"><strong>From:</strong> <?php echo htmlspecialchars($userName); ?></p>

        <form method="POST">
            <!-- Hospital Selection -->
            <div class="mb-3">
                <label class="form-label">Select Hospital</label>
                <select name="hospital" class="form-select" required>
                    <option value="">-- Select Hospital --</option>
                    <option value="General Hospital">General Hospital</option>
                    <option value="Referral Hospital">Referral Hospital</option>
                </select>
            </div>

            <!-- Role Selection -->
            <div class="mb-3">
                <label class="form-label">Select Role</label>
                <select name="receiver_type" class="form-select" required>
                    <option value="">-- Select Role --</option>
                    <option value="Administrator">Administrator</option>
                    <option value="Medical Director">Medical Director</option>
                    <option value="Doctor">Doctor</option>
                </select>
            </div>

            <!-- Subject -->
            <div class="mb-3">
                <label class="form-label">Subject</label>
                <input type="text" name="sub" class="form-control" required>
            </div>

            <!-- Message -->
            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea name="mainn" rows="6" class="form-control" required></textarea>
            </div>

            <div class="text-center">
                <button type="submit" name="send" class="button-custom">Send</button>
            </div>
        </form>
    </div>
</div>

<?php
/* =========================
   SEND MESSAGE
========================= */
if (isset($_POST['send'])) {
    $hospital = $_POST['hospital'];
    $position = $_POST['receiver_type'];
    $subject  = mysqli_real_escape_string($conn, $_POST['sub']);
    $msg      = mysqli_real_escape_string($conn, $_POST['mainn']);

    $receiver = $hospital . " - " . $position;

    $insert = mysqli_query($conn, "
        INSERT INTO message (sender, reciver, subj, message, status, datee)
        VALUES ('$userName', '$receiver', '$subject', '$msg', 'no', NOW())
    ");

    if ($insert) {
        echo "<script>alert('Message sent successfully'); window.location='userinbox.php';</script>";
    } else {
        echo "<script>alert('Failed to send message: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<script>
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

// Mobile sidebar toggle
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
