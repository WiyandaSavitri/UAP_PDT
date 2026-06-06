<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: /KosCare/auth/login.php");
    exit;
}

$id_user = $_SESSION['id'];

$queryPenghuni = mysqli_query($conn, "SELECT id_penghuni FROM penghuni WHERE user_id='$id_user' LIMIT 1");
$dataPenghuni = mysqli_fetch_assoc($queryPenghuni);
$id_penghuni = $dataPenghuni['id_penghuni'] ?? null;

if (isset($_POST['tambah_keluhan'])) {
    $isi = mysqli_real_escape_string($conn, $_POST['isi_keluhan']);
    $stmt = mysqli_prepare($conn, 'CALL sp_tambah_keluhan(?, ?)');
    mysqli_stmt_bind_param($stmt, 'is', $id_penghuni, $isi);
    mysqli_stmt_execute($stmt);
    header("Location: keluhan.php");
    exit;
}

if (isset($_POST['edit_keluhan'])) {
    $id = $_POST['id_keluhan'];
    $isi = mysqli_real_escape_string($conn, $_POST['isi_keluhan']);
    mysqli_query($conn, "UPDATE keluhan SET isi_keluhan='$isi' WHERE id_keluhan='$id'");
    header("Location: keluhan.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM keluhan WHERE id_keluhan='$id'");
    header("Location: keluhan.php");
    exit;
}

$queryKeluhan = mysqli_query($conn, "
SELECT k.id_keluhan, k.isi_keluhan, k.tanggal_keluhan, k.status, km.nomor_kamar
FROM keluhan k
JOIN penghuni p ON k.id_penghuni=p.id_penghuni
JOIN kamar km ON p.id_kamar=km.id_kamar
WHERE p.user_id='$id_user'
ORDER BY k.id_keluhan DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Keluhan</title>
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
        <li><a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a></li>
        <li><a href="kamar.php"><i class="fa fa-bed"></i> Kamar Saya</a></li>
        <li><a href="tagihan.php"><i class="fa fa-file"></i> Tagihan Saya</a></li>
        <li><a href="pembayaran.php"><i class="fa fa-credit-card"></i> Pembayaran</a></li>
        <li class="active"><a href="keluhan.php"><i class="fa fa-exclamation-circle"></i> Keluhan</a></li>
        <li><a href="pengumuman.php"><i class="fa fa-bullhorn"></i> Pengumuman</a></li>
        <li><a href="profil.php"><i class="fa fa-user"></i> Profil</a></li>
        <li><a href="/KosCare/auth/logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
    </ul>
</aside>

<main class="main-content">

<div class="header">
    <h2>Keluhan Saya</h2>

    <button class="btn-add" onclick="openModal()">
        <i class="fa fa-plus"></i> Buat Keluhan
    </button>
</div>

<div class="table-card">
<table>
<thead>
<tr>
<th>No</th>
<th>Kamar</th>
<th>Tanggal</th>
<th>Keluhan</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
<?php $no=1; while($r=mysqli_fetch_assoc($queryKeluhan)){ ?>

<?php
$class = 'badge-danger';

if ($r['status'] == 'Selesai') {
    $class = 'badge-success';
} elseif ($r['status'] == 'Diproses') {
    $class = 'badge-warning';
} elseif ($r['status'] == 'Belum Ditangani') {
    $class = 'badge-danger';
}
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $r['nomor_kamar'] ?></td>
<td><?= date('d M Y', strtotime($r['tanggal_keluhan'])) ?></td>
<td><?= $r['isi_keluhan'] ?></td>
<td>
    <span class="badge <?= $class ?>">
    <?= $r['status'] ?>
</span>
</td>
<td>

<button class="btn-icon"
onclick="editKeluhan('<?= $r['id_keluhan'] ?>', `<?= htmlspecialchars($r['isi_keluhan'], ENT_QUOTES) ?>`)">
<i class="fa-solid fa-pen-to-square"></i>
</button>

<a class="btn-icon"
onclick="return confirm('Hapus keluhan ini?')"
href="?hapus=<?= $r['id_keluhan'] ?>">
<i class="fa fa-trash"></i>
</a>

</td>
</tr>

<?php } ?>
</tbody>
</table>
</div>

</main>
</div>

<div class="modal" id="modal">
<div class="modal-box">

<div class="modal-icon">
    <i class="fa-solid fa-circle-exclamation"></i>
</div>

<h3>Buat Keluhan</h3>

<form method="POST">

<label>Isi Keluhan</label>
<input type="text" name="isi_keluhan" placeholder="Tulis keluhan..." required>

<div class="modal-action">
    <button type="submit" name="tambah_keluhan" class="btn-submit">Kirim</button>
    <button type="button" class="btn-cancel" onclick="closeModal()">Tutup</button>
</div>

</form>

</div>
</div>

<div class="modal" id="modalEdit">
<div class="modal-box">

<div class="modal-icon">
    <i class="fa-solid fa-pen-to-square"></i>
</div>

<h3>Edit Keluhan</h3>

<form method="POST">

<input type="hidden" id="edit_id" name="id_keluhan">

<label>Isi Keluhan</label>
<input type="text" id="edit_isi" name="isi_keluhan" required>

<div class="modal-action">
    <button type="submit" name="edit_keluhan" class="btn-submit">Update</button>
    <button type="button" class="btn-cancel" onclick="closeEdit()">Tutup</button>
</div>

</form>

</div>
</div>

<script>
function openModal(){
document.getElementById('modal').style.display='flex';
}
function closeModal(){
document.getElementById('modal').style.display='none';
}
function closeEdit(){
document.getElementById('modalEdit').style.display='none';
}
function editKeluhan(id, isi){
document.getElementById('modalEdit').style.display='flex';
document.getElementById('edit_id').value=id;
document.getElementById('edit_isi').value=isi;
}
</script>

</body>
</html>