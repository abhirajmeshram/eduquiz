<?php
require_once '../config.php';
requireTeacherLogin();

$teacher_id = $_SESSION['teacher_id'];
$quiz_id    = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : 0;

$quiz = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT * FROM quizzes WHERE id = $quiz_id AND teacher_id = $teacher_id LIMIT 1"
));
if (!$quiz) redirect('/eduquiz/teacher/dashboard.php');

$questions = mysqli_query($conn, "
    SELECT
        q.id, q.question_text, q.correct_ans, q.q_order,
        q.option_a, q.option_b, q.option_c, q.option_d,
        COUNT(a.id)            as total_answers,
        SUM(a.is_correct)      as correct_count,
        ROUND(AVG(a.time_taken),1) as avg_time
    FROM questions q
    LEFT JOIN answers a ON q.id = a.question_id
    WHERE q.quiz_id = $quiz_id
    GROUP BY q.id
    ORDER BY q.q_order ASC
");

$leaderboard = mysqli_query($conn, "
    SELECT
        p.id, p.student_name,
        SUM(a.points)          as total_points,
        SUM(a.is_correct)      as correct_count,
        ROUND(AVG(a.time_taken),1) as avg_time
    FROM participants p
    LEFT JOIN answers a ON p.id = a.participant_id
    WHERE p.quiz_id = $quiz_id
    GROUP BY p.id
    ORDER BY total_points DESC
");

$total_participants = mysqli_num_rows($leaderboard);
$total_questions    = mysqli_num_rows($questions);

$summary = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT
        COUNT(DISTINCT p.id)                  as participants,
        COALESCE(ROUND(AVG(sub.total),0), 0)  as avg_score,
        COALESCE(MAX(sub.total), 0)            as max_score
    FROM participants p
    LEFT JOIN (
        SELECT participant_id, SUM(points) as total
        FROM answers GROUP BY participant_id
    ) sub ON p.id = sub.participant_id
    WHERE p.quiz_id = $quiz_id
"));

mysqli_data_seek($leaderboard, 0);
mysqli_data_seek($questions,   0);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results — <?= htmlspecialchars($quiz['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4F46E5;
            --bg-light: #F8FAFC;
            --text-dark: #1E293B;
            --text-muted: #64748B;
            --emerald: #10B981;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
        }

        /* ── Navbar ── */
        .navbar {
            background: #FFFFFF;
            border-bottom: 1px solid #E2E8F0;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary) !important;
        }

        /* ── Summary Stats ── */
        .stat-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 20px;
            padding: 1.5rem;
            text-align: center;
            height: 100%;
        }

        .stat-num {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-dark);
            display: block;
        }

        .stat-lbl {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── Tabs ── */
        .tab-nav {
            background: #E2E8F0;
            padding: 0.4rem;
            border-radius: 14px;
            display: inline-flex;
            gap: 5px;
        }

        .tab-pill {
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--text-muted);
            transition: all 0.2s;
        }

        .tab-pill.active {
            background: #FFFFFF;
            color: var(--primary);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        /* ── Leaderboard ── */
        .leaderboard-container {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 24px;
            overflow: hidden;
        }

        .lb-row {
            display: flex;
            align-items: center;
            padding: 1.25rem 2rem;
            border-bottom: 1px solid #F1F5F9;
        }

        .lb-row:last-child {
            border-bottom: none;
        }

        .lb-rank {
            width: 40px;
            font-weight: 800;
            font-size: 1.1rem;
        }

        .lb-name {
            flex: 1;
            font-weight: 700;
            font-size: 1rem;
        }

        .lb-score-main {
            font-weight: 800;
            color: var(--primary);
            text-align: right;
        }

        /* ── Question Analysis ── */
        .analysis-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 20px;
            padding: 1.75rem;
            margin-bottom: 1.5rem;
        }

        .acc-bar-bg {
            height: 6px;
            background: #F1F5F9;
            border-radius: 10px;
            flex-grow: 1;
            overflow: hidden;
        }

        .acc-bar-fill {
            height: 100%;
            border-radius: 10px;
        }

        .opt-chip {
            padding: 0.4rem 1rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            border: 1.5px solid #F1F5F9;
        }

        .opt-correct {
            background: #ECFDF5;
            border-color: #A7F3D0;
            color: #065F46;
        }

        .opt-wrong {
            color: var(--text-muted);
            background: #F8FAFC;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="/eduquiz/">⚡ EduQuiz</a>
            <div class="d-flex align-items-center gap-3">
                <span class="badge rounded-pill px-3 py-2 <?= $quiz['is_active'] == 1 ? 'bg-success' : 'bg-secondary' ?>">
                    <?= $quiz['is_active'] == 1 ? 'LIVE' : 'COMPLETED' ?>
                </span>
                <a href="/eduquiz/teacher/dashboard.php" class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-bold">Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="mb-5">
            <h2 class="fw-800 mb-1">Quiz Insights</h2>
            <p class="text-muted"><?= htmlspecialchars($quiz['title']) ?> &nbsp;•&nbsp; Room Code: <strong><?= $quiz['room_code'] ?></strong></p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <span class="stat-num"><?= $summary['participants'] ?></span>
                    <span class="stat-lbl">Participants</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <span class="stat-num"><?= $total_questions ?></span>
                    <span class="stat-lbl">Questions</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <span class="stat-num"><?= number_format((int)$summary['avg_score']) ?></span>
                    <span class="stat-lbl">Avg. Points</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <span class="stat-num"><?= number_format((int)$summary['max_score']) ?></span>
                    <span class="stat-lbl">High Score</span>
                </div>
            </div>
        </div>

        <div class="text-center mb-5">
            <div class="tab-nav">
                <div class="tab-pill active" onclick="showTab('leaderboard',this)">
                    <i class="fas fa-trophy me-2"></i>Leaderboard
                </div>
                <div class="tab-pill" onclick="showTab('questions',this)">
                    <i class="fas fa-chart-pie me-2"></i>Question Analysis
                </div>
            </div>
        </div>

        <div id="tab-leaderboard">
            <?php if ($total_participants === 0): ?>
                <div class="text-center py-5">
                    <i class="fas fa-users-slash fa-3x text-light mb-3"></i>
                    <p class="text-muted">No students have joined this quiz yet.</p>
                </div>
            <?php else: ?>
                <div class="leaderboard-container shadow-sm">
                    <?php $rank = 1;
                    while ($p = mysqli_fetch_assoc($leaderboard)):
                        $medal = $rank == 1 ? '🥇' : ($rank == 2 ? '🥈' : ($rank == 3 ? '🥉' : $rank));
                    ?>
                        <div class="lb-row">
                            <div class="lb-rank"><?= $medal ?></div>
                            <div class="lb-name"><?= htmlspecialchars($p['student_name']) ?></div>
                            <div class="lb-score-main">
                                <div><?= number_format((int)$p['total_points']) ?> pts</div>
                                <div class="small text-muted" style="font-weight:600; font-size:0.7rem;">
                                    <?= (int)$p['correct_count'] ?>/<?= $total_questions ?> Correct &nbsp;·&nbsp; <?= $p['avg_time'] ?>s avg
                                </div>
                            </div>
                        </div>
                    <?php $rank++;
                    endwhile; ?>
                </div>
            <?php endif; ?>
        </div>

        <div id="tab-questions" style="display:none;">
            <?php if ($total_questions > 0):
                mysqli_data_seek($questions, 0);
                $qnum = 1;
                while ($q = mysqli_fetch_assoc($questions)):
                    $total_ans = (int)$q['total_answers'];
                    $correct   = (int)$q['correct_count'];
                    $acc_pct   = $total_ans > 0 ? round(($correct / $total_ans) * 100) : 0;
                    $bar_color = $acc_pct >= 70 ? '#10B981' : ($acc_pct >= 40 ? '#F59E0B' : '#EF4444');
            ?>
                    <div class="analysis-card">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="flex-grow-1">
                                <span class="badge bg-light text-muted mb-2 fw-bold">QUESTION <?= $qnum ?></span>
                                <h5 class="fw-700 mb-0"><?= htmlspecialchars($q['question_text']) ?></h5>
                            </div>
                            <div class="text-end ms-4">
                                <div class="h4 fw-800 mb-0" style="color: <?= $bar_color ?>"><?= $acc_pct ?>%</div>
                                <small class="text-muted fw-bold">ACCURACY</small>
                            </div>
                        </div>

                        <div class="row g-2 mb-4">
                            <?php foreach (['a', 'b', 'c', 'd'] as $opt):
                                $isCorrect = strtoupper($opt) === $q['correct_ans'];
                            ?>
                                <div class="col-md-6">
                                    <div class="opt-chip <?= $isCorrect ? 'opt-correct' : 'opt-wrong' ?>">
                                        <i class="fas <?= $isCorrect ? 'fa-check-circle' : 'fa-circle' ?> me-2"></i>
                                        <?= strtoupper($opt) ?>: <?= htmlspecialchars($q['option_' . $opt]) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <div class="small fw-bold text-muted" style="min-width: 100px;"><?= $correct ?>/<?= $total_ans ?> Correct</div>
                            <div class="acc-bar-bg">
                                <div class="acc-bar-fill" style="width:<?= $acc_pct ?>%; background:<?= $bar_color ?>;"></div>
                            </div>
                            <?php if ($q['avg_time']): ?>
                                <div class="small fw-bold text-muted"><i class="fas fa-bolt me-1 text-warning"></i> <?= $q['avg_time'] ?>s avg</div>
                            <?php endif; ?>
                        </div>
                    </div>
            <?php $qnum++;
                endwhile;
            endif; ?>
        </div>
    </div>

    <script>
        function showTab(name, el) {
            document.getElementById('tab-leaderboard').style.display = 'none';
            document.getElementById('tab-questions').style.display = 'none';
            document.getElementById('tab-' + name).style.display = 'block';
            document.querySelectorAll('.tab-pill').forEach(p => p.classList.remove('active'));
            el.classList.add('active');
        }
    </script>
</body>

</html>