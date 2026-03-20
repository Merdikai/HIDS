<?php
session_start();
include("connection.php");

/* Protect page */
if(!isset($_SESSION['SESS_MEMBER_ID'])){
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit;
}

$medid   = $_SESSION['mid'] ?? 0;
$medName = $_SESSION['name'] ?? '';

/* ===============================
   THEME (ADDED ONLY)
================================ */
$currentTheme = $_SESSION['medical_theme'] ?? 'light';

/* Handle approve / reject */
if(isset($_POST['action'], $_POST['request_id'])){
    $request_id = intval($_POST['request_id']);
    $action = $_POST['action'];

    if($action === 'approve'){
        $doctor_id  = intval($_POST['doctor_id'] ?? 0);
        $sched_date = mysqli_real_escape_string($conn, $_POST['sched_date'] ?? '');
        $start_time = mysqli_real_escape_string($conn, $_POST['start_time'] ?? '');
        $end_time   = mysqli_real_escape_string($conn, $_POST['end_time'] ?? '');

        if($doctor_id > 0){
            mysqli_query($conn,"
                UPDATE user_requests 
                SET status='approved',
                    assigned_doctor_id='$doctor_id',
                    schedule_date='$sched_date',
                    start_time='$start_time',
                    end_time='$end_time'
                WHERE id='$request_id'
            ");
            echo "<script>alert('Request approved successfully'); window.location='medicaluserrequestsapproval.php';</script>";
            exit;
        } else {
            echo "<script>alert('Please select a doctor'); window.history.back();</script>";
            exit;
        }
    }

    if($action === 'reject'){
        mysqli_query($conn,"UPDATE user_requests SET status='rejected' WHERE id='$request_id'");
        echo "<script>alert('Request rejected'); window.location='medicaluserrequestsapproval.php';</script>";
        exit;
    }
}

/* Fetch requests */
$requests = mysqli_query($conn,"
    SELECT ur.*, a.username,
           d.username AS doctor_name
    FROM user_requests ur
    JOIN account a ON ur.user_id = a.ID
    LEFT JOIN account d ON ur.assigned_doctor_id = d.ID
    ORDER BY ur.id DESC
");

/* Doctors */
$doctors = mysqli_query($conn,"SELECT ID, username FROM account WHERE role='Doctor'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Requests Approval</title>
<link rel="icon" type="image/png" href="images/logo.png"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>

<!-- ===============================
     LAYOUT + THEME CSS
================================ -->
<style>
/* ===== BASE ===== */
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

/* ===== Sidebar ===== */
.sidebar{
    height:100vh;
    width:240px;
    position:fixed;
    top:0; left:0;
    padding-top:20px;
    transition: transform 0.3s ease, background 0.3s;
    z-index:1000;
}

/* Light */
body.light .sidebar{
    background:linear-gradient(180deg,#FF6F61,#FF9472);
    color:#fff;
}

/* Dark */
body.dark .sidebar{
    background:linear-gradient(180deg,#1f1f1f,#2c2c2c);
    color:#f0f0f0;
}

.sidebar a,
.dropdown-btn{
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

/* ===== Layout ===== */
.main-content{
    margin-left:240px;
    padding:30px;
    transition: margin-left 0.3s;
}

/* Cards */
body.light .content-card{
    background:#fff;
    color:#333;
}
body.dark .content-card{
    background:#2b2b2b;
    color:#f0f0f0;
}

.content-card{
    border-radius:16px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    padding:25px;
}

/* Tables */
th{
    background:#FF6F61 !important;
    color:#fff;
    text-align:center;
}
body.dark th{ background:#333 !important; }

td{
    vertical-align:middle;
    background:#fff;
}
body.dark td{
    background:#2b2b2b;
    color:#f0f0f0;
}

/* Buttons (keep original colors) */
.approve-btn{
    background:#28a745;
    color:#fff;
    border:none;
    border-radius:6px;
    padding:6px 12px;
}
.reject-btn{
    background:#dc3545;
    color:#fff;
    border:none;
    border-radius:6px;
    padding:6px 12px;
}

/* Mobile */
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

.overlay{
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    z-index:999;
}

@media(max-width:768px){
    .main-content{ margin-left:0; padding:15px; }
    #menu-toggle{ display:block; }
    .sidebar{ transform:translateX(-100%); }
}
</style>
</head>

<body class="<?php echo $currentTheme; ?>">

<!-- Mobile Toggle -->
<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<!-- Sidebar -->
<?php include("medicalmenu.php"); ?>

<!-- Main Content -->
<div class="main-content">

    <h2 class="mb-4 fw-bold">User Requests Approval</h2>

    <div class="content-card">

        <table class="table table-bordered text-center align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Hospital</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Assign / Schedule</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php $i=1; while($row=mysqli_fetch_assoc($requests)){ ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['hospital']) ?></td>
                <td><?= htmlspecialchars($row['service']) ?></td>
                <td>
                    <span class="badge <?= $row['status']=='pending'?'bg-warning':'bg-success' ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </td>
                <td>
                <?php if($row['status']=='pending'){ ?>
                    <form method="post">
                        <input type="hidden" name="request_id" value="<?= $row['id'] ?>">

                        <select name="doctor_id" class="form-select mb-2" required>
                            <option value="">Select Doctor</option>
                            <?php mysqli_data_seek($doctors,0);
                            while($doc=mysqli_fetch_assoc($doctors)){ ?>
                                <option value="<?= $doc['ID'] ?>"><?= $doc['username'] ?></option>
                            <?php } ?>
                        </select>

                        <input type="date" name="sched_date" class="form-control mb-2" required min="<?= date('Y-m-d') ?>">
                        <input type="time" name="start_time" class="form-control mb-2" required>
                        <input type="time" name="end_time" class="form-control mb-2" required>
                </td>
                <td>
                        <button name="action" value="approve" class="approve-btn mb-1">Approve</button>
                        <button name="action" value="reject" class="reject-btn">Reject</button>
                    </form>
                <?php } else { ?>
                    <strong>Doctor:</strong> <?= htmlspecialchars($row['doctor_name']) ?><br>
                    <?= $row['schedule_date'] ?><br>
                    <?= $row['start_time'] ?> - <?= $row['end_time'] ?>
                <?php } ?>
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const menuToggle = document.getElementById('menu-toggle');
const overlay = document.getElementById('overlay');
const sidebar = document.querySelector('.sidebar');

menuToggle?.addEventListener('click',()=>{
    if(window.innerWidth<=768){
        sidebar.style.transform='translateX(0)';
        overlay.style.display='block';
    }
});
overlay?.addEventListener('click',()=>{
    if(window.innerWidth<=768){
        sidebar.style.transform='translateX(-100%)';
        overlay.style.display='none';
    }
});
document.querySelectorAll('.sidebar a').forEach(link=>{
    link.addEventListener('click',()=>{
        if(window.innerWidth<=768){
            sidebar.style.transform='translateX(-100%)';
            overlay.style.display='none';
        }
    });
});
</script>
</body>
</html>
