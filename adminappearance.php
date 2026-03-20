<?php
session_start();
include("appearance.php"); // your shared logic
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo t("appearanceSettings"); ?> - Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"/>

<style>
body.light { background:#f4f7fb; color:#333; }
body.dark { background:#1e1e1e; color:#f0f0f0; }

.main-content { margin-left:250px; padding:30px; }
.card { padding:20px; border-radius:12px; max-width:600px; margin:auto; margin-top:30px; }

body.light .card { background:#fff; color:#333; }
body.dark .card { background:#2b2b2b; color:#f0f0f0; }

.theme-card {
    display:flex; justify-content:space-between; align-items:center;
    padding:10px 15px; margin:5px 0; border-radius:8px; border:1px solid #ccc;
    cursor:pointer; width:100%; background:#f9f9f9;
}
body.dark .theme-card { background:#333; color:#f0f0f0; border-color:#555; }
.theme-card.active { border-color:#0d6efd; background:#e7f1ff; font-weight:bold; }
body.dark .theme-card.active { background:#1f3b5b; }

.preview-box { margin-top:20px; padding:15px; border-radius:8px; border:1px solid #ccc; text-align:center; }
.preview-light { background:#fff; color:#333; }
.preview-dark { background:#333; color:#f0f0f0; }
</style>
</head>

<body class="<?php echo $currentTheme; ?>">

<?php include($menuInclude ?? ''); ?>

<div class="main-content">
    <h2 class="mb-4 fw-bold"><?php echo t("appearanceSettings"); ?></h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="post">
            <label class="form-label mb-2"><?php echo t("chooseTheme"); ?>:</label>
            <?php foreach ($themes as $key => $label): 
                $activeClass = ($currentTheme === $key) ? "active" : "";
            ?>
            <button type="submit" name="theme" value="<?php echo $key; ?>" class="theme-card <?php echo $activeClass; ?>">
                <?php echo $label; ?>
                <?php if ($currentTheme === $key): ?>
                    <i class="bi bi-check-circle-fill text-success"></i>
                <?php endif; ?>
            </button>
            <?php endforeach; ?>
        </form>

        <div class="preview-box <?php echo ($currentTheme === 'dark') ? 'preview-dark' : 'preview-light'; ?>">
            <p><?php echo t("livePreview"); ?> <strong><?php echo ucfirst($currentTheme); ?></strong></p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
