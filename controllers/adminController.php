<?php

function getKamar($conn){
    return mysqli_query($conn, "SELECT * FROM kamar ORDER BY id_kamar ASC");
}

function insertKamar($conn, $nomor, $tipe, $harga){
    mysqli_query($conn, "
        INSERT INTO kamar (nomor_kamar, tipe_kamar, harga, status)
        VALUES ('$nomor', '$tipe', '$harga', 'Kosong')
    ");
}

function updateKamar($conn, $id, $nomor, $tipe, $harga){
    mysqli_query($conn, "
        UPDATE kamar SET 
        nomor_kamar='$nomor',
        tipe_kamar='$tipe',
        harga='$harga'
        WHERE id_kamar='$id'
    ");
}

function deleteKamar($conn, $id){
    mysqli_query($conn, "DELETE FROM kamar WHERE id_kamar='$id'");
}

function insertPenghuni($conn, $user_id, $id_kamar, $tanggal){
    mysqli_query($conn, "
        INSERT INTO penghuni (user_id, id_kamar, tanggal_masuk)
        VALUES ('$user_id', '$id_kamar', '$tanggal')
    ");

    $id_penghuni = mysqli_insert_id($conn);

    $kamar = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT harga FROM kamar WHERE id_kamar='$id_kamar'
    "));

    insertTagihan($conn, $id_penghuni, $kamar['harga']);
}

function updatePenghuni($conn, $id, $user_id, $id_kamar, $tanggal){
    mysqli_query($conn, "
        UPDATE penghuni 
        SET user_id='$user_id', id_kamar='$id_kamar', tanggal_masuk='$tanggal'
        WHERE id_penghuni='$id'
    ");
}

function deletePenghuni($conn, $id){
    mysqli_query($conn, "DELETE FROM penghuni WHERE id_penghuni='$id'");
}

function getTagihan($conn) {
    return mysqli_query($conn, "
        SELECT 
            t.*,
            u.username,
            k.nomor_kamar,
            hitung_total_tagihan(t.jumlah, t.denda) AS total_tagihan
        FROM tagihan t
        JOIN penghuni p ON t.id_penghuni = p.id_penghuni
        JOIN users u ON p.user_id = u.id
        JOIN kamar k ON p.id_kamar = k.id_kamar
        ORDER BY t.id_tagihan DESC
    ");
}

function updateStatusTagihan($conn, $id, $status){
    mysqli_query($conn, "
        UPDATE tagihan 
        SET status='$status'
        WHERE id_tagihan='$id'
    ");
}

function deleteTagihan($conn, $id){
    mysqli_query($conn, "DELETE FROM tagihan WHERE id_tagihan='$id'");
}

function insertTagihan($conn, $id_penghuni, $jumlah){
    $bulan = date('F');
    $tahun = date('Y');

    mysqli_query($conn, "
        INSERT INTO tagihan (id_penghuni, bulan, tahun, jumlah, status)
        VALUES ('$id_penghuni', '$bulan', '$tahun', '$jumlah', 'Belum Lunas')
    ");
}