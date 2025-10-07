<?php
require_once __DIR__ . '/db.php';

json_headers();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
  exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$course_id = intval($_POST['course_id'] ?? 0);
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $course_id <= 0 || $message === '') {
  http_response_code(400);
  echo json_encode(['error' => 'All fields are required']);
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(400);
  echo json_encode(['error' => 'Invalid email']);
  exit;
}

$db = db_connect();

// ensure course exists
$check = $db->prepare('SELECT id FROM courses WHERE id = ?');
$check->bind_param('i', $course_id);
$check->execute();
$exists = $check->get_result()->fetch_assoc();
if (!$exists) {
  http_response_code(404);
  echo json_encode(['error' => 'Course not found']);
  exit;
}

$stmt = $db->prepare('INSERT INTO enquiries (name, email, course_id, message) VALUES (?, ?, ?, ?)');
$stmt->bind_param('ssis', $name, $email, $course_id, $message);

if ($stmt->execute()) {
  echo json_encode(['success' => true]);
} else {
  http_response_code(500);
  echo json_encode(['error' => 'Failed to save enquiry']);
}

?>


