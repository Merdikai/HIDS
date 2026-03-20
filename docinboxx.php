<?php
include_once 'connection.php';
session_start();

// =========================
// PROTECT PAGE
// =========================
if(!isset($_SESSION['id']) || !isset($_SESSION['or'])){
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit;
}

// Logged-in doctor info
$hospital = mysqli_real_escape_string($conn, $_SESSION['or']); // Hospital name
$role     = "Doctor"; // Fixed role for inbox
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Inbox</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet"/>

<script src="lib/jquery.js"></script>

<style>
body { font-family: 'Poppins', sans-serif; background:#f4f4f9; margin:0; }
.main-content { margin-left:240px; padding:30px; }
.table-container { max-width:900px; margin:auto; background:#fff; padding:20px; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.08); }
.btn-delete { background:#dc3545; color:white; border:none; padding:8px 20px; border-radius:5px; cursor:pointer; }
.btn-delete:hover { background:#b02a37; }
@media(max-width:768px){ .main-content{margin-left:0; padding:15px;} }
</style>

<script>
$(document).ready(function(){
    // Select / Deselect all checkboxes
    $('#select_all').click(function(){
        $('input[name="checked_id[]"]').prop('checked', this.checked);
    });
});
</script>
</head>
<body>

<?php include("doctormenu.php"); ?>

<div class="main-content">
    <h2 class="mb-4 fw-bold text-center">Inbox</h2>

    <div class="table-container">
        <form method="post" onsubmit="return confirm('Delete selected messages?');">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-primary">
                    <tr>
                        <th><input type="checkbox" id="select_all"></th>
                        <th>Sender</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                // =========================
                // FETCH MESSAGES FOR DOCTOR
                // =========================
              // ✅ Fetch all messages sent to any doctor
$result = mysqli_query($conn, "
SELECT * FROM message 
WHERE reciver LIKE '%Doctor%' 
ORDER BY datee DESC
");


                if(mysqli_num_rows($result) === 0){
                    echo "<tr><td colspan='5' class='text-center text-danger'>No messages found</td></tr>";
                } else {
                    while($row = mysqli_fetch_assoc($result)){
                        echo "<tr>
                            <td><input type='checkbox' name='checked_id[]' value='".htmlspecialchars($row['mid'])."'></td>
                            <td>".htmlspecialchars($row['sender'])."</td>
                            <td>".htmlspecialchars($row['subj'])."</td>
                            <td>".htmlspecialchars($row['message'])."</td>
                            <td>".htmlspecialchars($row['datee'])."</td>
                        </tr>";
                    }
                }
                ?>
                </tbody>
            </table>

            <div class="text-end mt-3">
                <button type="submit" name="del" class="btn-delete">Delete Selected</button>
            </div>
        </form>
    </div>
</div>

<?php
// =========================
// DELETE SELECTED MESSAGES
// =========================
if(isset($_POST['del']) && !empty($_POST['checked_id'])){
    // Sanitize IDs
    $ids = array_map('intval', $_POST['checked_id']);
    $ids_str = implode(',', $ids);

    mysqli_query($conn,"DELETE FROM message WHERE mid IN ($ids_str)");
    echo "<script>location.reload();</script>";
}
?>

</body>
</html>
