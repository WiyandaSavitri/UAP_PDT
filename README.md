# KosCare

KosCare merupakan sistem pengelolaan kos berbasis PHP dan MySQL. Sistem ini digunakan untuk membantu admin dalam mengelola data kamar, penghuni, tagihan, pembayaran, keluhan, dan pengumuman. Pada sisi user, sistem digunakan untuk melihat informasi kamar, melihat tagihan, melakukan pembayaran, mengirim keluhan, melihat pengumuman, serta mengubah profil.

Proyek ini menerapkan beberapa konsep Pemrosesan Data Terdistribusi, yaitu transaction, fragmentasi data, stored procedure, function, trigger, backup database, dan Task Scheduler. Sistem ini juga dilengkapi backup database untuk menjaga keamanan data apabila terjadi kehilangan data atau kerusakan sistem.

## Tampilan Sistem

### Dashboard Admin

![Dashboard Admin KosCare](docs/dashboard-admin.png)

### Dashboard User

![Dashboard User KosCare](docs/dashboard-user.png)

---

## 📌 Detail Konsep

Pada sistem KosCare, beberapa konsep Pemrosesan Data Terdistribusi diterapkan melalui database dan kode program. Konsep yang digunakan meliputi fragmentasi data, stored procedure, function, trigger, backup database, dan Task Scheduler.

### Bukti Trigger

![Trigger Penghuni](docs/trigger-penghuni.png)

![Trigger Pembayaran](docs/trigger-pembayaran.png)

### Bukti Function dan  Procedure
![Functions](docs/Functions.png)

![Procedure](docs/Procedure.png)

Sebagian proses tidak hanya dijalankan melalui kode PHP, tetapi juga disimpan langsung di database agar proses pengolahan data lebih rapi dan konsisten.

---

## Fragmentasi Data

Pada sistem KosCare, konsep fragmentasi data diterapkan pada data kamar. Data kamar dipisahkan ke dalam dua tabel, yaitu `kamar_info` dan `kamar_harga`.

Fragmentasi yang digunakan adalah fragmentasi vertikal, karena pemisahan dilakukan berdasarkan atribut atau kolom data.

Tabel `kamar_info` digunakan untuk menyimpan informasi utama kamar, seperti:

- id kamar
- nomor kamar
- tipe kamar
- status kamar

Sedangkan tabel `kamar_harga` digunakan untuk menyimpan informasi harga kamar.

Contoh pembagian data:

```text
kamar_info  = id_kamar, nomor_kamar, tipe_kamar, status
kamar_harga = id_kamar, harga
```

Data dari kedua tabel tersebut kemudian digabungkan kembali menggunakan operasi `JOIN` pada fitur kelola kamar admin.

Contoh query:

```sql
SELECT 
    i.id_kamar,
    i.nomor_kamar,
    i.tipe_kamar,
    h.harga,
    i.status
FROM kamar_info i
JOIN kamar_harga h ON i.id_kamar = h.id_kamar
ORDER BY i.id_kamar ASC;
```

Dengan fragmentasi ini, data kamar menjadi lebih terstruktur karena informasi umum kamar dan informasi harga kamar dipisahkan ke dalam tabel yang berbeda.

---

## Stored Procedure

### `sp_tambah_keluhan(p_id_penghuni, p_isi)`

Stored procedure ini digunakan untuk menambahkan data keluhan baru ke tabel `keluhan`.

Procedure ini menerima dua parameter, yaitu:

- `p_id_penghuni`: id penghuni yang mengirim keluhan
- `p_isi`: isi keluhan yang dikirim oleh penghuni

Data keluhan yang masuk akan otomatis disimpan dengan tanggal saat ini dan status awal `Belum Ditangani`.

Contoh pemanggilan:

```sql
CALL sp_tambah_keluhan(4, 'AC tidak dingin');
```

Dengan procedure ini, proses penambahan keluhan menjadi lebih terstruktur karena alur insert data keluhan disimpan langsung di database.

---

## Function

### `hitung_total_tagihan(jumlah, denda)`

Function ini digunakan untuk menghitung total tagihan berdasarkan jumlah tagihan dan denda.

Contoh penggunaan:

```sql
SELECT hitung_total_tagihan(jumlah, denda) AS total_tagihan
FROM tagihan;
```

Function ini menghitung total tagihan dengan rumus:

```text
total_tagihan = jumlah + denda
```

Dengan function ini, perhitungan tagihan menjadi lebih konsisten karena logika perhitungannya disimpan langsung di database. Function ini juga diterapkan pada fitur tagihan agar total tagihan dapat dihitung melalui function database.

Selain itu, sistem KosCare juga memiliki function lain, yaitu:

