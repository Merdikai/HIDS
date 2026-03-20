<?php 
include("connection.php");
session_start(); // Start session once at the top
include("lang.php"); // Include translations

// ✅ Only allow logged-in medical directors
if(!isset($_SESSION['mid'])) {
    echo "<script>alert('Please login first!'); window.location='medlogin.php';</script>";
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
    $_SESSION['medical_language'] = $language;
    $success = t("language") . " " . t("updated_successfully"); // translated success
}

// Current language
$current = $_SESSION['medical_language'] ?? 'en';
$isRTL = in_array($current, ['ar']); // Arabic is RTL

// Current theme
$currentTheme = $_SESSION['medical_theme'] ?? 'light';

// Available languages
$languages = [
    'en' => 'en',
    'am' => 'am',
    'or' => 'or',
    'ti' => 'ti',
    'ar' => 'ar',
    'zh' => 'zh'
];

// Flag images for each language
$flags = [
    'en' => 'flags/gb.png', // UK
    'am' => 'flags/et.png', // Ethiopia
    'or' => 'flags/et.png', // Ethiopia
    'ti' => 'flags/et.png', // Ethiopia
    'ar' => 'flags/sa.png', // Saudi Arabia
    'zh' => 'flags/cn.png'  // China
];
?>
<!DOCTYPE html>
<html lang="<?php echo $current; ?>" dir="<?php echo $isRTL ? 'rtl' : 'ltr'; ?>">
<head>
<meta charset="UTF-8">
<title><?php echo t("language_settings"); ?> - Medical Director</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"/>
<style>
/* THEMES */
body.light { background:#f4f4f9; color:#333; font-family:'Poppins',sans-serif; }
body.dark  { background:#1e1e1e; color:#f0f0f0; font-family:'Poppins',sans-serif; }

/* Sidebar & Layout */
.sidebar {
    height: 100vh; width: 240px; position: fixed; top: 0; left: 0;
    background: linear-gradient(180deg, #FF6F61, #FF9472); color: white; padding-top: 20px;
    z-index: 1000; overflow-y: auto;
}
.sidebar a, .dropdown-btn {
    display: flex; align-items: center; color: #fff; padding: 12px 20px; margin:5px 10px;
    border-radius:10px; text-decoration:none; font-weight:500; justify-content: space-between; cursor:pointer;
}
.sidebar a:hover, .dropdown-btn:hover, .sidebar a.active { background:#FF3B30; color:#fff; }
.dropdown-container { display:none; flex-direction: column; padding-left:15px; }

#menu-toggle { display:none; position:fixed; top:15px; left:15px; font-size:1.8rem; z-index:1001; color:#FF6F61; cursor:pointer; }
.overlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.4); z-index:999; }
.main-content { margin-left:240px; padding:30px; transition:margin-left 0.3s; }

@media(max-width:768px){
    .main-content { margin-left:0; padding:15px; }
    #menu-toggle { display:block; }
    .sidebar { transform: translateX(-100%); transition: transform 0.3s; }
}

/* Cards & language buttons */
.card { padding:20px; border-radius:12px; background:#fff; box-shadow:0 4px 15px rgba(0,0,0,0.08); max-width:600px; margin:auto; }
.language-card { display:flex; align-items:center; justify-content:space-between; padding:10px 15px; margin:5px 0; border-radius:8px; border:1px solid #ccc; cursor:pointer; background:#f9f9f9; transition: all 0.2s; }
.language-card.active { border-color:#0d6efd; background:#e7f1ff; font-weight:bold; }
.language-label { display: flex; align-items: center; gap: 8px; }
.language-flag { width:24px; height:16px; object-fit:cover; border-radius:2px; box-shadow:0 0 1px rgba(0,0,0,0.3); }

/* Dark theme overrides */
body.dark .card { background:#2c2c2c; color:#f0f0f0; border-color:#555; }
body.dark .language-card { background:#3a3a3a; border-color:#555; color:#f0f0f0; }
body.dark .language-card.active { background:#0d6efd; color:#fff; }
body.dark .alert { background:#444; color:#f0f0f0; border:none; }
</style>
</head>
<body class="<?php echo $currentTheme; ?>">

<!-- Mobile Hamburger & Overlay -->
<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<!-- Sidebar -->
<?php include("medicalmenu.php"); ?>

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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Sidebar Toggle JS -->
<script>
const menuToggle = document.getElementById('menu-toggle');
const overlay = document.getElementById('overlay');
const sidebar = document.querySelector('.sidebar');

menuToggle?.addEventListener('click',()=>{
    if(window.innerWidth <=768){ sidebar.style.transform='translateX(0)'; overlay.style.display='block'; }
});
overlay?.addEventListener('click',()=>{
    if(window.innerWidth <=768){ sidebar.style.transform='translateX(-100%)'; overlay.style.display='none'; }
});
document.querySelectorAll('.sidebar a').forEach(link=>{
    link.addEventListener('click',()=>{
        if(window.innerWidth<=768){ sidebar.style.transform='translateX(-100%)'; overlay.style.display='none'; }
    });
});
</script>
</body>
</html>
