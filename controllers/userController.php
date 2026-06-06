<?php
include __DIR__ . '/../config/koneksi.php';

function getUserDashboard($id) {

    global $conn;

    $user = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM users WHERE id='$id'"
    ));

    $penghuni = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM penghuni WHERE user_id='$id'"
    ));

    $kamar = null;
    $tagihan = null;

    if ($penghuni) {

        $kamar = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT * FROM kamar WHERE id_kamar='{$penghuni['id_kamar']}'"
        ));

        $tagihan = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT * FROM tagihan WHERE id_penghuni='{$penghuni['id_penghuni']}' ORDER BY id_tagihan DESC LIMIT 1"
        ));
    }

    $pengumuman = mysqli_query($conn,
        "SELECT * FROM pengumuman ORDER BY tanggal_post DESC LIMIT 3"
    );

    return [
        "user" => $user,
        "kamar" => $kamar,
        "tagihan" => $tagihan,
        "pengumuman" => $pengumuman
    ];
}