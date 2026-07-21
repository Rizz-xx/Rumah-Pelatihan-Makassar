<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'] ?? '';
  $price = $_POST['price'] ?? 0;
  $description = $_POST['description'] ?? '';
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
  if ($image) {
    $stmt = $pdo->prepare('UPDATE produk SET name=:n,price=:p,description=:d,image=:i WHERE id=:id');
    $stmt->execute([':n'=>$name,':p'=>$price,':d'=>$description,':i'=>$image,':id'=>$id]);
  } else {
    $stmt = $pdo->prepare('UPDATE produk SET name=:n,price=:p,description=:d WHERE id=:id');
    $stmt->execute([':n'=>$name,':p'=>$price,':d'=>$description,':id'=>$id]);
  }
  header('Location: index.php'); exit;
}

$stmt = $pdo->prepare('SELECT * FROM produk WHERE id = :id');
$stmt->execute([':id'=>$id]);
$item = $stmt->fetch();
if (!$item) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Produk</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Edit Produk</h1>
    <form method="post" action="" enctype="multipart/form-data">
      <label>Nama<input name="name" value="<?=htmlspecialchars($item['name'])?>" required></label>
      <label>Harga<input name="price" type="number" step="0.01" value="<?=htmlspecialchars($item['price'])?>"></label>
      <label>Deskripsi<textarea name="description"><?=htmlspecialchars($item['description'])?></textarea></label>
      <label>Gambar<input type="file" name="image"></label>
      <?php if (!empty($item['image'])): ?>
        <div>Gambar saat ini: <img src="../../uploads/<?=htmlspecialchars($item['image'])?>" alt="" style="max-width:120px"></div>
      <?php endif; ?>
      <button class="btn-primary" type="submit">Simpan</button>
    </form>
  </main>
</body>
</html>