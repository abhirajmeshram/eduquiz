<?php
// ─── Database Configuration ───────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'eduquiz');

// ─── Connect to MySQL ─────────────────────────────────────────────
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("❌ Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8');

// ─── Start Session (only if not already started) ──────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ─── Helper: Redirect ─────────────────────────────────────────────
function redirect($url)
{
    header("Location: $url");
    exit();
}

// ─── Helper: Sanitize input ───────────────────────────────────────
function clean($conn, $data)
{
    return mysqli_real_escape_string($conn, trim($data));
}

// ─── Helper: Check if teacher is logged in ────────────────────────
function requireTeacherLogin()
{
    if (!isset($_SESSION['teacher_id'])) {
        redirect('/eduquiz/auth/login.php');
    }
}

// ─── Helper: Generate room code ───────────────────────────────────
function generateRoomCode($conn)
{
    do {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code = '';
        for ($i = 0; $i < 6; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }
        // Make sure it's unique
        $check = mysqli_query($conn, "SELECT id FROM quizzes WHERE room_code = '$code'");
    } while (mysqli_num_rows($check) > 0);

    return $code;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);
