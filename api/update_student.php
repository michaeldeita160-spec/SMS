<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $student_id = trim($_POST['student_id'] ?? '');
    $student_name = trim($_POST['student_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $class_id = $_POST['class_id'] ?? null;

    // Validation
    if (empty($id) || empty($student_id) || empty($student_name) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Student ID, name and email are required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit;
    }

    // Check if student ID already exists for another student
    $check_id_stmt = $conn->prepare("SELECT id FROM students WHERE student_id = ? AND id != ?");
    $check_id_stmt->bind_param("si", $student_id, $id);
    $check_id_stmt->execute();
    $id_result = $check_id_stmt->get_result();

    if ($id_result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Student ID already exists']);
        $check_id_stmt->close();
        exit;
    }
    $check_id_stmt->close();

    // Check if email already exists for another student
    $check_stmt = $conn->prepare("SELECT id FROM students WHERE email = ? AND id != ?");
    $check_stmt->bind_param("si", $email, $id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already exists']);
        $check_stmt->close();
        exit;
    }
    $check_stmt->close();

    // Update student
    $stmt = $conn->prepare("UPDATE students SET student_id = ?, student_name = ?, email = ?, phone = ?, class_id = ? WHERE id = ?");
    $stmt->bind_param("ssssii", $student_id, $student_name, $email, $phone, $class_id, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Student updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating student: ' . $conn->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

