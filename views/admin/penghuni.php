<?php
session_start();
include __DIR__ . '/../../config/koneksi.php';
include __DIR__ . '/../../controllers/adminController.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

if (isset($_GET['delete'])) {
    deletePenghuni($conn, $_GET['delete']);
    header("Location: penghuni.php");
    exit;
}

if (isset($_POST['simpan'])) {

    $id = $_POST['id_penghuni'] ?? '';
    $user_id = $_POST['user_id'];
    $kamar = $_POST['id_kamar'];
    $tanggal = $_POST['tanggal_masuk'];

    if ($id) {
        updatePenghuni($conn, $id, $user_id, $kamar, $tanggal);
    } else {
        insertPenghuni($conn, $user_id, $kamar, $tanggal);
    }

    header("Location: penghuni.php");
    exit;
}

$query = mysqli_query($conn, "
SELECT 
h.id_penghuni,
h.user_id,
h.id_kamar,
h.tanggal_masuk,
u.username,
u.email,
u.no_hp,
k.nomor_kamar
FROM penghuni h
JOIN users u ON h.user_id=u.id
JOIN kamar k ON h.id_kamar=k.id_kamar
ORDER BY h.id_penghuni DESC
");

$users = mysqli_query($conn, "
SELECT id, username 
FROM users
");

$kamar = mysqli_query($conn, "
SELECT id_kamar, nomor_kamar 
FROM kamar
");

$no = 1;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Penghuni</title>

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
<li class="active"><a href="penghuni.php"><i class="fa-solid fa-users"></i> Penghuni</a></li>
<li><a href="tagihan.php"><i class="fa-solid fa-file-invoice-dollar"></i><span>Tagihan</span></a></li>
<li><a href="pembayaran.php"><i class="fa-solid fa-credit-card"></i> Pembayaran</a></li>
<li><a href="keluhan.php"><i class="fa-solid fa-circle-exclamation"></i> Keluhan</a></li>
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
<h2>Data Penghuni</h2>

<button class="btn-tambah" onclick="toggleForm()">
<i class="fa-solid fa-plus"></i> Tambah Penghuni
</button>
</div>

<div id="formBox" class="form-card" style="display:none;">

<form method="POST">

<input type="hidden" name="id_penghuni" id="id_penghuni">

<select name="user_id" id="user_id" required>
    <option value="">Pilih User</option>

    <?php
    $usedUser = mysqli_query($conn, "SELECT user_id FROM penghuni");
    $arrUser = [];

    while($u = mysqli_fetch_assoc($usedUser)){
        $arrUser[] = $u['user_id'];
    }

    mysqli_data_seek($users, 0);

    while($u = mysqli_fetch_assoc($users)) {

        $disabled = in_array($u['id'], $arrUser) ? 'disabled' : '';

    ?>
        <option value="<?= $u['id'] ?>" <?= $disabled ?>>
            <?= $u['username'] ?>
        </option>
    <?php } ?>
</select>

<select name="id_kamar" id="id_kamar" required>
    <option value="">Pilih Kamar</option>

    <?php
    $usedKamar = mysqli_query($conn, "SELECT id_kamar FROM penghuni");
    $arrKamar = [];

    while($k = mysqli_fetch_assoc($usedKamar)){
        $arrKamar[] = $k['id_kamar'];
    }

    mysqli_data_seek($kamar, 0);

    while($k = mysqli_fetch_assoc($kamar)) {

        $disabled = in_array($k['id_kamar'], $arrKamar) ? 'disabled' : '';

    ?>
        <option value="<?= $k['id_kamar'] ?>" <?= $disabled ?>>
            <?= $k['nomor_kamar'] ?>
        </option>
    <?php } ?>
</select>

<input type="date" name="tanggal_masuk" id="tanggal_masuk" required>

<button type="submit" name="simpan" id="btnSubmit">Simpan</button>

</form>

</div>

<br>

<div class="table-card">

<table>

<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>No HP</th>
<th>Kamar</th>
<th>Email</th>
<th>Tanggal</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($query)) { ?>

<tr>
<td><?= $no++ ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['no_hp'] ?></td>
<td><?= $row['nomor_kamar'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['tanggal_masuk'] ?></td>

<td>
<button class="btn-icon" onclick='editData(<?= json_encode($row) ?>)'>
<i class="fa-solid fa-pen-to-square"></i>
</button>

<button class="btn-icon" onclick="openDelete(<?= $row['id_penghuni'] ?>)">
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

        <h3>Hapus Penghuni?</h3>
        <p>Data tidak bisa dikembalikan</p>

        <div class="modal-action">
            <a id="btnDelete" href="#" class="btn-danger">Hapus</a>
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

    document.getElementById("id_penghuni").value = data.id_penghuni;
    document.getElementById("user_id").value = data.user_id;
    document.getElementById("id_kamar").value = data.id_kamar;
    document.getElementById("tanggal_masuk").value = data.tanggal_masuk;

    document.getElementById("btnSubmit").innerText = "Update";
}

function resetForm(){
    document.getElementById("id_penghuni").value = "";
    document.getElementById("btnSubmit").innerText = "Simpan";
}

function openDelete(id){
    document.getElementById("deleteModal").style.display = "flex";
    document.getElementById("btnDelete").href = "?delete=" + id;
}

function closeDelete(){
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