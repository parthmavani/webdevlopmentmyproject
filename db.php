<?php
// Database connection settings for XAMPP default install
// Adjust if you set a password for root
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'learncode_db';

function db_connect(){
  global $DB_HOST, $DB_USER, $DB_PASS, $DB_NAME;
  $mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
  if ($mysqli->connect_error) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'DB connection failed']);
    exit;
  }
  $mysqli->set_charset('utf8mb4');
  return $mysqli;
}

function json_headers(){
  header('Content-Type: application/json');
  // Allow same-origin usage on XAMPP; add CORS if you host separately
}

?>


