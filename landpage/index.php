<?php
// 1. Panggil Header & Navbar
$pageTitle = 'Komunitas - HijauIn';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <?php
    // 2. Panggil semua section landing page secara berurutan
    include 'sections/Hero.php';
    include 'sections/Stats.php';
    include 'sections/CaraKerja.php';
    include 'sections/Features.php';
    include 'sections/Testimoni.php';
    include 'sections/BottomCTA.php';
    ?>
</main>

<?php
// 3. Panggil Footer
include 'includes/Footer.php';
?>