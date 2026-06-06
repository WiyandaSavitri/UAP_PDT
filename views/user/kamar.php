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

$id_user = $_SESSION['id'];

$queryKamarSaya = mysqli_query($conn, "
    SELECT 
        u.username,
        u.email,
        p.tanggal_masuk,
        k.nomor_kamar,
        k.tipe_kamar,
        k.harga,
        k.status
    FROM penghuni p
    JOIN users u ON p.user_id = u.id
    JOIN kamar k ON p.id_kamar = k.id_kamar
    WHERE u.id = '$id_user'
    LIMIT 1
");

$kamarSaya = mysqli_fetch_assoc($queryKamarSaya);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kamar Saya</title>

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
            <li class="active"><a href="kamar.php"><i class="fa fa-bed"></i><span>Kamar Saya</span></a></li>
            <li><a href="tagihan.php"><i class="fa fa-file-invoice"></i><span>Tagihan Saya</span></a></li>
            <li><a href="pembayaran.php"><i class="fa fa-credit-card"></i><span>Pembayaran</span></a></li>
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
                <h2>Kamar Saya</h2>
                <p>Informasi kamar yang sedang ditempati</p>
            </div>

            <div class="profile">
                <i class="fa-solid fa-circle-user"></i>
                <span><?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
        </div>

        <?php if ($kamarSaya) { ?>

        <div class="room-card">

            <div class="room-image">
                <img src="../../assets/img/kamar.jpg" alt="Kamar">
            </div>

            <div class="room-content">

                <h1 class="room-number">
                    <?= $kamarSaya['nomor_kamar']; ?>
                </h1>

                <h3 class="room-type">
                    <?= $kamarSaya['tipe_kamar']; ?>
                </h3>

                <div class="room-info">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    Rp <?= number_format($kamarSaya['harga'],0,',','.'); ?>
                </div>

                <div class="room-info">
                    <i class="fa-solid fa-calendar"></i>
                    <?= date('d M Y', strtotime($kamarSaya['tanggal_masuk'])); ?>
                </div>

                <div class="room-info">
                    <i class="fa-solid fa-circle-check"></i>

                    <span class="<?= $kamarSaya['status'] == 'Terisi' ? 'badge-terisi' : 'badge-kosong'; ?>">
                        <?= $kamarSaya['status']; ?>
                    </span>
                </div>

            </div>

        </div>

        <?php } else { ?>

        <div class="empty-card">
            <i class="fa-solid fa-bed"></i>
            <h3>Belum Ada Kamar</h3>
            <p>Anda belum terdaftar sebagai penghuni kamar.</p>
        </div>

        <?php } ?>

    </main>

</div>

</body>
</html>