<?php
// teacher/create_quiz.php
require_once '../config.php';
requireTeacherLogin();

$teacher_id = $_SESSION['teacher_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title     = clean($conn, $_POST['title']);
    $subject   = clean($conn, $_POST['subject']);
    $time_per_q = (int)$_POST['time_per_q'];

    if (empty($title) || empty($subject)) {
        $error = 'Title and subject are required.';
    } else {
        $room_code = generateRoomCode($conn);
        $sql = "INSERT INTO quizzes (teacher_id, title, subject, room_code, time_per_q)
                VALUES ($teacher_id, '$title', '$subject', '$room_code', $time_per_q)";
        if (mysqli_query($conn, $sql)) {
            $quiz_id = mysqli_insert_id($conn);
            redirect("/eduquiz/teacher/add_questions.php?quiz_id=$quiz_id");
        } else {
            $error = 'Failed to create quiz. Try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Quiz — EduQuiz</title>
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

        /* ── Form Card ── */
        .create-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);
            margin-top: 3rem;
        }

        .step-badge {
            background: #EEF2FF;
            color: var(--primary);
            padding: 0.4rem 1rem;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .form-control,
        .form-select {
            padding: 0.8rem 1rem;
            border-radius: 12px;
            border: 1.5px solid #E2E8F0;
            font-weight: 500;
            font-size: 0.95rem;
            background-color: #FFFFFF;
            color: var(--text-dark);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.08);
            outline: none;
            background-color: #FFFFFF;
        }

        .btn-continue {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 0.9rem;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            width: 100%;
            transition: all 0.2s;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2);
            margin-top: 1rem;
        }

        .btn-continue:hover {
            background: #4338CA;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(79, 70, 229, 0.3);
            color: #fff;
        }

        .alert {
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            border: none;
        }

        .btn-back {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: color 0.2s;
        }

        .btn-back:hover {
            color: var(--primary);
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="/eduquiz/">
                <i class="fas fa-bolt me-2"></i>EduQuiz
            </a>
            <a href="/eduquiz/teacher/dashboard.php" class="btn-back">
                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-7 col-lg-6">

                <div class="create-card">
                    <div class="text-center">
                        <span class="step-badge">Step 1 of 2</span>
                        <h3 class="fw-800 mb-1">Create New Quiz</h3>
                        <p class="text-muted small mb-4">Fill in the details to set up your quiz environment.</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger mb-4 text-center">
                            <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" autocomplete="off">
                        <div class="mb-3">
                            <label class="form-label">Quiz Title *</label>
                            <input type="text" name="title" class="form-control"
                                placeholder="e.g. Chapter 3 — Photosynthesis Quiz" required
                                value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subject Category *</label>
                            <input type="text" name="subject" class="form-control"
                                placeholder="e.g. Biology, Mathematics, History" required
                                value="<?= isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : '' ?>">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Time Per Question</label>
                            <select name="time_per_q" class="form-select">
                                <option value="10">10 seconds — Blitz Mode</option>
                                <option value="15">15 seconds — Quick Fire</option>
                                <option value="20">20 seconds — Fast Paced</option>
                                <option value="30" selected>30 seconds — Standard</option>
                                <option value="45">45 seconds — Relaxed</option>
                                <option value="60">60 seconds — Deep Thinking</option>
                            </select>
                            <div class="form-text mt-2" style="font-size: 0.75rem; color: var(--text-muted);">
                                <i class="fas fa-info-circle me-1"></i> Faster responses yield higher excitement and scoring potential.
                            </div>
                        </div>

                        <button type="submit" class="btn-continue">
                            Continue to Questions <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>