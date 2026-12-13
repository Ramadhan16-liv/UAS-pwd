<?php
require_once "config/koneksi.php";
require_once "includes/functions.php";
$pageTitle = "Pesan Tiket"; $activePage = "pesan";
$konserList = mysqli_query($conn, "SELECT id_konser,nama_konser,harga_regular,harga_vip,harga_vvip FROM konser WHERE status='aktif' ORDER BY tanggal");
$selected = (int)($_GET["konser"] ?? 0);
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telepon = trim($_POST["telepon"] ?? "");
    $idKonser = (int)($_POST["id_konser"] ?? 0);
    $kategori = $_POST["kategori"] ?? "";
    $jumlah = filter_var($_POST["jumlah"] ?? 0, FILTER_VALIDATE_INT);
    if ($nama === "" || mb_strlen($nama) > 100) $errors[] = "Nama wajib diisi (maksimal 100 karakter).";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Format email tidak valid.";
    if ($telepon === "" || mb_strlen($telepon) > 20) $errors[] = "Nomor telepon wajib diisi.";
    if (!$jumlah || $jumlah < 1 || $jumlah > 5) $errors[] = "Jumlah tiket harus 1 sampai 5.";
    $allowed = ["regular", "vip", "vvip"];
    if (!in_array($kategori, $allowed, true)) $errors[] = "Kategori tiket tidak valid.";
    $stmt = mysqli_prepare($conn, "SELECT * FROM konser WHERE id_konser=? AND status='aktif'");
    mysqli_stmt_bind_param($stmt, "i", $idKonser);
    mysqli_stmt_execute($stmt);
    $konser = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$konser) $errors[] = "Konser tidak ditemukan atau tidak aktif.";
    if (!$errors) {
        $hargaField = ["regular"=>"harga_regular", "vip"=>"harga_vip", "vvip"=>"harga_vvip"][$kategori];
        $harga = (float)$konser[$hargaField];
        $total = $harga * $jumlah;
        $stmt = mysqli_prepare($conn, "INSERT INTO pemesanan (nama_pemesan,email,telepon,id_konser,kategori_tiket,jumlah_tiket,harga_satuan,total_harga,status_pemesanan) VALUES (?,?,?,?,?,?,?,?, 'menunggu')");
        mysqli_stmt_bind_param($stmt, "sssisidd", $nama, $email, $telepon, $idKonser, $kategori, $jumlah, $harga, $total);
        if (mysqli_stmt_execute($stmt)) {
            $kode = mysqli_insert_id($conn);
            set_flash("success", "Pemesanan berhasil disimpan. Kode pemesanan: SF" . str_pad((string)$kode, 5, "0", STR_PAD_LEFT) . ". Status: menunggu konfirmasi admin.");
            header("Location: pesan.php"); exit;
        } else $errors[] = "Pemesanan gagal disimpan. Silakan coba kembali.";
    }
}
require "includes/header.php";
?>
<main class="container konten-utama">
<div class="box-form">
    <h2 class="judul-halaman">Formulir Pemesanan Tiket</h2>
    <p class="sub-judul">Silakan isi data diri untuk melakukan pemesanan.</p>
    <?php show_flash(); ?>
    <?php foreach ($errors as $error): ?><div class="notice notice-error"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post" action="pesan.php">
        <div class="grup-form"><label for="nama">Nama Lengkap:</label><input type="text" id="nama" name="nama" maxlength="100" required value="<?= e($_POST["nama"] ?? "") ?>"></div>
        <div class="grup-form"><label for="email">Alamat Email:</label><input type="email" id="email" name="email" required value="<?= e($_POST["email"] ?? "") ?>"></div>
        <div class="grup-form"><label for="telepon">Nomor Telepon:</label><input type="text" id="telepon" name="telepon" maxlength="20" required value="<?= e($_POST["telepon"] ?? "") ?>"></div>
        <div class="grup-form"><label for="id_konser">Pilih Konser:</label><select id="id_konser" name="id_konser" required>
            <option value="">-- Pilih konser --</option>
            <?php while ($k = mysqli_fetch_assoc($konserList)): ?>
            <option value="<?= (int)$k["id_konser"] ?>" data-regular="<?= (float)$k["harga_regular"] ?>" data-vip="<?= (float)$k["harga_vip"] ?>" data-vvip="<?= (float)$k["harga_vvip"] ?>" <?= ((int)($_POST["id_konser"] ?? $selected) === (int)$k["id_konser"]) ? "selected" : "" ?>><?= e($k["nama_konser"]) ?></option>
            <?php endwhile; ?>
        </select></div>
        <div class="grup-form"><label for="kategori">Kategori Tiket:</label><select id="kategori" name="kategori" required><option value="regular">Regular</option><option value="vip">VIP</option><option value="vvip">VVIP</option></select></div>
        <div class="grup-form"><label for="jumlah">Jumlah Tiket (maksimal 5):</label><input type="number" id="jumlah" name="jumlah" min="1" max="5" value="<?= e($_POST["jumlah"] ?? "1") ?>" required></div>
        <div class="ringkasan-total"><span>Estimasi Total:</span><strong id="teksTotalHarga">Pilih konser</strong></div>
        <button type="submit" class="btn-submit">Konfirmasi Pemesanan</button>
    </form>
</div>
</main>
<?php require "includes/footer.php"; ?>
