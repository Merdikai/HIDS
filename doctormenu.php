<?php
if(!isset($_SESSION)) session_start();
$docid   = $_SESSION['id'] ?? 0;
$docName = $_SESSION['name'] ?? '';
include("connection.php");
include("lang.php"); // Include your translation function t()

// Unread notifications & messages
$qnoti = mysqli_query($conn, "SELECT * FROM notification WHERE too='$docid' AND status='no'");
$qmsg  = mysqli_query($conn, "SELECT * FROM message WHERE reciver='$docName' AND status='no'");
$un  = mysqli_num_rows($qnoti);
$inn = mysqli_num_rows($qmsg);
?>

<style>
/* ===== Sidebar ===== */
.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, #0F9D58, #34A853);
    color: white;
    padding-top: 20px;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease;
    z-index: 1000;
}

/* Top scroll area */
#sidebarTop {
    flex: 1;
    overflow-y: auto;
}

/* Bottom pinned */
#sidebarBottom {
    border-top: 1px solid rgba(255,255,255,0.2);
    padding-bottom: 10px;
}

/* ===== Head ===== */
.sidebar h2 {
    text-align: center;
    margin-bottom: 1rem;
}

/* ===== Links ===== */
.sidebar a,
.dropdown-btn {
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #fff;
    padding: 12px 20px;
    margin: 5px 10px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    cursor: pointer;
}

.sidebar a:hover,
.dropdown-btn:hover,
.sidebar a.active {
    background: #1abc9c;
    color: #fff;
}

/* ===== Dropdown ===== */
.dropdown-container {
    display: none;
    flex-direction: column;
    padding-left: 15px;
}

.dropdown-container a {
    padding: 10px 20px;
    margin: 3px 0;
    border-radius: 8px;
    font-size: 0.95rem;
    background: rgba(255,255,255,0.05);
}

.dropdown-container a:hover {
    background: rgba(255,255,255,0.15);
}

.dropdown-btn .bi-caret-down-fill {
    transition: transform 0.3s;
}

.dropdown-btn.active .bi-caret-down-fill {
    transform: rotate(180deg);
}

/* ===== Mobile ===== */
@media(max-width:768px){
    .sidebar {
        transform: translateX(-100%);
        position: fixed;
    }
    #menu-toggle {
        display:block;
        position: fixed;
        top:15px;
        left:15px;
        font-size:1.8rem;
        z-index:1001;
        color:#0F9D58;
        cursor:pointer;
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

<!-- Mobile toggle -->
<i id="menu-toggle" class="bi bi-list"></i>
<div class="overlay" id="overlay"></div>

<div class="sidebar">
    <h2><?php echo t("welcome_admin"); ?></h2>

    <!-- TOP -->
    <div id="sidebarTop"></div>

    <!-- BOTTOM -->
    <div id="sidebarBottom"></div>
</div>

<script>
// ===== Sidebar menu data =====
const sidebarMenu = [
    { type: "link", label: "<?php echo t('dashboard'); ?>", icon: "bi-house-door", link: "doctor.php", active: true, position: "top" },

    { type: "dropdown", label: "<?php echo t('schedule'); ?>", icon: "bi-calendar3", position: "top", items: [
        { label: "<?php echo t('set_schedule'); ?>", link: "setschedule.php" },
        { label: "<?php echo t('my_schedule'); ?>", link: "myschedulee.php" },
        { label: "<?php echo t('approved'); ?>", link: "docscheduleapproved.php" }
    ]},

    { type: "dropdown", label: "<?php echo t('notification'); ?>", icon: "bi-bell", position: "top", items: [
        { label: `<?php echo t('unread'); ?> [<?php echo $un ?>]`, link: "unreadd.php" },
        { label: "<?php echo t('all'); ?>", link: "allnoti.php" }
    ]},

    { type: "dropdown", label: "<?php echo t('message'); ?>", icon: "bi-envelope", position: "top", items: [
        { label: `<?php echo t('inbox'); ?> [<?php echo $inn ?>]`, link: "docinboxx.php" },
        { label: "<?php echo t('send'); ?>", link: "docsendmsg.php" }
    ]},

    { type: "dropdown", label: "<?php echo t('my_account'); ?>", icon: "bi-person-circle", position: "top", items: [
        { label: "<?php echo t('profile'); ?>", link: "docprofile.php" },
        { label: "<?php echo t('change_password'); ?>", link: "docchangepasss.php" }
    ]},

    // ===== BOTTOM =====
    { type: "dropdown", label: "<?php echo t('settings'); ?>", icon: "bi-sliders", position: "bottom", items: [
        { label: "<?php echo t('profile'); ?>", icon: "bi-person", link: "docprofile.php" },
        { label: "<?php echo t('language'); ?>", icon: "bi-globe", link: "doclanguage.php" },
        { label: "<?php echo t('appearance'); ?>", icon: "bi-sun", link: "docappearance.php" }
    ]},

    { type: "link", label: "<?php echo t('logout'); ?>", icon: "bi-box-arrow-right", link: "logout.php", position: "bottom" }
];

// ===== Render sidebar =====
const topContainer    = document.getElementById("sidebarTop");
const bottomContainer = document.getElementById("sidebarBottom");

sidebarMenu.forEach(menu => {
    const target = menu.position === "bottom" ? bottomContainer : topContainer;

    if (menu.type === "link") {
        const a = document.createElement("a");
        a.href = menu.link;
        if (menu.active) a.className = "active";
        a.innerHTML = `<i class="bi ${menu.icon}"></i> ${menu.label}`;
        target.appendChild(a);
    }

    if (menu.type === "dropdown") {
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
            if (window.innerWidth <= 768) {
                sidebar.style.transform = 'translateX(-100%)';
                overlay.style.display = 'none';
            }
        });
    });
});
</script>
