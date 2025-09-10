<?php
// Koneksi ke database
$host = 'localhost';
$user = 'root';
$pass = ''; 
$db   = 'testdb';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die("Gagal koneksi DB: " . $mysqli->connect_error);
}

// Ambil input pencarian
$nama   = $_GET['nama']   ?? '';
$alamat = $_GET['alamat'] ?? '';
$hobi   = $_GET['hobi']   ?? '';

// Query dasar
$sql = "
    SELECT 
        p.id,
        p.nama,
        COALESCE(p.alamat, '') AS alamat,
        COALESCE(GROUP_CONCAT(h.hobi ORDER BY h.hobi SEPARATOR ', '), '') AS hobi_list
    FROM person p
    LEFT JOIN hobi h ON h.person_id = p.id
";

// Tambah kondisi pencarian
$where = [];
if ($nama !== '')   $where[] = "p.nama LIKE ?";
if ($alamat !== '') $where[] = "p.alamat LIKE ?";
if ($hobi !== '')   $where[] = "EXISTS (SELECT 1 FROM hobi hh WHERE hh.person_id=p.id AND hh.hobi LIKE ?)";

if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " GROUP BY p.id, p.nama, p.alamat
          ORDER BY p.nama ASC";

// Siapkan statement
$stmt = $mysqli->prepare($sql);

// Binding parameter
$params = [];
if ($nama !== '')   $params[] = "%$nama%";
if ($alamat !== '') $params[] = "%$alamat%";
if ($hobi !== '')   $params[] = "%$hobi%";

if ($params) {
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>SOAL 3 - Person & Hobi</title>
<style>
  table { border-collapse: collapse; width: 700px; margin-bottom: 20px }
  th, td { border: 1px solid #333; padding: 8px; }
  th { background: #eee; }
  .form-box { border: 1px solid #666; padding: 12px; width: 350px; }
  .label { display:inline-block; width:70px; }
</style>
</head>
<body>

<h2>Daftar Person & Hobi</h2>

<table>
  <tr>
    <th>Nama</th>
    <th>Alamat</th>
    <th>Hobi</th>
  </tr>
  <?php if ($result->num_rows === 0): ?>
    <tr><td colspan="3">Tidak ada data ditemukan.</td></tr>
  <?php else: ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($row['alamat'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($row['hobi_list'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
      </tr>
    <?php endwhile; ?>
  <?php endif; ?>
</table>

<div class="form-box">
  <form method="get">
    <div>
      <span class="label">Nama:</span>
      <input type="text" name="nama" value="<?= htmlspecialchars($nama ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div>
      <span class="label">Alamat:</span>
      <input type="text" name="alamat" value="<?= htmlspecialchars($alamat ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div>
      <span class="label">Hobi:</span>
      <input type="text" name="hobi" value="<?= htmlspecialchars($hobi ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div style="margin-top:8px">
      <button type="submit">SEARCH</button>
      <a href="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>">RESET</a>
    </div>
  </form>
</div>

</body>
</html>
