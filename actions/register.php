<?php
// actions/register.php
// Handles POST registration requests

require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$name     = clean($_POST['name']     ?? '');
$email    = clean($_POST['email']    ?? '');
$password = $_POST['password'] ?? '';

// Validation
if (empty($name) || empty($email) || empty($password)) {
    jsonResponse(['error' => 'Please fill in all fields.'], 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['error' => 'Please enter a valid email address.'], 400);
}

if (strlen($password) < 6) {
    jsonResponse(['error' => 'Password must be at least 6 characters.'], 400);
}

$conn = getDB();

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    jsonResponse(['error' => 'An account with that email already exists.'], 409);
}
$stmt->close();

// Insert new user
$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param('sss', $name, $email, $hashed);

if (!$stmt->execute()) {
    jsonResponse(['error' => 'Registration failed. Please try again.'], 500);
}

$userId = $conn->insert_id;

// Create empty resume for this user
$conn->query("INSERT INTO resumes (user_id) VALUES ($userId)");

// Set session
$_SESSION['user_id'] = $userId;
$_SESSION['user']    = ['id' => $userId, 'name' => $name, 'email' => $email];

$stmt->close();
$conn->close();

jsonResponse([
    'success' => true,
    'message' => 'Account created! Welcome, ' . $name . '!',
    'user'    => ['name' => $name, 'email' => $email]
]);
?>
