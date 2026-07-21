<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT p.*, pr.title as program_title FROM peserta p LEFT JOIN programs pr ON p.program_id = pr.id WHERE p.id = :id');
$stmt->execute([':id'=>$id]);
$it = $stmt->fetch();
if (!$it) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Detail Peserta</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Detail Peserta</h1>
    <dl>
      <dt>Nama</dt><dd><?=htmlspecialchars($it['name'])?></dd>
      <dt>Email</dt><dd><?=htmlspecialchars($it['email'])?></dd>
      <dt>Telepon</dt><dd><?=htmlspecialchars($it['phone'])?></dd>
      <dt>Program</dt><dd><?=htmlspecialchars($it['program_title'])?></dd>
      <dt>Terdaftar</dt><dd><?=htmlspecialchars($it['registered_at'])?></dd>
    </dl>
  </main>
</body>
</html>