<?php 
// adminmenu.php - sidebar only
// DO NOT start session here
include_once("lang.php"); // <-- include lang.php for t()

$me = $_SESSION['SESS_MEMBER_ID'] ?? 0;
$un = $inn = 0;

// Get current theme from session (default to light)
$themeKey = $_SESSION['admin_theme'] ?? 'light';
?>

<div class="sidebar <?php echo $themeKey; ?>">
    <h2 class="text-center mb-4">HIDS Admin</h2>
    <div id="sidebarTop"></div>
    <div id="sidebarBottom"></div>
</div>

<style>
/* ===== Sidebar Layout ===== */
.sidebar {
    width: 250px;
    height: 100vh;
    padding: 15px;
    display: flex;
    flex-direction: column;
    transition: left 0.3s;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
    font-weight: 500;
}

/* Light theme */
.sidebar.light {
    background: linear-gradient(180deg, #003B73, #0074D9);
    color: #fff;
}
.sidebar.light a, .sidebar.light .dropdown-btn { color: #fff; }
.sidebar.light a:hover, .sidebar.light .dropdown-btn:hover, .sidebar.light a.active { background: #00aaff; color: #fff; }
.sidebar.light .dropdown-container a { color: #ccc; }
.sidebar.light .dropdown-container a:hover { color: #0d6efd; background: rgba(255,255,255,0.1); }

/* Dark theme */
.sidebar.dark {
    background: #111;;
    color: #f0f0f0;
}
.sidebar.dark a, .sidebar.dark .dropdown-btn { color: #f0f0f0; }
.sidebar.dark a:hover, .sidebar.dark .dropdown-btn:hover, .sidebar.dark a.active { background: #0d6efd; color: #fff; }
.sidebar.dark .dropdown-container a { color: #ccc; }
.sidebar.dark .dropdown-container a:hover { color: #00aaff; background: rgba(255,255,255,0.1); }

#sidebarTop { flex: 1; overflow-y: auto; }
#sidebarBottom { border-top: 1px solid rgba(255,255,255,0.2); padding-top: 10px; }

.sidebar a, .dropdown-btn {
    display: block;
    padding: 10px 12px;
    text-decoration: none;
    cursor: pointer;
    border-radius: 8px;
    margin: 3px 0;
    transition: background 0.2s, color 0.2s;
}
.dropdown-btn { display: flex; justify-content: space-between; align-items: center; }
.dropdown-container { display: none; flex-direction: column; padding-left: 15px; }
.dropdown-container a { margin: 3px 0; padding: 6px 10px; border-radius: 6px; font-weight: 400; }
.dropdown-btn .bi-caret-down-fill { transition: transform 0.3s; }
.dropdown-btn.active .bi-caret-down-fill { transform: rotate(180deg); }

@media(max-width:768px){ .sidebar { left: -250px; } .sidebar.active { left: 0; } }
</style>

<?php
// Fetch unread counts
try {
    if ($me) {
        $q_notif = mysqli_query($conn, "SELECT * FROM notification WHERE too='$me' AND status='no'");
        $un = $q_notif ? mysqli_num_rows($q_notif) : 0;

        $q_msg = mysqli_query($conn, "SELECT * FROM message WHERE reciver='administrator' AND status='no'");
        $inn = $q_msg ? mysqli_num_rows($q_msg) : 0;
    }
} catch (Throwable $e) {
    $un = $inn = 0;
}
?>

<script>
// Pass PHP values safely to JS
const unreadNoti = <?php echo json_encode($un); ?>;
const unreadMsg = <?php echo json_encode($inn); ?>;

function renderSidebar() {
    const sidebarMenu = [
        { type: "link", label: "<?php echo t('dashboard'); ?>", icon: "bi-speedometer2", link: "adminhome.php", active: true, position: "top" },
        { type: "dropdown", label: "<?php echo t('accounts'); ?>", icon: "bi-person-badge", position: "top", items: [
            { label: "<?php echo t('create_account'); ?>", link: "admincreateaccount.php" },
            { label: "<?php echo t('pending'); ?>", link: "pendinglist.php" },
            { label: "<?php echo t('all_accounts'); ?>", link: "all.php" }
        ]},
        { type: "dropdown", label: "<?php echo t('notification'); ?>", icon: "bi-bell", position: "top", items: [
            { label: `<?php echo t('unread'); ?> [${unreadNoti}]`, link: "adminunreadd.php" },
            { label: "<?php echo t('all'); ?>", link: "adminalll.php" }
        ]},
        { type: "dropdown", label: "<?php echo t('message'); ?>", icon: "bi-envelope", position: "top", items: [
            { label: `<?php echo t('inbox'); ?> [${unreadMsg}]`, link: "admininboxx.php" },
            { label: "<?php echo t('send'); ?>", link: "adminsendmsg.php" }
        ]},
        { type: "dropdown", label: "<?php echo t('report'); ?>", icon: "bi-file-earmark-text", position: "top", items: [
            { label: "<?php echo t('new_account'); ?>", link: "newreport.php" },
            { label: "<?php echo t('block_unblock'); ?>", link: "bbreport.php" },
            { label: "<?php echo t('remove'); ?>", link: "remove.php" },
            { label: "<?php echo t('feedback'); ?>", link: "systemfeed.php" }
        ]},
        { type: "dropdown", label: "<?php echo t('my_account'); ?>", icon: "bi-gear", position: "top", items: [
            { label: "<?php echo t('change_password'); ?>", link: "adminchangepass.php" }
        ]},
        { type: "dropdown", label: "<?php echo t('settings'); ?>", icon: "bi-sliders", position: "bottom", items: [
            { label: "<?php echo t('profile'); ?>", icon: "bi-person", link: "adminprofile.php" },
            { label: "<?php echo t('language'); ?>", icon: "bi-globe", link: "adminlanguage.php" },
            { label: "<?php echo t('appearance'); ?>", icon: "bi-sun", link: "adminappearance.php" }
        ]},
        { type: "link", label: "<?php echo t('logout'); ?>", icon: "bi-box-arrow-right", link: "logout.php", position: "bottom" }
    ];

    const topContainer = document.getElementById("sidebarTop");
    const bottomContainer = document.getElementById("sidebarBottom");

    if(!topContainer || !bottomContainer) return;

    sidebarMenu.forEach(menu => {
        const target = menu.position === "bottom" ? bottomContainer : topContainer;

        if(menu.type === "link"){
            const a = document.createElement("a");
            a.href = menu.link;
            if(menu.active) a.className = "active";
            a.innerHTML = `<i class="bi ${menu.icon}"></i> ${menu.label}`;
            target.appendChild(a);
        }

        if(menu.type === "dropdown"){
            const btn = document.createElement("div");
            btn.className = "dropdown-btn";
            btn.innerHTML = `<span><i class="bi ${menu.icon}"></i> ${menu.label}</span><i class="bi bi-caret-down-fill"></i>`;
            target.appendChild(btn);

            const container = document.createElement("div");
            container.className = "dropdown-container";

            menu.items.forEach(item=>{
                const a = document.createElement("a");
                a.href = item.link;
                a.innerHTML = item.icon ? `<i class="bi ${item.icon}"></i> ${item.label}` : item.label;
                container.appendChild(a);
            });

            target.appendChild(container);
            btn.addEventListener("click",()=>{ 
                btn.classList.toggle("active"); 
                container.style.display = container.style.display==='block'?'none':'block'; 
            });
        }
    });
}

document.addEventListener("DOMContentLoaded", renderSidebar);
</script>
