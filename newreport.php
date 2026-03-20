<?php
include_once 'connection.php';
session_start();

// Protect page
if(!isset($_SESSION['aid'])){
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit;
}

$aid = $_SESSION['aid'];
$type = "New account"; // Filter for new accounts

// ==============================
// THEME SUPPORT
// ==============================
$currentTheme = $_SESSION['admin_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>New Account Report</title>
<link rel="icon" type="image/png" href="images/logo.png"/>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>

<script src="lib/jquery.js"></script>

<style>
body { font-family: 'Poppins', sans-serif; margin:0; background:#f4f7fb; }

/* DARK THEME */
body.dark {
    background: #1e1e1e;
    color: #f0f0f0;
}
body.dark .table-container { background: #2b2b2b; color:#f0f0f0; }
body.dark input, body.dark select, body.dark textarea { background: #3a3a3a; color:#f0f0f0; border-color: #555; }
body.dark .form-control:focus, body.dark .form-select:focus, body.dark textarea:focus { box-shadow:none; border-color:#0074D9; }

/* Sidebar */
.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    top:0; left:0;
    background: linear-gradient(180deg,#003B73,#0074D9);
    color:white;
    padding-top:20px;
    transition:left 0.3s;
    z-index:1000;
    overflow-y:auto;
}
.sidebar a, .dropdown-btn {
    display:flex; align-items:center; justify-content:space-between;
    color:#fff; padding:12px 20px; margin:5px 10px;
    border-radius:10px; text-decoration:none; font-weight:500; cursor:pointer;
    transition: background 0.2s;
}
.sidebar a:hover, .sidebar a.active, .dropdown-btn.active { background:#00aaff; color:#fff; }
.dropdown-container { display: none; flex-direction: column; padding-left: 15px; }
.dropdown-container.show { display: block; }
.dropdown-container a { padding:10px 20px; margin:3px 0; border-radius:8px; font-size:0.95rem; background: rgba(255,255,255,0.05);}
.dropdown-container a:hover { background: rgba(255,255,255,0.15); }
.dropdown-btn .bi-chevron-down { transition: transform 0.3s; }
.dropdown-btn.active .bi-chevron-down { transform: rotate(180deg); }

/* Hamburger */
.sidebar-toggle { display:none; position:fixed; top:15px; left:15px; font-size:1.8rem; cursor:pointer; z-index:1100; color:#003B73; }
/* Overlay */
.overlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); z-index:999; }
/* Main content */
.main-content { margin-left:240px; padding:30px; transition:margin-left 0.3s; }
/* Table container */
.table-container { max-width:900px; margin:auto; margin-top:30px; background:#fff; padding:20px; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.08); }
/* Footer */
footer { background:#003B73; color:white; text-align:center; padding:12px; margin-top:20px; border-radius:10px; }
/* Mobile */
@media(max-width:768px){
    .sidebar { left:-240px; }
    .sidebar.active { left:0; }
    .sidebar-toggle { display:block; }
    .main-content { margin-left:0; padding:15px; }
    .overlay.active { display:block; }
}
</style>

<script>
function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}
function closeSidebar() {
    document.querySelector('.sidebar').classList.remove('active');
    document.querySelector('.overlay').classList.remove('active');
}

document.addEventListener("DOMContentLoaded", function(){
    // Dropdown menus
    document.querySelectorAll(".dropdown-btn").forEach(function(btn){
        btn.addEventListener("click", function(){
            this.classList.toggle("active");
            const container = this.nextElementSibling;
            if(container) container.classList.toggle("show");
        });
    });

    // Select all checkboxes
    $('#select_all').on('click', function(){
        $('.checkbox').prop('checked', this.checked);
    });
    $('.checkbox').on('click', function(){
        $('#select_all').prop('checked', $('.checkbox:checked').length === $('.checkbox').length);
    });
});

function confirmDelete() {
    return confirm('Are you sure you want to delete selected items?');
}
</script>
</head>

<body class="<?php echo $currentTheme; ?>">

<!-- Hamburger -->
<i class="bi bi-list sidebar-toggle" onclick="toggleSidebar()"></i>
<div class="overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<?php include("adminmenu.php"); ?>

<!-- Main Content -->
<div class="main-content">
    <h3 class="fw-bold mb-4 text-center">New Account Report</h3>

    <div class="table-container">
        <form method="post" onsubmit="return confirmDelete();">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-primary">
                    <tr>
                        <th style="width:40px;"><input type="checkbox" id="select_all"></th>
                        <th>Sender</th>
                        <th>Description</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                // Fetch new account reports
                $stmt = $conn->prepare("SELECT * FROM report WHERE type=? ORDER BY date DESC");
                $stmt->bind_param("s", $type);
                $stmt->execute();
                $result = $stmt->get_result();

                if($result->num_rows === 0){
                    echo "<tr><td colspan='4' class='text-center text-danger fs-5'>No new accounts found!</td></tr>";
                } else {
                    while($row = $result->fetch_assoc()){
                        $rid = htmlspecialchars($row['rid']);
                        $sender = htmlspecialchars($row['sender']);
                        $desc = htmlspecialchars($row['description']);
                        $date = htmlspecialchars($row['Date']);

                        echo "<tr>
                            <td><input type='checkbox' name='checked_id[]' class='checkbox' value='{$rid}'></td>
                            <td>{$sender}</td>
                            <td>{$desc}</td>
                            <td>{$date}</td>
                        </tr>";
                    }
                }
                $stmt->close();
                ?>
                </tbody>
            </table>
            <div class="text-end mt-3">
                <button type="submit" name="del" class="btn btn-danger">Delete Selected</button>
            </div>
        </form>
    </div>
</div>

<?php
// Handle deletion safely
if(isset($_POST['del']) && !empty($_POST['checked_id'])){
    $ids = array_map('intval', $_POST['checked_id']); // sanitize ids
    $id_list = implode(',', $ids);
    $del_query = "DELETE FROM report WHERE rid IN ($id_list)";
    mysqli_query($conn, $del_query);
    echo "<script>window.location.href=window.location.href;</script>";
}
?>

</body>
</html>
