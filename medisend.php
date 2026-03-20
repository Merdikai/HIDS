<?php
include("connection.php");
session_start();
$senderName = $_SESSION['mid'];  // Medical director's name
$organization = $_SESSION['mor']; // Medical director's hospital

/* ===============================
   THEME (ADDED ONLY)
================================ */
$currentTheme = $_SESSION['medical_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>New Message</title>
<link rel="icon" type="image/jpg" href="images/logof.jpg"/>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<script src="lib/jquery.js"></script>

<style>
/* ===== THEME BASE ===== */
body.light{
    font-family: 'Poppins', sans-serif;
    background: #f4f4f9;
    color:#333;
    margin:0;
}
body.dark{
    font-family: 'Poppins', sans-serif;
    background: #1e1e1e;
    color:#f0f0f0;
    margin:0;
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
body.light .sidebar{ background: linear-gradient(180deg,#FF6F61,#FF9472); color:#fff; }
body.dark .sidebar{ background: linear-gradient(180deg,#1f1f1f,#2c2c2c); color:#f0f0f0; }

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
body.light .sidebar a:hover, body.light .sidebar a.active, body.light .dropdown-btn:hover{ background:#FF3B30; }
body.dark .sidebar a:hover, body.dark .sidebar a.active, body.dark .dropdown-btn:hover{ background:#444; }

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
body.dark #menu-toggle{ color:#f0f0f0; }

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

/* Card */
.card{
    background:#fff;
    border-radius:16px;
    padding:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}
body.dark .card{ background:#2b2b2b; color:#f0f0f0; }

/* Buttons */
.button_example{
    background-color: #FF6F61; 
    color: white; 
    border: none; 
    padding: 8px 20px; 
    border-radius: 5px; 
    cursor: pointer; 
    font-weight: 500; 
}
.button_example:hover{ background-color: #FF3B30; }

/* Mobile */
@media(max-width:768px){
    .main-content{ margin-left:0; padding:15px; }
    #menu-toggle{ display:block; }
    .sidebar{ transform:translateX(-100%); }
}
</style>

<script>
function validateForm(){
    const hosp = document.forms["msgForm"]["hospital"].value;
    const pos = document.forms["msgForm"]["position"].value;
    const sub = document.forms["msgForm"]["sub"].value;
    const mainn = document.forms["msgForm"]["mainn"].value;
    if(!hosp || !pos || !sub || !mainn){
        alert("All fields are required!");
        return false;
    }
    return true;
}

// Sidebar toggle
document.addEventListener('DOMContentLoaded', () => {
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
    document.querySelectorAll('.sidebar a').forEach(link => { 
        link.addEventListener('click', ()=>{ 
            if(window.innerWidth<=768){ 
                sidebar.style.transform='translateX(-100%)'; 
                overlay.style.display='none'; 
            } 
        }); 
    });
});
</script>
</head>

<body class="<?php echo $currentTheme; ?>">

<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<?php include("medicalmenu.php"); ?>

<div class="main-content">
    <h2 class="mb-4 fw-bold">New Message</h2>

    <form name="msgForm" method="POST" onsubmit="return validateForm();">
        <div class="card shadow-sm p-4 mb-4" style="max-width:500px;">
            <div class="text-center mb-3">
                <img src="msgg.png" width="200" height="200" alt="Message Icon">
            </div>

            <div class="mb-3">
                <label class="form-label">Select Hospital:</label>
                <select name="hospital" class="form-select" required>
                    <option value="">Select Hospital</option>
                    <option>General Hospital</option>
                    <option>Referral Hospital</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Select Role/Position:</label>
                <select name="position" class="form-select" required>
                    <option value="">Select Position</option>
                    <option>User</option>
                    <option>Doctor</option>
                    <option>Administrator</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Subject:</label>
                <input type="text" name="sub" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Message:</label>
                <textarea name="mainn" class="form-control" rows="6" required></textarea>
            </div>

            <div class="text-center">
                <input type="submit" class="button_example" value="Send" name="create"/>
                <input type="reset" class="button_example" value="Clear"/>
            </div>
        </div>
    </form>
</div>

<?php
if(isset($_POST['create'])){
    $hospital = $_POST['hospital'];
    $position = $_POST['position'];
    $subject = $_POST['sub'];
    $message = $_POST['mainn'];
    $status = "no";
    $sender = $senderName;
    $recipient = $hospital . " - " . $position;

    $insert = mysqli_query($conn,"INSERT INTO message(sender, reciver, subj, message, status, datee) 
        VALUES ('$sender','$recipient','$subject','$message','$status',NOW())");

    if($insert){
        echo '<script>alert("Message Sent Successfully!");</script>';
    } else {
        echo '<script>alert("Failed to send message.");</script>';
    }
}
?>
</body>
</html>
