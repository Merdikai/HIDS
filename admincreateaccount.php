<?php
include("connection.php");
session_start();
include("lang.php"); // translations

// Protect page
if(!isset($_SESSION['SESS_MEMBER_ID'])) {
    echo "<script>alert('" . t("please_login_first") . "'); window.location='login.php';</script>";
    exit;
}

// Get current theme (from appearance.php)
$currentTheme = $_SESSION['admin_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="<?php echo $currentLang; ?>" dir="<?php echo in_array($currentLang,['ar'])?'rtl':'ltr'; ?>">
<head>
<meta charset="UTF-8">
<title><?php echo t("create_account"); ?></title>
<link rel="icon" type="image/jpg" href="images/logof.jpg"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<script src="lib/jquery.js"></script>

<style>
/* ===== Sidebar ===== */
.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    top:0; left:0;
    padding-top:20px;
    transition:left 0.3s;
    z-index:1000;
    overflow-y:auto;
}
.sidebar h2 { text-align:center; margin-bottom:1.5rem; font-size:1.5rem; font-weight:600; }
.sidebar a, .dropdown-btn {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:12px 20px;
    margin:5px 10px;
    border-radius:10px;
    text-decoration:none;
    font-weight:500;
    cursor:pointer;
    transition: background 0.2s;
}
.sidebar a:hover, .sidebar a.active, .dropdown-btn.active { background:#00aaff; color:#fff; }
.dropdown-container { display: none; flex-direction: column; padding-left: 15px; }
.dropdown-container.show { display: block; }
.dropdown-container a { padding: 10px 20px; margin: 3px 0; border-radius: 8px; font-size: 0.95rem; background: rgba(255,255,255,0.05); }
.dropdown-container a:hover { background: rgba(255,255,255,0.15); }
.dropdown-btn .bi-chevron-down { transition: transform 0.3s; }
.dropdown-btn.active .bi-chevron-down { transform: rotate(180deg); }

/* Hamburger */
.sidebar-toggle {
    display:none;
    position: fixed;
    top: 15px;
    left: 15px;
    font-size: 1.8rem;
    cursor: pointer;
    z-index: 1100;
}

/* Overlay */
.overlay {
    display:none;
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    background: rgba(0,0,0,0.4);
    z-index: 999;
}

/* Main content - centered form */
.main-content {
    margin-left: 240px; /* space for sidebar */
    padding: 30px;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

/* Form card */
.main-content form .card {
    width: 100%;
    max-width: 700px;
}

/* Footer */
footer { text-align:center; padding:12px; margin-top:20px; border-radius:10px; }

/* Mobile */
@media(max-width:768px){
    .sidebar { left:-240px; }
    .sidebar.active { left:0; }
    .sidebar-toggle { display:block; }
    .main-content { margin-left:0; padding:15px; }
    .overlay.active { display:block; }
}

/* ==============================
   THEME STYLES
============================== */
body.light { background:#f4f7fb; color:#333; }
body.dark { background:#1e1e1e; color:#f0f0f0; }

body.light .sidebar { background: linear-gradient(180deg,#003B73,#0074D9); color:#fff; }
body.dark .sidebar { background:#111; color:#f0f0f0; }
body.dark .sidebar a, body.dark .sidebar .dropdown-btn { color:#f0f0f0; }
body.dark .sidebar a:hover, body.dark .sidebar a.active, body.dark .dropdown-btn.active { background:#0d6efd; color:#fff; }

body.light .main-content .card { background:#fff; color:#333; }
body.dark .main-content .card { background:#2b2b2b; color:#f0f0f0; }
</style>

<script>
// Sidebar toggle
function toggleSidebar(){
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}
function closeSidebar(){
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
});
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
    <form method="POST" action="">
        <div class="card shadow p-4">
            <h3 class="fw-bold mb-4 text-center"><?php echo t("create_account"); ?></h3>

            <div class="mb-3">
                <label><?php echo t("id"); ?> *</label>
                <input type="text" name="id" required class="form-control">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label><?php echo t("first_name"); ?> *</label>
                    <input type="text" name="fn" required class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label><?php echo t("last_name"); ?> *</label>
                    <input type="text" name="ln" required class="form-control">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label><?php echo t("organization"); ?> *</label>
                    <select name="org" class="form-control" required>
                        <option></option>
                        <option><?php echo t("general_hospital"); ?></option>
                        <option><?php echo t("referral_hospital"); ?></option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label><?php echo t("position"); ?> *</label>
                    <select name="pos" class="form-control" required>
                        <option></option>
                        <option><?php echo t("doctor"); ?></option>
                        <option><?php echo t("medical_director"); ?></option>
                        <option><?php echo t("user"); ?></option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label><?php echo t("specialization"); ?> *</label>
                <input type="text" name="spe" required class="form-control">
            </div>

            <div class="mb-3">
                <label><?php echo t("nationality"); ?> *</label>
                <select name="nationality" class="form-control" required>
                    <option></option>
                    <option><?php echo t("ethiopia"); ?></option>
                    <option><?php echo t("kenya"); ?></option>
                    <option><?php echo t("uganda"); ?></option>
                </select>
            </div>

            <div class="text-center">
                <button type="submit" name="create" class="btn btn-primary px-4"><?php echo t("create"); ?></button>
                <button type="reset" class="btn btn-secondary px-4"><?php echo t("clear"); ?></button>
            </div>
        </div>
    </form>
</div>

</body>
</html>

<?php
if(isset($_POST['create'])){
    $fname=$_POST['fn'];
    $lname=$_POST['ln'];
    $spe=$_POST['spe'];
    $nation=$_POST['nationality'];
    $idd=$_POST['id'];
    $orgg=$_POST['org'];
    $poss=$_POST['pos'];

    $m="Hello M.D, as your request to create account for ";
    $s=" is successfully created. Default username and password is ";
    $ss="no";
    $sss="activated";
    $staa="active";

    if($poss=="User"){
        $check=mysqli_query($conn,"SELECT * FROM account WHERE ID='$idd'");
        if(mysqli_num_rows($check)!=0){
            echo "<script>alert('" . t("registered_before") . "');</script>";
        } else {
            mysqli_query($conn,"INSERT INTO account 
            (ID, username, role, password, org, status)
            VALUES
            ('$idd','$idd','User','$idd','$orgg','$sss')");
            echo "<script>alert('" . t("user_account_created") . "');</script>";
        }
    }

    if($orgg=="General hospital" && $poss!="User"){
        $query=mysqli_query($conn,"SELECT * FROM robe WHERE ID='$idd'");
        if(mysqli_num_rows($query)!=0){
            echo "<script>alert('" . t("registered_before") . "');</script>";
        } else {
            mysqli_query($conn,"INSERT INTO robe VALUES
            ('$idd','$fname','$lname','$poss','$staa','$spe','$nation','$orgg')");
            mysqli_query($conn,"INSERT INTO account VALUES
            ('$idd','$idd','$poss','$idd','$orgg','$sss')");
            mysqli_query($conn,"INSERT INTO notification VALUES
            ('','$orgg','$m $poss $fname $s $idd','$ss',NOW())");
            echo "<script>alert('" . t("successful") . "');</script>";
        }
    }
}
?>
