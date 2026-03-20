<?php 
include("connection.php");
session_start(); // Start session once at the top
include("lang.php"); // Include translations

// ✅ Only allow logged-in doctors
if(!isset($_SESSION['id'])) { // <-- Use the session variable set during login
    echo "<script>alert('Please login first!'); window.location='doctorlogin.php';</script>";
    exit;
}

// ==============================
// Handle form submission
// ==============================
$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language = $_POST['language'] ?? 'en';

    // Save language in session (no DB for now)
    $_SESSION['doctor_language'] = $language;
    $success = t("language") . " " . t("updated_successfully"); // translated success
}

// Current language
$current = $_SESSION['doctor_language'] ?? 'en';

// Simple RTL detection (for demo purposes)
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

// Flag images for each language
$flags = [
    'en' => 'flags/gb.png', // UK flag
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
<title><?php echo t("language_settings"); ?> - Doctor</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"/>
<style>
body { font-family:'Poppins',sans-serif; background:#f4f7fb; margin:0; }
.main-content { margin-left:250px; padding:30px; transition:margin-left 0.3s; }
.card { padding:20px; border-radius:12px; background:#fff; box-shadow:0 4px 15px rgba(0,0,0,0.08); max-width:600px; margin:auto; }
.language-card { display:flex; align-items:center; justify-content:space-between; padding:10px 15px; margin:5px 0; border-radius:8px; border:1px solid #ccc; cursor:pointer; background:#f9f9f9; transition: all 0.2s; }
.language-card.active { border-color:#0d6efd; background:#e7f1ff; font-weight:bold; }

/* Inline flag + text alignment */
.language-label {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Flag images */
.language-flag {
    width: 24px;
    height: 16px;
    object-fit: cover;
    border-radius: 2px;
    box-shadow: 0 0 1px rgba(0,0,0,0.3);
}
</style>
</head>
<body>

<?php include("doctormenu.php"); // Your doctor sidebar/menu ?>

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
</body>
</html>
