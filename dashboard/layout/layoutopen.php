<?php
include_once APP_DIR . "/utils/authguard.php";
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once APP_DIR . '/utils/level.php';

// if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
//   header('Location: /login.php');
//   exit();
// }

$userProfiles = $_SESSION['user'];
$notifications = getNotifications($userProfiles['id'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HijauIn</title>
  <link rel="icon" href="/icon.webp">
  <link rel="apple-touch-icon" href="/icon.webp">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="/output.css">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>

<body class="min-h-screen grid grid-cols-1 lg:grid-cols-[auto_1fr] grid-rows-[auto_1fr] bg-[#F8FAF8] text-[#1A202C] antialiased">

  <?php include __DIR__ . '/components/sidebar.php'; ?>
  <button
    id="mobileSidebarBackdrop"
    type="button"
    class="bg-black/40 lg:hidden z-997 fixed inset-0 hidden"
    aria-label="Tutup menu navigasi"></button>
  <?php include __DIR__ . '/components/header.php'; ?>

  <main class="lg:p-8 sm:p-6 sm:pt-0 flex-1 w-full min-w-0 p-4 pt-0 overflow-x-hidden">