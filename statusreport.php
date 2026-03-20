<?php
include("connection.php");
session_start();
$oror = $_SESSION['mor'];
$l = "Doctor";

// THEME
$currentTheme = $_SESSION['medical_theme'] ?? 'light';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Status Report</title>
<link rel="icon" type="image/jpg" href="images/logof.jpg"/>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>

<!-- Custom CSS -->
<link rel="stylesheet" href="css/style.css" type="text/css"/>
<link rel="stylesheet" href="css/menu.css" type="text/css"/>
<link href="src/facebox.css" media="screen" rel="stylesheet" type="text/css" />
<link href="themes/6/js-image-slider.css" rel="stylesheet" type="text/css" />
<link href="generic.css" rel="stylesheet" type="text/css" />
<link href="style2.css" rel="stylesheet" type="text/css" media="screen"/>

<!-- jQuery & Facebox -->
<script src="lib/jquery.js"></script>
<script src="src/facebox.js"></script>
<script>
jQuery(document).ready(function($) {
  $('a[rel*=facebox]').facebox({
    loadingImage : 'src/loading.gif',
    closeImage   : 'src/closelabel.png'
  });

  // Checkbox select all
  $('#select_all').on('click',function(){
      $('.checkbox').prop('checked', this.checked);
  });
  $('.checkbox').on('click',function(){
      $('#select_all').prop('checked', $('.checkbox:checked').length == $('.checkbox').length);
  });
});
</script>

<!-- Sidebar & Layout -->
<style>
/* THEME BASE */
body.light{ font-family:'Poppins',sans-serif; background:#f4f4f9; color:#333; margin:0; }
body.dark{ font-family:'Poppins',sans-serif; background:#1e1e1e; color:#f0f0f0; margin:0; }

/* Sidebar */
.sidebar{
    height:100vh; width:240px; position:fixed; top:0; left:0; padding-top:20px; z-index:1000; overflow-y:auto; transition: transform 0.3s, background 0.3s;
}
body.light .sidebar{ background: linear-gradient(180deg,#FF6F61,#FF9472); color:#fff; }
body.dark .sidebar{ background: linear-gradient(180deg,#1f1f1f,#2c2c2c); color:#f0f0f0; }

.sidebar a, .dropdown-btn{ display:flex; align-items:center; color:#fff; padding:12px 20px; margin:5px 10px; border-radius:10px; text-decoration:none; font-weight:500; justify-content:space-between; cursor:pointer; }
body.light .sidebar a:hover, body.light .sidebar a.active, body.light .dropdown-btn:hover{ background:#FF3B30; }
body.dark .sidebar a:hover, body.dark .sidebar a.active, body.dark .dropdown-btn:hover{ background:#444; }
.dropdown-container{ display:none; flex-direction:column; padding-left:15px; }

/* Hamburger & overlay */
#menu-toggle{ display:none; position:fixed; top:15px; left:15px; font-size:1.8rem; z-index:1001; cursor:pointer; }
body.light #menu-toggle{ color:#FF6F61; }
body.dark #menu-toggle{ color:#f0f0f0; }
.overlay{ display:none; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.4); z-index:999; }

/* Main content */
.main-content{ margin-left:240px; padding:30px; transition:margin-left 0.3s; }

/* Table card */
table.table{ background:#fff; border-radius:12px; }
body.dark table.table{ background:#2b2b2b; color:#f0f0f0; }
.table-dark{ background:#343a40 !important; }
body.dark .table-dark{ background:#444 !important; }

/* Buttons */
.button_example, .dropbtn{ background-color: #FF6F61; color: white; border:none; padding:8px 20px; border-radius:5px; cursor:pointer; font-weight:500; }
.button_example:hover, .dropbtn:hover{ background-color:#FF3B30; }

/* Dropdown content */
.dropdown-content{ display:none; position:absolute; background-color:white; min-width:150px; box-shadow:0 8px 16px rgba(0,0,0,0.2); z-index:1; }
body.dark .dropdown-content{ background:#2b2b2b; color:#f0f0f0; }
.dropdown-content a{ color:black; padding:8px 12px; display:block; text-decoration:none; }
body.dark .dropdown-content a{ color:#f0f0f0; }
.dropdown-content a:hover{ background:#f1f1f1; }
body.dark .dropdown-content a:hover{ background:#444; }

/* Dropdown hover */
.dropdown:hover .dropdown-content{ display:block; }
.dropdown:hover .dropbtn{ background-color:#FF3B30; }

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
    <h2>Doctor Status Report</h2>

    <div class="dropdown">
        <button class="dropbtn">New report</button>
        <div class="dropdown-content">
            <a href="newaccreport.php">New account</a>
            <a href="blockreport.php">Block / Unblock</a>
            <a href="removereport.php">Remove</a>
        </div>
    </div>

    <div id="container">
        <div class="content">
            <form name="alll" method="post">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th style="width:20px"><input type="checkbox" name="select_all" id="select_all"/></th> 
                        <th>Type</th>
                        <th>Description</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = mysqli_query($conn,"SELECT * FROM report WHERE sender='$oror' ORDER BY Date DESC");
                if(mysqli_num_rows($result)==0){
                    echo "<tr><td colspan='4' class='text-center text-danger'>No Notification found!</td></tr>";
                } else {
                    while($row = mysqli_fetch_assoc($result)){
                        echo "<tr>
                            <td><input type='checkbox' class='checkbox' name='checked_id[]' value='{$row['rid']}'/></td>
                            <td>{$row['type']}</td>
                            <td>{$row['description']}</td>
                            <td>{$row['Date']}</td>
                        </tr>";
                    }
                }
                ?>
                </tbody>
            </table>
            <input type="submit" class="button_example mt-2" name="del" value="Delete">
            </form>
        </div>
    </div>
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

<?php
if(isset($_POST['del'])){
    $box=$_POST['checked_id'] ?? [];
    foreach($box as $val){
        mysqli_query($conn,"DELETE FROM report WHERE rid=$val");
    }
    echo "<script>window.location.href=window.location.href;</script>";
}
?>
</body>
</html>
