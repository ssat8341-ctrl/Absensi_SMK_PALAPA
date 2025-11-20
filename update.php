<?php
require_once __DIR__ . '/../config/db.php';

$id = intval($_POST['id'] ?? 0);
$nama = trim($_POST['nama'] ?? '');
$kelas = trim($_POST['kelas'] ?? '');
$absen = trim($_POST['absen'] ?? '');
$lokasi = trim($_POST['lokasi'] ?? '');
$waktu = trim($_POST['waktu'] ?? '');

if ($id <= 0 || $nama === '' || $kelas === '' || $lokasi === '' || $waktu === '') {
    header('Location: halaman_kedua.php');
    exit;
}

$stmt = $conn->prepare("UPDATE attendance SET nama=?, kelas=?, absen=?, lokasi=?, waktu=? WHERE id=?");
$stmt->bind_param('sssssi', $nama, $kelas, $absen, $lokasi, $waktu, $id);
$stmt->execute();
$stmt->close();

header('Location: halaman_kedua.php');
exit;
