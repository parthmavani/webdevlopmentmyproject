<?php
require_once __DIR__ . '/db.php';

json_headers();
$db = db_connect();

$sql = 'SELECT id, title, description FROM courses ORDER BY id DESC';
$stmt = $db->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

$courses = [];
while ($row = $result->fetch_assoc()) {
  $courses[] = [
    'id' => (int)$row['id'],
    'title' => $row['title'],
    'description' => $row['description']
  ];
}

echo json_encode($courses);

?>


