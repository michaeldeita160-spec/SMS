<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grade_id = $_POST['id'] ?? null;
    
    if (empty($grade_id)) {
        echo json_encode(['success' => false, 'message' => 'Grade ID is required']);
        exit;
    }
    
    $stmt = $conn->prepare("DELETE FROM grades WHERE id = ?");
    $stmt->bind_param("i", $grade_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Grade deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting grade: ' . $conn->error]);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

