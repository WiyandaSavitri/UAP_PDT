<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: /KosCare/auth/login.php");
    exit;
}

if ($_SESSION['role'] !== 'user') {
    header("Location: /KosCare/views/admin/dashboard.php");
    exit;
}

$id_user = $_SESSION['id'];

$pesan = $_SESSION['pesan_profil'] ?? '';
unset($_SESSION['pesan_profil']);

if (isset($_POST['update_profil'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp    = mysqli_real_escape_string($conn, $_POST['no_hp']);

    $query = mysqli_query($conn, "
        UPDATE users 
        SET username='$username',
            email='$email',
            no_hp='$no_hp'
        WHERE id='$id_user'
    ");

    if (!$query) {
        die("SQL ERROR: " . mysqli_error($conn));
    }

    $_SESSION['username'] = $username;
    $_SESSION['pesan_profil'] = "Profil berhasil diperbarui";

    header("Location: profil.php");
    exit;
}

$result = mysqli_query($conn, "
    SELECT username, email, no_hp
    FROM users
    WHERE id='$id_user'
");

$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil</title>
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
        <li><a href="keluhan.php"><i class="fa fa-exclamation-circle"></i> Keluhan</a></li>
        <li><a href="pengumuman.php"><i class="fa fa-bullhorn"></i> Pengumuman</a></li>
        <li class="active"><a href="profil.php"><i class="fa fa-user"></i> Profil</a></li>
        <li>
            <a href="/KosCare/auth/logout.php" onclick="return confirm('Yakin ingin keluar dari KosCare?')">
               <i class="fa fa-sign-out"></i> Logout
            </a>
        </li>
    </ul>
</aside>

<main class="main-content">

<div class="topbar">
    <h1>Profil Saya</h1>
</div>

<?php if ($pesan) { ?>
<div style="background:#ffe3ec;padding:10px;border-radius:10px;margin-bottom:10px;">
    <?= $pesan ?>
</div>
<?php } ?>

<div class="profile-layout">

    <div class="profile-avatar">
        <i class="fa-solid fa-circle-user"></i>
    </div>

    <div class="profile-form-area">

        <form method="POST" class="profile-form">

            <div class="field">
                <label>Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($data['username']) ?>">
            </div>

            <div class="field">
                <label>Email</label>
                <input type="text" name="email" value="<?= htmlspecialchars($data['email']) ?>">
            </div>

            <div class="field">
                <label>No HP</label>
                <input type="text" name="no_hp" value="<?= htmlspecialchars($data['no_hp']) ?>">
            </div>

            <button type="submit" name="update_profil">
                Simpan Perubahan
            </button>

        </form>

    </div>

</div>

</main>
</div>

</body>
</html>