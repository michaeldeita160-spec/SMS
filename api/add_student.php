<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id'] ?? '');
    $student_name = trim($_POST['student_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $class_id = $_POST['class_id'] ?? null;

    // Validation
    if (empty($student_id) || empty($student_name) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Student ID, name and email are required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit;
    }

    // Check if student ID already exists
    $check_id_stmt = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
    $check_id_stmt->bind_param("s", $student_id);
    $check_id_stmt->execute();
    $id_result = $check_id_stmt->get_result();

    if ($id_result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Student ID already exists']);
        $check_id_stmt->close();
        exit;
    }
    $check_id_stmt->close();

    // Check if email already exists
    $check_stmt = $conn->prepare("SELECT id FROM students WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already exists']);
        $check_stmt->close();
        exit;
    }
    $check_stmt->close();

    // Insert student
    $stmt = $conn->prepare("INSERT INTO students (student_id, student_name, email, phone, class_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $student_id, $student_name, $email, $phone, $class_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Student added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding student: ' . $conn->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

