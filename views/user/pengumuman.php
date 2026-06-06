<?php
session_start();
include __DIR__ . '/../../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: /KosCare/auth/login.php");
    exit;
}

if ($_SESSION['role'] !== 'user') {
    header("Location: /KosCare/views/admin/dashboard.php");
    exit;
}

$queryPengumuman = mysqli_query($conn, "
    SELECT * FROM pengumuman
    ORDER BY tanggal_post DESC
");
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
        <i class="fa-solid fa-house"></i>
        <span>KosCare</span>
    </div>

    <ul class="menu">
        <li><a href="dashboard.php"><i class="fa fa-home"></i><span>Dashboard</span></a></li>
        <li><a href="kamar.php"><i class="fa fa-bed"></i><span>Kamar Saya</span></a></li>
        <li><a href="tagihan.php"><i class="fa fa-file"></i><span>Tagihan Saya</span></a></li>
        <li><a href="pembayaran.php"><i class="fa fa-credit-card"></i><span>Pembayaran</span></a></li>
        <li><a href="keluhan.php"><i class="fa fa-exclamation-circle"></i><span>Keluhan</span></a></li>
        <li class="active"><a href="pengumuman.php"><i class="fa fa-bullhorn"></i><span>Pengumuman</span></a></li>
        <li><a href="profil.php"><i class="fa fa-user"></i><span>Profil</span></a></li>
        <li>
            <a href="/KosCare/auth/logout.php" onclick="return confirm('Yakin ingin keluar dari KosCare?')">
               <i class="fa fa-sign-out"></i>
               <span>Logout</span>
            </a>
        </li>
    </ul>
</aside>

<main class="main-content">

<div class="header">
    <div>
        <h2>Pengumuman</h2>
        <p>Informasi terbaru dari admin kos</p>
    </div>
</div>

<?php if (mysqli_num_rows($queryPengumuman) > 0) { ?>

<div style="display:flex; flex-direction:column; gap:15px;">

<?php while ($row = mysqli_fetch_assoc($queryPengumuman)) { ?>

<div class="card" style="display:flex; gap:15px; align-items:flex-start; width:100%;">

    <div style="min-width:45px; height:45px; background:#fff0f5; color:#ff5b8f; display:flex; align-items:center; justify-content:center; border-radius:12px;">
        <i class="fa fa-bullhorn"></i>
    </div>

    <div style="flex:1;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h3 style="font-size:16px; color:#333;">
                <?= htmlspecialchars($row['judul']); ?>
            </h3>
            <small style="color:#999;">
                <?= date('d M Y', strtotime($row['tanggal_post'])); ?>
            </small>
        </div>

        <p style="margin-top:8px; font-size:13px; color:#666; line-height:1.6;">
            <?= htmlspecialchars($row['isi_pengumuman']); ?>
        </p>
    </div>

</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="card large">
    <p>Belum ada pengumuman.</p>
</div>

<?php } ?>

</main>

</div>

</body>
</html>