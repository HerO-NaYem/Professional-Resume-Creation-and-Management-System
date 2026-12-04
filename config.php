<?php
// ─────────────────────────────────────────
//  Database Configuration
//  Edit these values to match your XAMPP setup
// ─────────────────────────────────────────

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'resume_maker');

// Create connection
function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: is user logged in?
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper: get logged in user
function getUser() {
    return $_SESSION['user'] ?? null;
}

// Helper: sanitize input
function clean($val) {
    return htmlspecialchars(strip_tags(trim($val)));
}

// Helper: JSON response
function jsonResponse($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>
