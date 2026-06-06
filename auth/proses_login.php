<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

if (isset($_SESSION['id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../views/admin/dashboard.php");
    } else {
        header("Location: ../views/user/dashboard.php");
    }
    exit;
}

if (!isset($_POST['login'])) {
    header("Location: login.php");
    exit;
}

$email = trim($_POST['email']);
$password = $_POST['password'];

if ($email === "" || $password === "") {
    header("Location: login.php?error=empty");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: login.php?error=email");
    exit;
}

if (!password_verify($password, $data['password'])) {
    header("Location: login.php?error=password");
    exit;
}

$_SESSION['id'] = $data['id'];
$_SESSION['username'] = $data['username'];
$_SESSION['role'] = $data['role'];

if ($data['role'] === 'admin') {
    header("Location: ../views/admin/dashboard.php");
} else {
    header("Location: ../views/user/dashboard.php");
}
exit;
?>