<?php
require_once '../config.php';

header('Content-Type: application/json');

// Security: must have a valid student session
if (!isset($_SESSION['participant_id']) || !isset($_SESSION['quiz_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$quiz_id = (int)$_SESSION['quiz_id'];
$q_num   = max(1, (int)($_GET['q_num'] ?? 1));

// Verify quiz is still live
$quiz = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT is_active FROM quizzes WHERE id = $quiz_id LIMIT 1"
));
if (!$quiz || $quiz['is_active'] != 1) {
    echo json_encode(['finished' => true]);
    exit;
}

$total = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as cnt FROM questions WHERE quiz_id = $quiz_id"
));

if ($q_num > (int)$total['cnt']) {
    echo json_encode(['finished' => true]);
    exit;
}

$q = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT id, question_text, option_a, option_b, option_c, option_d
     FROM questions
     WHERE quiz_id = $quiz_id
     ORDER BY q_order ASC
     LIMIT 1 OFFSET " . ($q_num - 1)
));

if (!$q) {
    echo json_encode(['finished' => true]);
    exit;
}

// NEVER send correct_ans to the client
echo json_encode([
    'id'            => (int)$q['id'],
    'question_text' => $q['question_text'],
    'option_a'      => $q['option_a'],
    'option_b'      => $q['option_b'],
    'option_c'      => $q['option_c'],
    'option_d'      => $q['option_d'],
]);
