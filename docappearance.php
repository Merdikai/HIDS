<?php
session_start();
include("appearance.php"); // shared theme logic

// Only allow logged-in doctor
if(!isset($_SESSION['id'])){
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit;
}

// ==============================
// Handle form submission (save theme)
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['theme'])){
    $theme = ($_POST['theme'] === 'dark') ? 'dark' : 'light';
    $_SESSION['doctor_theme'] = $theme; // persist in session
    $currentTheme = $theme;
    $success = t("appearance") . " " . t("updated_successfully");
} else {
    $currentTheme = $_SESSION['doctor_theme'] ?? 'light';
}

$menuInclude = "doctormenu.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo t("appearanceSettings"); ?> - Doctor</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"/>
<style>
body.light { background:#f4f7fb; color:#333; }
body.dark { background:#1e1e1e; color:#f0f0f0; }

.main-content { margin-left:250px; padding:30px; }
.card { padding:20px; border-radius:12px; max-width:600px; margin:auto; margin-top:30px; transition: background 0.3s, color 0.3s; }

body.light .card { background:#fff; color:#333; }
body.dark .card { background:#2b2b2b; color:#f0f0f0; }

.theme-card {
    display:flex; justify-content:space-between; align-items:center;
    padding:10px 15px; margin:5px 0; border-radius:8px; border:1px solid #ccc;
    cursor:pointer; width:100%; background:#f9f9f9;
    transition: background 0.3s, color 0.3s, border-color 0.3s;
}
body.dark .theme-card { background:#333; color:#f0f0f0; border-color:#555; }
.theme-card.active { border-color:#0d6efd; background:#e7f1ff; font-weight:bold; }
body.dark .theme-card.active { background:#1f3b5b; color:#fff; }

.preview-box { margin-top:20px; padding:15px; border-radius:8px; border:1px solid #ccc; text-align:center; transition: background 0.3s, color 0.3s; }
.preview-light { background:#fff; color:#333; }
.preview-dark { background:#333; color:#f0f0f0; }

button:focus { outline:none; }
</style>
</head>
<body class="<?php echo $currentTheme; ?>">

<?php include($menuInclude); ?>

<div class="main-content">
    <h2 class="mb-4 fw-bold"><?php echo t("appearanceSettings"); ?></h2>

    <?php if (!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

    <div class="card">
        <label class="form-label mb-2"><?php echo t("chooseTheme"); ?>:</label>

        <div id="themeButtons">
            <?php foreach($themes as $key => $label):
                $activeClass = ($currentTheme === $key) ? "active" : "";
            ?>
            <button type="button" data-theme="<?php echo $key; ?>" class="theme-card <?php echo $activeClass; ?>">
                <?php echo $label; ?>
                <?php if($currentTheme === $key) echo "<i class='bi bi-check-circle-fill text-success'></i>"; ?>
            </button>
            <?php endforeach; ?>
        </div>

        <div class="preview-box <?php echo ($currentTheme==='dark') ? 'preview-dark' : 'preview-light'; ?>">
            <p><?php echo t("livePreview"); ?> <strong><?php echo ucfirst($currentTheme); ?></strong></p>
        </div>

        <!-- Save form -->
        <form method="post" class="mt-3">
            <input type="hidden" name="theme" id="themeInput" value="<?php echo $currentTheme; ?>">
            <button type="submit" class="btn btn-primary"><?php echo t("saveTheme"); ?></button>
        </form>
    </div>
</div>

<script>
const themeButtons = document.querySelectorAll(".theme-card");
const body = document.body;
const previewBox = document.querySelector(".preview-box");
const previewThemeText = previewBox.querySelector("strong");
const themeInput = document.getElementById("themeInput");

themeButtons.forEach(btn => {
    btn.addEventListener("click", () => {
        const selected = btn.getAttribute("data-theme");

        // instant preview
        body.className = selected;
        previewBox.className = "preview-box " + (selected==="dark" ? "preview-dark" : "preview-light");
        previewThemeText.textContent = selected.charAt(0).toUpperCase() + selected.slice(1);

        // highlight active button
        themeButtons.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");

        // update hidden input for form submission
        themeInput.value = selected;
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
