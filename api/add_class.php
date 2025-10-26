<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_name = trim($_POST['class_name'] ?? '');
    $section = trim($_POST['section'] ?? '');
    
    // Validation
    if (empty($class_name) || empty($section)) {
        echo json_encode(['success' => false, 'message' => 'Class name and section are required']);
        exit;
    }
    
    // Check if class/section combination already exists
    $check_stmt = $conn->prepare("SELECT id FROM classes WHERE class_name = ? AND section = ?");
    $check_stmt->bind_param("ss", $class_name, $section);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'This class and section combination already exists']);
        exit;
    }
    
    // Insert class
    $stmt = $conn->prepare("INSERT INTO classes (class_name, section) VALUES (?, ?)");
    $stmt->bind_param("ss", $class_name, $section);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Class/Section added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding class: ' . $conn->error]);
    }
    
    $stmt->close();
    $check_stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

