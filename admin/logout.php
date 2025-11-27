<?php
/**
 * Admin Logout
 * Handles admin logout and session cleanup
 */

require_once '../includes/config.php';

// Check if admin is logged in
if (isAdminLoggedIn()) {
    // Clear all session variables
    $_SESSION = array();
    
    // Delete the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Start a new session for flash message
    session_start();
    $_SESSION['logout_message'] = 'You have been successfully logged out.';
}

// Redirect to login page
redirect('login.php');
?>
