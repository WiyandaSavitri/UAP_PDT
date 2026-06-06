<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_koscare"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}