<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduQuiz — Professional Live Learning</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        :root {
            --primary: #4F46E5;
            /* Professional Indigo */
            --primary-light: #EEF2FF;
            --secondary: #0EA5E9;
            /* Soft Blue */
            --success: #10B981;
            --text-main: #1E293B;
            --text-muted: #64748B;
            --bg-light: #F8FAFC;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
        }

        body {
            background-color: #FFFFFF;
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* ── Navbar ── */
        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            padding: 1.2rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 999;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary) !important;
            letter-spacing: -0.5px;
        }

        .nav-btn {
            padding: 0.6rem 1.4rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }

        .nav-btn-outline {
            border: 1.5px solid var(--primary);
            color: var(--primary);
        }

        .nav-btn-outline:hover {
            background: var(--primary-light);
            transform: translateY(-1px);
        }

        /* ── Hero Section ── */
        .hero {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            padding: 140px 20px 80px;
            background: radial-gradient(circle at top right, #fdfcfb 0%, #e2d1c3 100%);
            /* Very subtle warm tint */
            background: #FFFFFF;
        }

        /* Background grid effect */
        .hero::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 40px 40px;
            opacity: 0.4;
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-block;
            background: var(--primary-light);
            color: var(--primary);
            padding: 0.5rem 1.25rem;
            border-radius: 99px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 2rem;
            border: 1px solid rgba(79, 70, 229, 0.1);
        }

        .hero h1 {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.04em;
            margin-bottom: 1.5rem;
            color: #0F172A;
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 1.25rem;
            color: var(--text-muted);
            max-width: 650px;
            margin: 0 auto 3rem;
            line-height: 1.6;
        }

        /* ── Join Card ── */
        .join-form {
            background: #FFFFFF;
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 24px;
            padding: 2.5rem;
            max-width: 460px;
            margin: 0 auto;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        }

        .join-form h5 {
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--text-main);
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-control-custom {
            background: var(--bg-light);
            border: 2px solid transparent;
            color: var(--text-main);
            border-radius: 16px;
            padding: 1rem;
            width: 100%;
            font-size: 1.5rem;
            font-weight: 800;
            text-align: center;
            letter-spacing: 6px;
            transition: all 0.3s;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--primary);
            background: #FFFFFF;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .btn-join {
            background: var(--primary);
            border: none;
            color: #fff;
            padding: 1.1rem;
            border-radius: 16px;
            font-weight: 700;
            font-size: 1.1rem;
            width: 100%;
            margin-top: 1.2rem;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .btn-join:hover {
            background: #4338CA;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
        }

        /* ── Stats Bar ── */
        .stats-bar {
            display: flex;
            justify-content: center;
            gap: 4rem;
            margin-top: 5rem;
            flex-wrap: wrap;
        }

        .stat-number {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-main);
            display: block;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* ── Sections ── */
        .section {
            padding: 120px 20px;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .section-subtitle {
            text-align: center;
            color: var(--text-muted);
            font-size: 1.15rem;
            margin-bottom: 5rem;
        }

        .step-card {
            background: #FFFFFF;
            border: 1px solid #F1F5F9;
            border-radius: 24px;
            padding: 3rem 2rem;
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .step-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--card-shadow);
            border-color: var(--primary-light);
        }

        .step-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin: 0 auto 2rem;
        }

        .step-number {
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary);
            color: white;
            padding: 4px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 800;
        }

        /* ── Feature Cards ── */
        .feature-card {
            background: var(--bg-light);
            border: 1px solid rgba(0, 0, 0, 0.03);
            border-radius: 20px;
            padding: 2.5rem;
            transition: all 0.3s;
            height: 100%;
        }

        .feature-card:hover {
            background: #FFFFFF;
            box-shadow: var(--card-shadow);
        }

        .feature-icon {
            font-size: 2rem;
            margin-bottom: 1.5rem;
            display: block;
        }

        .feature-card h5 {
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-main);
        }

        .feature-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 0;
        }

        /* ── CTA ── */
        .cta-section {
            background: var(--text-main);
            border-radius: 32px;
            padding: 80px 40px;
            text-align: center;
            color: #FFFFFF;
            margin: 0 20px 100px;
            position: relative;
            overflow: hidden;
        }

        /* ── Footer ── */
        footer {
            background: var(--bg-light);
            padding: 4rem 2rem;
            text-align: center;
            color: var(--text-muted);
            border-top: 1px solid #E2E8F0;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center w-100">
                <a class="navbar-brand" href="/eduquiz/">
                    <i class="fas fa-bolt me-2"></i>EduQuiz
                </a>
                <div class="d-flex gap-3">
                    <a href="/eduquiz/auth/login.php" class="nav-btn nav-btn-outline">
                        <i class="fas fa-user-tie me-2"></i>Teacher Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container hero-content animate__animated animate__fadeIn">
            <div class="hero-badge">Next-Gen Learning Platform</div>

            <h1>
                Engage Students with<br>
                <span class="gradient-text">Interactive Quizzes</span>
            </h1>

            <p>
                The professional way to host live competitions.
                Simple, fast, and built for modern educators.
            </p>

            <div class="join-form animate__animated animate__fadeInUp">
                <h5>Enter Room Code</h5>
                <form action="/eduquiz/student/join.php" method="GET">
                    <div class="mb-3">
                        <input
                            type="text"
                            name="code"
                            class="form-control-custom"
                            placeholder="••••••"
                            maxlength="6"
                            autocomplete="off">
                    </div>
                    <button type="submit" class="btn-join">
                        Join Room <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </form>
                <div class="text-center mt-4">
                    <span class="text-muted small">Are you a teacher? </span>
                    <a href="/eduquiz/auth/login.php" class="text-primary fw-bold text-decoration-none small">Host a quiz now</a>
                </div>
            </div>

            <div class="stats-bar animate__animated animate__fadeInUp">
                <div class="text-center">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">Free Forever</span>
                </div>
                <div class="vr opacity-25 d-none d-md-block"></div>
                <div class="text-center">
                    <span class="stat-number">Real-time</span>
                    <span class="stat-label">Sync Scores</span>
                </div>
                <div class="vr opacity-25 d-none d-md-block"></div>
                <div class="text-center">
                    <span class="stat-number">Zero</span>
                    <span class="stat-label">Signups Required</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section" style="background: #FAFBFF;">
        <div class="container">
            <h2 class="section-title">Classroom Setup in <span class="text-primary">Seconds</span></h2>
            <p class="section-subtitle">A seamless experience for both teachers and students</p>

            <div class="row g-5">
                <div class="col-md-3">
                    <div class="position-relative">
                        <div class="step-card">
                            <div class="step-icon" style="background:#EEF2FF; color:#4F46E5;">
                                <i class="fas fa-pen-nib"></i>
                            </div>
                            <h5 class="fw-bold">Create Quiz</h5>
                            <p class="small">Craft your questions and set time limits easily.</p>
                        </div>
                        <div class="step-number">01</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="position-relative">
                        <div class="step-card">
                            <div class="step-icon" style="background:#FFF1F2; color:#E11D48;">
                                <i class="fas fa-broadcast-tower"></i>
                            </div>
                            <h5 class="fw-bold">Go Live</h5>
                            <p class="small">Generate a unique 6-digit code for your session.</p>
                        </div>
                        <div class="step-number">02</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="position-relative">
                        <div class="step-card">
                            <div class="step-icon" style="background:#F0FDF4; color:#16A34A;">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h5 class="fw-bold">Students Join</h5>
                            <p class="small">Students enter via phone or laptop instantly.</p>
                        </div>
                        <div class="step-number">03</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="position-relative">
                        <div class="step-card">
                            <div class="step-icon" style="background:#FEF9C3; color:#A16207;">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <h5 class="fw-bold">Track Winners</h5>
                            <p class="small">Watch the leaderboard evolve in real-time.</p>
                        </div>
                        <div class="step-number">04</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Designed for <span class="text-primary">Performance</span></h2>
            <p class="section-subtitle">Features that make learning high-impact</p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <span class="feature-icon">⚡</span>
                        <h5>Speed Scoring</h5>
                        <p>Incentivize quick thinking. Faster answers earn higher points on the board.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <span class="feature-icon">📈</span>
                        <h5>Live Analytics</h5>
                        <p>See student progress as they answer. Identify which questions the class finds hardest.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <span class="feature-icon">🛡️</span>
                        <h5>Secure Access</h5>
                        <p>Teacher-controlled rooms ensure only your students can participate.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container mb-5">
        <div class="cta-section">
            <h2 class="fw-bold mb-3" style="font-size: 2.5rem;">Ready to upgrade your classroom?</h2>
            <p class="opacity-75 mb-5 mx-auto" style="max-width: 500px;">Join thousands of educators making learning more interactive and fun today.</p>
            <a href="/eduquiz/auth/login.php" class="btn btn-light btn-lg px-5 py-3 fw-bold shadow-lg" style="border-radius: 16px; color: var(--primary);">
                Create a Quiz Now
            </a>
        </div>
    </div>

    <footer>
        <div class="container">
            <p class="fw-bold mb-1" style="color: var(--text-main);">EduQuiz</p>
            <p class="small mb-0">Professional Learning Infrastructure</p>
            <hr class="my-4 opacity-10">
            <p class="small text-muted">© 2026 EduQuiz Technology · Modern EdTech Design</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto uppercase room code input
        const codeInput = document.querySelector('input[name="code"]');
        codeInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    </script>
</body>

</html>