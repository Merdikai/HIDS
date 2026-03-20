<?php
include_once 'connection.php';
session_start();

// Protect page
if(!isset($_SESSION['mid'])){
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit;
}

$medid = $_SESSION['mid'] ?? 0;
$medName = $_SESSION['name'] ?? '';
$hospital = $_SESSION['mor'] ?? '';

/* ===============================
   THEME (ADDED ONLY)
================================ */
$currentTheme = $_SESSION['medical_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Inbox</title>
<link rel="icon" type="image/png" href="images/logo.png"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<script src="lib/jquery.js"></script>

<style>
/* ===== THEME BASE ===== */
body.light{
    font-family:'Poppins',sans-serif;
    background:#f4f4f9;
    margin:0;
    color:#333;
}
body.dark{
    font-family:'Poppins',sans-serif;
    background:#1e1e1e;
    margin:0;
    color:#f0f0f0;
}

/* Sidebar */
.sidebar{
    height: 100vh;
    width: 240px;
    position: fixed;
    top:0;
    left:0;
    padding-top:20px;
    transition: transform 0.3s ease, background 0.3s;
    z-index:1000;
}

/* Light */
body.light .sidebar{
    background: linear-gradient(180deg,#FF6F61,#FF9472);
    color:#fff;
}

/* Dark */
body.dark .sidebar{
    background: linear-gradient(180deg,#1f1f1f,#2c2c2c);
    color:#f0f0f0;
}

.sidebar a,.dropdown-btn{
    display:flex;
    align-items:center;
    padding:12px 20px;
    margin:5px 10px;
    border-radius:10px;
    text-decoration:none;
    font-weight:500;
    justify-content:space-between;
    cursor:pointer;
}

/* Hover */
body.light .sidebar a:hover,
body.light .sidebar a.active,
body.light .dropdown-btn:hover{
    background:#FF3B30;
}
body.dark .sidebar a:hover,
body.dark .sidebar a.active,
body.dark .dropdown-btn:hover{
    background:#444;
}

.dropdown-container{ display:none; flex-direction:column; padding-left:15px; }

/* Hamburger toggle */
#menu-toggle{
    display:none;
    position:fixed;
    top:15px;
    left:15px;
    font-size:1.8rem;
    z-index:1001;
    cursor:pointer;
}
body.light #menu-toggle{ color:#FF6F61; }
body.dark  #menu-toggle{ color:#f0f0f0; }

/* Overlay */
.overlay{
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background: rgba(0,0,0,0.4);
    z-index:999;
}

/* Main content */
.main-content{ margin-left:240px; padding:30px; transition:margin-left 0.3s; }

/* Table card */
.table-container{
    max-width:1000px;
    margin:auto;
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}
body.dark .table-container{ background:#2b2b2b; color:#f0f0f0; }

/* Table styling */
table{ margin-top:15px; }
th{ background:#FF6F61 !important; color:#fff; text-align:center; }
body.dark th{ background:#333 !important; }
td{ vertical-align:middle; }

/* Delete button */
.btn-delete{ background:#dc3545; color:#fff; border-radius:6px; padding:6px 12px; border:none; }
body.dark .btn-delete{ background:#a33; }

/* Mobile */
@media(max-width:768px){
    .main-content{ margin-left:0; padding:15px; }
    #menu-toggle{ display:block; }
    .sidebar{ transform:translateX(-100%); }
}
</style>
</head>

<body class="<?php echo $currentTheme; ?>">

<!-- Hamburger & Overlay -->
<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<!-- Sidebar -->
<?php include("medicalmenu.php"); ?>

<div class="main-content">
    <h2 class="mb-4 fw-bold">Inbox</h2>

    <div class="table-container">
        <form method="post" onsubmit="return confirm('Delete selected messages?');">
            <table class="table table-striped table-bordered align-middle text-center">
                <thead>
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
                $result = mysqli_query($conn,"
                    SELECT * FROM message 
                    WHERE reciver LIKE '%Medical director%' 
                    ORDER BY datee DESC
                ");

                if(mysqli_num_rows($result) === 0){
                    echo "<tr><td colspan='5' class='text-center text-danger'>No messages found</td></tr>";
                } else {
                    while($row = mysqli_fetch_assoc($result)){
                        echo "<tr>
                            <td><input type='checkbox' name='checked_id[]' value='{$row['mid']}'></td>
                            <td>{$row['sender']}</td>
                            <td>{$row['subj']}</td>
                            <td>{$row['message']}</td>
                            <td>{$row['datee']}</td>
                        </tr>";
                    }
                }
                ?>
                </tbody>
            </table>

            <div class="text-end mt-3">
                <button type="submit" name="del" class="btn btn-delete">Delete Selected</button>
            </div>
        </form>
    </div>
</div>

<?php
if(isset($_POST['del']) && !empty($_POST['checked_id'])){
    foreach($_POST['checked_id'] as $mid){
        mysqli_query($conn,"DELETE FROM message WHERE mid='$mid'");
    }
    echo "<script>location.reload();</script>";
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Mobile sidebar toggle
const menuToggle = document.getElementById('menu-toggle');
const overlay = document.getElementById('overlay');
const sidebar = document.querySelector('.sidebar');

menuToggle?.addEventListener('click', ()=>{
    if(window.innerWidth <= 768){
        sidebar.style.transform = 'translateX(0)';
        overlay.style.display = 'block';
    }
});

overlay?.addEventListener('click', ()=>{
    if(window.innerWidth <= 768){
        sidebar.style.transform = 'translateX(-100%)';
        overlay.style.display = 'none';
    }
});

// Close sidebar when clicking links
document.querySelectorAll('.sidebar a').forEach(link=>{
    link.addEventListener('click', ()=>{
        if(window.innerWidth <= 768){
            sidebar.style.transform = 'translateX(-100%)';
            overlay.style.display = 'none';
        }
    });
});

// Select / Deselect all checkboxes
$('#select_all').on('click', function(){
    $('input[name="checked_id[]"]').prop('checked', this.checked);
});
</script>
</body>
</html>
