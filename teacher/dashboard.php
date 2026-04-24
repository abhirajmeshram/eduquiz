<?php
// teacher/dashboard.php
require_once '../config.php';
requireTeacherLogin();

$teacher_id = $_SESSION['teacher_id'];
$teacher_name = $_SESSION['teacher_name'];

// Handle delete quiz
if (isset($_GET['delete'])) {
    $qid = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM quizzes WHERE id = $qid AND teacher_id = $teacher_id");
    redirect('/eduquiz/teacher/dashboard.php');
}

// Handle go live / stop
if (isset($_GET['golive'])) {
    $qid = (int)$_GET['golive'];
    mysqli_query($conn, "UPDATE quizzes SET is_active = 1 WHERE id = $qid AND teacher_id = $teacher_id");
    redirect('/eduquiz/teacher/dashboard.php');
}

if (isset($_GET['stop'])) {
    $qid = (int)$_GET['stop'];
    mysqli_query($conn, "UPDATE quizzes SET is_active = 2 WHERE id = $qid AND teacher_id = $teacher_id");
    redirect('/eduquiz/teacher/dashboard.php');
}

// Fetch all quizzes for this teacher
$quizzes = mysqli_query($conn, "
    SELECT q.*, 
           (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) as question_count,
           (SELECT COUNT(DISTINCT participant_id) FROM answers a 
            JOIN participants p ON a.participant_id = p.id 
            WHERE p.quiz_id = q.id) as attempt_count
    FROM quizzes q
    WHERE q.teacher_id = $teacher_id
    ORDER BY q.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard — EduQuiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4F46E5;
            --bg-light: #F8FAFC;
            --text-dark: #1E293B;
            --text-muted: #64748B;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar {
            background: #FFFFFF;
            border-bottom: 1px solid #E2E8F0;
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary) !important;
            letter-spacing: -0.5px;
        }

        /* ── Dashboard Header ── */
        .page-header {
            padding: 2.5rem 0;
        }

        .btn-create {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.2s;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2);
        }

        .btn-create:hover {
            background: #4338CA;
            transform: translateY(-1px);
            color: #fff;
        }

        /* ── Quiz Cards ── */
        .quiz-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 20px;
            padding: 1.5rem;
            height: 100%;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
        }

        .quiz-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-live {
            background: #ECFDF5;
            color: #059669;
        }

        .status-ended {
            background: #F1F5F9;
            color: #475569;
        }

        .status-draft {
            background: #FFF7ED;
            color: #D97706;
        }

        .room-code-badge {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            padding: 0.4rem 0.8rem;
            border-radius: 10px;
            font-family: monospace;
            font-weight: 700;
            color: var(--text-dark);
        }

        .quiz-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin: 1rem 0 0.25rem;
            color: var(--text-dark);
        }

        .quiz-subject {
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .stat-icon-group {
            display: flex;
            gap: 1.25rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #F1F5F9;
        }

        .stat-icon-item {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .stat-icon-item i {
            color: var(--primary);
            opacity: 0.7;
        }

        /* ── Action Buttons ── */
        .action-btn {
            padding: 0.5rem 0.75rem;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.8rem;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-live {
            background: #10B981;
            color: white;
            border: none;
        }

        .btn-live:hover {
            background: #059669;
        }

        .btn-stop {
            background: #EF4444;
            color: white;
            border: none;
        }

        .btn-stop:hover {
            background: #DC2626;
        }

        .btn-secondary-outline {
            border: 1.5px solid #E2E8F0;
            color: var(--text-muted);
        }

        .btn-secondary-outline:hover {
            background: #F8FAFC;
            color: var(--text-dark);
            border-color: #CBD5E1;
        }

        .share-box {
            background: #EEF2FF;
            border: 1px dashed #4F46E5;
            border-radius: 14px;
            padding: 1rem;
            text-align: center;
        }

        .empty-state {
            background: #fff;
            border-radius: 24px;
            padding: 5rem 2rem;
            border: 1px solid #E2E8F0;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="/eduquiz/">
                <i class="fas fa-bolt me-2"></i>EduQuiz
            </a>
            <div class="d-flex align-items-center gap-4">
                <div class="d-none d-md-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; font-size: 0.8rem; font-weight: 700;">
                        <?= strtoupper(substr($teacher_name, 0, 1)) ?>
                    </div>
                    <span class="fw-bold small"><?= htmlspecialchars($teacher_name) ?></span>
                </div>
                <a href="/eduquiz/auth/logout.php" class="text-danger fw-bold text-decoration-none small">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">

        <header class="page-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h2 class="fw-800 mb-1">Teacher Dashboard</h2>
                <p class="text-muted mb-0">Create, host, and track your interactive classroom sessions.</p>
            </div>
            <a href="/eduquiz/teacher/create_quiz.php" class="btn-create text-decoration-none d-flex align-items-center">
                <i class="fas fa-plus-circle me-2"></i> Create New Quiz
            </a>
        </header>

        <?php if (mysqli_num_rows($quizzes) === 0): ?>
            <div class="empty-state text-center animate__animated animate__fadeIn">
                <div class="display-1 mb-4">✍️</div>
                <h4 class="fw-bold">No quizzes found</h4>
                <p class="text-muted mx-auto" style="max-width: 400px;">Ready to energize your classroom? Start by creating your first interactive quiz.</p>
                <a href="/eduquiz/teacher/create_quiz.php" class="btn btn-primary btn-lg px-4 mt-3 rounded-pill fw-bold" style="background: var(--primary); border: none;">
                    Create Your First Quiz
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php while ($quiz = mysqli_fetch_assoc($quizzes)): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="quiz-card">

                            <div class="d-flex justify-content-between align-items-start">
                                <span class="status-badge <?= $quiz['is_active'] == 1 ? 'status-live' : ($quiz['is_active'] == 2 ? 'status-ended' : 'status-draft') ?>">
                                    <i class="fas fa-circle me-1 small"></i>
                                    <?= $quiz['is_active'] == 1 ? 'Live' : ($quiz['is_active'] == 2 ? 'Ended' : 'Draft') ?>
                                </span>
                                <span class="room-code-badge">
                                    <i class="fas fa-key small me-1 opacity-50"></i><?= $quiz['room_code'] ?>
                                </span>
                            </div>

                            <h5 class="quiz-title text-truncate"><?= htmlspecialchars($quiz['title']) ?></h5>
                            <p class="quiz-subject"><?= htmlspecialchars($quiz['subject']) ?></p>

                            <div class="stat-icon-group">
                                <div class="stat-icon-item">
                                    <i class="fas fa-list-ul"></i> <?= $quiz['question_count'] ?> Qs
                                </div>
                                <div class="stat-icon-item">
                                    <i class="fas fa-stopwatch"></i> <?= $quiz['time_per_q'] ?>s
                                </div>
                                <div class="stat-icon-item">
                                    <i class="fas fa-users"></i> <?= $quiz['attempt_count'] ?> Plays
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <?php if ($quiz['is_active'] == 0): ?>
                                    <a href="?golive=<?= $quiz['id'] ?>" class="action-btn btn-live px-3"
                                        onclick="return confirm('Ready to start the live session?')">
                                        <i class="fas fa-play me-1"></i> Go Live
                                    </a>
                                <?php elseif ($quiz['is_active'] == 1): ?>
                                    <a href="?stop=<?= $quiz['id'] ?>" class="action-btn btn-stop px-3"
                                        onclick="return confirm('End this live session?')">
                                        <i class="fas fa-square me-1"></i> Stop Quiz
                                    </a>
                                <?php endif; ?>

                                <a href="/eduquiz/teacher/add_questions.php?quiz_id=<?= $quiz['id'] ?>"
                                    class="action-btn btn-secondary-outline">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>

                                <a href="/eduquiz/teacher/view_results.php?quiz_id=<?= $quiz['id'] ?>"
                                    class="action-btn btn-secondary-outline">
                                    <i class="fas fa-chart-bar me-1"></i> Results
                                </a>

                                <a href="?delete=<?= $quiz['id'] ?>" class="action-btn btn-secondary-outline text-danger"
                                    onclick="return confirm('Delete this quiz forever?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>

                            <?php if ($quiz['is_active'] == 1): ?>
                                <div class="share-box mt-3">
                                    <div class="small fw-bold text-primary mb-1">STUDENT ACCESS CODE</div>
                                    <div class="h3 fw-800 mb-0 tracking-widest" style="letter-spacing: 4px;"><?= $quiz['room_code'] ?></div>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>