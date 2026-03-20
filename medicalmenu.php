<?php
if(!isset($_SESSION)) session_start();

$medid   = $_SESSION['mid'] ?? 0;
$medName = $_SESSION['name'] ?? '';

/* ===============================
   THEME (ADDED ONLY)
================================ */
$currentTheme = $_SESSION['medical_theme'] ?? 'light';

include("connection.php");
include("lang.php"); // translations

// Count unread notifications & messages
$qnoti = mysqli_query($conn, "SELECT * FROM notification WHERE too='$medid' AND status='no'");
$qmsg  = mysqli_query($conn, "SELECT * FROM message WHERE reciver='$medName' AND status='no'");
$un  = mysqli_num_rows($qnoti);
$inn = mysqli_num_rows($qmsg);
?>

<style>
/* ===============================
   BASE
================================ */
body.light{}
body.dark{}

/* ===== Sidebar ===== */
.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 20px;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease, background 0.3s;
    z-index: 1000;
}

/* ===== LIGHT ===== */
body.light .sidebar{
    background: linear-gradient(180deg,#FF6F61,#FF9472);
    color:#fff;
}

/* ===== DARK ===== */
body.dark .sidebar{
    background: #111;
    color:#f0f0f0;
}

/* Top scroll area */
#sidebarTop {
    flex: 1;
    overflow-y: auto;
}

/* Bottom pinned */
#sidebarBottom {
    border-top: 1px solid rgba(255,255,255,0.25);
    padding-bottom: 10px;
}

.sidebar h2 { 
    font-weight: 600; 
    text-align: center; 
    margin-bottom: 1rem; 
}

/* ===== Links ===== */
.sidebar a,
.dropdown-btn {
    display:flex; 
    align-items:center; 
    justify-content:space-between;
    padding:12px 20px; 
    margin:5px 10px; 
    border-radius:10px;
    text-decoration:none; 
    font-weight:500; 
    cursor:pointer;
    transition: background 0.3s, color 0.3s;
}

/* LIGHT */
body.light .sidebar a,
body.light .dropdown-btn{
    color:#fff;
}
body.light .sidebar a:hover,
body.light .sidebar a.active,
body.light .dropdown-btn:hover{ 
    background:#FF3B30; 
}

/* DARK */
body.dark .sidebar a,
body.dark .dropdown-btn{
    color:#f0f0f0;
}
body.dark .sidebar a:hover,
body.dark .sidebar a.active,
body.dark .dropdown-btn:hover{
    background:#444;
}

/* ===== Dropdown ===== */
.dropdown-container {
    display:none; 
    flex-direction:column; 
    padding-left:15px;
}

.dropdown-container a {
    padding:10px 20px;
    margin:3px 0;
    border-radius:8px;
    font-size:0.95rem;
}

/* LIGHT */
body.light .dropdown-container a{
    background: rgba(255,255,255,0.05);
}
body.light .dropdown-container a:hover{
    background: rgba(255,255,255,0.15);
}

/* DARK */
body.dark .dropdown-container a{
    background: rgba(255,255,255,0.08);
}
body.dark .dropdown-container a:hover{
    background: rgba(255,255,255,0.18);
}

.dropdown-btn .bi-caret-down-fill {
    transition: transform 0.3s;
}

.dropdown-btn.active .bi-caret-down-fill {
    transform: rotate(180deg);
}

/* ===== Mobile ===== */
@media(max-width:768px){
    .sidebar { transform: translateX(-100%); position: fixed; }

    #menu-toggle {
        display:block;
        position: fixed;
        top:15px;
        left:15px;
        font-size:1.8rem;
        z-index:1001;
        cursor:pointer;
    }

    body.light #menu-toggle{ color:#FF6F61; }
    body.dark  #menu-toggle{ color:#f0f0f0; }

    .overlay {
        display:none;
        position:fixed;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background: rgba(0,0,0,0.4);
        z-index:999;
    }
}
</style>

<!-- Mobile toggle -->
<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<body class="<?php echo $currentTheme; ?>">

<div class="sidebar">
    <h2><?php echo t("dashboard"); ?></h2>

    <!-- TOP -->
    <div id="sidebarTop"></div>

    <!-- BOTTOM -->
    <div id="sidebarBottom"></div>
</div>

