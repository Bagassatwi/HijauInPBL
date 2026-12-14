<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once __DIR__ . '/utils/connection.php';
require_once __DIR__ . '/utils/login.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: login.php');
  exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
  $_SESSION['error'] = 'Email dan kata sandi wajib diisi.';
  header('Location: login.php');
  exit;
}

$stmt = $pdo->prepare("select * from auth.users where email = :email");
$stmt->execute(["email" => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
// $user = $user->fetch();
if (!$user || !password_verify($password, $user["encrypted_password"])) {
  $_SESSION['error'] = 'Kredensial tidak valid.';
  header('Location: login.php');
  exit;
}
$loginContext = createLoginContext($pdo, $user['id']);
startLoginSession($loginContext);
// 8. Redirect on Success
header('Location: dashboard');
exit;
