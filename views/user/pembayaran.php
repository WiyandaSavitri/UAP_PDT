<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: /KosCare/auth/login.php");
    exit;
}

if ($_SESSION['role'] !== 'user') {
    header("Location: /KosCare/views/admin/dashboard.php");
    exit;
}

$id_user = $_SESSION['id'];

$upload_dir = __DIR__ . '/../../assets/bukti/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if (isset($_POST['bayar'])) {

    $id_tagihan = $_POST['id_tagihan'];
    $tanggal = date('Y-m-d');

    $file = $_FILES['bukti'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_name = uniqid() . '.' . $ext;

    $path_db = 'assets/bukti/' . $new_name;
    $path_upload = $upload_dir . $new_name;

    mysqli_begin_transaction($conn);

    try {

        if (!move_uploaded_file($file['tmp_name'], $path_upload)) {
            throw new Exception("Upload gagal");
        }

        mysqli_query($conn, "
            INSERT INTO pembayaran (id_tagihan, bukti_pembayaran, tanggal_bayar)
            VALUES ('$id_tagihan', '$path_db', '$tanggal')
        ");

        mysqli_query($conn, "
            UPDATE tagihan SET status='Lunas'
            WHERE id_tagihan='$id_tagihan'
        ");

        mysqli_commit($conn);

        $_SESSION['msg'] = "Pembayaran berhasil dikirim";
        header("Location: pembayaran.php");
        exit;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['msg'] = "Gagal: " . $e->getMessage();
        header("Location: pembayaran.php");
        exit;
    }
}

$tagihan = mysqli_query($conn, "
    SELECT t.*, k.nomor_kamar,
    (t.jumlah + t.denda) AS total
    FROM tagihan t
    JOIN penghuni p ON t.id_penghuni = p.id_penghuni
    JOIN kamar k ON p.id_kamar = k.id_kamar
    WHERE p.user_id = '$id_user'
    AND t.status = 'Belum Lunas'
");

$history = mysqli_query($conn, "
    SELECT p.*, t.bulan, t.tahun,
    (t.jumlah + t.denda) AS total
    FROM pembayaran p
    JOIN tagihan t ON p.id_tagihan = t.id_tagihan
    JOIN penghuni pe ON t.id_penghuni = pe.id_penghuni
    WHERE pe.user_id = '$id_user'
    ORDER BY p.id_pembayaran DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pembayaran</title>
<link rel="stylesheet" href="../../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="wrapper">

<aside class="sidebar">

<div class="logo">
    <i class="fa-solid fa-house"></i>
    <span>KosCare</span>
</div>

<ul class="menu">

    <li><a href="dashboard.php"><i class="fa fa-home"></i><span>Dashboard</span></a></li>
    <li><a href="kamar.php"><i class="fa fa-bed"></i><span>Kamar Saya</span></a></li>
    <li><a href="tagihan.php"><i class="fa fa-file-invoice"></i><span>Tagihan</span></a></li>
    <li class="active"><a href="pembayaran.php"><i class="fa fa-credit-card"></i><span>Pembayaran</span></a></li>
    <li><a href="keluhan.php"><i class="fa fa-exclamation-circle"></i><span>Keluhan</span></a></li>
    <li><a href="pengumuman.php"><i class="fa fa-bullhorn"></i><span>Pengumuman</span></a></li>
    <li><a href="profil.php"><i class="fa fa-user"></i><span>Profil</span></a></li>
    <li>
        <a href="/KosCare/auth/logout.php" onclick="return confirm('Yakin ingin keluar dari KosCare?')">
           <i class="fa fa-sign-out-alt"></i>
           <span>Logout</span>
        </a>
    </li>

</ul>

</aside>

<main class="main-content">

<div class="header">
    <div>
        <h2>Pembayaran</h2>
        <p>Kelola pembayaran tagihan kos</p>
    </div>

    <button class="btn-add" onclick="document.getElementById('modal').style.display='flex'">
        <i class="fa fa-plus"></i> Pembayaran
    </button>
</div>

<?php if(isset($_SESSION['msg'])) { ?>
<div class="alert"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
<?php } ?>

<div class="modal" id="modal">
    <div class="modal-box">

        <h3>Form Pembayaran</h3>

        <form method="POST" enctype="multipart/form-data">

            <label>Tagihan</label>
            <select name="id_tagihan" required>
                <option value="">Pilih Tagihan</option>
                <?php while($t=mysqli_fetch_assoc($tagihan)){ ?>
                <option value="<?= $t['id_tagihan'] ?>">
                    Kamar <?= $t['nomor_kamar'] ?> - <?= $t['bulan'].' '.$t['tahun'] ?> - Rp <?= number_format($t['total'],0,',','.') ?>
                </option>
                <?php } ?>
            </select>

            <label>Bukti Pembayaran</label>
            <input type="file" name="bukti" accept="image/*" required>

            <button type="submit" name="bayar" class="btn-submit">Kirim</button>

        </form>

        <button onclick="document.getElementById('modal').style.display='none'" class="btn-close">Tutup</button>

    </div>
</div>

<div class="table-card">
<table>
<thead>
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Jumlah</th>
<th>Bukti</th>
</tr>
</thead>

<tbody>
<?php $no=1; while($h=mysqli_fetch_assoc($history)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= date('d M Y', strtotime($h['tanggal_bayar'])) ?></td>
<td>Rp <?= number_format($h['total'],0,',','.') ?></td>
<td>
<a href="/KosCare/assets/bukti/<?= basename($h['bukti_pembayaran']) ?>" target="_blank">
    <i class="fa fa-image" style="color:#ff5b8f"></i>
</a>
</td>
</tr>
<?php } ?>
</tbody>

</table>
</div>

</main>

</div>

</body>
</html>
