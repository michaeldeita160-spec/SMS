<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
require_once '../config/database.php';

$query = "SELECT g.id, g.student_id, s.student_id as student_number, s.student_name, g.subject,
          g.prelim_course_output, g.prelim_examination, g.prelim_total,
          g.midterm_course_output, g.midterm_examination, g.midterm_total,
          g.finals_course_output, g.finals_examination, g.finals_total,
          g.gwa, g.letter_grade, g.remarks, g.created_at
          FROM grades g
          INNER JOIN students s ON g.student_id = s.id
          ORDER BY g.created_at DESC";

$result = $conn->query($query);

$grades = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $grades[] = $row;
    }
} else {
    // Log error for debugging
    error_log("Error fetching grades: " . $conn->error);
}

echo json_encode($grades);
$conn->close();
?>

