<?php
include("connection.php");
session_start();

/* =========================
   PROTECT PAGE
========================= */
if (!isset($_SESSION['id'])) {
    echo "<script>alert('Please login first'); window.location='login.php';</script>";
    exit;
}

/* =========================
   LOGGED-IN DOCTOR INFO
========================= */
$doctorId = $_SESSION['id'];
$doctorHospital = $_SESSION['or']; // Doctor's own hospital (for reference)

$doctorName = "";

// Fetch doctor full name
if ($doctorHospital === "General hospital") {
    $q = mysqli_query($conn, "SELECT firstname, lastname FROM robe WHERE ID='$doctorId' LIMIT 1");
} else {
    $q = mysqli_query($conn, "SELECT firstname, lastname FROM gobaref WHERE ID='$doctorId' LIMIT 1");
}

if ($row = mysqli_fetch_assoc($q)) {
    $doctorName = $row['firstname'] . " " . $row['lastname'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>New Message</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet"/>

<style>
body { font-family:Poppins, sans-serif; background:#e9f7ef; margin:0; }
.main-content { margin-left:240px; padding:30px; }
.card-custom { background:#fff; border-radius:16px; padding:20px; box-shadow:0 5px 20px rgba(0,0,0,.08); max-width:600px; margin:auto; }
.button-custom { background:#0F9D58; color:#fff; border:none; border-radius:8px; padding:10px 20px; cursor:pointer; }
.button-custom:hover { background:#34A853; }
@media(max-width:768px){ .main-content { margin-left:0; padding:15px; } }
</style>
</head>

<body>

<?php include("doctormenu.php"); ?>

<div class="main-content">
    <h2 class="fw-bold mb-4 text-center">New Message</h2>

    <div class="card-custom">
        <p class="text-muted"><strong>From:</strong> <?php echo htmlspecialchars($doctorName); ?></p>

        <form method="POST">
            <!-- Hospital Selection -->
            <div class="mb-3">
                <label class="form-label">Select Hospital</label>
                <select name="hospital" class="form-select" required>
                    <option value="">-- Select Hospital --</option>
                    <option value="General hospital">General Hospital</option>
                    <option value="Referral Hospital">Referral Hospital</option>
                </select>
            </div>

            <!-- Receiver Role -->
            <div class="mb-3">
                <label class="form-label">Select Role</label>
                <select name="receiver_type" class="form-select" required>
                    <option value="">-- Select Role --</option>
                    <option value="Administrator">Administrator</option>
                    <option value="Medical director">Medical Director</option>
                    <option value="User">User</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Subject</label>
                <input type="text" name="sub" class="form-control" required>
            </div>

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

    // Recipient format: Hospital - Role
    $receiver = $hospital . " - " . $position;

    $insert = mysqli_query($conn, "
        INSERT INTO message (sender, reciver, subj, message, status, datee)
        VALUES ('$doctorName', '$receiver', '$subject', '$msg', 'no', NOW())
    ");

    if ($insert) {
        echo "<script>alert('Message sent successfully'); </script>";
    } else {
        echo "<script>alert('Failed to send message: " . mysqli_error($conn) . "');</script>";
    }
}
?>

</body>
</html>
