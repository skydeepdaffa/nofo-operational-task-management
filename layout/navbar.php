<?php
$baseUrl = '/nofo_project'; // Ubah jika nama folder project di htdocs berbeda.
$scriptName = basename($_SERVER['SCRIPT_NAME'] ?? '');
$parentName = basename(dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$isDashboard = ($scriptName === 'dashboard.php');
$isFieldTask = ($parentName === 'fieldtask');
$isAssignment = ($parentName === 'assignment');
?>
<header class="navbar">
    <a class="brand" href="<?= $baseUrl ?>/dashboard.php">PT Nofo — Sistem Tugas Lapangan</a>
    <nav aria-label="Navigasi utama">
        <a href="<?= $baseUrl ?>/dashboard.php" class="<?= $isDashboard ? 'active' : '' ?>">Dashboard</a>
        <a href="<?= $baseUrl ?>/fieldtask/index.php" class="<?= $isFieldTask ? 'active' : '' ?>">Field Task</a>
        <a href="<?= $baseUrl ?>/assignment/index.php" class="<?= $isAssignment ? 'active' : '' ?>">Penugasan Karyawan</a>
    </nav>
</header>
