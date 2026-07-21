<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'] ?? '';
  $price = $_POST['price'] ?? 0;
  $description = $_POST['description'] ?? '';
  // handle image
  $image = null;
  if (!empty($_FILES['image']['tmp_name'])) {
    $upDir = __DIR__ . '/../../uploads/';
    if (!is_dir($upDir)) mkdir($upDir,0755,true);
    $fname = basename($_FILES['image']['name']);
    $target = $upDir . time() . '_' . $fname;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
      $image = basename($target);
    }
  }
  $stmt = $pdo->prepare('INSERT INTO produk (name, description, price, image) VALUES (:n,:d,:p,:i)');
  $stmt->execute([':n'=>$name,':d'=>$description,':p'=>$price,':i'=>$image]);
  header('Location: index.php'); exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tambah Produk</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Tambah Produk</h1>
    <form method="post" action="" enctype="multipart/form-data">
      <label>Nama<input name="name" required></label>
      <label>Harga<input name="price" type="number" step="0.01" value="0"></label>
      <label>Deskripsi<textarea name="description"></textarea></label>
      <label>Gambar<input type="file" name="image"></label>
      <button class="btn-primary" type="submit">Simpan</button>
    </form>
  </main>
</body>
</html>