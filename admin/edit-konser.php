
<?php
require_once "../config/koneksi.php";
require_once "../includes/functions.php";

admin_login_required();

$id = (int)($_GET["id"] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT * FROM konser WHERE id_konser = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    set_flash("error", "Data konser tidak ditemukan.");
    header("Location: konser.php");
    exit;
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama_konser"] ?? "");
    $des = trim($_POST["deskripsi"] ?? "");
    $tgl = $_POST["tanggal"] ?? "";
    $lok = trim($_POST["lokasi"] ?? "");

    // Gunakan foto lama terlebih dahulu
    $img = $data["gambar"];

    $r = (float)($_POST["harga_regular"] ?? 0);
    $v = (float)($_POST["harga_vip"] ?? 0);
    $vv = (float)($_POST["harga_vvip"] ?? 0);
    $st = $_POST["status"] ?? "aktif";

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

    // Upload foto baru jika dipilih
    if (!$errors && isset($_FILES["gambar"]) &&
        $_FILES["gambar"]["error"] !== UPLOAD_ERR_NO_FILE) {

        try {
            $fotoBaru = upload_gambar($_FILES["gambar"]);

            if ($fotoBaru !== null) {
                $img = $fotoBaru;
            }

        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }

    if (!$errors) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE konser SET
                nama_konser = ?,
                deskripsi = ?,
                tanggal = ?,
                lokasi = ?,
                gambar = ?,
                harga_regular = ?,
                harga_vip = ?,
                harga_vvip = ?,
                status = ?
            WHERE id_konser = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sssssdddsi",
            $nama,
            $des,
            $tgl,
            $lok,
            $img,
            $r,
            $v,
            $vv,
            $st,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            set_flash("success", "Data konser berhasil diubah.");
            header("Location: konser.php");
            exit;
        }

        $errors[] = "Gagal memperbarui data konser.";
    }

    // Pertahankan data yang sudah diketik jika validasi gagal
    $data = array_merge($data, [
        "nama_konser" => $nama,
        "deskripsi" => $des,
        "tanggal" => $tgl,
        "lokasi" => $lok,
        "gambar" => $img,
        "harga_regular" => $r,
        "harga_vip" => $v,
        "harga_vvip" => $vv,
        "status" => $st
    ]);
}

require "_header.php";
?>

<div class="admin-box">
    <h2>Edit Konser</h2>

    <?php foreach ($errors as $x): ?>
        <div class="notice notice-error">
            <?= e($x) ?>
        </div>
    <?php endforeach; ?>

    <?php require "form-konser.php"; ?>
</div>

<?php require "_footer.php"; ?>
