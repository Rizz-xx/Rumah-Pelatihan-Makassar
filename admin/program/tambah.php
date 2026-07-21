<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'] ?? '';
  $description = $_POST['description'] ?? '';
  $start = $_POST['start_date'] ?? null;
  $end = $_POST['end_date'] ?? null;
  $price = $_POST['price'] ?? 0;
  $stmt = $pdo->prepare('INSERT INTO programs (title, description, start_date, end_date, price) VALUES (:t,:d,:s,:e,:p)');
  $stmt->execute([':t'=>$title,':d'=>$description,':s'=>$start,':e'=>$end,':p'=>$price]);
  header('Location: index.php'); exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tambah Program</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Tambah Program</h1>
    <form method="post" action="">
      <label>Judul<input name="title" required></label>
      <label>Deskripsi<textarea name="description"></textarea></label>
      <label>Mulai<input type="date" name="start_date"></label>
      <label>Selesai<input type="date" name="end_date"></label>
      <label>Harga<input name="price" type="number" step="0.01" value="0"></label>
      <button class="btn-primary" type="submit">Simpan</button>
    </form>
  </main>
</body>
</html>