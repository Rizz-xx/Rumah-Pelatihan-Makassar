<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
if (empty($_SESSION['admin'])) {
  header('Location: login.php');
  exit;
}
$admin = $_SESSION['admin'];

// get some counts
$counts = [];
$tables = ['programs','produk','galeri','peserta','testimoni','users'];
foreach ($tables as $t) {
  try {
    $stmt = $pdo->query("SELECT COUNT(*) as c FROM `".str_replace('`','',$t)."`");
    $row = $stmt->fetch();
    $counts[$t] = $row ? (int)$row['c'] : 0;
  } catch (Exception $e) {
    $counts[$t] = 0;
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - RPM Admin</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <header style="padding:1rem 2rem;background:var(--color-canvas);border-bottom:1px solid rgba(0,0,0,.04);">
    <div class="container" style="display:flex;justify-content:space-between;align-items:center;">
      <div><strong>Admin Dashboard</strong></div>
      <div>Halo, <?=htmlspecialchars($admin['username'])?> · <a href="logout.php">Logout</a></div>
    </div>
  </header>
  <main class="container" style="padding:2rem;">
    <h1>Ringkasan</h1>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;">
      <div class="card">Programs: <strong><?=$counts['programs']?></strong></div>
      <div class="card">Produk: <strong><?=$counts['produk']?></strong></div>
      <div class="card">Galeri: <strong><?=$counts['galeri']?></strong></div>
      <div class="card">Peserta: <strong><?=$counts['peserta']?></strong></div>
      <div class="card">Testimoni: <strong><?=$counts['testimoni']?></strong></div>
      <div class="card">Users: <strong><?=$counts['users']?></strong></div>
    </div>
    <p style="margin-top:1rem;">Navigasi cepat:</p>
    <ul>
      <li><a href="program/index.php">Kelola Program</a></li>
      <li><a href="produk/index.php">Kelola Produk</a></li>
      <li><a href="galeri/index.php">Kelola Galeri</a></li>
      <li><a href="peserta/index.php">Kelola Peserta</a></li>
      <li><a href="testimoni/index.php">Kelola Testimoni</a></li>
      <li><a href="users/index.php">Kelola Pengguna</a></li>
    </ul>
  </main>
</body>
</html>