<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
function rupiah($angka) {
    return "Rp " . number_format((float)$angka, 0, ",", ".");
}
function admin_login_required() {
    if (empty($_SESSION["admin_id"])) {
        header("Location: /samarindafest/admin/login.php");
        exit;
    }
}
function set_flash($type, $message) {
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}
function show_flash() {
    if (!empty($_SESSION["flash"])) {
        $f = $_SESSION["flash"];
        echo '<div class="notice notice-' . e($f["type"]) . '">' . e($f["message"]) . '</div>';
        unset($_SESSION["flash"]);
    }
}

function upload_gambar($file)
{
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Upload foto gagal.");
    }

    // Maksimal 2 MB
    if ($file['size'] > 2 * 1024 * 1024) {
        throw new Exception("Ukuran foto maksimal 2 MB.");
    }

    // Periksa tipe file sebenarnya
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $format = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($format[$mime])) {
        throw new Exception("Format foto harus JPG, PNG, atau WEBP.");
    }

    $folder = __DIR__ . "/../assets/image/";

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $namaFile = bin2hex(random_bytes(16)) . "." . $format[$mime];

    if (!move_uploaded_file($file['tmp_name'], $folder . $namaFile)) {
        throw new Exception("Foto gagal disimpan.");
    }

    return "assets/image/" . $namaFile;
}
