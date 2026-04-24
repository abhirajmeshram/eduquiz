<?php
require_once '../config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) $data = $_POST;

if (!isset($_SESSION['participant_id'])) {
    echo json_encode(['points' => 0, 'is_correct' => 0, 'error' => 'No session']);
    exit;
}

$participant_id = (int)$_SESSION['participant_id'];
$quiz_id        = (int)$_SESSION['quiz_id'];
$question_id    = (int)($data['question_id'] ?? 0);
$chosen         = isset($data['chosen_ans']) && $data['chosen_ans'] ? $data['chosen_ans'] : null;
$time_taken     = max(0, (int)($data['time_taken'] ?? 0));

if (!$question_id) {
    echo json_encode(['points' => 0, 'is_correct' => 0]);
    exit;
}

// Prevent duplicate answers
$check = mysqli_query(
    $conn,
    "SELECT id FROM answers WHERE participant_id=$participant_id AND question_id=$question_id"
);
if (mysqli_num_rows($check) > 0) {
    echo json_encode(['points' => 0, 'is_correct' => 0]);
    exit;
}

// Get correct answer AND the quiz's actual time_per_q
$q = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT q.correct_ans, qz.time_per_q
     FROM questions q
     JOIN quizzes qz ON q.quiz_id = qz.id
     WHERE q.id = $question_id LIMIT 1"
));

if (!$q) {
    echo json_encode(['points' => 0, 'is_correct' => 0]);
    exit;
}

$is_correct = ($chosen !== null && $chosen === $q['correct_ans']) ? 1 : 0;
$time_per_q = (int)$q['time_per_q'];

// BUG FIX: use actual time_per_q, not hardcoded 30
$points = 0;
if ($is_correct) {
    $points = 1000 + max(0, ($time_per_q - $time_taken) * 10);
}

$chosen_sql = $chosen ? "'$chosen'" : "NULL";

mysqli_query($conn, "
    INSERT INTO answers (participant_id, question_id, chosen_ans, is_correct, time_taken, points)
    VALUES ($participant_id, $question_id, $chosen_sql, $is_correct, $time_taken, $points)
");

echo json_encode([
    'points'      => $points,
    'is_correct'  => $is_correct,
    'correct_ans' => $q['correct_ans'],  // used by frontend to highlight correct button
]);
