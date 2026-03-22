<?php
// 1. Start the session if it hasn't been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Fail-Safe: If the developer forgot to set allowed roles, lock the page down
if (!isset($allowed_roles)) {
    die("<h1>Security Error (500)</h1><p>Access level not defined for this page. Contact System Administrator.</p>");
}

// 3. Check if the user is NOT logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    
    // Smart Redirect: If the page was meant for staff, send them to the admin login.
    if (in_array('super_admin', $allowed_roles) || in_array('admin', $allowed_roles)) {
        header("Location: ../admin/login.php");
    } else {
        header("Location: ../login.php");
    }
    exit();
}

// 4. Check if the logged-in user has the correct role for this specific page
if (!in_array($_SESSION['role'], $allowed_roles)) {
    
    // Unauthorized Access. Send them back to their respective correct dashboards.
    if ($_SESSION['role'] === 'super_admin') {
        header("Location: ../superadmin/index.php");
    } elseif ($_SESSION['role'] === 'admin') {
        header("Location: ../admin/index.php");
    } else {
        // Customers get sent back to the storefront
        header("Location: ../index.php"); 
    }
    exit();
}
?>