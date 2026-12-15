<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include_once __DIR__ . '/connection.php';
if (!isset($_COOKIE['remember_me']) || trim($_COOKIE['remember_me']) == '') {
  header('Location: /login.php');
  exit;
}
if (isset($_SESSION['user'])) {
  $user = $_SESSION['user'];

  $sessionUserId = $user['id'] ?? null;
  if ($sessionUserId) {
    $profileStmt = $pdo->prepare("SELECT pp.*, au.is_super_admin FROM public.profiles pp join auth.users au on au.id = pp.id WHERE pp.id = :id LIMIT 1");
    $profileStmt->execute([':id' => $sessionUserId]);
    $latestProfile = $profileStmt->fetch(PDO::FETCH_ASSOC);

    if ($latestProfile) {
      $user = array_merge($user, $latestProfile);
      $_SESSION['user'] = $user;
    }
  }
} else {
  $stmt = $pdo->prepare('select pp.*, au.is_super_admin from auth.refresh_tokens art join public.profiles pp on pp.id = art.user_id::uuid join auth.users au on au.id = pp.id where art.token = :token');
  $stmt->execute(
    ['token' => hash('sha256', $_COOKIE['remember_me'])]
  );
  $user = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$user) {
    setcookie('remember_me', '', [
      'expires' => time() + (86400 * 30),
      'path' => '/',
      'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
      'httponly' => true,
      'samesite' => 'Strict'
    ]);
    header('Location: /login.php');
    exit;
  }
  $_SESSION['user'] = $user;
}
