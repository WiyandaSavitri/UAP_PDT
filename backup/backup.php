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