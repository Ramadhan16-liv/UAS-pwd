<?php
session_start();

require_once "../config/koneksi.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE konser SET status = 'nonaktif' WHERE id_konser = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: konser.php?pesan=dinonaktifkan");
    exit;
}