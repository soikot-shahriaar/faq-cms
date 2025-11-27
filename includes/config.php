<?php
/**
 * FAQ CMS Configuration File
 * Contains database connection settings and application constants
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'faq_cms');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application Configuration
define('SITE_NAME', 'FAQ Management System');
define('ADMIN_SESSION_NAME', 'faq_admin_logged_in');
define('ADMIN_USER_ID', 'faq_admin_user_id');
define('ADMIN_USERNAME', 'faq_admin_username');

// Base URL Configuration - Auto-detect project base URL without port
function getBaseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Remove port if present (e.g., localhost:8080 -> localhost)
    $host = preg_replace('/:\d+$/', '', $host);
    
    // Get the script directory path
    $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
    
    // Normalize path separators
    $scriptPath = str_replace('\\', '/', $scriptPath);
    
    // Get project root path
    // If script is in admin folder, go up one level to get project root
    if (strpos($scriptPath, '/admin') !== false || strpos($scriptPath, '\\admin') !== false) {
        // We're in admin folder, go up one level
        $projectPath = dirname($scriptPath);
    } else {
        // We're in project root
        $projectPath = $scriptPath;
    }
    
    // Normalize project path
    $projectPath = str_replace('\\', '/', $projectPath);
    
    // Ensure path starts with / if not empty and not already starting with /
    if ($projectPath !== '' && $projectPath !== '.' && $projectPath !== '/' && strpos($projectPath, '/') !== 0) {
        $projectPath = '/' . $projectPath;
    }
    
    // If projectPath is '.' or empty, it means we're at document root
    if ($projectPath === '.' || $projectPath === '') {
        $projectPath = '';
    }
    
    // Build base URL
    $baseUrl = $protocol . $host . $projectPath;
    
    return rtrim($baseUrl, '/');
}

define('BASE_URL', getBaseUrl());

// Security Configuration
define('CSRF_TOKEN_NAME', 'csrf_token');

// Pagination Configuration
define('FAQS_PER_PAGE', 10);

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');

/**
 * Generate CSRF Token
 */
function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF Token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Check if admin is logged in
 */
function isAdminLoggedIn() {
    return isset($_SESSION[ADMIN_SESSION_NAME]) && $_SESSION[ADMIN_SESSION_NAME] === true;
}

/**
 * Redirect to login if not authenticated
 */
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        redirect('login.php');
    }
}

/**
 * Redirect helper function - ensures redirects use correct base URL without port
 */
function redirect($path) {
    // If path is already absolute URL, use it as is
    if (preg_match('/^https?:\/\//', $path)) {
        header('Location: ' . $path);
        exit();
    }
    
    // Get current script directory
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
    
    // Normalize the path separators
    $scriptDir = str_replace('\\', '/', $scriptDir);
    $path = str_replace('\\', '/', $path);
    
    // Build the full path
    if (strpos($path, '/') === 0) {
        // Absolute path from project root
        $fullPath = $path;
    } elseif (strpos($path, '../') === 0) {
        // Relative path going up directories
        $currentDir = $scriptDir;
        while (strpos($path, '../') === 0) {
            $currentDir = dirname($currentDir);
            $path = substr($path, 3);
        }
        $fullPath = ($currentDir === '/' || $currentDir === '.') ? '/' . $path : $currentDir . '/' . $path;
    } else {
        // Relative path in same directory
        $fullPath = ($scriptDir === '/' || $scriptDir === '.') ? '/' . $path : $scriptDir . '/' . $path;
    }
    
    // Normalize the path (remove double slashes, etc.)
    $fullPath = preg_replace('#/+#', '/', $fullPath);
    
    // Build the redirect URL using base URL (which already has port removed)
    $redirectUrl = BASE_URL . $fullPath;
    
    header('Location: ' . $redirectUrl);
    exit();
}

/**
 * Sanitize input data
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate email format
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
?>

