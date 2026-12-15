<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'HijauIn - Satu Langkah Hijau Setiap Hari', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>

    <link rel="stylesheet" href="/output.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">

    <style>
        /* Mengatur font default menggunakan Plus Jakarta Sans agar mirip tampilan modern */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="<?= htmlspecialchars($pageBodyClass ?? 'bg-white text-gray-800 antialiased selection:bg-[#11773D] selection:text-white overflow-x-hidden', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">