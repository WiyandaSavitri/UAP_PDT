<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_SESSION['id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: /KosCare/views/admin/dashboard.php");
    } else {
        header("Location: /KosCare/views/user/dashboard.php");
    }
    exit;
}

$errorMsg = "";

if (isset($_GET['error'])) {
    if ($_GET['error'] == 'email') {
        $errorMsg = "Email tidak ditemukan!";
    } elseif ($_GET['error'] == 'password') {
        $errorMsg = "Password salah!";
    }
}

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if ($email == "" || $password == "") {
        $errorMsg = "Email dan password wajib diisi!";
    } else {

        $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        $data = mysqli_fetch_assoc($query);

        if ($data && password_verify($password, $data['password'])) {

            $_SESSION['id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];

            if ($data['role'] == 'admin') {
                header("Location: /KosCare/views/admin/dashboard.php");
            } else {
                header("Location: /KosCare/views/user/dashboard.php");
            }
            exit;

        } else {
            header("Location: login.php?error=password");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login KosCare</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="login-container">
    <div class="login-card">

        <div class="login-logo">
            <i class="fa-solid fa-house"></i>
            <h1>KosCare</h1>
            <p>Sistem Pengelolaan Kos</p>
        </div>

        <?php if ($errorMsg != "") { ?>
            <div class="error"><?= $errorMsg ?></div>
        <?php } ?>

        <form method="POST">

            <div class="input-group">
                <i class="fa fa-envelope"></i>
                <input type="email" name="email" placeholder="Email">
            </div>

            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" placeholder="Password">
            </div>

            <button type="submit" name="login" class="btn-login">Login</button>

        </form>

        <div class="register-link">
            Belum punya akun? <a href="register.php">Daftar</a>
        </div>

    </div>
</div>

</body>
</html>