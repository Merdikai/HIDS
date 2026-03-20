<?php
session_start();
include_once 'connection.php';

// Only Medical Director can access
if(!isset($_SESSION['mid'])){
    echo "<script>alert('Access denied! Please login as Medical Director.'); window.location='login.php';</script>";
    exit;
}
$mid = $_SESSION['mid'];

// Theme
$currentTheme = $_SESSION['medical_theme'] ?? 'light';

// Handle adding new service
if(isset($_POST['add_service'])){
    $typee    = mysqli_real_escape_string($conn, $_POST['typee'] ?? '');
    $price    = floatval($_POST['price'] ?? 0);
    $hospital = mysqli_real_escape_string($conn, $_POST['hospital'] ?? '');
    $status   = mysqli_real_escape_string($conn, $_POST['status'] ?? 'active');
    $block    = mysqli_real_escape_string($conn, $_POST['block'] ?? 'no');

    if($typee != '' && $price > 0 && $hospital != ''){
        mysqli_query($conn, "INSERT INTO service (typee, price, hospital, status, block) 
                             VALUES ('$typee', '$price', '$hospital', '$status', '$block')");
        echo "<script>alert('Service added successfully!'); window.location='".$_SERVER['PHP_SELF']."';</script>";
        exit;
    } else {
        echo "<script>alert('Please fill all required fields correctly!');</script>";
    }
}

// Handle bulk delete
if(isset($_POST['del'])){
    $box = $_POST['checked_id'] ?? [];
    foreach($box as $val){
        $val = intval($val);
        mysqli_query($conn,"DELETE FROM service WHERE id=$val");
    }
    echo "<script>window.location.href=window.location.href;</script>";
}

// Handle block/unblock toggle
if(isset($_GET['block_id'])){
    $id = intval($_GET['block_id']);
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT block FROM service WHERE id=$id"));
    if($row){
        $new = ($row['block']=='no') ? 'yes' : 'no';
        mysqli_query($conn,"UPDATE service SET block='$new' WHERE id=$id");
        header("Location:".$_SERVER['PHP_SELF']);
        exit;
    }
}

// Handle status toggle (active/deactive)
if(isset($_GET['status_id'])){
    $id = intval($_GET['status_id']);
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM service WHERE id=$id"));
    if($row){
        $new = ($row['status']=='active') ? 'deactive' : 'active';
        mysqli_query($conn,"UPDATE service SET status='$new' WHERE id=$id");
        header("Location:".$_SERVER['PHP_SELF']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Medical Director - Services</title>
<link rel="icon" type="image/png" href="images/logo.png"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<script src="js/jquery.min.js"></script>

<style>
/* ===== THEME BASE ===== */
body.light{ font-family:'Poppins',sans-serif; background:#f4f7fb; color:#333; margin:0; }
body.dark{ font-family:'Poppins',sans-serif; background:#1e1e1e; color:#f0f0f0; margin:0; }

/* Sidebar */
.sidebar{
    height:100vh; width:240px; position:fixed; top:0; left:0; padding-top:20px; transition: transform 0.3s, background 0.3s; z-index:1000; overflow-y:auto;
}
body.light .sidebar{ background: linear-gradient(180deg,#FF6F61,#FF9472); color:#fff; }
body.dark .sidebar{ background: linear-gradient(180deg,#1f1f1f,#2c2c2c); color:#f0f0f0; }

.sidebar a{ display:flex; align-items:center; padding:12px 20px; margin:5px 10px; border-radius:10px; text-decoration:none; font-weight:500; justify-content:space-between; cursor:pointer; }
body.light .sidebar a:hover, body.light .sidebar a.active{ background:#FF3B30; }
body.dark .sidebar a:hover, body.dark .sidebar a.active{ background:#444; }

.dropdown-container{ display:none; flex-direction:column; padding-left:15px; }

/* Hamburger & overlay */
#menu-toggle{ display:none; position:fixed; top:15px; left:15px; font-size:1.8rem; z-index:1001; cursor:pointer; }
body.light #menu-toggle{ color:#FF6F61; }
body.dark #menu-toggle{ color:#f0f0f0; }

.overlay{ display:none; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.4); z-index:999; }

/* Main content */
.main-content{ margin-left:240px; padding:30px; transition:margin-left 0.3s; }

/* Card */
.card{ background:#fff; border-radius:16px; padding:25px; box-shadow:0 5px 20px rgba(0,0,0,0.08); }
body.dark .card{ background:#2b2b2b; color:#f0f0f0; }

/* Buttons */
button, .btn-delete{ padding:6px 12px; border-radius:6px; border:none; cursor:pointer; font-weight:500; }
button{ background:green; color:white; }
button:hover{ opacity:0.9; }
.btn-delete{ background:red; color:white; }

/* Table */
table{ margin-top:15px; }
th{ text-align:center; }
td{ vertical-align:middle; }

/* Mobile */
@media(max-width:768px){
    .main-content{ margin-left:0; padding:15px; }
    #menu-toggle{ display:block; }
    .sidebar{ transform:translateX(-100%); }
}
</style>

<script>
$(document).ready(function(){
    $('#select_all').on('click', function(){ $('.checkbox').prop('checked', this.checked); });
    $('.checkbox').on('click', function(){ $('#select_all').prop('checked', $('.checkbox:checked').length==$('.checkbox').length); });
});
function delete_confirm(){ return confirm("Are you sure to delete?"); }

// Sidebar toggle
document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('menu-toggle');
    const overlay = document.getElementById('overlay');
    const sidebar = document.querySelector('.sidebar');
    menuToggle?.addEventListener('click', ()=>{ sidebar.style.transform='translateX(0)'; overlay.style.display='block'; });
    overlay?.addEventListener('click', ()=>{ sidebar.style.transform='translateX(-100%)'; overlay.style.display='none'; });
    document.querySelectorAll('.sidebar a').forEach(link => { link.addEventListener('click', ()=>{ if(window.innerWidth<=768){ sidebar.style.transform='translateX(-100%)'; overlay.style.display='none'; }}); });
});
</script>
</head>

<body class="<?php echo $currentTheme; ?>">

<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<?php include("medicalmenu.php"); ?>

<div class="main-content">
    <h2 class="mb-4 fw-bold text-center">Add New Service</h2>

    <div class="card mb-4" style="max-width:600px; margin:auto;">
        <form method="post">
            <label>Service Name</label>
            <input type="text" name="typee" required>

            <label>Price (Birr)</label>
            <input type="number" name="price" step="0.01" required>

            <label>Hospital</label>
            <select name="hospital" required>
                <option value="">--Select Hospital--</option>
                <option value="General Hospital">General Hospital</option>
                <option value="Referral Hospital">Referral Hospital</option>
            </select>

            <label>Status</label>
            <select name="status" required>
                <option value="active">Active</option>
                <option value="deactive">Deactive</option>
            </select>

            <label>Block</label>
            <select name="block" required>
                <option value="no">No</option>
                <option value="yes">Yes</option>
            </select>

            <button type="submit" name="add_service">Add Service</button>
        </form>
    </div>

    <h2 class="mb-4 fw-bold text-center">All Services</h2>
    <div class="card">
        <form method="post" onsubmit="return delete_confirm();">
            <table class="table table-striped table-bordered align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th><input type="checkbox" id="select_all"></th>
                        <th>Service Name</th>
                        <th>Price</th>
                        <th>Hospital</th>
                        <th>Status</th>
                        <th>Block</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = mysqli_query($conn,"SELECT * FROM service ORDER BY hospital ASC, typee ASC");
                if(mysqli_num_rows($result) == 0){
                    echo "<tr><td colspan='7' class='text-center text-danger'>No services found!</td></tr>";
                } else {
                    while($row = mysqli_fetch_assoc($result)){
                        $id = $row['id'];
                        $typee = htmlspecialchars($row['typee']);
                        $price = htmlspecialchars($row['price']);
                        $hospital = htmlspecialchars($row['hospital']);
                        $status = $row['status'];
                        $block = $row['block'];
                        echo "<tr>
                            <td><input type='checkbox' name='checked_id[]' class='checkbox' value='{$id}'/></td>
                            <td>{$typee}</td>
                            <td>{$price} Birr</td>
                            <td>{$hospital}</td>
                            <td><a href='?status_id={$id}'>".(($status=="active")? "<img src='images/activate.png'>" : "<img src='images/deactivate.png'>")."</a></td>
                            <td><a href='?block_id={$id}'><img src='".(($block=="no")? 'images/activate.png':'images/deactivate.png')."'></a></td>
                            <td><a href='?del_id={$id}' onclick=\"return confirm('Are you sure to delete?');\"><img src='images/wrong.png'></a></td>
                        </tr>";
                    }
                }
                ?>
                </tbody>
            </table>
            <input type="submit" class="btn-delete mt-2" name="del" value="Delete Selected">
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
