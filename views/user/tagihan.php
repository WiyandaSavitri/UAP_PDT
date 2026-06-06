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

$queryTagihan = mysqli_query($conn, "
    SELECT
        t.id_tagihan,
        k.nomor_kamar,
        CONCAT(t.bulan,' ',t.tahun) AS periode_tagihan,
        t.jumlah,
        t.denda,
        hitung_total_tagihan(t.jumlah, t.denda) AS total_tagihan,
        t.status
    FROM tagihan t
    JOIN penghuni p ON t.id_penghuni = p.id_penghuni
    JOIN kamar k ON p.id_kamar = k.id_kamar
    WHERE p.user_id = '$id_user'
    ORDER BY t.id_tagihan DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tagihan Saya</title>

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
            <li class="active"><a href="tagihan.php"><i class="fa fa-file-invoice"></i> Tagihan Saya</a></li>
            <li><a href="pembayaran.php"><i class="fa fa-credit-card"></i> Pembayaran</a></li>
            <li><a href="keluhan.php"><i class="fa fa-exclamation-circle"></i> Keluhan</a></li>
            <li><a href="pengumuman.php"><i class="fa fa-bullhorn"></i> Pengumuman</a></li>
            <li><a href="profil.php"><i class="fa fa-user"></i> Profil</a></li>
            <li>
                <a href="/KosCare/auth/logout.php" onclick="return confirm('Yakin ingin keluar dari KosCare?')">
                   <i class="fa fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </aside>

    <main class="main-content">

        <div class="header">
            <div>
                <h2>Tagihan Saya</h2>
                <p>Informasi tagihan kos Anda</p>
            </div>

            <div class="profile">
                <i class="fa-solid fa-circle-user"></i>
                <span><?= $_SESSION['username']; ?></span>
            </div>
        </div>

        <div class="table-card">

            <div class="page-header">
                <h3>Data Tagihan</h3>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Kamar</th>
                        <th>Periode</th>
                        <th>Jumlah</th>
                        <th>Denda</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($queryTagihan) > 0){ ?>

                    <?php $no = 1; ?>
                    <?php while($row = mysqli_fetch_assoc($queryTagihan)){ ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nomor_kamar']; ?></td>
                        <td><?= $row['periode_tagihan']; ?></td>
                        <td>Rp <?= number_format($row['jumlah'],0,',','.'); ?></td>
                        <td>Rp <?= number_format($row['denda'],0,',','.'); ?></td>
                        <td>
                            <strong>
                                Rp <?= number_format($row['total_tagihan'],0,',','.'); ?>
                            </strong>
                        </td>
                        <td>
                            <?php
                            $class = 'badge-danger';
                            
                            if ($row['status'] == 'Lunas') {
                                $class = 'badge-success';
                            } else {
                                $class = 'badge-danger';
                            }
                            ?>
                            
                            <span class="badge <?= $class ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                    </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="7">Belum ada data tagihan.</td>
                    </tr>

                <?php } ?>

                </tbody>
            </table>

        </div>

    </main>

</div>

</body>
</html>