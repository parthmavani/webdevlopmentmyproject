<?php
require_once __DIR__ . '/db.php';
session_start();
json_headers();

$userId = $_SESSION['user_id'] ?? null;
if (!$userId){
  echo json_encode(['loggedIn' => false]);
  exit;
}

$db = db_connect();
$stmt = $db->prepare('SELECT id, name, email FROM users WHERE id = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user){
  echo json_encode(['loggedIn' => false]);
  exit;
}

echo json_encode(['loggedIn' => true, 'user' => [
  'id' => (int)$user['id'],
  'name' => $user['name'],
  'email' => $user['email']
]]);

?>


