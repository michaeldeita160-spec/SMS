<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? null;
    $subject = trim($_POST['subject'] ?? '');

    // Get all grade inputs
    $prelim_co = floatval($_POST['prelim_course_output'] ?? 0);
    $prelim_exam = floatval($_POST['prelim_examination'] ?? 0);
    $midterm_co = floatval($_POST['midterm_course_output'] ?? 0);
    $midterm_exam = floatval($_POST['midterm_examination'] ?? 0);
    $finals_co = floatval($_POST['finals_course_output'] ?? 0);
    $finals_exam = floatval($_POST['finals_examination'] ?? 0);

    // Validation
    if (empty($student_id) || empty($subject)) {
        echo json_encode(['success' => false, 'message' => 'Student and subject are required']);
        exit;
    }

    // Validate ranges (0-100)
    $fields = [
        'Prelim Course Output' => $prelim_co,
        'Prelim Examination' => $prelim_exam,
        'Midterm Course Output' => $midterm_co,
        'Midterm Examination' => $midterm_exam,
        'Finals Course Output' => $finals_co,
        'Finals Examination' => $finals_exam
    ];

    foreach ($fields as $name => $value) {
        if ($value < 0 || $value > 100) {
            echo json_encode(['success' => false, 'message' => "$name must be between 0 and 100"]);
            exit;
        }
    }

    // Check if student exists
    $check_stmt = $conn->prepare("SELECT id FROM students WHERE id = ?");
    $check_stmt->bind_param("i", $student_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
        exit;
    }

    // Calculate totals (60% Course Output + 40% Examination)
    $prelim_total = ($prelim_co * 0.6) + ($prelim_exam * 0.4);
    $midterm_total = ($midterm_co * 0.6) + ($midterm_exam * 0.4);
    $finals_total = ($finals_co * 0.6) + ($finals_exam * 0.4);

    // Calculate GWA (30% Prelim + 30% Midterm + 40% Finals)
    $gwa = ($prelim_total * 0.3) + ($midterm_total * 0.3) + ($finals_total * 0.4);

    // Determine letter grade
    $letter_grade = '';
    if ($gwa >= 97) $letter_grade = 'A+';
    elseif ($gwa >= 93) $letter_grade = 'A';
    elseif ($gwa >= 89) $letter_grade = 'B+';
    elseif ($gwa >= 85) $letter_grade = 'B';
    elseif ($gwa >= 81) $letter_grade = 'C+';
    elseif ($gwa >= 77) $letter_grade = 'C';
    elseif ($gwa >= 75) $letter_grade = 'D';
    else $letter_grade = 'F';

    // Determine remarks
    $remarks = ($gwa >= 75) ? 'PASSED' : 'FAILED';

    // Insert grade
    $stmt = $conn->prepare("INSERT INTO grades (student_id, subject, prelim_course_output, prelim_examination, prelim_total, midterm_course_output, midterm_examination, midterm_total, finals_course_output, finals_examination, finals_total, gwa, letter_grade, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isddddddddddss", $student_id, $subject, $prelim_co, $prelim_exam, $prelim_total, $midterm_co, $midterm_exam, $midterm_total, $finals_co, $finals_exam, $finals_total, $gwa, $letter_grade, $remarks);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Grade added successfully',
            'data' => [
                'prelim_total' => round($prelim_total, 2),
                'midterm_total' => round($midterm_total, 2),
                'finals_total' => round($finals_total, 2),
                'gwa' => round($gwa, 2),
                'letter_grade' => $letter_grade,
                'remarks' => $remarks
            ]
        ]);
    } else {
        if ($conn->errno == 1062) {
            echo json_encode(['success' => false, 'message' => 'Grade for this student and subject already exists']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error adding grade: ' . $conn->error]);
        }
    }

    $stmt->close();
    $check_stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

