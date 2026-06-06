<?php
session_start();
include __DIR__ . '/../../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: /KosCare/auth/login.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: /KosCare/views/user/dashboard.php");
    exit;
}

$id = $_SESSION['id'];

$userQuery = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($userQuery);

$kamar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM kamar"))['total'];
$penghuni = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM penghuni"))['total'];
$tagihan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM tagihan WHERE status='Belum Lunas'"))['total'];
$keluhan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM keluhan"))['total'];

$bulanIni = date('F');
$tahunIni = date('Y');

$totalTagihanBulanIni = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) total 
    FROM tagihan 
    WHERE bulan='$bulanIni' AND tahun='$tahunIni'
"))['total'];

$lunasBulanIni = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) total 
    FROM tagihan 
    WHERE bulan='$bulanIni' AND tahun='$tahunIni' AND status='Lunas'
"))['total'];

$belumLunasBulanIni = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) total 
    FROM tagihan 
    WHERE bulan='$bulanIni' AND tahun='$tahunIni' AND status='Belum Lunas'
"))['total'];

$persenLunas = $totalTagihanBulanIni > 0
    ? round(($lunasBulanIni / $totalTagihanBulanIni) * 100, 1)
    : 0;

$tagulanQuery = mysqli_query($conn, "
    SELECT status, COUNT(*) as jumlah 
    FROM tagihan 
    WHERE bulan='$bulanIni' 
    AND tahun='$tahunIni'
    GROUP BY status
");

$tagulanData = [];
while ($row = mysqli_fetch_assoc($tagulanQuery)) {
    $tagulanData[$row['status']] = $row['jumlah'];
}

$pengumuman = mysqli_query($conn, "
    SELECT *
    FROM pengumuman
    ORDER BY tanggal_post DESC
    LIMIT 3
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - KosCare</title>

<link rel="stylesheet" href="/KosCare/assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="wrapper">

    <aside class="sidebar">

        <div class="logo">
            <i class="fa-solid fa-house"></i>
            <span>KosCare</span>
        </div>

        <ul class="menu">
            <li class="active"><a href="dashboard.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a></li>
            <li><a href="kamar.php"><i class="fa-solid fa-bed"></i><span>Kamar</span></a></li>
            <li><a href="penghuni.php"><i class="fa-solid fa-users"></i><span>Penghuni</span></a></li>
            <li><a href="tagihan.php"><i class="fa-solid fa-file-invoice-dollar"></i><span>Tagihan</span></a></li>
            <li><a href="pembayaran.php"><i class="fa-solid fa-credit-card"></i><span>Pembayaran</span></a></li>
            <li><a href="keluhan.php"><i class="fa-solid fa-circle-exclamation"></i><span>Keluhan</span></a></li>
            <li><a href="pengumuman.php"><i class="fa-solid fa-bullhorn"></i><span>Pengumuman</span></a></li>
            <li>
    <a href="#" onclick="openLogout()">
        <i class="fa fa-sign-out"></i>
        <span>Logout</span>
    </a>
</li>
        </ul>

    </aside>

    <main class="main-content">

        <div class="header">
            <div>
                <h2>Dashboard</h2>
                <p>Selamat datang, <span><?= $user['username']; ?></span></p>
            </div>
        </div>

        <div class="stats">

            <div class="stat-card">
                <div class="icon-box"><i class="fa-solid fa-bed"></i></div>
                <div><h3><?= $kamar; ?></h3><p>Total Kamar</p></div>
            </div>

            <div class="stat-card">
                <div class="icon-box"><i class="fa-solid fa-users"></i></div>
                <div><h3><?= $penghuni; ?></h3><p>Total Penghuni</p></div>
            </div>

            <div class="stat-card">
                <div class="icon-box"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <div><h3><?= $tagihan; ?></h3><p>Belum Lunas</p></div>
            </div>

            <div class="stat-card">
                <div class="icon-box"><i class="fa-solid fa-circle-exclamation"></i></div>
                <div><h3><?= $keluhan; ?></h3><p>Total Keluhan</p></div>
            </div>

        </div>

        <div class="bottom-section">

            <div class="chart-card bill-card">
                <h4 class="bill-title">Tagihan Bulan Ini</h4>

                <div class="bill-row">
                    <span>Total Tagihan</span>
                    <strong><?= $totalTagihanBulanIni; ?></strong>
                </div>

                <div class="bill-row">
                    <span>Lunas</span>
                    <strong><?= $lunasBulanIni; ?></strong>
                </div>

                <div class="bill-row">
                    <span>Belum Lunas</span>
                    <strong><?= $belumLunasBulanIni; ?></strong>
                </div>

                <div class="bill-row">
                    <span>Persentase Lunas</span>
                    <strong><?= $persenLunas; ?>%</strong>
                </div>
                <div class="btn-area">
                    <a href="tagihan.php">
                        <button>Kelola Tagihan</button>
                    </a>
                </div>

                <canvas id="paymentChart"></canvas>
            </div>

            <div class="announcement-card">

                <h4>Pengumuman Terbaru</h4>

                <?php while($row = mysqli_fetch_assoc($pengumuman)): ?>
                    <div class="announcement-item">
                        <div class="dot"></div>
                        <div>
                            <h5><?= htmlspecialchars($row['judul']) ?></h5>
                            <small><?= date('d M Y', strtotime($row['tanggal_post'])) ?></small>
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

    </main>

</div>
<div class="modal" id="logoutModal">
    <div class="modal-box">

        <div class="modal-icon">
            <i class="fa-solid fa-right-from-bracket"></i>
        </div>

        <h3>Konfirmasi Logout</h3>

        <p style="font-size:13px;color:#666;margin-bottom:15px;">
            Apakah kamu yakin ingin keluar dari sistem?
        </p>

        <div class="modal-action">
            <a href="/KosCare/auth/logout.php" class="btn-danger">Logout</a>
            <button class="btn-cancel" onclick="closeLogout()">Batal</button>
        </div>

    </div>
</div>
<script>
function openLogout(){
    document.getElementById('logoutModal').style.display = 'flex';
}

function closeLogout(){
    document.getElementById('logoutModal').style.display = 'none';
}
</script>
</body>
</html>