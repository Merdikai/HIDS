<?php
include("connection.php");
session_start();

// Only allow logged-in admins
if(!isset($_SESSION['SESS_MEMBER_ID'])) {
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit;
}

// Fetch current admin info
$admin_id = $_SESSION['SESS_MEMBER_ID'];
$res = mysqli_query($conn, "SELECT name,email FROM admin WHERE aid='$admin_id'");
$admin = mysqli_fetch_assoc($res);

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $stmt = mysqli_prepare($conn, "UPDATE admin SET name=?, email=? WHERE aid=?");
    mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $admin_id);

    if(mysqli_stmt_execute($stmt)) {
        $success = "Profile updated successfully!";
        $admin['name'] = $name;
        $admin['email'] = $email;
    } else {
        $error = "Failed to update profile!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Profile</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"/>
<style>
body { font-family:'Poppins',sans-serif; background:#f4f7fb; margin:0; }
.main-content {margin-left:240px; padding:30px;}
.card { padding:20px; border-radius:12px; background:#fff; box-shadow:0 4px 15px rgba(0,0,0,0.08);}
</style>
</head>
<body>

<?php include("adminmenu.php"); ?>

<div class="main-content">
    <h2 class="mb-4 fw-bold">Profile Settings</h2>

    <?php if(!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <div class="card">
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required value="<?=htmlspecialchars($admin['name'])?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required value="<?=htmlspecialchars($admin['email'])?>">
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Changes</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
