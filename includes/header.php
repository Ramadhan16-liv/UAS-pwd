<?php
require_once __DIR__ . "/functions.php";
$pageTitle = $pageTitle ?? "SamarindaFest";
$activePage = $activePage ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - SamarindaFest</title>
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
<header class="header-utama">
    <div class="container navbar">
        <h1 class="logo">SamarindaFest.id</h1>
        <nav>
            <ul class="menu-nav">
                <li><a href="index.php" class="<?= $activePage === 'home' ? 'active' : '' ?>">Beranda</a></li>
                <li><a href="jadwal.php" class="<?= $activePage === 'jadwal' ? 'active' : '' ?>">Jadwal Konser</a></li>
                <li><a href="pesan.php" class="<?= $activePage === 'pesan' ? 'active' : '' ?>">Pesan Tiket</a></li>
                <li><a href="kontak.php" class="<?= $activePage === 'kontak' ? 'active' : '' ?>">Kontak</a></li>
            </ul>
        </nav>
    </div>
</header>
