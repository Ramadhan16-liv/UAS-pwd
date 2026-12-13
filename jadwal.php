<?php
require_once "config/koneksi.php";
require_once "includes/functions.php";
$pageTitle = "Jadwal Konser"; $activePage = "jadwal";
$result = mysqli_query($conn, "SELECT * FROM konser WHERE status='aktif' ORDER BY tanggal ASC");
require "includes/header.php";
?>
<main class="container konten-utama">
    <h2 class="judul-halaman">Jadwal &amp; Lineup Konser</h2>
    <p class="sub-judul">Pilih konser dan pesan tiket sebelum kehabisan!</p>
    <div class="daftar-konser">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($konser = mysqli_fetch_assoc($result)): ?>
            <div class="kartu-konser">
                <img src="<?= e($konser["gambar"] ?: "assets/image/default.jpg") ?>" alt="<?= e($konser["nama_konser"]) ?>">
                <div class="detail-konser">
                    <h3><?= e($konser["nama_konser"]) ?></h3>
                    <p class="info-item">📅 Tanggal: <?= e(date("d-m-Y", strtotime($konser["tanggal"]))) ?></p>
                    <p class="info-item">📍 Lokasi: <?= e($konser["lokasi"]) ?></p>
                    <p class="harga">Mulai: <?= rupiah($konser["harga_regular"]) ?></p>
                    <a href="pesan.php?konser=<?= (int)$konser["id_konser"] ?>" class="btn-beli">Pesan Sekarang</a>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Belum ada konser yang dipublikasikan.</p>
        <?php endif; ?>
    </div>
</main>
<?php require "includes/footer.php"; ?>
