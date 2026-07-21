<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$stmt = $pdo->query('SELECT * FROM testimoni ORDER BY id DESC');
$items = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Testimoni</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Testimoni</h1>
    <p><a href="edit.php">Tambah / Edit Testimoni</a></p>
    <table style="width:100%">
      <thead><tr><th>Nama</th><th>Isi</th><th>Disetujui</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?=htmlspecialchars($it['name'])?></td>
          <td><?=htmlspecialchars(substr($it['content'],0,120))?></td>
          <td><?= $it['approved'] ? 'Ya' : 'Tidak' ?></td>
          <td><a href="edit.php?id=<?=$it['id']?>">Edit</a> | <a href="hapus.php?id=<?=$it['id']?>" onclick="return confirm('Hapus?')">Hapus</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body>
</html>