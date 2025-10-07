<?php
require_once __DIR__ . '/db.php';
session_start();
json_headers();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
  exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = (string)($_POST['password'] ?? '');

if ($name === '' || $email === '' || $password === '') {
  http_response_code(400);
  echo json_encode(['error' => 'All fields are required']);
  exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(400);
  echo json_encode(['error' => 'Invalid email']);
  exit;
}
if (strlen($password) < 6) {
  http_response_code(400);
  echo json_encode(['error' => 'Password must be at least 6 characters']);
  exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$db = db_connect();

// check duplicate
$check = $db->prepare('SELECT id FROM users WHERE email = ?');
$check->bind_param('s', $email);
$check->execute();
if ($check->get_result()->fetch_assoc()){
  http_response_code(409);
  echo json_encode(['error' => 'Email already registered']);
  exit;
}

$stmt = $db->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $name, $email, $hash);
if ($stmt->execute()){
  $_SESSION['user_id'] = $stmt->insert_id;
  echo json_encode(['success' => true]);
} else {
  http_response_code(500);
  echo json_encode(['error' => 'Failed to create account']);
}

?>


