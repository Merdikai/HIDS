<?php
session_start();

/* ===============================
   THEME (ADDED ONLY)
================================ */
$currentTheme = $_SESSION['medical_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Notifications</title>
<link rel="icon" type="image/png" href="images/logo.png"/>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>

<!-- Custom CSS -->
<link rel="stylesheet" href="css/style.css" type="text/css"/>
<link rel="stylesheet" href="css/menu.css" type="text/css"/>
<link href="src/facebox.css" media="screen" rel="stylesheet" type="text/css" />
<link href="themes/6/js-image-slider.css" rel="stylesheet" type="text/css" />
<link href="generic.css" rel="stylesheet" type="text/css" />

<!-- jQuery & Facebox -->
<script src="lib/jquery.js"></script>
<script src="src/facebox.js"></script>
<script>
jQuery(document).ready(function($) {
  $('a[rel*=facebox]').facebox({
    loadingImage : 'src/loading.gif',
    closeImage   : 'src/closelabel.png'
  });
});
</script>

<!-- Sidebar & Main Layout CSS -->
<style>
/* ===== THEME BASE ===== */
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
    height: 100vh;
    width: 240px;
    position: fixed;
    top: 0; left: 0;
    padding-top: 20px;
    transition: transform 0.3s ease, background 0.3s;
    z-index: 1000;
}

/* Light */
body.light .sidebar{
    background: linear-gradient(180deg, #FF6F61, #FF9472);
    color:#fff;
}

/* Dark */
body.dark .sidebar{
    background: linear-gradient(180deg, #1f1f1f, #2c2c2c);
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

/* Tables */
table{ width:100%; border-collapse:collapse; }
th{
    background:#FF6F61;
    color:#fff;
    padding:8px;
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

<!-- Mobile Hamburger & Overlay -->
<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<!-- Sidebar -->
<?php include("medicalmenu.php"); ?>

<!-- Main Content -->
<div class="main-content">
    <h2 class="mb-4 fw-bold">All Notifications</h2>

    <?php
    // Original backend content for all notifications
    include("mediall.php");
    ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Sidebar Toggle JS -->
<script>
const menuToggle = document.getElementById('menu-toggle');
const overlay = document.getElementById('overlay');
const sidebar = document.querySelector('.sidebar');

menuToggle?.addEventListener('click',()=>{ 
    if(window.innerWidth <=768){ sidebar.style.transform='translateX(0)'; overlay.style.display='block'; }
});
overlay?.addEventListener('click',()=>{ 
    if(window.innerWidth <=768){ sidebar.style.transform='translateX(-100%)'; overlay.style.display='none'; }
});
document.querySelectorAll('.sidebar a').forEach(link=>{
    link.addEventListener('click',()=>{ 
        if(window.innerWidth<=768){ sidebar.style.transform='translateX(-100%)'; overlay.style.display='none'; }
    });
});
</script>
</body>
</html>
