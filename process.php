<?php
require_once __DIR__ . '/../config/db.php';
date_default_timezone_set('Asia/Jakarta');

// Ambil dan sanitasi input sederhana
$nama   = trim($_POST['nama'] ?? '');
$kelas  = trim($_POST['kelas'] ?? '');
$absen  = trim($_POST['absen'] ?? '');
$lokasi = trim($_POST['lokasi'] ?? '');
$waktu  = date('Y-m-d H:i:s');

// validasi minimal
if ($nama === '' || $kelas === '' || $lokasi === '') {
    // kembali ke form dengan pesan sederhana (bisa ditingkatkan)
    header('Location: ../public/index.php');
    exit;
}

// simpan (prepared statement)
$stmt = $conn->prepare("INSERT INTO attendance (nama, kelas, absen, lokasi, waktu) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('sssss', $nama, $kelas, $absen, $lokasi, $waktu);
$stmt->execute();
$stmt->close();

header('Location: ../admin/halaman_kedua.php');
exit;
?>
