<?php
require_once '../config.php';

if (isset($_SESSION['teacher_id'])) {
    redirect('/eduquiz/teacher/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = clean($conn, $_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        $sql    = "SELECT * FROM teachers WHERE email = '$email' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) === 1) {
            $teacher = mysqli_fetch_assoc($result);
            if (password_verify($password, $teacher['password'])) {
                $_SESSION['teacher_id']   = $teacher['id'];
                $_SESSION['teacher_name'] = $teacher['name'];
                redirect('/eduquiz/teacher/dashboard.php');
            } else {
                $error = 'Incorrect password.';
            }
        } else {
            $error = 'No account found with that email.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Login — EduQuiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #F8FAFC;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1E293B;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-card {
            background: #FFFFFF;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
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
            font-weight: 600;
            font-size: 0.9rem;
            color: #475569;
            margin-bottom: 0.5rem;
        }

        .form-control {
            padding: 0.8rem 1rem;
            border-radius: 12px;
            border: 1.5px solid #E2E8F0;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: #4F46E5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        .btn-primary-custom {
            background: #4F46E5;
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 12px;
            font-weight: 700;
            width: 100%;
            transition: all 0.2s ease;
            margin-top: 1rem;
        }

        .btn-primary-custom:hover {
            background: #4338CA;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }

        .demo-box {
            background: #EEF2FF;
            border: 1px dashed #4F46E5;
            border-radius: 16px;
            padding: 1.25rem;
            margin-top: 2rem;
        }

        .back-link {
            text-decoration: none;
            color: #64748B;
            font-size: 0.9rem;
            font-weight: 600;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #4F46E5;
        }

        .alert {
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            border: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-lg-5 col-xl-4">

                <a href="/eduquiz/" class="brand-logo">
                    <i class="fas fa-bolt me-2"></i>EduQuiz
                </a>

                <div class="login-card">
                    <h3 class="fw-bold mb-1 text-center">Teacher Login</h3>
                    <p class="text-muted text-center mb-4 small">Welcome back, educator!</p>

                    <?php if ($error): ?>
                        <div class="alert alert-danger animate__animated animate__shakeX">
                            <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" autocomplete="off">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                placeholder="name@school.com" required
                                value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label">Password</label>
                            </div>
                            <input type="password" name="password" class="form-control"
                                placeholder="••••••••" required>
                        </div>

                        <button type="submit" class="btn-primary-custom">
                            Sign In <i class="fas fa-sign-in-alt ms-2"></i>
                        </button>
                    </form>


                    <div class="text-center mt-4">
                        <p class="text-muted small mb-0">
                            Don't have an account? <a href="register.php" class="text-primary fw-bold text-decoration-none">Create one</a>
                        </p>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="/eduquiz/" class="back-link">
                        <i class="fas fa-arrow-left me-2"></i>Back to Home
                    </a>
                </div>

            </div>
        </div>
    </div>
</body>

</html>