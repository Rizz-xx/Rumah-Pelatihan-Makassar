<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }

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
  if ($image) {
    $stmt = $pdo->prepare('UPDATE galeri SET title=:t,filename=:f WHERE id=:id');
    $stmt->execute([':t'=>$title,':f'=>$image,':id'=>$id]);
  } else {
    $stmt = $pdo->prepare('UPDATE galeri SET title=:t WHERE id=:id');
    $stmt->execute([':t'=>$title,':id'=>$id]);
  }
  header('Location: index.php'); exit;
}

$stmt = $pdo->prepare('SELECT * FROM galeri WHERE id = :id');
$stmt->execute([':id'=>$id]);
$item = $stmt->fetch();
if (!$item) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Galeri</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Edit Galeri</h1>
    <form method="post" action="" enctype="multipart/form-data">
      <label>Judul<input name="title" value="<?=htmlspecialchars($item['title'])?>"></label>
      <label>File<input type="file" name="file"></label>
      <?php if (!empty($item['filename'])): ?>
        <div>File saat ini: <img src="../../uploads/<?=htmlspecialchars($item['filename'])?>" style="max-width:150px" alt=""></div>
      <?php endif; ?>
      <button class="btn-primary" type="submit">Simpan</button>
    </form>
  </main>
</body>
</html>