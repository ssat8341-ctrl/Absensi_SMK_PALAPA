<?php
// admin/halaman_kedua.php
require_once __DIR__ . '/../config/db.php';
date_default_timezone_set('Asia/Jakarta');

// detect table name (attendance or absensi)
$tableName = null;
$check = $conn->query("SHOW TABLES LIKE 'attendance'");
if ($check && $check->num_rows > 0) $tableName = 'attendance';
else {
    $check2 = $conn->query("SHOW TABLES LIKE 'absensi'");
    if ($check2 && $check2->num_rows > 0) $tableName = 'absensi';
}
if (!$tableName) {
    echo "<h2 style='color:#fff;padding:20px'>Error: tabel 'attendance' atau 'absensi' tidak ditemukan.</h2>";
    exit;
}

$kelas_list = ["X RPL 1", "X RPL 2", "X TG", "XI RPL 1", "XI RPL 2"];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Halaman Kedua - Data Absensi</title>

<style>
/* page + animated RGB background */
:root{--glass:rgba(255,255,255,0.06);--muted:rgba(255,255,255,0.8)}
*{box-sizing:border-box;font-family:Inter,Arial,Helvetica,sans-serif}
body {
    margin: 0;
    min-height: 100vh;
    color: #fff;

    background: linear-gradient(
        135deg,
        #3a0ca3,
        #7209b7,
        #560bad,
        #4cc9f0,
        #4361ee,
        #4895ef,
        #7209b7,
        #3f37c9,
        #4361ee,
        #4cc9f0
    );

    background-size: 1800% 1800%;
    animation: purpleBlueRGB 18s ease infinite;
}

@keyframes purpleBlueRGB {
    0%   { background-position: 0% 50%; }
    25%  { background-position: 50% 100%; }
    50%  { background-position: 100% 50%; }
    75%  { background-position: 50% 0%; }
    100% { background-position: 0% 50%; }
}


@keyframes smoothRGB {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}


@keyframes gradientShift{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}

/* layout */
.container{width:95%;max-width:1200px;margin:28px auto}
.header{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
.header h1{font-size:22px;margin:0}
.back-btn{padding:10px 14px;border-radius:10px;text-decoration:none;background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.18)}

/* grid */
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(380px,1fr));gap:20px}

/* card */
.card{background:linear-gradient(180deg,rgba(255,255,255,0.04),rgba(255,255,255,0.02));border:1px solid rgba(255,255,255,0.12);padding:14px;border-radius:14px;backdrop-filter:blur(8px);box-shadow:0 10px 30px rgba(0,0,0,0.25)}
.card h2{text-align:center;margin:0 0 10px}

/* table */
.table{width:100%;border-collapse:collapse;font-size:14px;table-layout:fixed}
.table thead th{padding:10px;background:rgba(255,255,255,0.06);border-bottom:1px solid rgba(255,255,255,0.08);text-align:center}
.table tbody td{padding:8px;text-align:center;border-bottom:1px solid rgba(255,255,255,0.03);word-wrap:break-word;color:#fff}
.table tbody tr:last-child td{border-bottom:none}

/* force widths so Status and Aksi never collide */
.table thead th.status-col, .table tbody td.status-col { width:120px; }
.table thead th.aksi-col, .table tbody td.aksi-col { width:150px; }

/* status badge */
.badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 13px;
}

/* Badge Masuk (Hijau neon & icon check) */
.badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 13px;
    backdrop-filter: blur(10px);
}

/* Masuk */
.badge.masuk {
    background: rgba(0, 255, 140, 0.35);
    color: #004d2b;
    border: 1px solid rgba(0, 255, 170, 0.4);
}

/* Tidak Masuk */
.badge.tidak {
    background: rgba(255, 110, 110, 0.35);
    color: #7a0000;
    border: 1px solid rgba(255, 40, 40, 0.4);
}

/* Icon */
.badge-icon {
    font-size: 15px;
    font-weight: bold;
}


.badge.masuk{$statusHtml = '<span class="badge masuk"><span class="badge-icon">✔</span> Masuk</span>'}
.badge.tidak{$statusHtml = '<span class="badge tidak"><span class="badge-icon">✖</span> Tidak Masuk</span>'}

