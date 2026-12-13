
<?php
require_once __DIR__ . "/../includes/functions.php";
admin_login_required();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin SamarindaFest</title>

    <link rel="stylesheet" href="../assets/css/index.css">

    <style>
        .admin-wrap {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
            flex: 1;
            color: #333;
        }

        /* NAVIGASI ADMIN */
        .admin-nav {
            background: #1e272e;
            padding: 14px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin: 15px 0 25px;
        }

        .admin-nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            padding: 10px 12px;
            border-radius: 4px;
            transition: 0.2s;
        }

        .admin-nav a:hover {
            background: #ff5e57;
            color: white;
        }

        .admin-box {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            overflow-x: auto;
        }

        .admin-box h2 {
            margin-bottom: 15px;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .admin-table th,
        .admin-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .admin-table th {
            background: #1e272e;
            color: white;
        }

        .admin-form {
            max-width: 650px;
        }

        .admin-form input,
        .admin-form select,
        .admin-form textarea {
            width: 100%;
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin: 6px 0 14px;
        }

        .admin-btn {
            display: inline-block;
            background: #1e272e;
            color: white;
            padding: 8px 12px;
            border: 0;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            margin: 2px;
        }

        .admin-btn.danger {
            background: #c0392b;
        }

        .admin-btn.good {
            background: #05a85b;
        }

        .notice {
            padding: 12px;
            border-radius: 5px;
            margin: 12px 0;
            background: #e8f7ee;
            color: #176b37;
        }

        .notice-error {
            background: #fdecec;
            color: #9b2222;
        }

        .stats {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .stat {
            background: #f1f2f6;
            padding: 18px;
            border-radius: 7px;
            flex: 1;
            min-width: 150px;
        }

        footer {
            margin-top: auto;
        }

        /* RESPONSIVE TABLET DAN HP */
        @media (max-width: 768px) {
            .admin-wrap {
                width: 92%;
                margin: 20px auto;
            }

            .admin-nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                padding: 12px;
            }

            .admin-nav a {
                display: block;
                text-align: center;
                padding: 12px 5px;
                font-size: 13px;
                background: #2d383f;
            }

            .admin-nav a:last-child {
                grid-column: 1 / -1;
            }

            .admin-box {
                padding: 16px;
            }
        }

        /* HP KECIL */
        @media (max-width: 400px) {
            .admin-wrap {
                width: 94%;
            }

            .admin-nav {
                gap: 6px;
                padding: 10px;
            }

            .admin-nav a {
                font-size: 12px;
                padding: 11px 4px;
            }

            .admin-box {
                padding: 14px;
            }

            .stats {
                flex-direction: column;
            }

            .stat {
                min-width: 100%;
            }
        }
    </style>
</head>

<body>

<header class="header-utama">
    <div class="container navbar">
        <h1 class="logo">SamarindaFest Admin</h1>

        <strong style="color:white">
            Halo, <?= e($_SESSION["admin_nama"] ?? "Admin") ?>
        </strong>
    </div>
</header>

<div class="admin-wrap">

    <nav class="admin-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="konser.php">Kelola Konser</a>
        <a href="pemesanan.php">Data Pemesanan</a>
        <a href="pesan-masuk.php">Pesan Masuk</a>
        <a href="logout.php">Logout</a>
    </nav>

    <?php show_flash(); ?>
