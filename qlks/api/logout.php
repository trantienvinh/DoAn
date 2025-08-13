<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Hủy tất cả các biến session
$_SESSION = array();

// Hủy session
session_destroy();

echo json_encode(['success' => true, 'message' => 'Bạn đã đăng xuất.']);
?>