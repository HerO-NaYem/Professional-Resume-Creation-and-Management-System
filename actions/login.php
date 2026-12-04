<?php
// actions/login.php
// Handles POST login requests (called via fetch from app.js)

require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$email    = clean($_POST['email']    ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    jsonResponse(['error' => 'Please fill in all fields.'], 400);
}

$conn = getDB();

$stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    jsonResponse(['error' => 'No account found with that email.'], 401);
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    jsonResponse(['error' => 'Incorrect password. Please try again.'], 401);
}

// Set session
$_SESSION['user_id'] = $user['id'];
$_SESSION['user']    = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']];

$stmt->close();
$conn->close();

jsonResponse([
    'success' => true,
    'message' => 'Welcome back, ' . $user['name'] . '!',
    'user'    => ['name' => $user['name'], 'email' => $user['email']]
]);
?>
