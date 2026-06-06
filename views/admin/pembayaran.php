<?php
session_start();
include __DIR__ . '/../../config/koneksi.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM pembayaran WHERE id_pembayaran='$id'");
    header("Location: pembayaran.php");
    exit;
}

if (isset($_POST['update'])) {

    $id = (int) $_POST['id_pembayaran'];
    $status = mysqli_real_escape_string($conn, $_POST['status_verifikasi']);

    $retry = 3;

    while ($retry > 0) {

        try {

            mysqli_begin_transaction($conn);

            if (!mysqli_query($conn,"
                UPDATE pembayaran
                SET status_verifikasi='$status'
                WHERE id_pembayaran='$id'
            ")) {
                throw new Exception(mysqli_error($conn));
            }

            mysqli_commit($conn);
            break;

        } catch (Exception $e) {

            mysqli_rollback($conn);

            if (
                strpos($e->getMessage(), '1213') !== false ||
                strpos($e->getMessage(), 'Deadlock') !== false
            ) {

                $retry--;
                usleep(500000);

                if ($retry <= 0) {
                    die("Deadlock terdeteksi. Silakan coba lagi.");
                }

            } else {

                die($e->getMessage());

            }
        }
    }

    header("Location: pembayaran.php");
    exit;
}

$query = mysqli_query($conn, "
    SELECT 
        p.id_pembayaran,
        u.username,
        k.nomor_kamar,
        p.tanggal_bayar,
        t.jumlah,
        p.bukti_pembayaran,
        p.status_verifikasi
    FROM pembayaran p
    JOIN tagihan t ON p.id_tagihan = t.id_tagihan
    JOIN penghuni h ON t.id_penghuni = h.id_penghuni
    JOIN users u ON h.user_id = u.id
    JOIN kamar k ON h.id_kamar = k.id_kamar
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
<i class="fa-solid fa-house-chimney"></i>
<span>KosCare</span>
</div>

<ul class="menu">
<li><a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
<li><a href="kamar.php"><i class="fa-solid fa-bed"></i> Kamar</a></li>
<li><a href="penghuni.php"><i class="fa-solid fa-users"></i> Penghuni</a></li>
<li><a href="tagihan.php"><i class="fa-solid fa-file-invoice-dollar"></i><span>Tagihan</span></a></li>
<li class="active"><a href="pembayaran.php"><i class="fa-solid fa-credit-card"></i> Pembayaran</a></li>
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
    <h2>Data Pembayaran</h2>
</div>

<div class="table-card">

<table>
<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Kamar</th>
<th>Tanggal</th>
<th>Jumlah</th>
<th>Bukti</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; while($row=mysqli_fetch_assoc($query)){ ?>

<tr>
<td><?= $no++ ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['nomor_kamar'] ?></td>
<td><?= $row['tanggal_bayar'] ?></td>
<td>Rp <?= number_format($row['jumlah']) ?></td>

<td>
<a href="/KosCare/assets/bukti/<?= basename($row['bukti_pembayaran']) ?>" target="_blank">
<i class="fa-solid fa-image icon-bukti"></i>
</a>
</td>

<td>
<?php
$status = $row['status_verifikasi'];
?>

<?php if ($status == "Menunggu") { ?>
    <span class="badge-menunggu">Menunggu</span>

<?php } elseif ($status == "Diterima") { ?>
    <span class="badge-lunas">Diterima</span>

<?php } else { ?>
    <span class="badge-belum">Ditolak</span>
<?php } ?>
</td>

<td>

<button class="btn-icon" onclick='editData(<?= json_encode($row) ?>)'>
<i class="fa-solid fa-pen-to-square"></i>
</button>

<a class="btn-icon" href="?delete=<?= $row['id_pembayaran'] ?>"
onclick="return confirm('Yakin hapus?')">
<i class="fa-solid fa-trash"></i>
</a>

</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>

<div class="modal" id="modal">
<div class="modal-box">

<div class="modal-icon">
    <i class="fa-solid fa-credit-card"></i>
</div>

<h3>Update Status Pembayaran</h3>

<form method="POST">

<input type="hidden" name="id_pembayaran" id="id_pembayaran">

<label>Status</label>
<select name="status_verifikasi" id="status_verifikasi">
    <option value="Menunggu">Menunggu</option>
    <option value="Diterima">Diterima</option>
    <option value="Ditolak">Ditolak</option>
</select>

<div class="modal-action">
<button type="submit" name="update" class="btn-update">Update</button>
<button type="button" onclick="closeModal()" class="btn-cancel">Tutup</button>
</div>

</form>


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

</main>

</div>

<script>

function editData(data){
    document.getElementById('modal').style.display='flex';
    document.getElementById('id_pembayaran').value=data.id_pembayaran;
    document.getElementById('status_verifikasi').value=data.status_verifikasi;
}

function closeModal(){
    document.getElementById('modal').style.display='none';
}

function openLogout(){
    document.getElementById('logoutModal').style.display='flex';
}

function closeLogout(){
    document.getElementById('logoutModal').style.display='none';
}
</script>

</body>
</html>