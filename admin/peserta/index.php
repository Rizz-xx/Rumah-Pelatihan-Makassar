<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$stmt = $pdo->query('SELECT p.*, pr.title as program_title FROM peserta p LEFT JOIN programs pr ON p.program_id = pr.id ORDER BY p.registered_at DESC');
$items = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Peserta</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Peserta</h1>
    <table style="width:100%;">
      <thead><tr><th>Nama</th><th>Email</th><th>Program</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?=htmlspecialchars($it['name'])?></td>
          <td><?=htmlspecialchars($it['email'])?></td>
          <td><?=htmlspecialchars($it['program_title'] ?? '')?></td>
          <td><a href="detail.php?id=<?=$it['id']?>">Detail</a> | <a href="hapus.php?id=<?=$it['id']?>" onclick="return confirm('Hapus?')">Hapus</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body>
</html>