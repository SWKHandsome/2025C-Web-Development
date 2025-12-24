<?php

declare(strict_types=1);

require_once __DIR__ . '/data.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$role     = $_POST['role'] ?? 'student';
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    $_SESSION['login_error'] = 'Email and password are required.';
    header('Location: index.php');
    exit;
}

$pdo = db();

try {
    if ($role === 'admin') {
        $stmt = $pdo->prepare('SELECT admin_id, name, email, password_hash FROM admins WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['user'] = [
                'role' => 'admin',
                'id'   => $admin['admin_id'],
                'name' => $admin['name'],
            ];
            header('Location: admin-home.php');
            exit;
        }
    } else {
        $stmt = $pdo->prepare('SELECT student_id, name, email, password_hash FROM students WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $student = $stmt->fetch();

        if ($student && password_verify($password, $student['password_hash'])) {
            $_SESSION['user'] = [
                'role' => 'student',
                'id'   => $student['student_id'],
                'name' => $student['name'],
            ];
            header('Location: student-home.php');
            exit;
        }
    }

    $_SESSION['login_error'] = 'Invalid credentials. Please try again.';
} catch (Throwable $e) {
    $_SESSION['login_error'] = 'Login failed: ' . $e->getMessage();
}

header('Location: index.php');
exit;
