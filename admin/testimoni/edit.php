<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$id = $_GET['id'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'] ?? '';
  $content = $_POST['content'] ?? '';
  $approved = isset($_POST['approved']) ? 1 : 0;
  if ($id) {
    $stmt = $pdo->prepare('UPDATE testimoni SET name=:n,content=:c,approved=:a WHERE id=:id');
    $stmt->execute([':n'=>$name,':c'=>$content,':a'=>$approved,':id'=>$id]);
  } else {
    $stmt = $pdo->prepare('INSERT INTO testimoni (name,content,approved) VALUES (:n,:c,:a)');
    $stmt->execute([':n'=>$name,':c'=>$content,':a'=>$approved]);
  }
  header('Location: index.php'); exit;
}

$item = null;
if ($id) {
  $stmt = $pdo->prepare('SELECT * FROM testimoni WHERE id = :id');
  $stmt->execute([':id'=>$id]);
  $item = $stmt->fetch();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Testimoni</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1><?= $id ? 'Edit' : 'Tambah' ?> Testimoni</h1>
    <form method="post" action="">
      <label>Nama<input name="name" value="<?=htmlspecialchars($item['name'] ?? '')?>"></label>
      <label>Isi<textarea name="content"><?=htmlspecialchars($item['content'] ?? '')?></textarea></label>
      <label><input type="checkbox" name="approved" <?=(!empty($item['approved']) ? 'checked' : '')?>> Disetujui</label>
      <button class="btn-primary" type="submit">Simpan</button>
    </form>
  </main>
</body>
</html>