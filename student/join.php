<?php
// student/join.php
require_once '../config.php';

$error   = '';
$prefill = isset($_GET['code']) ? strtoupper(clean($conn, $_GET['code'])) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_code    = strtoupper(clean($conn, $_POST['room_code']));
    $student_name = clean($conn, $_POST['student_name']);

    if (empty($room_code) || empty($student_name)) {
        $error = 'Room code and your name are required.';
    } else {
        $quiz = mysqli_fetch_assoc(mysqli_query(
            $conn,
            "SELECT * FROM quizzes WHERE room_code = '$room_code' LIMIT 1"
        ));

        if (!$quiz) {
            $error = 'Invalid room code. Check with your teacher.';
        } elseif ($quiz['is_active'] == 0) {
            $error = 'This quiz is not live yet. Ask your teacher to start it.';
        } elseif ($quiz['is_active'] == 2) {
            $error = 'This quiz has already ended.';
        } else {
            $session_key = uniqid('s_', true);
            $sql = "INSERT INTO participants (quiz_id, student_name, session_key)
                    VALUES ({$quiz['id']}, '$student_name', '$session_key')";
            mysqli_query($conn, $sql);
            $participant_id = mysqli_insert_id($conn);

            $_SESSION['participant_id']   = $participant_id;
            $_SESSION['student_name']     = $student_name;
            $_SESSION['session_key']      = $session_key;
            $_SESSION['quiz_id']          = $quiz['id'];
            $_SESSION['current_question'] = 1;

            redirect("/eduquiz/student/quiz.php");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Join Quiz — EduQuiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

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
            display: flex;
            align-items: center;
        }

        .join-card {
            background: #FFFFFF;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 32px;
            padding: 3rem 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            width: 100%;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
            font-size: 1.5rem;
            display: block;
            margin-bottom: 2.5rem;
            text-align: center;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.75rem;
            display: block;
            text-align: center;
        }

        .input-code {
            background: var(--bg-light) !important;
            border: 2px solid transparent !important;
            border-radius: 20px !important;
            padding: 1.25rem !important;
            font-size: 2rem !important;
            font-weight: 800 !important;
            letter-spacing: 8px !important;
            text-align: center !important;
            color: var(--text-dark) !important;
            transition: all 0.2s;
        }

        .input-code:focus {
            border-color: var(--primary) !important;
            background: #FFFFFF !important;
            box-shadow: 0 0 0 5px rgba(79, 70, 229, 0.1) !important;
            outline: none;
        }

        .input-name {
            background: var(--bg-light) !important;
            border: 1px solid #E2E8F0 !important;
            border-radius: 16px !important;
            padding: 1rem !important;
            font-weight: 600 !important;
            text-align: center !important;
        }

        .btn-join {
            background: var(--primary);
            color: white;
            border: none;
            padding: 1.25rem;
            border-radius: 20px;
            font-weight: 800;
            font-size: 1.1rem;
            width: 100%;
            margin-top: 1.5rem;
            transition: all 0.2s;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
        }

        .btn-join:hover {
            background: #4338CA;
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(79, 70, 229, 0.4);
        }

        .alert {
            border-radius: 16px;
            font-weight: 600;
            font-size: 0.9rem;
            border: none;
            padding: 1rem;
        }

        .teacher-link {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            transition: color 0.2s;
        }

        .teacher-link:hover {
            color: var(--primary);
        }

        .icon-box {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-lg-4">

                <a href="/eduquiz/" class="navbar-brand">
                    <i class="fas fa-bolt me-1"></i> EduQuiz
                </a>

                <div class="join-card">
                    <div class="text-center mb-4">
                        <div class="icon-box">🎮</div>
                        <h3 class="fw-800">Ready to Play?</h3>
                        <p class="text-muted small">Enter your room details to join the live session.</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger text-center mb-4">
                            <i class="fas fa-circle-exclamation me-2"></i><?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label">Room Code</label>
                            <input type="text" name="room_code"
                                class="form-control input-code"
                                placeholder="••••••"
                                maxlength="6"
                                value="<?= $prefill ?>"
                                autocomplete="off"
                                required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Your Nickname</label>
                            <input type="text" name="student_name"
                                class="form-control input-name"
                                placeholder="What should we call you?"
                                maxlength="50"
                                required>
                        </div>

                        <button type="submit" class="btn-join">
                            Join Game <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>

                    <div class="text-center mt-5">
                        <a href="/eduquiz/auth/login.php" class="teacher-link">
                            <i class="fas fa-chalkboard-teacher me-1"></i> I'm a teacher
                        </a>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="/eduquiz/" class="text-muted small text-decoration-none">
                        <i class="fas fa-home me-1"></i> Back to Home
                    </a>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Auto uppercase room code for better UX
        const codeInput = document.querySelector('input[name="room_code"]');
        codeInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    </script>
</body>

</html>