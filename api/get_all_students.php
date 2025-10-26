<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
require_once '../config/database.php';

$query = "SELECT s.id, s.student_id, s.student_name, s.email, s.phone, s.class_id,
          CONCAT(c.class_name, ' - ', c.section) as class_section,
          s.created_at
          FROM students s
          LEFT JOIN classes c ON s.class_id = c.id
          ORDER BY s.created_at DESC";

$result = $conn->query($query);

$students = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

echo json_encode($students);
$conn->close();
?>

