<?php
session_start();
include __DIR__ . '/../../config/koneksi.php';
include __DIR__ . '/../../controllers/userController.php';

if (!isset($_SESSION['id'])) {
    header("Location: /KosCare/auth/login.php");
    exit;
}

if ($_SESSION['role'] !== 'user') {
    header("Location: /KosCare/views/admin/dashboard.php");
    exit;
}

$id_user = $_SESSION['id'];

$data = getUserDashboard($id_user);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - KosCare</title>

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
            <li class="active">
                <a href="dashboard.php">
                    <i class="fa fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="kamar.php">
                    <i class="fa fa-bed"></i>
                    <span>Kamar Saya</span>
                </a>
            </li>

            <li>
                <a href="tagihan.php">
                    <i class="fa fa-file-invoice"></i>
                    <span>Tagihan Saya</span>
                </a>
            </li>

            <li>
                <a href="pembayaran.php">
                    <i class="fa fa-credit-card"></i>
                    <span>Pembayaran</span>
                </a>
            </li>

            <li>
                <a href="keluhan.php">
                    <i class="fa fa-exclamation-circle"></i>
                    <span>Keluhan</span>
                </a>
            </li>

            <li>
                <a href="pengumuman.php">
                    <i class="fa fa-bullhorn"></i>
                    <span>Pengumuman</span>
                </a>
            </li>

            <li>
                <a href="profil.php">
                    <i class="fa fa-user"></i>
                    <span>Profil</span>
                </a>
            </li>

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
                <h2>Dashboard User</h2>
                <p>
                    Selamat datang,
                    <span><?= htmlspecialchars($data['user']['username']) ?></span>
                </p>
            </div>

            <div class="profile">
                <i class="fa-solid fa-circle-user"></i>
                <span><?= htmlspecialchars($data['user']['username']) ?></span>
            </div>

        </div>

        <div class="stats">

            <div class="stat-card">
                <div class="icon-box">
                    <i class="fa-solid fa-door-closed"></i>
                </div>

                <div>
                    <h3><?= $data['kamar']['nomor_kamar'] ?? '-' ?></h3>
                    <p>Nomor Kamar</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-box">
                    <i class="fa-solid fa-bed"></i>
                </div>

                <div>
                    <h3><?= $data['kamar']['tipe_kamar'] ?? '-' ?></h3>
                    <p>Tipe Kamar</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-box">
                    <i class="fa fa-credit-card"></i>
                </div>

                <div>
                    <h3>
                        Rp <?= isset($data['kamar']['harga'])
                            ? number_format($data['kamar']['harga'],0,',','.')
                            : '-' ?>
                    </h3>
                    <p>Harga Sewa</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-box">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>

                <div>
                    <h3><?= $data['tagihan']['status'] ?? '-' ?></h3>
                    <p>Status Tagihan</p>
                </div>
            </div>

        </div>

        <div class="bottom-section">

    <div class="chart-card">

        <h4>Tagihan Bulan Ini</h4>

        <div class="invoice-info">

            <div class="invoice-row">
                <span>Periode</span>
                <strong>
                    <?= $data['tagihan']['bulan'] ?? '-' ?>
                    <?= $data['tagihan']['tahun'] ?? '' ?>
                </strong>
            </div>

            <div class="invoice-row">
                <span>Total Tagihan</span>
                <strong>
                    Rp <?= isset($data['tagihan']['jumlah'])
                        ? number_format($data['tagihan']['jumlah'],0,',','.')
                        : '0'; ?>
                </strong>
            </div>

            <div class="invoice-row">
                <span>Status</span>

                <?php if(($data['tagihan']['status'] ?? '') == 'Lunas'){ ?>
                    <span class="badge-lunas">Lunas</span>
                <?php } else { ?>
                    <span class="badge-belum">Belum Lunas</span>
                <?php } ?>
            </div>

        </div>

        <div class="btn-area">
            <a href="tagihan.php">
                <button>Lihat Detail</button>
            </a>
        </div>

    </div>

    <div class="announcement-card">

        <h4>Pengumuman Terbaru</h4>

        <?php
        mysqli_data_seek($data['pengumuman'], 0);
        while($row = mysqli_fetch_assoc($data['pengumuman'])):
        ?>
            <div class="announcement-item">
                <div class="dot"></div>
                <div>
                    <h5><?= htmlspecialchars($row['judul']) ?></h5>
                    <small>
                        <?= date('d M Y', strtotime($row['tanggal_post'])) ?>
                    </small>
                </div>
            </div>
        <?php endwhile; ?>

        <div class="btn-area">
            <a href="pengumuman.php">
                <button>Lihat Semua</button>
            </a>
        </div>

    </div>

</div>

        </div>

    </main>

</div>

</body>
</html>