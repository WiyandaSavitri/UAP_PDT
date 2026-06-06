<?php
session_start();
include __DIR__ . '/../../config/koneksi.php';

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

if (isset($_POST['simpan'])) {

    $id = $_POST['id_pengumuman'] ?? '';
    $judul = $_POST['judul'];
    $isi = $_POST['isi_pengumuman'];
    $tanggal = date('Y-m-d');

    if ($id) {
        mysqli_query($conn, "
            UPDATE pengumuman 
            SET judul='$judul', isi_pengumuman='$isi'
            WHERE id_pengumuman='$id'
        ");
    } else {
        mysqli_query($conn, "
            INSERT INTO pengumuman (judul, isi_pengumuman, tanggal_post)
            VALUES ('$judul', '$isi', '$tanggal')
        ");
    }

    header("Location: pengumuman.php");
    exit;
}

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    mysqli_query($conn, "DELETE FROM pengumuman WHERE id_pengumuman='$id'");

    header("Location: pengumuman.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY id_pengumuman DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengumuman</title>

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
<li><a href="tagihan.php"><i class="fa-solid fa-file-invoice-dollar"></i><span>Tagihan</span></a></li>
<li><a href="pembayaran.php"><i class="fa-solid fa-credit-card"></i> Pembayaran</a></li>
<li><a href="keluhan.php"><i class="fa-solid fa-circle-exclamation"></i> Keluhan</a></li>
<li class="active"><a href="pengumuman.php"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a></li>

<li>
<a href="#" onclick="openLogoutModal()">
<i class="fa-solid fa-right-from-bracket"></i>
<span>Logout</span>
</a>
</li>

</ul>

</aside>

<main class="main-content">

<div class="page-header">
<h2>Pengumuman</h2>

<button class="btn-tambah" onclick="toggleForm()">
<i class="fa-solid fa-plus"></i> Tambah Pengumuman
</button>
</div>

<div id="formBox" class="form-card" style="display:none;">

<form method="POST">

<input type="hidden" name="id_pengumuman" id="id_pengumuman">

<input type="text" name="judul" id="judul" placeholder="Judul" required>

<textarea name="isi_pengumuman" id="isi_pengumuman" placeholder="Isi Pengumuman" required></textarea>

<button type="submit" name="simpan" id="btnSubmit">Simpan</button>

</form>

</div>

<br>

<div class="pengumuman-grid">

<?php while($row = mysqli_fetch_assoc($query)) { ?>

<div class="pengumuman-card">

<div class="pengumuman-header">
<h3><?= $row['judul'] ?></h3>
<span><?= date('d M Y', strtotime($row['tanggal_post'])) ?></span>
</div>

<p><?= $row['isi_pengumuman'] ?></p>

<div class="aksi">

<button class="btn-icon" onclick='editData(<?= json_encode($row) ?>)'>
<i class="fa-solid fa-pen-to-square"></i>
</button>

<button class="btn-icon" onclick="openDeleteModal(<?= $row['id_pengumuman'] ?>)">
<i class="fa-solid fa-trash"></i>
</button>

</div>

</div>

<?php } ?>

</div>

<div id="deleteModal" class="modal">
<div class="modal-box">

<div class="modal-icon">
<i class="fa-solid fa-triangle-exclamation"></i>
</div>

<h3>Hapus Pengumuman?</h3>
<p>Data tidak bisa dikembalikan</p>

<div class="modal-action">
<a id="btnDelete" href="#" class="btn-danger">Hapus</a>
<button class="btn-cancel" onclick="closeDeleteModal()">Batal</button>
</div>

</div>
</div>

<div id="logoutModal" class="modal">
<div class="modal-box">

<div class="modal-icon">
<i class="fa-solid fa-right-from-bracket"></i>
</div>

<h3>Yakin mau logout?</h3>
<p>Kamu akan keluar dari sistem</p>

<div class="modal-action">

<a href="../../auth/logout.php" class="btn-danger">Logout</a>

<button class="btn-cancel" onclick="closeLogoutModal()">Batal</button>

</div>

</div>
</div>

</main>

</div>

<script>

function toggleForm(){
    let f = document.getElementById("formBox");

    if(f.style.display === "block"){
        f.style.display = "none";
        resetForm();
    } else {
        f.style.display = "block";
        resetForm();
    }
}

function editData(data){
    document.getElementById("formBox").style.display = "block";
    document.getElementById("id_pengumuman").value = data.id_pengumuman;
    document.getElementById("judul").value = data.judul;
    document.getElementById("isi_pengumuman").value = data.isi_pengumuman;
    document.getElementById("btnSubmit").innerText = "Update";
}

function resetForm(){
    document.getElementById("id_pengumuman").value = "";
    document.getElementById("judul").value = "";
    document.getElementById("isi_pengumuman").value = "";
    document.getElementById("btnSubmit").innerText = "Simpan";
}

function openDeleteModal(id){
    document.getElementById("deleteModal").style.display = "flex";
    document.getElementById("btnDelete").href = "?delete=" + id;
}

function closeDeleteModal(){
    document.getElementById("deleteModal").style.display = "none";
}

function openLogoutModal(){
    document.getElementById("logoutModal").style.display = "flex";
}

function closeLogoutModal(){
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