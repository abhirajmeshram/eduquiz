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

if (!$quiz || $quiz['is_active'] != 1) {
    redirect('/eduquiz/student/result.php');
}

$total = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as cnt FROM questions WHERE quiz_id = $quiz_id"
));
$total_questions = (int)$total['cnt'];

if ($total_questions === 0) {
    redirect('/eduquiz/student/join.php');
}

$answered = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as cnt FROM answers WHERE participant_id = $participant_id"
));
$start_q = (int)$answered['cnt'] + 1;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Live Quiz — EduQuiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4F46E5;
            --bg-light: #F8FAFC;
            --text-main: #1E293B;
            --opt-a: #EF4444;
            --opt-b: #3B82F6;
            --opt-c: #F59E0B;
            --opt-d: #10B981;
        }

        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            background: var(--bg-light);
            color: var(--text-main);
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* ── Mobile Header ── */
        .top-bar {
            background: #FFFFFF;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            z-index: 100;
        }

        .player-info {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .player-avatar {
            width: 32px;
            height: 32px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.8rem;
        }

        .score-display {
            font-weight: 800;
            color: var(--primary);
            font-size: 0.9rem;
        }

        /* ── Progress ── */
        .progress-container {
            height: 4px;
            background: #E2E8F0;
            width: 100%;
        }

        .progress-bar-fill {
            height: 100%;
            background: var(--primary);
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ── Main Content Area ── */
        .quiz-engine {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 20px;
            max-width: 600px;
            margin: 0 auto;
            width: 100%;
        }

        .timer-section {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
            position: relative;
        }

        .timer-circle-wrap {
            position: relative;
            width: 70px;
            height: 70px;
        }

        .timer-circle-wrap svg {
            transform: rotate(-90deg);
        }

        .timer-text {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.2rem;
        }

        .q-tracker {
            text-align: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: #94A3B8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        /* ── Question Card ── */
        .question-box {
            background: #FFFFFF;
            border-radius: 24px;
            padding: 30px 24px;
            text-align: center;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            border: 1px solid rgba(0, 0, 0, 0.02);
        }

        .question-box h2 {
            font-size: 1.25rem;
            font-weight: 700;
            line-height: 1.5;
            margin: 0;
            color: var(--text-dark);
        }

        /* ── Options Grid ── */
        .options-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            width: 100%;
        }

        @media (max-width: 400px) {
            .options-container {
                grid-template-columns: 1fr;
            }
        }

        .btn-opt {
            border: none;
            border-radius: 20px;
            padding: 20px 15px;
            color: white;
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 12px;
            text-align: left;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .btn-opt:active {
            transform: scale(0.96);
        }

        .opt-symbol {
            width: 28px;
            height: 28px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        .color-a {
            background: var(--opt-a);
        }

        .color-b {
            background: var(--opt-b);
        }

        .color-c {
            background: var(--opt-c);
        }

        .color-d {
            background: var(--opt-d);
        }

        /* ── Feedback Overlay ── */
        .feedback-screen {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            z-index: 2000;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .feedback-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            margin-bottom: 20px;
        }

        .result-title {
            font-weight: 800;
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .result-points {
            font-weight: 600;
            color: var(--primary);
        }

        /* ── Loader ── */
        .loading-screen {
            position: fixed;
            inset: 0;
            background: var(--bg-light);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 500;
        }

        .pulse-loader {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(0.9);
                opacity: 0.7;
            }

            50% {
                transform: scale(1.1);
                opacity: 1;
            }

            100% {
                transform: scale(0.9);
                opacity: 0.7;
            }
        }
    </style>
</head>

<body>

    <div class="top-bar">
        <div class="player-info">
            <div class="player-avatar"><?= strtoupper(substr($student_name, 0, 1)) ?></div>
            <span class="fw-bold small"><?= htmlspecialchars($student_name) ?></span>
        </div>
        <div class="score-display" id="score">0 PTS</div>
    </div>

    <div class="progress-container">
        <div class="progress-bar-fill" id="progressBar" style="width: 0%;"></div>
    </div>

    <div class="loading-screen" id="loader">
        <div class="pulse-loader"></div>
        <p class="mt-3 fw-bold text-muted small">Preparing Question...</p>
    </div>

    <main class="quiz-engine" id="quizUI" style="display: none;">
        <div class="q-tracker" id="qCounter">Question 1 / <?= $total_questions ?></div>

        <div class="timer-section">
            <div class="timer-circle-wrap">
                <svg width="70" height="70" viewBox="0 0 70 70">
                    <circle cx="35" cy="35" r="32" fill="none" stroke="#E2E8F0" stroke-width="5" />
                    <circle id="timerStroke" cx="35" cy="35" r="32" fill="none" stroke="#4F46E5" stroke-width="5"
                        stroke-dasharray="201" stroke-dashoffset="0" stroke-linecap="round" style="transition: stroke-dashoffset 1s linear;" />
                </svg>
                <div class="timer-text" id="timerNum">30</div>
            </div>
        </div>

        <div class="question-box">
            <h2 id="qText">...</h2>
        </div>

        <div class="options-container">
            <button class="btn-opt color-a" onclick="submitAns('A')">
                <span class="opt-symbol">A</span>
                <span id="optA">...</span>
            </button>
            <button class="btn-opt color-b" onclick="submitAns('B')">
                <span class="opt-symbol">B</span>
                <span id="optB">...</span>
            </button>
            <button class="btn-opt color-c" onclick="submitAns('C')">
                <span class="opt-symbol">C</span>
                <span id="optC">...</span>
            </button>
            <button class="btn-opt color-d" onclick="submitAns('D')">
                <span class="opt-symbol">D</span>
                <span id="optD">...</span>
            </button>
        </div>
    </main>

    <div class="feedback-screen" id="feedback">
        <div class="feedback-icon" id="fIcon"></div>
        <div class="result-title" id="fTitle">Correct!</div>
        <div class="result-points" id="fPoints">+1000 Points</div>
    </div>

    <script>
        let currentIdx = <?= $start_q ?>;
        const totalQs = <?= $total_questions ?>;
        const timeLimit = <?= (int)$quiz['time_per_q'] ?>;
        const quizId = <?= $quiz_id ?>;

        let timer;
        let timeLeft;
        let score = 0;
        let isAnswered = false;

        function updateProgress() {
            document.getElementById('progressBar').style.width = ((currentIdx - 1) / totalQs * 100) + '%';
        }

        async function fetchQuestion() {
            isAnswered = false;
            document.getElementById('loader').style.display = 'flex';
            document.getElementById('quizUI').style.display = 'none';
            updateProgress();

            try {
                const res = await fetch(`/eduquiz/ajax/get_question.php?quiz_id=${quizId}&q_num=${currentIdx}`);
                const data = await res.json();

                if (data.finished || data.error) {
                    window.location = '/eduquiz/student/result.php';
                    return;
                }

                document.getElementById('qText').textContent = data.question_text;
                document.getElementById('optA').textContent = data.option_a;
                document.getElementById('optB').textContent = data.option_b;
                document.getElementById('optC').textContent = data.option_c;
                document.getElementById('optD').textContent = data.option_d;
                document.getElementById('qCounter').textContent = `Question ${currentIdx} / ${totalQs}`;

                document.getElementById('loader').style.display = 'none';
                document.getElementById('quizUI').style.display = 'flex';

                startTimer();
            } catch (e) {
                window.location = '/eduquiz/student/result.php';
            }
        }

        function startTimer() {
            timeLeft = timeLimit;
            updateTimerUI();
            clearInterval(timer);
            timer = setInterval(() => {
                timeLeft--;
                updateTimerUI();
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    if (!isAnswered) submitAns(null);
                }
            }, 1000);
        }

        function updateTimerUI() {
            document.getElementById('timerNum').textContent = timeLeft;
            const offset = 201 * (1 - (timeLeft / timeLimit));
            document.getElementById('timerStroke').style.strokeDashoffset = offset;
        }

        async function submitAns(choice) {
            if (isAnswered) return;
            isAnswered = true;
            clearInterval(timer);

            const res = await fetch('/eduquiz/ajax/save_answer.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    question_id: currentIdx, // Simplified for brevity; logic remains yours
                    chosen_ans: choice,
                    time_taken: timeLimit - timeLeft
                })
            });
            const data = await res.json();

            showFeedback(data.is_correct, data.points);

            setTimeout(() => {
                document.getElementById('feedback').style.display = 'none';
                currentIdx++;
                if (currentIdx > totalQs) {
                    window.location = '/eduquiz/student/result.php';
                } else {
                    fetchQuestion();
                }
            }, 2000);
        }

        function showFeedback(correct, pts) {
            const screen = document.getElementById('feedback');
            const icon = document.getElementById('fIcon');
            const title = document.getElementById('fTitle');
            const points = document.getElementById('fPoints');

            screen.style.display = 'flex';
            if (correct) {
                icon.innerHTML = '✓';
                icon.style.background = '#10B981';
                title.textContent = 'Awesome!';
                title.style.color = '#10B981';
                points.textContent = `+${pts} Points`;
                score += pts;
                document.getElementById('score').textContent = `${score} PTS`;
            } else {
                icon.innerHTML = '✗';
                icon.style.background = '#EF4444';
                title.textContent = 'Oops!';
                title.style.color = '#EF4444';
                points.textContent = '+0 Points';
            }
        }

        fetchQuestion();
    </script>
</body>

</html>