<?php
require_once "../config/koneksi.php";
require_once "../includes/functions.php";
if (!empty($_SESSION["admin_id"])) { header("Location: dashboard.php"); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? ""); $password = $_POST["password"] ?? "";
    $stmt = mysqli_prepare($conn, "SELECT id_admin,nama_admin,email,password FROM admins WHERE email=? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $email); mysqli_stmt_execute($stmt);
    $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($admin && password_verify($password, $admin["password"])) {
        session_regenerate_id(true);
        $_SESSION["admin_id"] = $admin["id_admin"]; $_SESSION["admin_nama"] = $admin["nama_admin"];
        header("Location: dashboard.php"); exit;
    }
    $error = "Email atau password salah.";
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Admin</title><link rel="stylesheet" href="../assets/css/index.css"><style>.login{max-width:420px;margin:70px auto;background:white;padding:25px;border:1px solid #ddd;border-radius:8px}.login input{width:100%;padding:10px;margin:7px 0 15px;border:1px solid #ccc;border-radius:4px}.login button{width:100%;padding:11px;background:#1e272e;color:white;border:0;border-radius:4px;cursor:pointer}.err{color:#b00020;margin-bottom:12px}</style></head><body><header class="header-utama"><div class="container navbar"><h1 class="logo">SamarindaFest Admin</h1><a style="color:white" href="../index.php">Kembali ke website</a></div></header><main class="login"><h2>Login Administrator</h2><p style="margin:10px 0 18px">Masuk untuk mengelola aplikasi.</p><?php if($error): ?><p class="err"><?= e($error) ?></p><?php endif; ?><form method="post"><label>Email Admin</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button type="submit">Login</button></form></main><footer><p>&copy; <?= date("Y") ?> SamarindaFest</p></footer></body></html>
