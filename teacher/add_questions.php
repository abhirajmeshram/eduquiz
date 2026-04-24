<?php
// teacher/add_questions.php
require_once '../config.php';
requireTeacherLogin();

$teacher_id = $_SESSION['teacher_id'];
$quiz_id    = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : 0;

// Verify quiz belongs to this teacher
$quiz = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT * FROM quizzes WHERE id = $quiz_id AND teacher_id = $teacher_id LIMIT 1"
));
if (!$quiz) {
    redirect('/eduquiz/teacher/dashboard.php');
}

$error   = '';
$success = '';

// Handle delete question
if (isset($_GET['delete_q'])) {
    $qid = (int)$_GET['delete_q'];
    mysqli_query($conn, "DELETE FROM questions WHERE id = $qid AND quiz_id = $quiz_id");
    redirect("/eduquiz/teacher/add_questions.php?quiz_id=$quiz_id");
}

// Handle add question
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question_text = clean($conn, $_POST['question_text']);
    $option_a       = clean($conn, $_POST['option_a']);
    $option_b       = clean($conn, $_POST['option_b']);
    $option_c       = clean($conn, $_POST['option_c']);
    $option_d       = clean($conn, $_POST['option_d']);
    $correct_ans   = clean($conn, $_POST['correct_ans']);

    if (empty($question_text) || empty($option_a) || empty($option_b) || empty($option_c) || empty($option_d)) {
        $error = 'All fields are required.';
    } elseif (!in_array($correct_ans, ['A', 'B', 'C', 'D'])) {
        $error = 'Select the correct answer.';
    } else {
        $order_res = mysqli_fetch_assoc(mysqli_query(
            $conn,
            "SELECT COUNT(*) as cnt FROM questions WHERE quiz_id = $quiz_id"
        ));
        $q_order = $order_res['cnt'] + 1;

        $sql = "INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_ans, q_order)
                VALUES ($quiz_id, '$question_text', '$option_a', '$option_b', '$option_c', '$option_d', '$correct_ans', $q_order)";
        if (mysqli_query($conn, $sql)) {
            $success = 'Question added successfully!';
        } else {
            $error = 'Failed to add question.';
        }
    }
}

