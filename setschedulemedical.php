<?php
include("connection.php");
session_start();

$oror = $_SESSION['mor'];
$l    = "Doctor";

/* ===============================
   THEME (ADDED ONLY)
================================ */
$currentTheme = $_SESSION['medical_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Set Schedule</title>
<link rel="icon" type="image/jpg" href="images/logof.jpg"/>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>

<!-- Existing CSS -->
<link rel="stylesheet" href="css/style.css" type="text/css"/>
<link rel="stylesheet" href="css/menu.css" type="text/css"/>
<link href="src/facebox.css" media="screen" rel="stylesheet" type="text/css" />
<link href="themes/6/js-image-slider.css" rel="stylesheet" type="text/css" />

<!-- jQuery & Facebox -->
<script src="lib/jquery.js"></script>
<script src="src/facebox.js"></script>
<script>
jQuery(document).ready(function($) {
  $('a[rel*=facebox]').facebox({
    loadingImage : 'src/loading1.gif',
    closeImage   : 'src/closelabel.png'
  });
});
</script>

<!-- Disable Back Button -->
<script>
function noBack(){ window.history.forward(); }
noBack();
window.onload = noBack;
window.onpageshow = function(evt){ if(evt.persisted) noBack(); }
window.onunload = function(){ void(0); }
</script>

<!-- ===============================
     LAYOUT + THEME CSS
================================ -->
<style>
/* ===== BASE ===== */
body.light{
    font-family: 'Poppins', sans-serif;
    background:#f4f4f9;
    margin:0;
    color:#333;
}
body.dark{
    font-family: 'Poppins', sans-serif;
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
    background: linear-gradient(180deg,#FF6F61,#FF9472);
    color:#fff;
}

/* Dark */
body.dark .sidebar{
    background: linear-gradient(180deg,#1f1f1f,#2c2c2c);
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

/* Dropdown */
.dropdown-container{ display:none; flex-direction:column; padding-left:15px; }

/* ===== Layout ===== */
.main-content{
    margin-left:240px;
    padding:30px;
    transition: margin-left 0.3s;
}

/* Cards */
body.light .card{ background:#fff; color:#333; }
body.dark .card{ background:#2b2b2b; color:#f0f0f0; }

/* Tables */
table{ width:100%; border-collapse:collapse; }
th{
    background:#FF6F61;
    color:#fff;
    padding:6px;
}
body.dark th{ background:#333; }
td{
    padding:6px;
    background:#fff;
}
body.dark td{ background:#2b2b2b; color:#f0f0f0; }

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
    <h2 class="mb-4 fw-bold">Set Schedule</h2>

    <!-- Doctors List -->
    <div class="dropdown mb-4">
        <button class="btn btn-primary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
            Doctors List
        </button>
        <ul class="dropdown-menu w-100">
            <?php
            $table = ($oror == "Bale Robe General hospital") ? "robe" : "gobaref";
            $qe = mysqli_query($conn,"SELECT * FROM $table WHERE position='$l'");
            if(mysqli_num_rows($qe)==0){
                echo "<li class='dropdown-item'>There is no doctor!</li>";
            } else {
                while($row=mysqli_fetch_assoc($qe)){
                    echo "<li class='dropdown-item'>{$row['ID']} - {$row['firstname']} {$row['lastname']} ({$row['specialization']})</li>";
                }
            }
            ?>
        </ul>
    </div>

    <!-- Schedule Form -->
    <form method="POST" action="setschedulemedical.php" enctype="multipart/form-data">
        <div class="card p-3 mb-4">

            <div class="mb-3">
                <label class="form-label">Doctor ID *</label>
                <select class="form-select" name="docid" required>
                    <option value=""></option>
                    <?php
                    $qwe = mysqli_query($conn,"SELECT * FROM $table WHERE position='Doctor'");
                    while($row=mysqli_fetch_assoc($qwe)){
                        echo "<option>{$row['ID']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Date *</label>
                <input type="date" class="form-control" name="datee" required>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label class="form-label">Entry Time *</label>
                    <div class="d-flex gap-2">
                        <select name="entryhour" class="form-select" required>
                            <option></option><?php for($i=1;$i<=12;$i++) echo "<option>$i</option>"; ?>
                        </select>
                        <select name="entrymin" class="form-select" required>
                            <option></option><?php for($i=0;$i<60;$i+=5) echo "<option>".str_pad($i,2,"0",STR_PAD_LEFT)."</option>"; ?>
                        </select>
                        <select name="entrytype" class="form-select" required>
                            <option></option><option>Am</option><option>Pm</option>
                        </select>
                    </div>
                </div>

                <div class="col">
                    <label class="form-label">Exit Time *</label>
                    <div class="d-flex gap-2">
                        <select name="exithour" class="form-select" required>
                            <option></option><?php for($i=1;$i<=12;$i++) echo "<option>$i</option>"; ?>
                        </select>
                        <select name="exitmin" class="form-select" required>
                            <option></option><?php for($i=0;$i<60;$i+=5) echo "<option>".str_pad($i,2,"0",STR_PAD_LEFT)."</option>"; ?>
                        </select>
                        <select name="exittype" class="form-select" required>
                            <option></option><option>Am</option><option>Pm</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <input type="submit" class="btn btn-success me-2" value="Set" name="create"/>
                <input type="reset" class="btn btn-secondary" value="Clear"/>
            </div>

        </div>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Sidebar Toggle -->
<script>
const menuToggle = document.getElementById('menu-toggle');
const overlay    = document.getElementById('overlay');
const sidebar    = document.querySelector('.sidebar');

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
