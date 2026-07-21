<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$stmt = $pdo->query('SELECT * FROM galeri ORDER BY id DESC');
$items = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Kelola Galeri</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Galeri</h1>
    <p><a href="tambah.php">Tambah Foto</a></p>
    <div class="gallery">
      <?php foreach ($items as $it): ?>
        <figure style="display:inline-block;margin:0 8px 12px;">
          <img src="../../uploads/<?=htmlspecialchars($it['filename'])?>" alt="" style="max-width:180px;display:block">
          <figcaption><?=htmlspecialchars($it['title'])?></figcaption>
          <div><a href="edit.php?id=<?=$it['id']?>">Edit</a> | <a href="hapus.php?id=<?=$it['id']?>" onclick="return confirm('Hapus?')">Hapus</a></div>
        </figure>
      <?php endforeach; ?>
    </div>
  </main>
</body>
</html>