// Fetch all questions
$questions = mysqli_query(
    $conn,
    "SELECT * FROM questions WHERE quiz_id = $quiz_id ORDER BY q_order ASC"
);
$question_count = mysqli_num_rows($questions);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Questions — EduQuiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4F46E5;
            --bg-light: #F8FAFC;
            --text-dark: #1E293B;
            --text-muted: #64748B;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
        }

        .navbar {
            background: #FFFFFF;
            border-bottom: 1px solid #E2E8F0;
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary) !important;
        }

        /* ── Quiz Info Bar ── */
        .quiz-info-bar {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 1.25rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }

        /* ── Add Card ── */
        .workspace-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 24px;
            padding: 2rem;
            height: fit-content;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .form-control {
            border: 1.5px solid #E2E8F0;
            border-radius: 12px;
            padding: 0.75rem 1rem;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.08);
        }

        /* ── Option Input Styling ── */
        .opt-group {
            position: relative;
        }

        .opt-prefix {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-weight: 800;
            font-size: 0.75rem;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            z-index: 5;
        }

        .opt-input {
            padding-left: 45px !important;
        }

        /* Color Coding */
        .pref-a {
            background: #FEE2E2;
            color: #DC2626;
        }

        .pref-b {
            background: #DBEAFE;
            color: #2563EB;
        }

        .pref-c {
            background: #FEF3C7;
            color: #D97706;
        }

        .pref-d {
            background: #DCFCE7;
            color: #16A34A;
        }

        /* ── Answer Selection ── */
        .ans-selector {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .ans-btn {
            flex: 1;
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            font-weight: 800;
            transition: 0.2s;
        }

        .ans-radio {
            display: none;
        }

        .ans-radio:checked+.ans-btn {
            border-color: var(--primary);
            background: #EEF2FF;
            color: var(--primary);
        }

        /* ── Question List Card ── */
        .q-list-item {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 1.25rem;
            margin-bottom: 1rem;
            transition: transform 0.2s;
        }

        .q-list-item:hover {
            border-color: var(--primary);
        }

        .btn-done {
            background: var(--primary);
            color: white;
            font-weight: 700;
            border-radius: 10px;
            padding: 0.5rem 1.5rem;
        }
    </style>
</head>

<body>

    <nav class="navbar mb-4">
        <div class="container">
            <a class="navbar-brand" href="/eduquiz/">⚡ EduQuiz</a>
            <a href="/eduquiz/teacher/dashboard.php" class="text-muted text-decoration-none fw-bold small">
                <i class="fas fa-th-large me-1"></i> Dashboard
            </a>
        </div>
    </nav>

    <div class="container pb-5">

        <div class="quiz-info-bar d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-800 mb-0"><?= htmlspecialchars($quiz['title']) ?></h5>
                <span class="text-muted small fw-600"><?= htmlspecialchars($quiz['subject']) ?> • <?= $quiz['time_per_q'] ?>s Timer</span>
            </div>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark border py-2 px-3 rounded-pill fw-bold">Code: <?= $quiz['room_code'] ?></span>
                <span class="badge bg-primary py-2 px-3 rounded-pill fw-bold"><?= $question_count ?> Questions</span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-5">
                <div class="workspace-card">
                    <h5 class="fw-800 mb-4"><i class="fas fa-plus-circle text-primary me-2"></i>Add New Question</h5>

                    <?php if ($error): ?>
                        <div class="alert alert-danger py-2 small fw-bold mb-3"><?= $error ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success py-2 small fw-bold mb-3"><i class="fas fa-check me-1"></i> <?= $success ?></div>
                    <?php endif; ?>

                    <form method="POST" id="questionForm">
                        <div class="mb-4">
                            <label class="form-label">Question Text</label>
                            <textarea name="question_text" class="form-control" rows="3" placeholder="What is the capital of France?" required></textarea>
                        </div>

                        <label class="form-label mb-3">Answer Options</label>

                        <div class="opt-group mb-2">
                            <div class="opt-prefix pref-a">A</div>
                            <input type="text" name="option_a" class="form-control opt-input" placeholder="Option A" required>
                        </div>
                        <div class="opt-group mb-2">
                            <div class="opt-prefix pref-b">B</div>
                            <input type="text" name="option_b" class="form-control opt-input" placeholder="Option B" required>
                        </div>
                        <div class="opt-group mb-2">
                            <div class="opt-prefix pref-c">C</div>
                            <input type="text" name="option_c" class="form-control opt-input" placeholder="Option C" required>
                        </div>
                        <div class="opt-group mb-4">
                            <div class="opt-prefix pref-d">D</div>
                            <input type="text" name="option_d" class="form-control opt-input" placeholder="Option D" required>
                        </div>

                        <label class="form-label">Select Correct Answer</label>
                        <div class="ans-selector mb-4">
                            <?php foreach (['A', 'B', 'C', 'D'] as $letter): ?>
                                <input type="radio" name="correct_ans" value="<?= $letter ?>" id="radio<?= $letter ?>" class="ans-radio" required>
                                <label for="radio<?= $letter ?>" class="ans-btn"><?= $letter ?></label>
                            <?php endforeach; ?>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-3 rounded-pill shadow-sm" style="background: var(--primary);">
                            <i class="fas fa-save me-2"></i> Save Question
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-800 mb-0">Question Bank</h5>
                    <?php if ($question_count > 0): ?>
                        <a href="/eduquiz/teacher/dashboard.php" class="btn btn-done shadow-sm">
                            Finish Quiz <i class="fas fa-check-double ms-1"></i>
                        </a>
                    <?php endif; ?>
                </div>

                <?php if ($question_count === 0): ?>
                    <div class="text-center py-5 bg-white rounded-4 border border-dashed">
                        <i class="fas fa-layer-group fa-3x text-light mb-3"></i>
                        <p class="text-muted">No questions added yet. Use the form to start building.</p>
                    </div>
                <?php else: ?>
                    <?php
                    mysqli_data_seek($questions, 0);
                    $num = 1;
                    while ($q = mysqli_fetch_assoc($questions)):
                    ?>
                        <div class="q-list-item">
                            <div class="d-flex justify-content-between">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge bg-primary-subtle text-primary fw-800">Q<?= $num ?></span>
                                        <p class="mb-0 fw-700 text-dark"><?= htmlspecialchars($q['question_text']) ?></p>
                                    </div>
                                    <div class="row g-2">
                                        <?php foreach (['A', 'B', 'C', 'D'] as $opt):
                                            $key = 'option_' . strtolower($opt);
                                            $isCorrect = $q['correct_ans'] === $opt;
                                        ?>
                                            <div class="col-6">
                                                <div class="p-2 rounded-3 border small <?= $isCorrect ? 'bg-success-subtle border-success-subtle text-success fw-bold' : 'bg-light' ?>">
                                                    <span class="opacity-50"><?= $opt ?>:</span> <?= htmlspecialchars($q[$key]) ?>
                                                    <?= $isCorrect ? '<i class="fas fa-check-circle ms-1"></i>' : '' ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <a href="?quiz_id=<?= $quiz_id ?>&delete_q=<?= $q['id'] ?>"
                                        class="btn btn-light btn-sm text-danger rounded-circle p-2"
                                        onclick="return confirm('Remove this question?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php $num++;
                    endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        <?php if ($success): ?>
            document.getElementById('questionForm').reset();
        <?php endif; ?>
    </script>
</body>

</html>