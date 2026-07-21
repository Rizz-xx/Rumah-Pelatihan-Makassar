<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'] ?? '';
  $image = null;
  if (!empty($_FILES['file']['tmp_name'])) {
    $upDir = __DIR__ . '/../../uploads/';
    if (!is_dir($upDir)) mkdir($upDir,0755,true);
    $fname = basename($_FILES['file']['name']);
    $target = $upDir . time() . '_' . $fname;
    if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
      $image = basename($target);
    }
  }
  $stmt = $pdo->prepare('INSERT INTO galeri (title, filename, caption) VALUES (:t,:f,:c)');
  $stmt->execute([':t'=>$title,':f'=>$image,':c'=>'']);
  header('Location: index.php'); exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tambah Galeri</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Tambah Galeri</h1>
    <form method="post" action="" enctype="multipart/form-data">
      <label>Judul<input name="title"></label>
      <label>File<input type="file" name="file"></label>
      <button class="btn-primary" type="submit">Unggah</button>
    </form>
  </main>
</body>
</html>