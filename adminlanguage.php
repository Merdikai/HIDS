<?php 
include("connection.php");
session_start(); // start session once
include("lang.php"); // translations

// Only allow logged-in admins
if(!isset($_SESSION['SESS_MEMBER_ID'])) {
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit;
}

// ==============================
// Handle form submission (language)
// ==============================
$success = '';
$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['language'])) {
    $language = $_POST['language'];
    $_SESSION['admin_language'] = $language;
    $success = t("language") . " " . t("updated_successfully");
}

// ==============================
// Current language
// ==============================
$current = $_SESSION['admin_language'] ?? 'en';
$isRTL = in_array($current, ['ar']); // Arabic RTL

// ==============================
// Available languages
// ==============================
$languages = [
    'en'=>'en','am'=>'am','or'=>'or','ti'=>'ti','ar'=>'ar','zh'=>'zh'
];

// Flag images
$flags = [
    'en'=>'flags/gb.png',
    'am'=>'flags/et.png',
    'or'=>'flags/et.png',
    'ti'=>'flags/et.png',
    'ar'=>'flags/sa.png',
    'zh'=>'flags/cn.png'
];

// ==============================
// Theme handling
// ==============================
$sessionKey = 'admin_theme';
$currentTheme = $_SESSION[$sessionKey] ?? 'light'; // default light
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['theme'])) {
    $currentTheme = ($_POST['theme'] === 'dark') ? 'dark' : 'light';
    $_SESSION[$sessionKey] = $currentTheme;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $current; ?>" dir="<?php echo $isRTL ? 'rtl' : 'ltr'; ?>">
<head>
<meta charset="UTF-8">
<title><?php echo t("language_settings"); ?> - Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"/>
<style>
body { font-family:'Poppins',sans-serif; margin:0; transition: background 0.3s, color 0.3s; }
body.light { background:#f4f7fb; color:#000; }
body.dark { background:#1b1b1b; color:#fff; }
.main-content { margin-left:240px; padding:30px; transition:margin-left 0.3s; }
.card { padding:20px; border-radius:12px; background:#fff; box-shadow:0 4px 15px rgba(0,0,0,0.08); max-width:600px; margin:auto; transition: background 0.3s, color 0.3s; }
body.dark .card { background:#2b2b2b; color:#fff; }

.language-card { display:flex; align-items:center; justify-content:space-between; padding:10px 15px; margin:5px 0; border-radius:8px; border:1px solid #ccc; cursor:pointer; background:#f9f9f9; transition: all 0.2s; }
.language-card.active { border-color:#0d6efd; background:#e7f1ff; font-weight:bold; }
body.dark .language-card { background:#3a3a3a; border-color:#555; }
body.dark .language-card.active { background:#0d6efd; color:#fff; }

.language-label { display:flex; align-items:center; gap:8px; }
.language-flag { width:24px; height:16px; object-fit:cover; border-radius:2px; box-shadow:0 0 1px rgba(0,0,0,0.3); }

.theme-btn { cursor:pointer; border:none; background:none; font-size:1.2rem; }
</style>
</head>
<body class="<?php echo $currentTheme; ?>">

<?php include("adminmenu.php"); ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><?php echo t("language_settings"); ?></h2>
        <form method="post" id="themeForm">
            <input type="hidden" name="theme" id="themeInput" value="<?php echo $currentTheme; ?>">
            <button type="submit" class="theme-btn" id="themeToggle">
                <?php echo ($currentTheme === 'dark') ? '<i class="bi bi-sun-fill"></i>' : '<i class="bi bi-moon-fill"></i>'; ?>
            </button>
        </form>
    </div>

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
// Toggle theme without page reload (visual feedback)
document.getElementById('themeToggle').addEventListener('click', function(e){
    e.preventDefault();
    let body = document.body;
    let input = document.getElementById('themeInput');
    if(body.classList.contains('dark')) {
        body.classList.replace('dark','light');
        input.value = 'light';
    } else {
        body.classList.replace('light','dark');
        input.value = 'dark';
    }
    document.getElementById('themeForm').submit();
});
</script>
</body>
</html>
