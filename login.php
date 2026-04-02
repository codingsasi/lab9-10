<?php
/**
 * Action page: validate credentials with password_verify().
 */
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: loginform.php');
    exit;
}

$emailRaw = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
$email = filter_var($emailRaw, FILTER_VALIDATE_EMAIL) ?: '';
$password = isset($_POST['password']) ? (string) $_POST['password'] : '';

require __DIR__ . '/includes/db.php';

if ($pdo === null) {
    header('Location: loginform.php?err=db');
    exit;
}

if ($email === '') {
    header('Location: loginform.php?err=1');
    exit;
}

$stmt = $pdo->prepare('SELECT id, email, password_hash FROM users WHERE email = :email LIMIT 1');
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['email'] = $user['email'];
    header('Location: labsolutions.php');
    exit;
}

header('Location: loginform.php?err=1');
exit;
