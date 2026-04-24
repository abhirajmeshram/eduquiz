<?php
require_once '../config.php';

if (!isset($_SESSION['participant_id']) || !isset($_SESSION['quiz_id'])) {
    redirect('/eduquiz/student/join.php');
}

$quiz_id        = $_SESSION['quiz_id'];
$participant_id = $_SESSION['participant_id'];
$student_name   = $_SESSION['student_name'];

$quiz = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT * FROM quizzes WHERE id = $quiz_id LIMIT 1"
));

$my_stats = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT
        COUNT(*)           as total_answered,
        SUM(is_correct)    as correct_count,
        SUM(points)        as total_points,
        ROUND(AVG(time_taken),1) as avg_time
    FROM answers
    WHERE participant_id = $participant_id
"));

$total_questions = (int)mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as cnt FROM questions WHERE quiz_id = $quiz_id"
))['cnt'];

$accuracy = $total_questions > 0
    ? round(($my_stats['correct_count'] / $total_questions) * 100)
    : 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Your Results — EduQuiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
            margin: 0;
            padding-bottom: 40px;
        }

        /* ── Top Navigation ── */
        .top-nav {
            background: #FFFFFF;
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #E2E8F0;
            margin-bottom: 20px;
        }

        .logo-text {
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
            font-size: 1.2rem;
        }

        /* ── Hero Score Card ── */
        .hero-card {
            background: #FFFFFF;
            border-radius: 28px;
            padding: 35px 20px;
            text-align: center;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.02);
            margin-bottom: 30px;
        }

        .score-val {
            font-size: 4rem;
            font-weight: 800;
            color: var(--primary);
            line-height: 1;
            margin: 10px 0;
        }

        .stat-grid {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .pill {
            background: var(--bg-light);
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text-muted);
            border: 1px solid #E2E8F0;
        }

        .pill b {
            color: var(--text-dark);
        }

        /* ── Podium Styles ── */
        .podium-section {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 10px;
            margin: 40px 0;
            height: 180px;
        }

        .podium-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 100px;
        }

        .p-bar {
            width: 100%;
            border-radius: 12px 12px 0 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .p-1 {
            height: 120px;
            background: linear-gradient(to top, #FBBF24, #FDE68A);
            color: #92400E;
            order: 2;
        }

        .p-2 {
            height: 90px;
            background: linear-gradient(to top, #94A3B8, #E2E8F0);
            color: #1E293B;
            order: 1;
        }

        .p-3 {
            height: 70px;
            background: linear-gradient(to top, #D97706, #FCD34D);
            color: #FFFFFF;
            order: 3;
        }

        .p-name {
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 100%;
            text-align: center;
        }

        /* ── Leaderboard Table ── */
        .lb-container {
            background: #FFFFFF;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #E2E8F0;
        }

        .lb-table {
            width: 100%;
            border-collapse: collapse;
        }

        .lb-table th {
            background: #F8FAFC;
            padding: 15px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            text-align: left;
        }

        .lb-table td {
            padding: 15px;
            border-top: 1px solid #F1F5F9;
            font-size: 0.9rem;
            vertical-align: middle;
        }

        .row-me {
            background: #EEF2FF;
        }

        .row-me td {
            font-weight: 700;
            color: var(--primary);
        }

        .rank-circle {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #F1F5F9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.75rem;
        }

        .btn-game {
            background: var(--primary);
            color: white;
            padding: 16px 32px;
            border-radius: 16px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: 0.2s;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }

        #confetti-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 999;
        }
    </style>
</head>

<body>
    <canvas id="confetti-canvas"></canvas>

    <div class="top-nav">
        <span class="logo-text">⚡ EduQuiz</span>
    </div>

    <div class="container" style="max-width: 500px;">

        <div class="hero-card">
            <p class="text-muted small fw-bold mb-0">QUIZ COMPLETED</p>
            <h4 class="fw-800 mb-2"><?= htmlspecialchars($student_name) ?></h4>
            <div class="score-val"><?= number_format((int)$my_stats['total_points']) ?></div>
            <p class="text-muted fw-bold small">TOTAL POINTS</p>

            <div class="stat-grid">
                <div class="pill">✅ <b><?= (int)$my_stats['correct_count'] ?>/<?= $total_questions ?></b> Correct</div>
                <div class="pill">🎯 <b><?= $accuracy ?>%</b> Accuracy</div>
                <div class="pill">⚡ <b><?= $my_stats['avg_time'] ?>s</b> Avg</div>
            </div>

            <div id="rankDisplay" class="mt-3" style="display:none;">
                <span class="badge bg-primary px-3 py-2 rounded-pill">Ranked #<span id="rankNum"></span></span>
            </div>
        </div>

        <h5 class="fw-800 mb-3"><i class="fas fa-trophy text-warning me-2"></i>Leaderboard</h5>

        <div class="podium-section" id="podiumUI" style="display:none;">
            <div class="podium-item" id="p_item_2"></div>
            <div class="podium-item" id="p_item_1"></div>
            <div class="podium-item" id="p_item_3"></div>
        </div>

        <div class="lb-container shadow-sm">
            <table class="lb-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">Pos</th>
                        <th>Player</th>
                        <th style="text-align: right;">Score</th>
                    </tr>
                </thead>
                <tbody id="lbRows">
                </tbody>
            </table>
        </div>

        <div class="text-center mt-5">
            <a href="/eduquiz/student/join.php" class="btn-game">
                <i class="fas fa-play me-2"></i> Play Another Quiz
            </a>
            <div class="mt-3">
                <a href="/eduquiz/" class="text-muted small text-decoration-none fw-bold">Back to Home</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
        const quizId = <?= $quiz_id ?>;
        const myId = <?= $participant_id ?>;

        fetch(`/eduquiz/ajax/get_leaderboard.php?quiz_id=${quizId}`)
            .then(r => r.json())
            .then(data => {
                if (!data || data.length === 0) return;

                const lbRows = document.getElementById('lbRows');
                let html = '';

                data.forEach((p, i) => {
                    const isMe = (p.id == myId);
                    const rank = i + 1;

                    // Populate Rank Display in Hero
                    if (isMe) {
                        document.getElementById('rankDisplay').style.display = 'block';
                        document.getElementById('rankNum').textContent = rank;
                        if (rank <= 3) launchVictory();
                    }

                    // Podium Logic (Top 3)
                    if (rank <= 3) {
                        const target = document.getElementById(`p_item_${rank}`);
                        target.innerHTML = `
                            <div class="p-name">${p.student_name}</div>
                            <div class="p-bar p-${rank}">${rank === 1 ? '🥇' : rank === 2 ? '🥈' : '🥉'}</div>
                        `;
                        document.getElementById('podiumUI').style.display = 'flex';
                    }

                    // Table Rows
                    html += `
                        <tr class="${isMe ? 'row-me' : ''}">
                            <td><div class="rank-circle">${rank}</div></td>
                            <td>${p.student_name} ${isMe ? '<small>(You)</small>' : ''}</td>
                            <td style="text-align: right;"><b>${Number(p.total_points).toLocaleString()}</b></td>
                        </tr>
                    `;
                });

                lbRows.innerHTML = html;
            });

        function launchVictory() {
            var end = Date.now() + (2 * 1000);
            var colors = ['#4F46E5', '#10B981'];

            (function frame() {
                confetti({
                    particleCount: 2,
                    angle: 60,
                    spread: 55,
                    origin: {
                        x: 0
                    },
                    colors: colors
                });
                confetti({
                    particleCount: 2,
                    angle: 120,
                    spread: 55,
                    origin: {
                        x: 1
                    },
                    colors: colors
                });

                if (Date.now() < end) {
                    requestAnimationFrame(frame);
                }
            }());
        }
    </script>
</body>

</html>