- `cek_status_pembayaran(status_p)`: digunakan untuk menampilkan keterangan status pembayaran.
- `status_keluhan(status_k)`: digunakan untuk menampilkan keterangan status keluhan.

---

## Trigger

Trigger digunakan untuk menjaga data agar tetap konsisten secara otomatis ketika terjadi perubahan pada tabel tertentu.

Pada sistem KosCare, trigger digunakan pada tabel `penghuni` dan `pembayaran`.

### `trg_kamar_terisi`

Trigger ini berjalan setelah data penghuni baru ditambahkan ke tabel `penghuni`.

Jika penghuni baru masuk ke suatu kamar, maka status kamar otomatis berubah menjadi:

```text
Terisi
```

### `trg_kamar_kosong`

Trigger ini berjalan setelah data penghuni dihapus dari tabel `penghuni`.

Jika data penghuni dihapus, maka status kamar otomatis berubah menjadi:

```text
Kosong
```

### `trg_tagihan_lunas`

Trigger ini berjalan setelah data pembayaran diperbarui.

Jika status verifikasi pembayaran berubah menjadi `Diterima`, maka status tagihan yang terkait otomatis berubah menjadi:

```text
Lunas
```

Dengan adanya trigger ini, hubungan data antara tabel `penghuni`, `kamar`, `pembayaran`, dan `tagihan` dapat tetap konsisten.


---

## 💾 Backup Database

Untuk menjaga keamanan dan ketersediaan data, sistem KosCare dilengkapi fitur backup database menggunakan `mysqldump`.

Backup dilakukan melalui file:

```text
backup/backup.php
```

Hasil backup akan disimpan dalam bentuk file `.sql` pada folder:

```text
backup/hasil_backup
```

Backup database pada sistem ini dilakukan dengan dua cara, yaitu:

1. Backup manual
2. Backup otomatis menggunakan Windows Task Scheduler

---

## Backup Manual

Backup manual dilakukan dengan mengakses file:

```text
backup/backup.php
```

File `backup.php` akan menjalankan perintah `mysqldump` untuk mengekspor database `db_koscare` menjadi file `.sql`.

File backup yang dihasilkan menggunakan nama dengan timestamp agar mudah ditelusuri.

Contoh nama file backup:

```text
backup_koscare_2026-06-05_22-20-14.sql
```

---

## Backup Otomatis dengan Task Scheduler

Backup otomatis dilakukan menggunakan Windows Task Scheduler.

Task Scheduler digunakan untuk menjalankan file `backup.php` secara otomatis melalui `php.exe`. Dengan cara ini, backup database dapat dilakukan secara terjadwal tanpa harus dijalankan manual.

Konfigurasi Task Scheduler yang digunakan:

- Name: `mysqlbackup`
- Trigger: Daily
- Action: Start a program
- Program/script: `D:\apps\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe`
- Add arguments: `D:\apps\laragon\www\KosCare\backup\backup.php`
- Start in: `D:\apps\laragon\www\KosCare\backup`

Backup otomatis telah diuji melalui fitur `Run` pada Task Scheduler dan berhasil menghasilkan file backup baru pada folder `backup/hasil_backup`.

Selain `backup.php`, pada folder `backup` juga terdapat file `mysqlbackup.bat` sebagai script batch backup database yang digunakan pada tahap pengujian awal. Namun, implementasi utama pada sistem KosCare menggunakan `backup.php`, sedangkan backup otomatis dijalankan melalui Task Scheduler dengan menjalankan `php.exe` dan file `backup.php`.

---

## 📄 Kode `backup.php`

```php
<?php
date_default_timezone_set('Asia/Jakarta');

$backupDir = __DIR__ . '/hasil_backup/';

if (!is_dir($backupDir)) {
    mkdir($backupDir, 0777, true);
}

$date = date('Y-m-d_H-i-s');
$backupFile = $backupDir . "backup_koscare_$date.sql";

$mysqldumpPath = "D:\\apps\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysqldump.exe";

$dbUser = "root";
$dbPass = "";
$dbName = "db_koscare";

$command = "\"$mysqldumpPath\" -u $dbUser ";

if ($dbPass != "") {
    $command .= "-p$dbPass ";
}

$command .= "$dbName --routines --triggers --events --result-file=\"$backupFile\" 2>&1";

exec($command, $output, $returnVar);

if ($returnVar === 0 && file_exists($backupFile) && filesize($backupFile) > 0) {
    echo "Backup database berhasil.<br>";
    echo "File backup tersimpan di:<br>";
    echo "<code>$backupFile</code>";
} else {
    echo "Backup database gagal.<br>";
    echo "<pre>";
    print_r($output);
    echo "</pre>";
}
?>
```