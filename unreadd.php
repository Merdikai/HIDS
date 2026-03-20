<?php
session_start();
include("connection.php");

$docid = $_SESSION['id'] ?? 0;
$docName = $_SESSION['name'] ?? '';

// Unread notifications & messages
$qnoti = mysqli_query($conn, "SELECT * FROM notification WHERE too='$docid' AND status='no'");
$qmsg = mysqli_query($conn, "SELECT * FROM message WHERE reciver='$docName' AND status='no'");
$un = mysqli_num_rows($qnoti);
$inn = mysqli_num_rows($qmsg);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Unread Notifications</title>
<link rel="icon" type="image/png" href="images/logo.png"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>

<style>
body { font-family: 'Poppins', sans-serif; background: #e9f7ef; margin:0; }

/* Sidebar */
.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, #0F9D58, #34A853);
    color: white;
    padding-top: 20px;
    transition: transform 0.3s ease;
    z-index: 1000;
    overflow-y: auto;
}
.sidebar h2 { text-align: center; margin-bottom: 1rem; }
.sidebar a, .dropdown-btn {
    display: flex; justify-content: space-between; align-items: center;
    color: #fff; padding: 12px 20px; margin: 5px 10px;
    border-radius: 10px; text-decoration: none; font-weight: 500; cursor: pointer;
}
.sidebar a:hover, .dropdown-btn:hover, .sidebar a.active { background: #1abc9c; color: #fff; }
.dropdown-container {
    display: none; 
    flex-direction: column; 
    padding-left: 15px;
    transition: max-height 0.3s ease;
}
.dropdown-container a { 
    padding: 10px 20px; 
    margin:3px 0; 
    border-radius: 8px; 
    font-size: 0.95rem; 
    background: rgba(255,255,255,0.05);
}
.dropdown-container a:hover { background: rgba(255,255,255,0.15); }
.dropdown-btn .bi-caret-down-fill { transition: transform 0.3s; }
.dropdown-btn.active .bi-caret-down-fill { transform: rotate(180deg); }

/* Main content */
.main-content { margin-left: 240px; padding: 30px; transition: margin-left 0.3s; }
.card-custom { background: #fff; border-radius: 16px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); padding: 20px; margin-bottom: 30px; }

/* Mobile responsiveness */
@media(max-width:768px){
    .main-content { margin-left: 0; padding: 15px; }
    .sidebar { transform: translateX(-100%); }
    #menu-toggle { display:block; position: fixed; top:15px; left:15px; font-size:1.8rem; z-index:1001; color:#0F9D58; cursor:pointer; }
    .overlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.4); z-index:999;}
}
</style>
</head>
<body>

<!-- Hamburger & overlay for mobile -->
<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<!-- Sidebar -->
<?php include("doctormenu.php"); ?>

<div class="main-content">
    <h2 class="mb-4 fw-bold">Unread Notifications</h2>
    <div class="card-custom">
        <?php include("unread.php"); ?>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script>
// Sidebar dropdowns + mobile toggle
document.addEventListener('DOMContentLoaded', function(){
    // Dropdown toggle
    document.querySelectorAll('.dropdown-btn').forEach(btn=>{
        btn.addEventListener('click', ()=>{
            btn.classList.toggle('active');

            // Robustly find the corresponding dropdown container
            let container = btn.nextElementSibling;
            while(container && !container.classList.contains('dropdown-container')){
                container = container.nextElementSibling;
            }

            if(container){
                if(container.style.display==='block'){
                    container.style.display='none';
                } else {
                    container.style.display='block';
                }
            }
        });
    });

    // Mobile sidebar toggle
    const menuToggle = document.getElementById('menu-toggle');
    const overlay = document.getElementById('overlay');
    const sidebar = document.querySelector('.sidebar');

    menuToggle?.addEventListener('click', ()=>{
        sidebar.style.transform='translateX(0)';
        overlay.style.display='block';
    });

    overlay?.addEventListener('click', ()=>{
        sidebar.style.transform='translateX(-100%)';
        overlay.style.display='none';
    });

    // Close sidebar on mobile when a link is clicked
    document.querySelectorAll('.sidebar a').forEach(link=>{
        link.addEventListener('click', ()=>{
            if(window.innerWidth<=768){
                sidebar.style.transform='translateX(-100%)';
                overlay.style.display='none';
            }
        });
    });
});
</script>

</body>
</html>
