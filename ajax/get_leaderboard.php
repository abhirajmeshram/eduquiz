
<?php
// ajax\get_leaderboard.php
require_once '../config.php';

if (!isset($_GET['quiz_id'])) {
    echo json_encode([]);
    exit;
}

$quiz_id = (int) $_GET['quiz_id'];

$query = mysqli_query($conn, "
    SELECT 
        p.id,
        p.student_name,
        SUM(a.points) as total_points
    FROM participants p
    LEFT JOIN answers a ON p.id = a.participant_id
    WHERE p.quiz_id = $quiz_id
    GROUP BY p.id
    ORDER BY total_points DESC
");

$leaderboard = [];
$rank = 1;

while ($row = mysqli_fetch_assoc($query)) {
    $row['rank'] = $rank++;
    $leaderboard[] = $row;
}

echo json_encode($leaderboard);
