<?php
session_start();

include __DIR__ . '/../../config/koneksi.php';
include __DIR__ . '/../../controllers/adminController.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    deleteKamar($conn, $id);
    header("Location: kamar.php");
    exit;
}

if (isset($_POST['simpan'])) {

    $id = $_POST['id_kamar'] ?? '';
    $nomor = $_POST['nomor_kamar'];
    $tipe = $_POST['tipe_kamar'];
    $harga = $_POST['harga'];

    if ($id) {
        mysqli_query($conn, "
            UPDATE kamar_info 
            SET nomor_kamar='$nomor',
                tipe_kamar='$tipe'
            WHERE id_kamar='$id'
        ");

        mysqli_query($conn, "
            UPDATE kamar_harga 
            SET harga='$harga'
            WHERE id_kamar='$id'
        ");
    } else {

        mysqli_query($conn, "
            INSERT INTO kamar_info (nomor_kamar, tipe_kamar, status)
            VALUES ('$nomor', '$tipe', 'Kosong')
        ");

        $new_id = mysqli_insert_id($conn);

        mysqli_query($conn, "
            INSERT INTO kamar_harga (id_kamar, harga)
            VALUES ('$new_id', '$harga')
        ");
    }

    header("Location: kamar.php");
    exit;
}

$query = mysqli_query($conn, "
SELECT 
    i.id_kamar,
    i.nomor_kamar,
    i.tipe_kamar,
    h.harga,
    i.status
FROM kamar_info i
JOIN kamar_harga h ON i.id_kamar = h.id_kamar
ORDER BY i.id_kamar ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kamar</title>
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
        <li class="active"><a href="kamar.php"><i class="fa-solid fa-bed"></i> Kamar</a></li>
        <li><a href="penghuni.php"><i class="fa-solid fa-users"></i> Penghuni</a></li>
        <li><a href="tagihan.php"><i class="fa-solid fa-file-invoice-dollar"></i> Tagihan</a></li>
        <li><a href="pembayaran.php"><i class="fa-solid fa-credit-card"></i> Pembayaran</a></li>
        <li><a href="keluhan.php"><i class="fa-solid fa-circle-exclamation"></i> Keluhan</a></li>
        <li><a href="pengumuman.php"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a></li>
        <li>
            <a href="#" onclick="openLogout()">
               <i class="fa-solid fa-right-from-bracket"></i>
               Logout
            </a>
        </li>
    </ul>
</aside>

<main class="main-content">

<div class="page-header">
    <h2>Data Kamar</h2>
    <button class="btn-tambah" onclick="toggleForm()">
        <i class="fa-solid fa-plus"></i> Tambah Kamar
    </button>
</div>

<div id="formKamar" class="form-card" style="display:none;">

<form method="POST">

<input type="hidden" id="id_kamar" name="id_kamar">

<input type="text" id="nomor" name="nomor_kamar" placeholder="Nomor Kamar" required>

<select id="tipe" name="tipe_kamar">
<option value="Standar">Standar</option>
<option value="VIP">VIP</option>
</select>

<input type="number" id="harga" name="harga" placeholder="Harga" required>

<button type="submit" name="simpan" id="submitBtn">Simpan</button>

</form>

</div>

<br>

<div class="table-card">

<table>
<thead>
<tr>
<th>No</th>
<th>Nomor</th>
<th>Tipe</th>
<th>Harga</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no = 1; while($row = mysqli_fetch_assoc($query)) { ?>

<tr>
<td><?= $no++ ?></td>
<td><?= $row['nomor_kamar'] ?></td>
<td><?= $row['tipe_kamar'] ?></td>
<td>Rp <?= number_format($row['harga'],0,',','.') ?></td>

<td>
<?php if($row['status'] == 'Terisi') { ?>
<span class="badge-terisi"><?= $row['status'] ?></span>
<?php } else { ?>
<span class="badge-kosong"><?= $row['status'] ?></span>
<?php } ?>
</td>

<td>
<button class="btn-icon" onclick='editData(<?= json_encode($row) ?>)'>
<i class="fa-solid fa-pen-to-square"></i>
</button>

<button class="btn-icon" onclick="openDeleteModal(<?= $row['id_kamar'] ?>)">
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

<div id="deleteModal" class="modal">

<div class="modal-box">

<div class="modal-icon">
<i class="fa-solid fa-triangle-exclamation"></i>
</div>

<h3>Konfirmasi Hapus</h3>
<p>Yakin ingin menghapus kamar ini?</p>

<div class="modal-action">
<a id="btnDelete" href="kamar.php?delete=" class="btn-danger">Hapus</a>
<button class="btn-cancel" onclick="closeDeleteModal()">Batal</button>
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

function toggleForm(){
    let form = document.getElementById("formKamar");
    form.style.display = (form.style.display === "block") ? "none" : "block";
    resetForm();
}

function editData(data){
    document.getElementById("formKamar").style.display = "block";
    document.getElementById("id_kamar").value = data.id_kamar;
    document.getElementById("nomor").value = data.nomor_kamar;
    document.getElementById("tipe").value = data.tipe_kamar;
    document.getElementById("harga").value = data.harga;
    document.getElementById("submitBtn").innerText = "Update";
}

function resetForm(){
    document.getElementById("id_kamar").value = "";
    document.getElementById("nomor").value = "";
    document.getElementById("tipe").value = "Standar";
    document.getElementById("harga").value = "";
    document.getElementById("submitBtn").innerText = "Simpan";
}

function openDeleteModal(id){
    document.getElementById("deleteModal").style.display = "flex";
    document.getElementById("btnDelete").href = "kamar.php?delete=" + id;
}

function closeDeleteModal(){
    document.getElementById("deleteModal").style.display = "none";
}

function openLogout(){
    document.getElementById("logoutModal").style.display = "flex";
}

function closeLogout(){
    document.getElementById("logoutModal").style.display = "none";
}

window.onclick = function(e){
    let deleteModal = document.getElementById("deleteModal");
    let logoutModal = document.getElementById("logoutModal");

    if(e.target == deleteModal){
        deleteModal.style.display = "none";
    }

    if(e.target == logoutModal){
        logoutModal.style.display = "none";
    }
}

</script>

</body>
</html>