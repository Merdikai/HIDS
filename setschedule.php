<?php
if(!isset($_SESSION)) session_start();
include("connection.php");

$ididid = $_SESSION['id'] ?? 0;
$orgorg = $_SESSION['or'] ?? '';
$docName = $_SESSION['name'] ?? '';

// Fetch doctor info based on organization
if($orgorg=="Goba Referal Hospital"){
    $fr=mysqli_query($conn,"SELECT * FROM gobaref WHERE ID='$ididid'");
    $row = mysqli_fetch_array($fr);
    $midRow=mysqli_query($conn,"SELECT * FROM gobaref WHERE position='Medical director'");
    $midRow = mysqli_fetch_array($midRow);
} else {
    $fr=mysqli_query($conn,"SELECT * FROM robe WHERE ID='$ididid'");
    $row = mysqli_fetch_array($fr);
    $midRow=mysqli_query($conn,"SELECT * FROM robe WHERE position='Medical director'");
    $midRow = mysqli_fetch_array($midRow);
}

$docdoc = $row['firstname'];
$spsp = $row['specialization'];
$natnat = $row['nationality'];
$ororor = $row['organization'];
$mid = $midRow['ID'];
$mname = $midRow['firstname'];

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
<title>Set Schedule</title>
<link rel="icon" type="image/jpg" href="images/logof.jpg"/>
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
.dropdown-container { display: none; flex-direction: column; padding-left: 15px; }
.dropdown-container a { padding: 10px 20px; margin:3px 0; border-radius: 8px; font-size: 0.95rem; background: rgba(255,255,255,0.05);}
.dropdown-container a:hover { background: rgba(255,255,255,0.15); }
.dropdown-btn .bi-caret-down-fill { transition: transform 0.3s; }
.dropdown-btn.active .bi-caret-down-fill { transform: rotate(180deg); }

