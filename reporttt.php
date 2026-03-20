<?php
include("connection.php");
session_start();
$ididid = $_SESSION['mid'];
$orgorg = $_SESSION['mor'];

// Theme
$currentTheme = $_SESSION['medical_theme'] ?? 'light';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Generate Report</title>
<link rel="icon" type="image/jpg" href="images/logof.jpg"/>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<script src="lib/jquery.js"></script>

<!-- Facebox -->
<link href="src/facebox.css" media="screen" rel="stylesheet" type="text/css" />
<script src="src/facebox.js"></script>
<script>
jQuery(document).ready(function($) {
  $('a[rel*=facebox]').facebox({
    loadingImage : 'src/loading.gif',
    closeImage   : 'src/closelabel.png'
  });
});
</script>

<!-- Print Script -->
<script language="javascript">
function Clickheretoprint() { 
  var disp_setting="toolbar=yes,location=no,directories=yes,menubar=yes,"; 
  disp_setting+="scrollbars=yes,width=900,height=400,left=100,top=25"; 
  var content_vlue = document.getElementById("print_content").innerHTML; 
  var docprint=window.open("","",disp_setting); 
  docprint.document.open(); 
  docprint.document.write('<html><head><title>List of Passer</title></head><body onLoad="self.print()" style="width:900px; font-size:26px; font-family:Arabic Typesetting;">');          
  docprint.document.write(content_vlue);          
  docprint.document.write('</body></html>'); 
  docprint.document.close(); 
  docprint.focus(); 
}
</script>

<!-- THEME & LAYOUT -->
<style>
/* THEME BASE */
body.light{ font-family:'Poppins',sans-serif; background:#f4f4f9; color:#333; margin:0; }
body.dark{ font-family:'Poppins',sans-serif; background:#1e1e1e; color:#f0f0f0; margin:0; }

/* Sidebar */
.sidebar{
    height:100vh; width:240px; position:fixed; top:0; left:0; padding-top:20px; z-index:1000; overflow-y:auto; transition:transform 0.3s, background 0.3s;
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

/* Card */
.card{ background:#fff; border-radius:16px; padding:25px; box-shadow:0 5px 20px rgba(0,0,0,0.08); }
body.dark .card{ background:#2b2b2b; color:#f0f0f0; }

/* Buttons */
.button_example{ background-color: #FF6F61; color:white; border:none; padding:8px 20px; border-radius:5px; cursor:pointer; font-weight:500; }
.button_example:hover{ background-color:#FF3B30; }

/* Table adjustments */
table{ margin-top:15px; }
th, td{ text-align:center; vertical-align:middle; }

/* Mobile */
@media(max-width:768px){
    .main-content{ margin-left:0; padding:15px; }
    #menu-toggle{ display:block; }
    .sidebar{ transform:translateX(-100%); }
}
</style>

</head>
<body class="<?php echo $currentTheme; ?>">

<!-- Hamburger & overlay -->
<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<!-- Sidebar -->
<?php include("medicalmenu.php"); ?>

<!-- Main Content -->
<div class="main-content">
    <h2>Generate Report</h2>
    <form method="POST" action="" class="mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-auto">
                From: <input class="form-control" name="fromm" id="txtfrom1" required type="text" placeholder="From" readonly/>
            </div>
            <div class="col-auto">
                <a href="javascript:NewCssCal('txtfrom1','yyyymmdd')"><img src="images1/Calendarsmall.png" width="20" height="21"/></a>
            </div>
            <div class="col-auto">
                To: <input class="form-control" name="too" id="txtfrom" required type="text" placeholder="To" readonly/>
            </div>
            <div class="col-auto">
                <a href="javascript:NewCssCal('txtfrom','yyyymmdd')"><img src="images1/Calendarsmall.png" width="20" height="21"/></a>
            </div>
            <div class="col-auto">
                <select class="form-select" name="spe" required>
                    <option value="">Select Specialization</option>
                    <option>All</option>
                    <?php
                    $qwe=mysqli_query($conn,"select distinct specialization from schedule where organization='$orgorg'");
                    while($row=mysqli_fetch_assoc($qwe)){
                        echo "<option>{$row['specialization']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" name="create" class="button_example">Search</button>
            </div>
        </div>
    </form>

    <div id="print_content" class="card p-3">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Dr. Name</th>
                    <th>Entry</th>
                    <th>Exit</th>
                    <th>Date</th>
                    <th>Specialization</th>
                    <th>Nationality</th>
                    <th>Schedule ID</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if(isset($_POST['create'])){
                $fromm = $_POST['fromm'];
                $too = $_POST['too'];
                $ss = $_POST['spe'];

                if($fromm==$too){
                    echo '<tr><td colspan="8" class="text-center text-danger">No entry!!!</td></tr>';
                } else {
                    if($ss=="All"){
                        $result = mysqli_query($conn,"SELECT * FROM schedule WHERE date BETWEEN '$fromm' AND '$too' AND organization='$orgorg' ORDER BY date");
                    } else {
                        $result = mysqli_query($conn,"SELECT * FROM schedule WHERE date BETWEEN '$fromm' AND '$too' AND specialization='$ss' AND organization='$orgorg' ORDER BY date");
                    }

                    if(mysqli_num_rows($result)==0){
                        echo "<tr><td colspan='8' class='text-center text-danger'>No Schedule!</td></tr>";
                    } else {
                        while($row=mysqli_fetch_assoc($result)){
                            echo "<tr>
                                <td>{$row['docname']}</td>
                                <td>{$row['entry']}</td>
                                <td>{$row['exitt']}</td>
                                <td>{$row['date']}</td>
                                <td>{$row['specialization']}</td>
                                <td>{$row['nationality']}</td>
                                <td>{$row['sid']}</td>
                                <td>{$row['status']}</td>
                            </tr>";
                        }
                        echo "<tr><td colspan='8' class='text-end'><small>Full schedule from: {$fromm} - to: {$too}</small></td></tr>";
                        echo "<tr><td colspan='8' class='text-end'><a href='javascript:Clickheretoprint()'>Print</a></td></tr>";
                    }
                }
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Sidebar toggle -->
<script>
const menuToggle = document.getElementById('menu-toggle');
const overlay = document.getElementById('overlay');
const sidebar = document.querySelector('.sidebar');

menuToggle?.addEventListener('click',()=>{ sidebar.style.transform='translateX(0)'; overlay.style.display='block'; });
overlay?.addEventListener('click',()=>{ sidebar.style.transform='translateX(-100%)'; overlay.style.display='none'; });
document.querySelectorAll('.sidebar a').forEach(link=>{ link.addEventListener('click',()=>{ if(window.innerWidth<=768){ sidebar.style.transform='translateX(-100%)'; overlay.style.display='none'; }}); });
</script>
</body>
</html>
