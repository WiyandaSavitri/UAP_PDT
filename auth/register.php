<?php
include __DIR__ . '/../config/koneksi.php';

$error = "";

if (isset($_POST['register'])) {

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $no_hp    = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($username == "" || $email == "" || $no_hp == "" || $password == "" || $confirm == "") {
        $error = "Semua field wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password !== $confirm) {
        $error = "Password tidak sama!";
    } else {

        $cek = mysqli_query($conn, "
            SELECT * FROM users 
            WHERE username='$username' OR email='$email'
        ");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Username atau email sudah digunakan!";
        } else {

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $query = mysqli_query($conn, "
                INSERT INTO users (username, email, no_hp, password, role)
                VALUES ('$username', '$email', '$no_hp', '$hashed', 'user')
            ");
            if ($query) {
                echo "berhasil";
                } else {
    echo mysqli_error($conn);
}

            if ($query) {
                header("Location: login.php?success=1");
                exit;
            } else {
                $error = "Registrasi gagal!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register KosCare</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="login-container">
    <div class="login-card">

        <div class="login-logo">
            <i class="fa-solid fa-user-plus"></i>
            <h1>KosCare</h1>
            <p>Sistem Pengelolaan Kos</p>
        </div>

        <?php if ($error != "") { ?>
            <div class="error"><?= $error ?></div>
        <?php } ?>

        <form method="POST">

            <div class="input-group">
                <i class="fa fa-user"></i>
                <input type="text" name="username" placeholder="Username">
            </div>

            <div class="input-group">
                <i class="fa fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Penghuni">
            </div>

            <div class="input-group">
                <i class="fa fa-phone"></i>
                <input type="text" name="no_hp" placeholder="Nomor HP">
            </div>

            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" placeholder="Password">
            </div>

            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="confirm_password" placeholder="Konfirmasi Password">
            </div>

            <button type="submit" name="register" class="btn-login">Daftar</button>

        </form>

        <div class="register-link">
            Sudah punya akun? <a href="login.php">Login</a>
        </div>

    </div>
</div>

</body>
</html>