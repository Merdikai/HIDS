<?php
include("connection.php");
if (!isset($_SESSION)) session_start();

// Include translations
include("lang.php");

// ==========================
// User info
// ==========================
$userId   = $_SESSION['SESS_MEMBER_ID'] ?? 0;
$userName = $_SESSION['name'] ?? ''; 

// Fetch unread messages count
$qmsg = mysqli_query($conn, "SELECT * FROM message WHERE reciver='$userName' AND status='no'");
$inn  = mysqli_num_rows($qmsg);

// ==========================
// User theme
// ==========================
$currentTheme = $_SESSION['user_theme'] ?? 'light';
$bodyClass = $currentTheme; // 'light' or 'dark'
?>

<style>
body.light .sidebar { background: linear-gradient(180deg,#003B73,#0074D9); color:white; }
body.dark  .sidebar { background: #111; color:#f0f0f0; }

body.light .sidebar a,
body.light .dropdown-btn { color:white; }
body.dark  .sidebar a,
body.dark  .dropdown-btn { color:#f0f0f0; }

body.light .sidebar a:hover,
body.light .dropdown-btn:hover,
body.light .sidebar a.active { background: #00aaff; }
body.dark  .sidebar a:hover,
body.dark  .dropdown-btn:hover,
body.dark  .sidebar a.active { background: #444; }

body.light .dropdown-container a { background: rgba(255,255,255,0.1); color:white; }
body.dark  .dropdown-container a { background: rgba(255,255,255,0.05); color:#f0f0f0; }

body { font-family:'Poppins', sans-serif; transition: background 0.3s, color 0.3s; }

/* ===== Sidebar ===== */
.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    top: 0; left: 0;
    padding-top: 20px;
    display: flex;
    flex-direction: column;
    z-index: 1000;
    transition: background 0.3s, color 0.3s, transform 0.3s;
}

/* Top scroll area */
#sidebarTop { flex: 1; overflow-y: auto; }

/* Bottom pinned */
#sidebarBottom { border-top: 1px solid rgba(255,255,255,0.25); padding-bottom: 10px; }

.sidebar h2 { text-align: center; font-weight: 600; margin-bottom: 1rem; }

/* Links */
.sidebar a,
.dropdown-btn {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 20px;
    margin: 5px 10px;
    border-radius: 10px;
    text-decoration: none;
    cursor: pointer;
    font-weight: 500;
    transition: background 0.3s, color 0.3s;
}

/* Dropdown arrow */
.dropdown-btn .bi-caret-down-fill { transition: transform 0.3s; }
.dropdown-btn.active .bi-caret-down-fill { transform: rotate(180deg); }

/* Dropdown container */
.dropdown-container {
    display: none;
    flex-direction: column;
    padding-left: 15px;
    margin-bottom: 5px;
}
.dropdown-container a { padding: 10px 20px; margin: 2px 0; border-radius: 8px; transition: background 0.3s, color 0.3s; }

/* Mobile */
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
        color: #0074D9;
    }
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

<body class="<?php echo $bodyClass; ?>">

<!-- Mobile toggle -->
<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<div class="sidebar">
    <h2 class="text-center mb-4"><?php echo t("user_panel"); ?></h2>

    <!-- TOP -->
    <div id="sidebarTop"></div>

    <!-- BOTTOM -->
    <div id="sidebarBottom"></div>
</div>

<script>
// ===== Sidebar menu data =====
const sidebarMenu = [
    { type: "link", label: "<?php echo t('dashboard'); ?>", icon: "bi-speedometer2", link: "userhome.php", active: true, position: "top" },

    { type: "dropdown", label: "<?php echo t('schedules'); ?>", icon: "bi-calendar-check", position: "top", items: [
        { label: "<?php echo t('request_schedule_register'); ?>", link: "userrequestservice.php" },
        { label: "<?php echo t('request_approved_schedule'); ?>", link: "userapprovedrequests.php" }
    ]},

    { type: "dropdown", label: "<?php echo t('message'); ?>", icon: "bi-envelope", position: "top", items: [
        { label: `<?php echo t('inbox'); ?> [<?php echo $inn ?>]`, link: "userboxx.php" },
        { label: "<?php echo t('send'); ?>", link: "usersend.php" }
    ]},

    { type: "link", label: "<?php echo t('news'); ?>", icon: "bi-newspaper", link: "usernews.php", position: "top" },

    /* ===== BOTTOM ===== */
    { type: "dropdown", label: "<?php echo t('settings'); ?>", icon: "bi-sliders", position: "bottom", items: [
        { label: "<?php echo t('profile'); ?>", icon: "bi-person", link: "userprofile.php" },
        { label: "<?php echo t('language'); ?>", icon: "bi-globe", link: "userlanguage.php" },
        { label: "<?php echo t('appearance'); ?>", icon: "bi-sun", link: "userappearance.php" }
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
        btn.innerHTML = `<span><i class="bi ${menu.icon}"></i> ${menu.label}</span><i class="bi bi-caret-down-fill"></i>`;
        target.appendChild(btn);

        const container = document.createElement("div");
        container.className = "dropdown-container";

        menu.items.forEach(item => {
            const a = document.createElement("a");
            a.href = item.link;
            a.innerHTML = item.icon ? `<i class="bi ${item.icon}"></i> ${item.label}` : item.label;
            container.appendChild(a);
        });

        target.appendChild(container);

        btn.addEventListener("click", () => {
            btn.classList.toggle("active");
            container.style.display = container.style.display === "flex" ? "none" : "flex";
        });
    }
});

// ===== Mobile sidebar toggle =====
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
