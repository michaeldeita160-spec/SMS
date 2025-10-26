<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_id = $_POST['id'] ?? null;
    $class_name = trim($_POST['class_name'] ?? '');
    $section = trim($_POST['section'] ?? '');
    
    // Validation
    if (empty($class_id) || empty($class_name) || empty($section)) {
        echo json_encode(['success' => false, 'message' => 'Class ID, name and section are required']);
        exit;
    }
    
    // Check if class/section combination already exists for another class
    $check_stmt = $conn->prepare("SELECT id FROM classes WHERE class_name = ? AND section = ? AND id != ?");
    $check_stmt->bind_param("ssi", $class_name, $section, $class_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'This class and section combination already exists']);
        exit;
    }
    
    // Update class
    $stmt = $conn->prepare("UPDATE classes SET class_name = ?, section = ? WHERE id = ?");
    $stmt->bind_param("ssi", $class_name, $section, $class_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Class updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating class: ' . $conn->error]);
    }
    
    $stmt->close();
    $check_stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

