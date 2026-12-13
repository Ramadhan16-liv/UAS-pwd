
<?php
require_once "../config/koneksi.php";
require_once "../includes/functions.php";

admin_login_required();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama_konser"] ?? "");
    $des = trim($_POST["deskripsi"] ?? "");
    $tgl = $_POST["tanggal"] ?? "";
    $lok = trim($_POST["lokasi"] ?? "");

    $r = (float)($_POST["harga_regular"] ?? 0);
    $v = (float)($_POST["harga_vip"] ?? 0);
    $vv = (float)($_POST["harga_vvip"] ?? 0);
    $st = $_POST["status"] ?? "aktif";

    // Validasi data konser
    if (
        $nama === "" ||
        $tgl === "" ||
        $lok === "" ||
        $r <= 0 ||
        $v <= 0 ||
        $vv <= 0 ||
        !in_array($st, ["aktif", "nonaktif"], true)
    ) {
        $errors[] = "Lengkapi data dengan benar dan pastikan semua harga lebih dari nol.";
    }

    // Upload foto konser
    $img = null;

    if (!$errors) {
        try {
            $img = upload_gambar($_FILES["gambar"] ?? []);
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }

        if ($img === null && !$errors) {
            $errors[] = "Foto konser wajib diunggah.";
        }
    }

    // Simpan data ke database
    if (!$errors) {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO konser
            (nama_konser, deskripsi, tanggal, lokasi, gambar,
            harga_regular, harga_vip, harga_vvip, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sssssddds",
            $nama,
            $des,
            $tgl,
            $lok,
            $img,
            $r,
            $v,
            $vv,
            $st
        );

        if (mysqli_stmt_execute($stmt)) {

            set_flash("success", "Konser berhasil ditambahkan.");

            header("Location: konser.php");
            exit;

        } else {
            $errors[] = "Gagal menyimpan data konser.";
        }
    }
}

$data = $_POST;

require "_header.php";

echo "<div class='admin-box'>";
echo "<h2>Tambah Konser</h2>";

foreach ($errors as $x) {
    echo "<div class='notice notice-error'>" . e($x) . "</div>";
}

require "form-konser.php";

echo "</div>";

require "_footer.php";
