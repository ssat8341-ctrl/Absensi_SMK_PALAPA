<?php require_once __DIR__ . '/../config/db.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Absensi SMK PALAPA</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <main class="page">
    <section class="form-card">
      <h1>Absensi SMK PALAPA</h1>

      <form id="attendanceForm" action="../actions/process.php" method="post" autocomplete="off">
        <table class="form-table" role="presentation">
          <tr>
            <td><label for="nama">Nama</label></td>
            <td><input id="nama" name="nama" type="text" required></td>
          </tr>

          <tr>
            <td><label for="kelas">Kelas</label></td>
            <td>
              <style>
/* Dropdown container */
.select-wrapper {
    position: relative;
    width: 100%;
    margin: 10px 0;
}

/* The select itself */
.select-wrapper select {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: 2px solid rgba(255,255,255,0.3);
    background: rgba(255,255,255,0.1);
    color: white;
    font-size: 16px;
    backdrop-filter: blur(10px);
    cursor: pointer;

    /* Smooth animation */
    transition: 0.4s ease;
}

/* Neon glowing effect on focus */
.select-wrapper select:focus {
    outline: none;
    border-color: #00eaff;
    box-shadow: 0 0 10px #00eaff;
}

/* Make dropdown items readable */
.select-wrapper select option {
    color: black;
}
</style>

<div class="select-wrapper">
    <select name="kelas" required>
        <option value="" disabled selected>— Pilih Kelas —</option>
        <option value="X RPL 1">X RPL 1</option>
        <option value="X RPL 2">X RPL 2</option>
        <option value="X TG">X TG</option>
        <option value="XI RPL 1">XI RPL 1</option>
        <option value="XI RPL 2">XI RPL 2</option>
    </select>
</div>

            </td>
          </tr>

          <tr>
            <td><label for="absen">Absen</label></td>
            <td><input type="number" name="absen" required min="1" max="99" placeholder="Nomor Absen">
            </td>
          </tr>

          <tr>
            <td><label for="lokasi">Lokasi</label></td>
            <td><input id="lokasi" name="lokasi" type="text" placeholder="mis. SMK PALAPA" required></td>
          </tr>

          <tr>
            <td colspan="2" style="text-align:right;">
              <button class="btn" type="submit">Kirim Absensi</button>
            </td>
          </tr>
        </table>
      </form>

      <div style="margin-top:12px;text-align:center">
        <a class="link" href="../admin/halaman_kedua.php">Lihat Data (Admin)</a>
      </div>
    </section>
  </main>

  <script src="../assets/script.js"></script>
</body>
</html>
