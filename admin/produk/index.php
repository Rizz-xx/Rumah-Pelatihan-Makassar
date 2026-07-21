<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$stmt = $pdo->query('SELECT * FROM produk ORDER BY id DESC');
$items = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Kelola Produk</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Produk</h1>
    <p><a href="tambah.php">Tambah Produk</a></p>
    <div class="grid">
      <?php foreach ($items as $it): ?>
        <div class="card">
          <strong><?=htmlspecialchars($it['name'])?></strong>
          <div><?=htmlspecialchars($it['price'])?></div>
          <div><a href="edit.php?id=<?=$it['id']?>">Edit</a> | <a href="hapus.php?id=<?=$it['id']?>" onclick="return confirm('Hapus?')">Hapus</a></div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>
</body>
</html>