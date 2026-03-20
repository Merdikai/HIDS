<?php
include_once 'connection.php';
if (!isset($_SESSION)) session_start();

// Protect page
if(!isset($_SESSION['uid'])){ 
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit;
}

// ==========================
// User info & theme
// ==========================
$userId   = $_SESSION['uid'] ?? 0;
$userName = $_SESSION['name'] ?? '';
$currentTheme = $_SESSION['user_theme'] ?? 'light'; // persist theme
$bodyClass = $currentTheme;

// Fetch unread messages count
$qmsg = mysqli_query($conn, "SELECT * FROM message WHERE reciver='$userName' AND status='no'");
$inn = mysqli_num_rows($qmsg);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Inbox</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet"/>
<script src="lib/jquery.js"></script>

<style>
/* ===== Theme-aware body ===== */
body.light { background:#f4f4f9; color:#333; }
body.dark  { background:#1e1e1e; color:#f0f0f0; }

/* ===== Sidebar ===== */
body.light .sidebar { background: linear-gradient(180deg,#003B73,#0074D9); color:white; }
body.dark  .sidebar { background:#1e1e1e; color:#f0f0f0; }
body.light .sidebar a, body.light .dropdown-btn { color:white; }
body.dark  .sidebar a, body.dark .dropdown-btn { color:#f0f0f0; }
body.light .sidebar a:hover, body.light .dropdown-btn:hover, body.light .sidebar a.active { background:#00aaff; }
body.dark .sidebar a:hover, body.dark .dropdown-btn:hover, body.dark .sidebar a.active { background:#444; }
body.light .dropdown-container a { background: rgba(255,255,255,0.1); color:white; }
body.dark .dropdown-container a { background: rgba(255,255,255,0.05); color:#f0f0f0; }

body { font-family:'Poppins',sans-serif; display:flex; margin:0; transition: background 0.3s, color 0.3s; }

/* Sidebar styling */
.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 20px;
    z-index:1000;
    display:flex;
    flex-direction: column;
    transition: background 0.3s, color 0.3s, left 0.3s;
}
.sidebar a, .dropdown-btn {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:12px 20px;
    margin:5px 10px;
    border-radius:10px;
    text-decoration:none;
    cursor:pointer;
    font-weight:500;
    transition: background 0.3s, color 0.3s;
}
.dropdown-container { display:none; flex-direction: column; padding-left: 15px; margin-bottom:5px; }
.dropdown-btn .bi-caret-down-fill { transition: transform 0.3s; }
.dropdown-btn.active .bi-caret-down-fill { transform: rotate(180deg); }

/* Mobile toggle */
.sidebar-toggle { display:none; position: fixed; top:15px; left:15px; font-size:1.8rem; cursor:pointer; z-index:1100; color:#0074D9; }
.overlay { display:none; position: fixed; inset:0; background: rgba(0,0,0,0.4); z-index:999; }

/* Main content */
.main-content { margin-left:240px; padding:30px; flex:1; transition: background 0.3s, color 0.3s; }
body.light .main-content { background:#f4f4f9; color:#333; }
body.dark  .main-content { background:#1e1e1e; color:#f0f0f0; }

.table-container { max-width:900px; margin:auto; background:#fff; padding:20px; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.08); }
body.dark .table-container { background:#2b2b2b; color:#f0f0f0; box-shadow:0 5px 20px rgba(0,0,0,0.3); }

.btn-delete { background:#dc3545; color:white; border:none; padding:8px 20px; border-radius:5px; cursor:pointer; }
.btn-delete:hover { background:#b02a37; }

@media(max-width:768px){
    .sidebar { left:-240px; }
    .sidebar.active { left:0; }
    .sidebar-toggle { display:block; }
    .overlay.active { display:block; }
    .main-content { margin-left:0; padding:15px; }
}
</style>
</head>
<body class="<?php echo $bodyClass; ?>">

<!-- Mobile toggle -->
<i class="bi bi-list sidebar-toggle" onclick="toggleSidebar()"></i>
<div class="overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<?php include("usermenu.php"); ?>

<!-- Main content -->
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
                $result = mysqli_query($conn, "
                    SELECT * FROM message
                    WHERE reciver='$userName'
                    ORDER BY datee DESC
                ");

                if(mysqli_num_rows($result) === 0){
                    echo "<tr><td colspan='5' class='text-center text-danger'>No messages found</td></tr>";
                } else {
                    while($row = mysqli_fetch_assoc($result)){
                        echo "<tr>
                            <td><input type='checkbox' name='checked_id[]' value='".intval($row['mid'])."'></td>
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
// Delete selected messages
if(isset($_POST['del']) && !empty($_POST['checked_id'])){
    $ids = array_map('intval', $_POST['checked_id']);
    $ids_str = implode(',', $ids);
    mysqli_query($conn,"DELETE FROM message WHERE mid IN ($ids_str)");
    echo "<script>location.reload();</script>";
}
?>

<script>
$(document).ready(function(){
    $('#select_all').click(function(){
        $('input[name="checked_id[]"]').prop('checked', this.checked);
    });

    // Dropdown toggle
    document.querySelectorAll('.dropdown-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.classList.toggle('active');
            const container = btn.nextElementSibling;
            if(container){
                container.style.display = (container.style.display === "flex") ? "none" : "flex";
            }
        });
    });
});

// Mobile sidebar toggle
function toggleSidebar(){
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}
function closeSidebar(){
    document.querySelector('.sidebar').classList.remove('active');
    document.querySelector('.overlay').classList.remove('active');
}
</script>
</body>
</html>
