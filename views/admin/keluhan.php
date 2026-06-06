<?php
session_start();
include __DIR__ . '/../../config/koneksi.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM keluhan WHERE id_keluhan='$id'");
    header("Location: keluhan.php");
    exit;
}

if (isset($_POST['update_status'])) {
    $id = $_POST['id_keluhan'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE keluhan SET status='$status' WHERE id_keluhan='$id'");
    header("Location: keluhan.php");
    exit;
}

$query = mysqli_query($conn, "
    SELECT k.*, u.username
    FROM keluhan k
    LEFT JOIN penghuni p ON k.id_penghuni = p.id_penghuni
    LEFT JOIN users u ON p.user_id = u.id
    ORDER BY k.id_keluhan DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Keluhan Admin</title>
<link rel="stylesheet" href="../../assets/css/style.css">
<link rel="stylesheet" href="keluhan.css">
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
<li><a href="tagihan.php"><i class="fa-solid fa-file-invoice-dollar"></i><span>Tagihan</span></a></li>
<li><a href="pembayaran.php"><i class="fa-solid fa-credit-card"></i> Pembayaran</a></li>
<li class="active"><a href="keluhan.php"><i class="fa-solid fa-circle-exclamation"></i> Keluhan</a></li>
<li><a href="pengumuman.php"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a></li>
<li>
    <a href="#" onclick="openLogout()">
        <i class="fa-solid fa-right-from-bracket"></i>
<span>Logout</span>
    </a>
</li>
</ul>
</aside>

<main class="main-content">

<div class="page-header">
<h2>Data Keluhan</h2>
</div>

<div class="table-card">

<table>
<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Tanggal</th>
<th>Keluhan</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
<?php $no=1; while($row=mysqli_fetch_assoc($query)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['username'] ?? '-' ?></td>
<td><?= date('d M Y', strtotime($row['tanggal_keluhan'])) ?></td>
<td><?= $row['isi_keluhan'] ?></td>

<td>
<?php
$status = $row['status'];

if ($status == "Belum Ditangani") {
    $class = "badge-belum";
} elseif ($status == "Diproses") {
    $class = "badge-menunggu";
} else {
    $class = "badge-lunas";
}
?>

<span class="<?= $class ?>">
    <?= $status ?>
</span>
</td>

<td class="aksi">
<button class="btn-icon" onclick="openEdit(<?= $row['id_keluhan'] ?>,'<?= $row['status'] ?>')">
<i class="fa-solid fa-pen-to-square"></i>
</button>

<button class="btn-icon" onclick="openDelete(<?= $row['id_keluhan'] ?>)">
<i class="fa-solid fa-trash"></i>
</button>
</td>

</tr>
<?php } ?>
</tbody>
</table>

</div>

</main>
</div>

<div id="modalEdit" class="modal">
<div class="modal-box">

<div class="modal-icon">
    <i class="fa-solid fa-circle-exclamation"></i>
</div>

<h3>Update Status Keluhan</h3>

<form method="POST">
<input type="hidden" name="id_keluhan" id="id_keluhan">

<label>Status</label>
<select name="status" id="status">
<option value="Belum Ditangani">Belum Ditangani</option>
<option value="Diproses">Diproses</option>
<option value="Selesai">Selesai</option>
</select>

<div class="modal-action">
<button type="submit" name="update_status" class="btn-update">Update</button>
<button type="button" onclick="closeEdit()" class="btn-cancel">Tutup</button>
</div>
</form>
</div>
</div>

<div id="modalDelete" class="modal">
<div class="modal-box">

<div class="modal-icon">
    <i class="fa-solid fa-trash"></i>
</div>

<h3>Hapus Data?</h3>
<p>Data tidak bisa dikembalikan</p>
<div class="modal-action">
<a id="btnHapus" class="btn-danger">Hapus</a>
<button class="btn-cancel" onclick="closeDelete()">Batal</button>
</div>
</div>
</div>

<div id="logoutModal" class="modal">
<div class="modal-box">

<div class="modal-icon">
    <i class="fa-solid fa-right-from-bracket"></i>
</div>

<h3>Konfirmasi Logout</h3>
<p>Apakah kamu yakin ingin keluar dari sistem?</p>

<div class="modal-action">
<a href="../../auth/logout.php" class="btn-danger">Logout</a>
<button class="btn-cancel" onclick="closeLogout()">Batal</button>
</div>

</div>
</div>

<script>
function openEdit(id,status){
document.getElementById("modalEdit").style.display="flex";
document.getElementById("id_keluhan").value=id;
document.getElementById("status").value=status;
}

function closeEdit(){
document.getElementById("modalEdit").style.display="none";
}

function openDelete(id){
document.getElementById("modalDelete").style.display="flex";
document.getElementById("btnHapus").href="keluhan.php?delete="+id;
}

function openLogout(){
document.getElementById("logoutModal").style.display="flex";
}

function closeLogout(){
document.getElementById("logoutModal").style.display="none";
}

function closeDelete(){
document.getElementById("modalDelete").style.display="none";
}
</script>

</body>
</html>