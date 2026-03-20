<?php
include("connection.php");
if (!isset($_SESSION)) session_start();

$userId = $_SESSION['uid'] ?? 0;
$userName = $_SESSION['name'] ?? '';

if (!$userId) {
    echo "<script>alert('Please login first'); window.location='login.php';</script>";
    exit;
}

// Fetch news
$newsResult = mysqli_query($conn, "SELECT * FROM news WHERE status='active' AND block='no' ORDER BY date DESC");

// Fetch unread messages count for sidebar
$qmsg = mysqli_query($conn, "SELECT * FROM message WHERE reciver='$userName' AND status='no'");
$inn = mysqli_num_rows($qmsg);

// Theme
$currentTheme = $_SESSION['user_theme'] ?? 'light';
$bodyClass = $currentTheme;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>News - HIDS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>

<style>
body.light { background:#f4f7fb; color:#333; }
body.dark  { background:#1e1e1e; color:#f0f0f0; }

.sidebar { height:100vh; width:240px; position:fixed; top:0; left:0; padding-top:20px; z-index:1000; transition: left 0.3s; }
body.light .sidebar { background: linear-gradient(180deg,#003B73,#0074D9); color:white; }
body.dark .sidebar  { background:#2c2c2c; color:#f0f0f0; }

.sidebar a, .dropdown-btn { display:flex; align-items:center; justify-content:space-between; padding:12px 20px; margin:5px 10px; border-radius:10px; text-decoration:none; cursor:pointer; font-weight:500; transition: background 0.3s; }
body.light .sidebar a:hover, body.light .dropdown-btn:hover, body.light .sidebar a.active { background:#00aaff; }
body.dark .sidebar a:hover, body.dark .dropdown-btn:hover, body.dark .sidebar a.active { background:#444; }

.dropdown-container { display:none; flex-direction: column; padding-left:15px; margin-bottom:5px; }
.dropdown-btn .bi-caret-down-fill { transition: transform 0.3s; }
.dropdown-btn.active .bi-caret-down-fill { transform: rotate(180deg); }

.sidebar-toggle { display:none; position: fixed; top:15px; left:15px; font-size:1.8rem; cursor:pointer; z-index:1100; color:#0074D9; }
.overlay { display:none; position: fixed; inset:0; background: rgba(0,0,0,0.4); z-index:999; }

.main-content { margin-left:240px; padding:30px; flex:1; transition: background 0.3s, color 0.3s; }
body.light .main-content { background:#f4f7fb; color:#333; }
body.dark .main-content { background:#1e1e1e; color:#f0f0f0; }

/* News Grid */
.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
}

/* News cards */
.news-card {
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 6px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    cursor:pointer;
}
body.dark .news-card { background:#2b2b2b; color:#f0f0f0; box-shadow:0 6px 20px rgba(0,0,0,0.4); }
.news-card:hover { transform: translateY(-5px); box-shadow:0 12px 25px rgba(0,0,0,0.2); }

/* Image container with hover effect */
.news-img-container {
    position: relative;
    overflow: hidden;
    border-radius: 10px 10px 0 0;
    height: 200px;
    background: #ccc;
}
.news-img-container img {
    width:100%;
    height:100%;
    object-fit:cover;
    transition: transform 0.5s ease;
}
.news-img-container::after {
    content: '';
    position: absolute;
    inset:0;
    background: rgba(0,0,0,0);
    transition: background 0.3s;
}
.news-card:hover .news-img-container img { transform: scale(1.08); }
.news-card:hover .news-img-container::after { background: rgba(0,0,0,0.15); }

.news-body { padding:15px 20px; }
.news-title { font-size:1.3rem; font-weight:bold; color:teal; margin-bottom:8px; }
.news-desc { font-size:1rem; margin-bottom:10px; line-height:1.4; }
.news-meta { font-size:0.85rem; color:#555; }
body.dark .news-meta { color:#ccc; }

@media(max-width:768px){
    .sidebar { left:-240px; }
    .sidebar.active { left:0; }
    .sidebar-toggle { display:block; }
    .main-content { margin-left:0; padding:15px; }
    .overlay.active { display:block; }
}
</style>
</head>
<body class="<?php echo $bodyClass; ?>">

<i class="bi bi-list sidebar-toggle" onclick="toggleSidebar()"></i>
<div class="overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<?php include("usermenu.php"); ?>

<!-- Main Content -->
<div class="main-content">
    <h3 class="fw-bold mb-4 text-center">Latest News</h3>

    <?php if(mysqli_num_rows($newsResult) === 0): ?>
        <div class="text-center text-danger">No news found!</div>
    <?php else: ?>
        <div class="news-grid">
            <?php while($row = mysqli_fetch_assoc($newsResult)):
                $title = htmlspecialchars($row['title']);
                $desc  = htmlspecialchars($row['description']);
                $date  = htmlspecialchars($row['date']);
                $pic   = htmlspecialchars($row['pic']);
                $from  = htmlspecialchars($row['fromm']);

                // OLD code path style that works
                $imgPath = "../HIDS/pictures/images/" . $pic;
            ?>
            <div class="news-card">
                <?php if(!empty($pic) && file_exists($imgPath)): ?>
                    <img src="<?php echo $imgPath; ?>" alt="News Image">
                <?php endif; ?>
                <div class="news-body">
                    <div class="news-title"><?php echo $title; ?></div>
                    <div class="news-desc"><?php echo $desc; ?></div>
                    <div class="news-meta">Posted by: <?php echo $from; ?> | Date: <?php echo $date; ?></div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<script>
// Sidebar toggle
function toggleSidebar(){
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}
function closeSidebar(){
    document.querySelector('.sidebar').classList.remove('active');
    document.querySelector('.overlay').classList.remove('active');
}

// Dropdown toggle
var dropdowns = document.getElementsByClassName("dropdown-btn");
for (var i = 0; i < dropdowns.length; i++) {
    dropdowns[i].addEventListener("click", function () {
        this.classList.toggle("active");
        var container = this.nextElementSibling;
        if(container){
            container.style.display = container.style.display === "flex" ? "none" : "flex";
        }
    });
}
</script>

</body>
</html>
