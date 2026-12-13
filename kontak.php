<?php
require_once "config/koneksi.php";
require_once "includes/functions.php";
$pageTitle = "Kontak"; $activePage = "kontak"; $errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $isi = trim($_POST["pesan"] ?? "");
    if ($nama === "" || mb_strlen($nama) > 100) $errors[] = "Nama wajib diisi (maksimal 100 karakter).";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";
    if ($isi === "" || mb_strlen($isi) > 2000) $errors[] = "Pesan wajib diisi (maksimal 2000 karakter).";
    if (!$errors) {
        $stmt = mysqli_prepare($conn, "INSERT INTO pesan_kontak (nama,email,isi_pesan) VALUES (?,?,?)");
        mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $isi);
        if (mysqli_stmt_execute($stmt)) { set_flash("success", "Pesan berhasil dikirim. Terima kasih."); header("Location: kontak.php"); exit; }
        $errors[] = "Pesan gagal dikirim.";
    }
}
require "includes/header.php";
?>
<main class="container konten-utama">
    <h2 class="judul-halaman">Hubungi Kami</h2>
    <p class="sub-judul">Ada pertanyaan seputar pemesanan? Silakan kirim pesan kepada kami.</p>
    <?php show_flash(); ?>
    <?php foreach ($errors as $error): ?><div class="notice notice-error"><?= e($error) ?></div><?php endforeach; ?>
    <div class="grid-kontak">
        <div class="info-kontak"><h3>Informasi Layanan</h3>
            <p>📍 <strong>Alamat:</strong><br>Samarinda, Kalimantan Timur</p>
            <p>📧 <strong>Email Support:</strong><br>bantuan@samarindafest.id</p>
            <p>📞 <strong>Layanan Pelanggan:</strong><br>Senin - Jumat (09.00 - 17.00 WITA)</p>
        </div>
        <div class="form-pesan-kontak"><h3>Kirim Pesan Bantuan</h3>
            <form method="post" action="kontak.php">
                <div class="grup-form"><label for="nama">Nama Anda:</label><input type="text" id="nama" name="nama" maxlength="100" required></div>
                <div class="grup-form"><label for="email">Email Anda:</label><input type="email" id="email" name="email" required></div>
                <div class="grup-form"><label for="pesan">Pesan / Pertanyaan:</label><textarea id="pesan" name="pesan" rows="4" maxlength="2000" required></textarea></div>
                <button type="submit" class="btn-submit">Kirim Pesan</button>
            </form>
        </div>
    </div>
</main>
<?php require "includes/footer.php"; ?>
