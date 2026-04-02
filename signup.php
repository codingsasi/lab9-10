<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signupform.php');
    exit;
}

$fields = [
    'first_name', 'last_name', 'username', 'email', 'password', 'confirm_password',
    'address', 'city', 'province', 'postal_code',
];
$data = [];
foreach ($fields as $f) {
    $data[$f] = isset($_POST[$f]) ? trim((string) $_POST[$f]) : '';
}

if ($data['password'] === '' || $data['password'] !== $data['confirm_password']) {
    header('Location: signupform.php?err=match');
    exit;
}

$emailValid = filter_var($data['email'], FILTER_VALIDATE_EMAIL);
if ($emailValid === false) {
    header('Location: signupform.php?err=email');
    exit;
}

$hash = password_hash($data['password'], PASSWORD_DEFAULT);

require __DIR__ . '/includes/db.php';

if ($pdo === null) {
    header('Location: signupform.php?err=db');
    exit;
}

$sql = 'INSERT INTO users (first_name, last_name, username, email, password_hash, address, city, province, postal_code)
        VALUES (:first_name, :last_name, :username, :email, :password_hash, :address, :city, :province, :postal_code)';

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'first_name' => $data['first_name'],
        'last_name' => $data['last_name'],
        'username' => $data['username'],
        'email' => $emailValid,
        'password_hash' => $hash,
        'address' => $data['address'],
        'city' => $data['city'],
        'province' => $data['province'],
        'postal_code' => $data['postal_code'],
    ]);
} catch (PDOException $e) {
    $state = $e->errorInfo[0] ?? '';
    $code = isset($e->errorInfo[1]) ? (int) $e->errorInfo[1] : 0;
    if ($state === '23000' || $code === 1062) {
        header('Location: signupform.php?err=dupe');
    } else {
        header('Location: signupform.php?err=save');
    }
    exit;
}

header('Location: welcome.php');
exit;
