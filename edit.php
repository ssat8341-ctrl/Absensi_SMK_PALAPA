<?php
require_once __DIR__ . '/../config/db.php';
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: halaman_kedua.php'); exit; }

$stmt = $conn->prepare("SELECT id,nama,kelas,absen,lokasi,waktu FROM attendance WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) { header('Location: halaman_kedua.php'); exit; }
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Absensi</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <div class="page">
    <div class="center">
      <h2>Edit Absensi</h2>
      <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <table class="form-table">
          <tr><td><label>Nama</label></td><td><input name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required></td></tr>

          <tr><td><label>Kelas</label></td>
            <td>
              <select name="kelas" required>
                <option <?= $row['kelas']=='X RPL 1' ? 'selected' : '' ?>>X RPL 1</option>
                <option <?= $row['kelas']=='X RPL 2' ? 'selected' : '' ?>>X RPL 2</option>
                <option <?= $row['kelas']=='X TG' ? 'selected' : '' ?>>X TG</option>
                <option <?= $row['kelas']=='XI RPL 1' ? 'selected' : '' ?>>XI RPL 1</option>
                <option <?= $row['kelas']=='XI RPL 2' ? 'selected' : '' ?>>XI RPL 2</option>
              </select>
            </td></tr>

          <tr><td><label>Absen</label></td><td><input name="absen" value="<?= htmlspecialchars($row['absen']) ?>"></td></tr>
          <tr><td><label>Lokasi</label></td><td><input name="lokasi" value="<?= htmlspecialchars($row['lokasi']) ?>" required></td></tr>
          <tr><td><label>Waktu</label></td><td><input type="datetime-local" name="waktu" value="<?= date('Y-m-d\TH:i', strtotime($row['waktu'])) ?>" required></td></tr>

          <tr><td colspan="2" style="text-align:right;">
            <button type="submit" class="btn">Simpan</button>
            <a class="btn-ghost" href="halaman_kedua.php">Batal</a>
          </td></tr>
        </table>
      </form>
    </div>
  </div>
<script src="../assets/script.js"></script>
</body>
</html>