/* action buttons wrapper + buttons */
.action-wrap{display:flex;gap:8px;justify-content:center;align-items:center}
.btn{padding:6px 10px;border-radius:8px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;white-space:nowrap;border:1px solid transparent;transition:all .12s}
.btn-edit{background:rgba(0,255,255,0.18);color:#000;border-color:rgba(0,255,255,0.25)}
.btn-edit:hover{background:rgba(0,255,255,1);box-shadow:0 6px 18px rgba(0,255,255,0.12)}
.btn-delete{background:rgba(255,80,80,0.18);color:#fff;border-color:rgba(255,80,80,0.28)}
.btn-delete:hover{background:rgba(255,80,80,1);box-shadow:0 6px 18px rgba(255,80,80,0.12)}

/* responsive tweak */
@media(max-width:520px){ .table thead th, .table tbody td{font-size:13px;padding:8px} .header h1{font-size:18px} .table thead th.aksi-col,.table tbody td.aksi-col{width:120px} }
</style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Rekap Absensi — Per Kelas</h1>
      <a class="back-btn" href="../public/index.php">← Form Absensi</a>
    </div>

    <div class="grid">
      <?php
      foreach ($kelas_list as $kelas) {
          echo '<div class="card">';
          echo '<h2>' . htmlspecialchars($kelas) . '</h2>';

          // prepared statement per kelas
          $sql = "SELECT id,nama,absen,lokasi,waktu FROM `{$tableName}` WHERE kelas = ? ORDER BY waktu DESC";
          $stmt = $conn->prepare($sql);
          if (!$stmt) {
              echo '<p style="color:#ffd;">Query gagal disiapkan.</p></div>';
              continue;
          }
          $stmt->bind_param('s', $kelas);
          $stmt->execute();
          $res = $stmt->get_result();

          echo '<table class="table">';
          echo '<thead><tr><th>Nama</th><th>Absen</th><th>Lokasi</th><th>Waktu</th><th class="status-col">Status</th><th class="aksi-col">Aksi</th></tr></thead>';
          echo '<tbody>';

          if ($res->num_rows === 0) {
              echo '<tr><td colspan="6" style="padding:14px;color:rgba(255,255,255,0.75)">Tidak ada data</td></tr>';
          } else {
              while ($row = $res->fetch_assoc()) {
                  $id = (int)$row['id'];
                  $nama = htmlspecialchars($row['nama']);
                  $absen = htmlspecialchars($row['absen']);
                  $lokasi = htmlspecialchars($row['lokasi']);
                  $waktu = htmlspecialchars($row['waktu']);

                  // determine status: lokasi == SMK PALAPA and waktu between 05:00 and 07:00
                  $timeOnly = date('H:i:s', strtotime($row['waktu']));
                  $start = '05:00:00'; $end = '07:00:00';
                  if ($row['lokasi'] === 'SMK PALAPA' && $timeOnly >= $start && $timeOnly <= $end) {
                      $statusHtml = '<span class="badge masuk">Masuk</span>';
                  } else {
                      $statusHtml = '<span class="badge tidak">Tidak Masuk</span>';
                  }

                  echo '<tr>';
                  echo "<td>{$nama}</td>";
                  echo "<td>{$absen}</td>";
                  echo "<td>{$lokasi}</td>";
                  echo "<td>{$waktu}</td>";
                  echo "<td class='status-col'>{$statusHtml}</td>";
                  echo "<td class='aksi-col'><div class='action-wrap'>";
                  echo "<a class='btn btn-edit' href='edit.php?id={$id}'>Edit</a>";
                  echo "<a class='btn btn-delete' href='delete.php?id={$id}' onclick=\"return confirm('Hapus data ini?')\">Hapus</a>";
                  echo "</div></td>";
                  echo '</tr>';
              }
          }

          echo '</tbody></table>';
          $stmt->close();
          echo '</div>'; // card
      }
      ?>
    </div> <!-- grid -->
  </div> <!-- container -->
</body>
</html>
