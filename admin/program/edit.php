<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'] ?? '';
  $description = $_POST['description'] ?? '';
  $start = $_POST['start_date'] ?? null;
  $end = $_POST['end_date'] ?? null;
  $price = $_POST['price'] ?? 0;
  $stmt = $pdo->prepare('UPDATE programs SET title=:t,description=:d,start_date=:s,end_date=:e,price=:p WHERE id=:id');
  $stmt->execute([':t'=>$title,':d'=>$description,':s'=>$start,':e'=>$end,':p'=>$price,':id'=>$id]);
  header('Location: index.php'); exit;
}

$stmt = $pdo->prepare('SELECT * FROM programs WHERE id = :id');
$stmt->execute([':id'=>$id]);
$program = $stmt->fetch();
if (!$program) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Program</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Edit Program</h1>
    <form method="post" action="">
      <label>Judul<input name="title" value="<?=htmlspecialchars($program['title'])?>" required></label>
      <label>Deskripsi<textarea name="description"><?=htmlspecialchars($program['description'])?></textarea></label>
      <label>Mulai<input type="date" name="start_date" value="<?=htmlspecialchars($program['start_date'])?>"></label>
      <label>Selesai<input type="date" name="end_date" value="<?=htmlspecialchars($program['end_date'])?>"></label>
      <label>Harga<input name="price" type="number" step="0.01" value="<?=htmlspecialchars($program['price'])?>"></label>
      <button class="btn-primary" type="submit">Simpan</button>
    </form>
  </main>
</body>
</html>