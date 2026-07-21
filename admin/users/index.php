<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$stmt = $pdo->query('SELECT id, username, name, role, created_at FROM users ORDER BY id DESC');
$users = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Kelola Pengguna</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Kelola Pengguna</h1>
    <p><a href="tambah.php">Tambah Pengguna Baru</a></p>
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr>
          <th>Username</th>
          <th>Nama</th>
          <th>Role</th>
          <th>Dibuat</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($users as $user): ?>
        <tr>
          <td><?=htmlspecialchars($user['username'])?></td>
          <td><?=htmlspecialchars($user['name'])?></td>
          <td><?=htmlspecialchars($user['role'])?></td>
          <td><?=htmlspecialchars($user['created_at'])?></td>
          <td>
            <a href="edit.php?id=<?=$user['id']?>">Edit</a> |
            <a href="hapus.php?id=<?=$user['id']?>" onclick="return confirm('Hapus pengguna ini?')">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body>
</html>