<script>
// ===== Sidebar menu data =====
const sidebarMenu = [
    { type: "link", label: "<?php echo t('dashboard'); ?>", icon: "bi-house-door", link: "medical.php", active: true, position: "top" },

    { type: "dropdown", label: "<?php echo t('schedule'); ?>", icon: "bi-calendar3", position: "top", items: [
        { label: "<?php echo t('set_schedule'); ?>", link: "setschedulemedical.php" },
        { label: "<?php echo t('user_requests'); ?>", link: "medicaluserrequestsapproval.php" }
    ]},

    { type: "dropdown", label: "<?php echo t('notification'); ?>", icon: "bi-bell", position: "top", items: [
        { label: `<?php echo t('unread'); ?> [<?php echo $un ?>]`, link: "mediunreadd.php" },
        { label: "<?php echo t('all'); ?>", link: "medialll.php" }
    ]},

    { type: "dropdown", label: "<?php echo t('message'); ?>", icon: "bi-envelope", position: "top", items: [
        { label: `<?php echo t('inbox'); ?> [<?php echo $inn ?>]`, link: "medinboxx.php" },
        { label: "<?php echo t('send'); ?>", link: "medisend.php" }
    ]},

    { type: "dropdown", label: "<?php echo t('report'); ?>", icon: "bi-file-earmark-text", position: "top", items: [
        { label: "<?php echo t('medical_service'); ?>", link: "medicalserviceall.php" },
        { label: "<?php echo t('schedule'); ?>", link: "reporttt.php" },
        { label: "<?php echo t('doctor_status'); ?>", link: "statusreport.php" },
        { label: "<?php echo t('news'); ?>", link: "newss.php" },
        { label: "<?php echo t('feedback'); ?>", link: "report.php" }
    ]},

    { type: "dropdown", label: "<?php echo t('my_account'); ?>", icon: "bi-person-circle", position: "top", items: [
        { label: "<?php echo t('profile'); ?>", link: "mprofilee.php" },
        { label: "<?php echo t('change_password'); ?>", link: "medchangepasss.php" }
    ]},

    /* ===== BOTTOM ===== */
    { type: "dropdown", label: "<?php echo t('settings'); ?>", icon: "bi-sliders", position: "bottom", items: [
        { label: "<?php echo t('profile'); ?>", icon: "bi-person", link: "medprofile.php" },
        { label: "<?php echo t('language'); ?>", icon: "bi-globe", link: "medlanguage.php" },
        { label: "<?php echo t('appearance'); ?>", icon: "bi-sun", link: "medappearance.php" }
    ]},

    { type: "link", label: "<?php echo t('logout'); ?>", icon: "bi-box-arrow-right", link: "logout.php", position: "bottom" }
];

// ===== Render sidebar =====
const topContainer    = document.getElementById("sidebarTop");
const bottomContainer = document.getElementById("sidebarBottom");

sidebarMenu.forEach(menu => {
    const target = menu.position === "bottom" ? bottomContainer : topContainer;

    if(menu.type === "link") {
        const a = document.createElement("a");
        a.href = menu.link;
        if(menu.active) a.className = "active";
        a.innerHTML = `<i class="bi ${menu.icon}"></i> ${menu.label}`;
        target.appendChild(a);
    }

    if(menu.type === "dropdown") {
        const btn = document.createElement("div");
        btn.className = "dropdown-btn";
        btn.innerHTML = `
            <span><i class="bi ${menu.icon}"></i> ${menu.label}</span>
            <i class="bi bi-caret-down-fill"></i>
        `;
        target.appendChild(btn);

        const container = document.createElement("div");
        container.className = "dropdown-container";

        menu.items.forEach(item => {
            const a = document.createElement("a");
            a.href = item.link;
            a.innerHTML = item.icon
                ? `<i class="bi ${item.icon}"></i> ${item.label}`
                : item.label;
            container.appendChild(a);
        });

        target.appendChild(container);

        btn.addEventListener("click", () => {
            btn.classList.toggle("active");
            container.style.display = container.style.display === "flex" ? "none" : "flex";
        });
    }
});

// ===== Mobile toggle =====
document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('menu-toggle');
    const overlay    = document.getElementById('overlay');
    const sidebar    = document.querySelector('.sidebar');

    menuToggle?.addEventListener('click', () => {
        sidebar.style.transform = 'translateX(0)';
        overlay.style.display = 'block';
    });

    overlay?.addEventListener('click', () => {
        sidebar.style.transform = 'translateX(-100%)';
        overlay.style.display = 'none';
    });

    document.querySelectorAll('.sidebar a').forEach(link => {
        link.addEventListener('click', () => {
            if(window.innerWidth <= 768){
                sidebar.style.transform = 'translateX(-100%)';
                overlay.style.display = 'none';
            }
        });
    });
});
</script>
