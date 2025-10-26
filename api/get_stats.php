<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
require_once '../config/database.php';

$stats = [
    'students' => 0,
    'classes' => 0,
    'grades' => 0
];

// Get total students
$result = $conn->query("SELECT COUNT(*) as count FROM students");
if ($result) {
    $row = $result->fetch_assoc();
    $stats['students'] = $row['count'];
}

// Get total classes
$result = $conn->query("SELECT COUNT(*) as count FROM classes");
if ($result) {
    $row = $result->fetch_assoc();
    $stats['classes'] = $row['count'];
}

// Get total grades
$result = $conn->query("SELECT COUNT(*) as count FROM grades");
if ($result) {
    $row = $result->fetch_assoc();
    $stats['grades'] = $row['count'];
}

echo json_encode($stats);
$conn->close();
?>

