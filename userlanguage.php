<?php
include("connection.php");
session_start(); // Start session once at the top
include("lang.php"); // Include translations

// ✅ Only allow logged-in users
if(!isset($_SESSION['uid'])) {
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit;
}

// ==============================
// Handle form submission
// ==============================
$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language = $_POST['language'] ?? 'en';

    // Save language in session
    $_SESSION['user_language'] = $language;
    $success = t("language") . " " . t("updated_successfully");
}

// Current language
$current = $_SESSION['user_language'] ?? 'en';

// RTL detection
$isRTL = in_array($current, ['ar']); // Arabic is RTL

// Available languages
$languages = [
    'en' => 'en',
    'am' => 'am',
    'or' => 'or',
    'ti' => 'ti',
    'ar' => 'ar',
    'zh' => 'zh'
];

// Flags
$flags = [
    'en' => 'flags/gb.png',
    'am' => 'flags/et.png',
    'or' => 'flags/et.png',
    'ti' => 'flags/et.png',
    'ar' => 'flags/sa.png',
    'zh' => 'flags/cn.png'
];

// Theme
$currentTheme = $_SESSION['user_theme'] ?? 'light';
$bodyClass = $currentTheme;
?>
<!DOCTYPE html>
<html lang="<?php echo $current; ?>" dir="<?php echo $isRTL ? 'rtl' : 'ltr'; ?>">
<head>
<meta charset="UTF-8">
<title><?php echo t("language_settings"); ?> - User</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
/* ============================== */
/* THEME STYLES */
/* ============================== */
body.light { background:#f4f7fb; color:#333; }
body.dark  { background:#1e1e1e; color:#f0f0f0; }

.main-content { margin-left:250px; padding:30px; transition:margin-left 0.3s, background 0.3s, color 0.3s; }
body.light .main-content { background:#f4f7fb; color:#333; }
body.dark  .main-content { background:#1e1e1e; color:#f0f0f0; }

/* Sidebar */
.sidebar { height:100vh; width:240px; position:fixed; top:0; left:0; padding-top:20px; z-index:1000; transition: left 0.3s; }
body.light .sidebar { background: linear-gradient(180deg,#003B73,#0074D9); color:white; }
body.dark  .sidebar { background:#2c2c2c; color:#f0f0f0; }
.sidebar a, .dropdown-btn { display:flex; align-items:center; justify-content:space-between; padding:12px 20px; margin:5px 10px; border-radius:10px; text-decoration:none; cursor:pointer; font-weight:500; transition: background 0.3s; }
body.light .sidebar a:hover, body.light .dropdown-btn:hover, body.light .sidebar a.active { background:#00aaff; }
body.dark .sidebar a:hover, body.dark .dropdown-btn:hover, body.dark .sidebar a.active { background:#444; }

/* Overlay */
.sidebar-toggle { display:none; position: fixed; top:15px; left:15px; font-size:1.8rem; cursor:pointer; z-index:1100; color:#0074D9; }
.overlay { display:none; position: fixed; inset:0; background: rgba(0,0,0,0.4); z-index:999; }

/* ============================== */
/* LANGUAGE CARD */
/* ============================== */
.card { padding:20px; border-radius:12px; background:#fff; box-shadow:0 4px 15px rgba(0,0,0,0.08); max-width:600px; margin:auto; transition: background 0.3s, color 0.3s; }
body.dark .card { background:#2b2b2b; color:#f0f0f0; box-shadow:0 4px 15px rgba(0,0,0,0.4); }

.language-card { display:flex; align-items:center; justify-content:space-between; padding:10px 15px; margin:5px 0; border-radius:8px; border:1px solid #ccc; cursor:pointer; background:#f9f9f9; transition: all 0.2s; }
body.dark .language-card { background:#3a3a3a; border-color:#555; color:#f0f0f0; }
.language-card.active { border-color:#0d6efd; background:#e7f1ff; font-weight:bold; }
body.dark .language-card.active { background:#0a3b5f; border-color:#0d6efd; color:#fff; }

/* Flag and text */
.language-label { display:flex; align-items:center; gap:8px; }
.language-flag { width:24px; height:16px; object-fit:cover; border-radius:2px; box-shadow:0 0 1px rgba(0,0,0,0.3); }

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

<i class="bi bi-list sidebar-toggle" onclick="toggleSidebar()"></i>
<div class="overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<?php include("usermenu.php"); ?>

<!-- Main Content -->
<div class="main-content">
    <h2 class="mb-4 fw-bold"><?php echo t("language_settings"); ?></h2>

    <?php if(!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <div class="card">
        <form method="post">
            <label class="form-label mb-2"><?php echo t("select_language"); ?>:</label>
            <?php foreach($languages as $key => $langCode): 
                $activeClass = ($current == $key) ? "active" : "";
            ?>
            <button type="submit" name="language" value="<?php echo $key; ?>" class="language-card <?php echo $activeClass; ?>">
                <span class="language-label">
                    <?php if(isset($flags[$key])): ?>
                        <img src="<?php echo $flags[$key]; ?>" alt="<?php echo $key; ?> flag" class="language-flag">
                    <?php endif; ?>
                    <span><?php echo t($key); ?></span>
                </span>
                <?php if($current == $key) echo "<i class='bi bi-check-circle-fill text-success'></i>"; ?>
            </button>
            <?php endforeach; ?>
        </form>

        <div class="mt-3">
            <strong><?php echo t("current_direction"); ?>:</strong> <?php echo $isRTL ? t("rtl") : t("ltr"); ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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

// Dropdown toggle
var dropdowns = document.getElementsByClassName("dropdown-btn");
for (var i = 0; i < dropdowns.length; i++) {
    dropdowns[i].addEventListener("click", function () {
        this.classList.toggle("active");
        var container = this.nextElementSibling;
        if(container){
            container.style.display = container.style.display === "flex" ? "none" : "flex";
        }
    });
}
</script>
</body>
</html>
