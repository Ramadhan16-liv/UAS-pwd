<?php
require_once "../config/koneksi.php"; require_once "../includes/functions.php"; admin_login_required();
if (isset($_GET["ubah_status"])) {
    $id=(int)$_GET["ubah_status"];
    $stmt=mysqli_prepare($conn,"UPDATE konser SET status=IF(status='aktif','nonaktif','aktif') WHERE id_konser=?");
    mysqli_stmt_bind_param($stmt,"i",$id); mysqli_stmt_execute($stmt); set_flash("success","Status konser diperbarui."); header("Location: konser.php"); exit;
}
$result=mysqli_query($conn,"SELECT * FROM konser ORDER BY tanggal DESC"); require "_header.php";
?>
<div class="admin-box"><h2>Kelola Data Konser</h2><p><a class="admin-btn good" href="tambah-konser.php">+ Tambah Konser</a></p>
<table class="admin-table"><tr><th>No</th><th>Nama Konser</th><th>Tanggal</th><th>Harga Regular</th><th>Status</th><th>Aksi</th></tr>
<?php $no=1; while($k=mysqli_fetch_assoc($result)): ?><tr><td><?= $no++ ?></td><td><?= e($k["nama_konser"]) ?></td><td><?= e($k["tanggal"]) ?></td><td><?= rupiah($k["harga_regular"]) ?></td><td><?= e($k["status"]) ?></td><td><a class="admin-btn" href="edit-konser.php?id=<?= (int)$k["id_konser"] ?>">Edit</a><a class="admin-btn" href="konser.php?ubah_status=<?= (int)$k["id_konser"] ?>" onclick="return confirm('Ubah status konser?')">Aktif/Nonaktif</a><a class="admin-btn danger" href="hapus-konser.php?id=<?= (int)$k["id_konser"] ?>" onclick="return confirm('Hapus konser ini?')">Hapus</a></td></tr><?php endwhile; ?>
</table></div><?php require "_footer.php"; ?>
