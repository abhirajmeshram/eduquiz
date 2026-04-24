<?php
require_once '../config.php';

if (isset($_SESSION['teacher_id'])) {
    redirect('/eduquiz/teacher/dashboard.php');
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = clean($conn, $_POST['name']);
    $email    = clean($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = mysqli_query($conn, "SELECT id FROM teachers WHERE email = '$email' LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            $error = 'An account with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO teachers (name, email, password) VALUES ('$name', '$email', '$hashed')";
            if (mysqli_query($conn, $sql)) {
                $success = 'Account created! You can now log in.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Registration — EduQuiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            overflow: hidden;
            /* Removes scrollbar */
            background-color: #F8FAFC;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1E293B;
        }

        .auth-wrapper {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F8FAFC;
        }

        .register-card {
            background: #FFFFFF;
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 28px;
            padding: 2.5rem;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .brand-logo {
            color: #4F46E5;
            font-weight: 800;
            font-size: 1.5rem;
            text-decoration: none;
            display: block;
            margin-bottom: 2rem;
            text-align: center;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.8rem;
            color: #475569;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            padding: 0.8rem 1rem;
            border-radius: 12px;
            border: 1.5px solid #E2E8F0;
            font-weight: 500;
            font-size: 0.95rem;
            /* Transitions removed */
        }

        .form-control:focus {
            border-color: #4F46E5;
            box-shadow: none;
            outline: none;
        }

        .btn-primary-custom {
            background: #4F46E5;
            color: white;
            border: none;
            padding: 0.9rem;
            border-radius: 12px;
            font-weight: 700;
            width: 100%;
            margin-top: 1rem;
        }

        .alert {
            border-radius: 12px;
            font-size: 0.85rem;
            padding: 0.75rem;
            margin-bottom: 1.5rem;
            border: none;
            font-weight: 600;
        }

        .strength-bar {
            height: 4px;
            border-radius: 10px;
            background: #E2E8F0;
            margin-top: 8px;
            width: 0%;
        }

        .login-link {
            text-decoration: none;
            color: #4F46E5;
            font-weight: 700;
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="container d-flex flex-column align-items-center">

            <a href="/eduquiz/" class="brand-logo">
                <i class="fas fa-bolt me-2"></i>EduQuiz
            </a>

            <div class="register-card">
                <h4 class="fw-bold text-center mb-1">Create Account</h4>
                <p class="text-muted text-center small mb-4">Start your professional educator journey.</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger text-center">
                        <i class="fas fa-exclamation-circle me-1"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success text-center">
                        <i class="fas fa-check-circle me-1"></i> <?= $success ?>
                        <a href="/eduquiz/auth/login.php" class="ms-1 text-success text-decoration-underline">Login →</a>
                    </div>
                <?php endif; ?>

                <form method="POST" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Prof. Jane Doe" required value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Work Email</label>
                        <input type="email" name="email" class="form-control" placeholder="jane@school.edu" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>

                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                            <div class="strength-bar" id="strengthBar"></div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Confirm</label>
                            <input type="password" name="confirm_password" id="confirm" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary-custom">
                        Register Account <i class="fas fa-chevron-right ms-2"></i>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted small mb-0">
                        Already have an account? <a href="/eduquiz/auth/login.php" class="login-link">Sign In</a>
                    </p>
                </div>
            </div>

            <div class="mt-4">
                <a href="/eduquiz/" class="text-muted text-decoration-none small fw-bold">
                    <i class="fas fa-home me-1"></i> Return Home
                </a>
            </div>

        </div>
    </div>

    <script>
        // Real-time Strength Check (Static update)
        document.getElementById('password').addEventListener('input', function() {
            const val = this.value;
            const bar = document.getElementById('strengthBar');
            let strength = 0;
            if (val.length >= 6) strength++;
            if (val.length >= 10) strength++;
            if (/[A-Z]/.test(val)) strength++;
            if (/[0-9]/.test(val)) strength++;

            const colors = ['#E2E8F0', '#EF4444', '#F97316', '#FACC15', '#22C55E'];
            bar.style.backgroundColor = colors[strength];
            bar.style.width = (strength * 25) + '%';
        });
    </script>
</body>

</html>