<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$stmt = $pdo->query('SELECT * FROM programs ORDER BY id DESC');
$programs = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Kelola Program</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Program</h1>
    <p><a href="tambah.php">Tambah Program</a></p>
    <table class="jadwal" style="width:100%;border-collapse:collapse;">
      <thead><tr><th>Judul</th><th>Tanggal</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($programs as $p): ?>
        <tr>
          <td><?=htmlspecialchars($p['title'])?></td>
          <td><?=htmlspecialchars($p['start_date'] ?? '')?> <?=!empty($p['end_date']) ? '— '.htmlspecialchars($p['end_date']) : ''?></td>
          <td><a href="edit.php?id=<?=$p['id']?>">Edit</a> | <a href="hapus.php?id=<?=$p['id']?>" onclick="return confirm('Hapus?')">Hapus</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body>
</html>