/* Main content */
.main-content { margin-left: 240px; padding: 30px; transition: margin-left 0.3s; }
.card-custom { background: #fff; border-radius: 16px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); padding: 20px; margin-bottom: 30px; }

/* Buttons */
.button_example { padding: 8px 16px; border-radius: 6px; border:none; margin:5px; cursor:pointer; font-weight:500; }
.button_example:hover { opacity:0.9; }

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
<div class="sidebar">
    <h2>Doctor Panel</h2>
    <a href="doctor.php" class="active"><i class="bi bi-house-door"></i> Dashboard</a>

    <a class="dropdown-btn"><i class="bi bi-calendar3"></i> Schedule <i class="bi bi-caret-down-fill"></i></a>
    <div class="dropdown-container">
        <a href="setschedule.php">Set schedule</a>
        <a href="myschedulee.php">My schedule</a>
    </div>

    <a class="dropdown-btn"><i class="bi bi-bell"></i> Notification <i class="bi bi-caret-down-fill"></i></a>
    <div class="dropdown-container">
        <a href="unreadd.php">Unread [<?php echo $un ?>]</a>
        <a href="allnoti.php">All</a>
    </div>

    <a class="dropdown-btn"><i class="bi bi-envelope"></i> Message <i class="bi bi-caret-down-fill"></i></a>
    <div class="dropdown-container">
        <a href="docinboxx.php">Inbox [<?php echo $inn ?>]</a>
        <a href="docsendmsg.php">Send</a>
    </div>

    <a class="dropdown-btn"><i class="bi bi-person-circle"></i> My account <i class="bi bi-caret-down-fill"></i></a>
    <div class="dropdown-container">
        <a href="profilee.php">Profile</a>
        <a href="docchangepasss.php">Change password</a>
    </div>

    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="main-content">
    <h2 class="mb-4 fw-bold">Set Schedule for Dr. <?php echo $docdoc; ?></h2>
    <div class="card-custom">
        <form method="POST" action="">
            <table class="table table-borderless">
                <tr><td><strong>ID:</strong></td><td><?php echo $ididid; ?></td></tr>
                <tr><td><strong>Full name:</strong></td><td><?php echo $docdoc; ?></td></tr>
                <tr><td><strong>Date:</strong></td><td><input type="date" name="datee" class="form-control" required/></td></tr>
                <tr>
                    <td><strong>Entry time:</strong></td>
                    <td>
                        <select name="entryhour" required class="form-select d-inline w-auto">
                            <option value=""></option><?php for($i=1;$i<=12;$i++){ echo "<option>$i</option>"; } ?>
                        </select> :
                        <select name="entrymin" required class="form-select d-inline w-auto">
                            <option value=""></option><?php for($i=0;$i<60;$i+=5){ printf("<option>%02d</option>",$i); } ?>
                        </select>
                        <select name="entrytype" required class="form-select d-inline w-auto">
                            <option value=""></option><option>Am</option><option>Pm</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><strong>Exit time:</strong></td>
                    <td>
                        <select name="exithour" required class="form-select d-inline w-auto">
                            <option value=""></option><?php for($i=1;$i<=12;$i++){ echo "<option>$i</option>"; } ?>
                        </select> :
                        <select name="exitmin" required class="form-select d-inline w-auto">
                            <option value=""></option><?php for($i=0;$i<60;$i+=5){ printf("<option>%02d</option>",$i); } ?>
                        </select>
                        <select name="exittype" required class="form-select d-inline w-auto">
                            <option value=""></option><option>Am</option><option>Pm</option>
                        </select>
                    </td>
                </tr>
                <tr><td><strong>Specialization:</strong></td><td><?php echo $spsp; ?></td></tr>
                <tr><td><strong>Nationality:</strong></td><td><?php echo $natnat; ?></td></tr>
                <tr><td><strong>Organization:</strong></td><td><?php echo $orgorg; ?></td></tr>
                <tr>
                    <td colspan="2" class="text-center">
                        <input type="submit" class="button_example btn btn-success" name="create" value="Create"/>
                        <input type="reset" class="button_example btn btn-secondary" value="Clear"/>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Sidebar dropdowns + mobile toggle
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.dropdown-btn').forEach(btn=>{
        btn.addEventListener('click', ()=>{
            btn.classList.toggle('active');
            const container = btn.nextElementSibling;
            if(container) container.style.display = container.style.display==='flex'?'none':'flex';
        });
    });
    const menuToggle = document.getElementById('menu-toggle');
    const overlay = document.getElementById('overlay');
    const sidebar = document.querySelector('.sidebar');
    menuToggle?.addEventListener('click', ()=>{ sidebar.style.transform='translateX(0)'; overlay.style.display='block'; });
    overlay?.addEventListener('click', ()=>{ sidebar.style.transform='translateX(-100%)'; overlay.style.display='none'; });
    document.querySelectorAll('.sidebar a').forEach(link=>link.addEventListener('click', ()=>{
        if(window.innerWidth<=768){ sidebar.style.transform='translateX(-100%)'; overlay.style.display='none'; }
    }));
});
</script>

<?php
// Handle schedule creation
if(isset($_POST['create'])){
    $he="Hello "; $m=", Dr. "; $sx=" request to set schedule on "; $ttt=". Check it on pending schedule."; $st="no";
    $idd = $ididid; $doc = $docdoc;
    $datee = $_POST['datee'];
    $entryyy = "{$_POST['entryhour']}:{$_POST['entrymin']}:{$_POST['entrytype']}";
    $xitt = "{$_POST['exithour']}:{$_POST['exitmin']}:{$_POST['exittype']}";

    if($datee==""){ echo '<script>alert("Empty date !");</script>'; }
    else{
        $result = mysqli_query($conn,"SELECT * FROM schedule WHERE ID='$ididid' AND entry='$entryyy' AND exitt='$xitt' AND date='$datee'");
        if(mysqli_num_rows($result)!=0){
            echo "<script>alert('Dr. $docdoc, You already have schedule on $datee $entryyy - $xitt');</script>";
        } elseif($entryyy==$xitt){
            echo '<script>alert("Entry and Exit time can\'t be the same !!!");</script>';
        } else{
            $query=mysqli_query($conn,"INSERT INTO pendingschedule(ID,docname,entry,exitt,date,specialization,nationality,organization) VALUES ('$idd','$doc','$entryyy','$xitt','$datee','$spsp','$natnat','$ororor')");
            $noti=mysqli_query($conn,"INSERT INTO notification(too,message,status,datee) VALUES('$orgorg','$he $mname $m $docdoc $sx $datee $entryyy - $xitt $ttt','$st',NOW())");
            if(!$query) echo '<script>alert("Not Successful");</script>';
            else echo '<script>alert("Successful");</script>';
        }
    }
}
?>
