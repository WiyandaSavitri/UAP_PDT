<?php
session_start();

include __DIR__ . '/../../config/koneksi.php';
include __DIR__ . '/../../controllers/adminController.php';

mysqli_query($conn,"
UPDATE tagihan
SET denda = 50000
WHERE status='Belum Lunas'
AND CURDATE() > tanggal_jatuh_tempo
AND denda = 0
");

if (!isset($_SESSION['id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    deleteTagihan($conn, $id);
    header("Location: tagihan.php");
    exit;
}

$query = getTagihan($conn);
$no = 1;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tagihan</title>
<link rel="stylesheet" href="../../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="wrapper">

<aside class="sidebar">
<div class="logo">
<i class="fa-solid fa-house-chimney"></i>
<span>KosCare</span>
</div>

<ul class="menu">
<li><a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
<li><a href="kamar.php"><i class="fa-solid fa-bed"></i> Kamar</a></li>
<li><a href="penghuni.php"><i class="fa-solid fa-users"></i> Penghuni</a></li>
<li class="active"><a href="tagihan.php"><i class="fa-solid fa-file-invoice-dollar"></i> Tagihan</a></li>
<li><a href="pembayaran.php"><i class="fa-solid fa-credit-card"></i> Pembayaran</a></li>
<li><a href="keluhan.php"><i class="fa-solid fa-circle-exclamation"></i> Keluhan</a></li>
<li><a href="pengumuman.php"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a></li>
<li><a href="../../auth/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
</ul>
</aside>

<main class="main-content">

<div class="page-header">
<h2>Data Tagihan</h2>
</div>

<div class="modal" id="modal">
<div class="modal-box">
    
<h3>Update Status Tagihan</h3>

<form method="POST">
<input type="hidden" name="id_tagihan" id="id_tagihan">

<label>Status</label>
<select name="status" id="status">
<option value="Belum Lunas">Belum Lunas</option>
<option value="Lunas">Lunas</option>
</select>

<div class="modal-action">
<button type="submit" name="update" class="btn-update">Update</button>
<button type="button" onclick="closeModal()" class="btn-cancel">Tutup</button>
</div>
</form>

</div>
</div>

<div class="table-card">

<table>
<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Kamar</th>
<th>Bulan</th>
<th>Jumlah</th>
<th>Denda</th>
<th>Total</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($query)) { ?>

<tr>
<td><?= $no++ ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['nomor_kamar'] ?></td>
<td><?= $row['bulan']." ".$row['tahun'] ?></td>
<td>Rp <?= number_format($row['jumlah'],0,',','.') ?></td>
<td>Rp <?= number_format($row['denda'],0,',','.') ?></td>
<td>
Rp <?= number_format($row['total_tagihan'],0,',','.') ?>
</td>

<td>
<?php if($row['status']=="Lunas"){ ?>
<span class="badge-lunas">Lunas</span>
<?php } else { ?>
<span class="badge-belum">Belum Lunas</span>
<?php } ?>
</td>

<td>
<a class="btn-icon" href="?delete=<?= $row['id_tagihan'] ?>"
onclick="return confirm('Hapus?')">
<i class="fa-solid fa-trash"></i>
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