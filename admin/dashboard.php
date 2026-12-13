<?php
require_once "../config/koneksi.php"; 
require_once "../includes/functions.php"; admin_login_required();
$pageTitle="Dashboard";
$konser=(int)(mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM konser"))["total"] ?? 0);
$pesanan=(int)(mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM pemesanan"))["total"] ?? 0);
$pesan=(int)(mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM pesan_kontak WHERE status='baru'"))["total"] ?? 0);
require "_header.php";
?>

<div class="admin-box">
    <h2>Dashboard Admin</h2>
     <p>Selamat datang di panel pengelolaan SamarindaFest.</p>
</div>
<div class="stats">
    <div class="stat">
        <strong>Total Konser</strong>
        <h2><?= $konser ?></h2>
    </div><div class="stat">
        <strong>Total Pemesanan</strong>
        <h2><?= $pesanan ?></h2>
    </div>
    <div class="stat"><strong>Pesan Belum Dibaca</strong>
    <h2><?= $pesan ?></h2>
</div></div>
<?php require "_footer.php"; ?>
