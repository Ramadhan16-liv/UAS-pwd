<?php
require_once "config/koneksi.php";
require_once "includes/functions.php";
$pageTitle = "Beranda"; $activePage = "home";
$totalKonser = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM konser WHERE status='aktif'"))["total"] ?? 0;
require "includes/header.php";
?>
<section class="banner-hero">
    <div class="container hero-text">
        <h2>Selamat Datang di SamarindaFest 2026</h2>
        <p>Platform pemesanan tiket konser musik yang mudah dan praktis.</p>
        <div><a href="jadwal.php" class="btn-aksi">Lihat Jadwal Konser</a></div>
    </div>
</section>
<main class="container konten-utama">
    <section class="tentang-kami">
        <h3 class="judul-section">Mengapa memilih kita</h3>
        <div class="grid-keunggulan">
            <div class="box-keunggulan"><h4>🎟️ Informasi Jelas</h4><p>Informasi acara dan harga tiket ditampilkan secara transparan.</p></div>
            <div class="box-keunggulan"><h4>⚡ Proses Cepat</h4><p>Pemesanan tiket dapat dilakukan melalui beberapa langkah praktis.</p></div>
            <div class="box-keunggulan"><h4>🔒 Data Tersimpan</h4><p>Data pemesanan tersimpan di database dan dapat dikelola admin.</p></div>
        </div>
        <p style="text-align:center;margin-top:25px;">Saat ini tersedia <strong><?= (int)$totalKonser ?></strong> konser aktif.</p>
    </section>
</main>
<?php require "includes/footer.php"; ?>
