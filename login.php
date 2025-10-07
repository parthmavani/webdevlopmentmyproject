<?php
require_once __DIR__ . '/db.php';
session_start();
json_headers();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
  exit;
}

$email = trim($_POST['email'] ?? '');
$password = (string)($_POST['password'] ?? '');

if ($email === '' || $password === '') {
  http_response_code(400);
  echo json_encode(['error' => 'Email and password are required']);
  exit;
}

$db = db_connect();
$stmt = $db->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user || !password_verify($password, $user['password_hash'])){
  http_response_code(401);
  echo json_encode(['error' => 'Invalid credentials']);
  exit;
}

$_SESSION['user_id'] = (int)$user['id'];
echo json_encode(['success' => true]);

?>


