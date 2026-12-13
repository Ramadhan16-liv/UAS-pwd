<?php
$nama=$data["nama_konser"] ?? ""; $deskripsi=$data["deskripsi"] ?? ""; $tanggal=$data["tanggal"] ?? ""; $lokasi=$data["lokasi"] ?? ""; $gambar=$data["gambar"] ?? ""; $regular=$data["harga_regular"] ?? ""; $vip=$data["harga_vip"] ?? ""; $vvip=$data["harga_vvip"] ?? ""; $status=$data["status"] ?? "aktif";
?>

<div class="admin-box admin-form">
<form method="post" enctype="multipart/form-data">

<label>Nama Konser</label>
<input name="nama_konser" maxlength="150" required
value="<?= e($nama) ?>">

<label>Deskripsi</label>
<textarea name="deskripsi" rows="3"><?= e($deskripsi) ?></textarea>

<label>Tanggal</label>
<input type="date" name="tanggal" required
value="<?= e($tanggal) ?>">

<label>Lokasi</label>
<input name="lokasi" maxlength="180" required
value="<?= e($lokasi) ?>">

<label>Foto Konser</label>
<input type="file" name="gambar"
accept="image/jpeg,image/png,image/webp">

<label>Harga Regular</label>
<input type="number" name="harga_regular" min="1" required
value="<?= e($regular) ?>">

<label>Harga VIP</label>
<input type="number" name="harga_vip" min="1" required
value="<?= e($vip) ?>">

<label>Harga VVIP</label>
<input type="number" name="harga_vvip" min="1" required
value="<?= e($vvip) ?>">

<label>Status</label>
<select name="status">
<option value="aktif" <?= $status==="aktif"?"selected":"" ?>>Aktif</option>
<option value="nonaktif" <?= $status==="nonaktif"?"selected":"" ?>>Nonaktif</option>
</select>

<button class="admin-btn good" type="submit">Simpan</button>
<a class="admin-btn" href="konser.php">Kembali</a>

</form>
</div>