<?php
// appearance.php
// NOTE: Do NOT start session here. The page including this file should already start it.

include("lang.php"); // translations

// ==============================
// Determine user type, session key, numeric ID, and role
// ==============================
$role = null;
$sessionKey = null;
$menuInclude = null;
$userNumericId = null; // numeric ID for Django API

if (isset($_SESSION['aid'])) {
    $role = 'admin';
    $sessionKey = 'admin_theme';
    $menuInclude = 'adminmenu.php';
    $userNumericId = $_SESSION['aid']; // must be numeric
} elseif (isset($_SESSION['id'])) {
    $role = 'doctor';
    $sessionKey = 'doctor_theme';
    $menuInclude = 'doctormenu.php';
    $userNumericId = $_SESSION['id']; // numeric
} elseif (isset($_SESSION['mid'])) {
    $role = 'medical';
    $sessionKey = 'medical_theme';
    $menuInclude = 'medicalmenu.php';
    $userNumericId = $_SESSION['mid']; // numeric
} elseif (isset($_SESSION['uid'])) {
    $role = 'user';
    $sessionKey = 'user_theme';
    $menuInclude = 'usermenu.php';
    $userNumericId = $_SESSION['uid']; // numeric
}

// ==============================
// Ensure the numeric ID is really a number
// ==============================
if (!is_numeric($userNumericId)) {
    // fallback for debugging, stop PHP from sending string to Django
    $userNumericId = 0; 
}

// ==============================
// Default theme if none set
// ==============================
if ($sessionKey && !isset($_SESSION[$sessionKey])) {
    $_SESSION[$sessionKey] = 'light';
}

// ==============================
// Handle form submission (theme change)
// ==============================
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['theme']) && $sessionKey) {
    $theme = ($_POST['theme'] === 'dark') ? 'dark' : 'light';
    $_SESSION[$sessionKey] = $theme;
    $success = t("appearance") . " " . t("updated_successfully");

    // ==============================
    // Call Django API to update theme
    // ==============================
    if ($userNumericId > 0 && $role) {
        $apiUrl = "http://localhost:8000/api/appearance/set-user-theme/";
        $data = [
            'user_id' => intval($userNumericId), // numeric ID
            'role'    => $role,                  // role string
            'theme'   => $theme
        ];

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            $error = "Django API error: " . curl_error($ch);
        }
        curl_close($ch);
    }
}

// ==============================
// Current theme
// ==============================
$currentTheme = $sessionKey ? ($_SESSION[$sessionKey] ?? 'light') : 'light';

// ==============================
// Available themes
// ==============================
$themes = [
    'light' => t("themeLight"),
    'dark'  => t("themeDark")
];
?>
