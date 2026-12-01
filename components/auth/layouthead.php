<?php
include_once APP_DIR . "/utils/connection.php";
if (isset($_COOKIE['remember_me'])) {
    header('Location: /dashboard/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HijauIn - Satu Langkah Hijau Setiap Hari</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/output.css">
</head>

<body class="bg-linear-to-br from-green-50 via-white to-green-50 min-h-screen text-gray-800 antialiased">