<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $name = trim($_POST['name'] ?? '');
  $role = trim($_POST['role'] ?? 'admin');
  if ($username === '' || $password === '') {
    $error = 'Username dan password wajib diisi.';
  } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, name, role) VALUES (:u,:p,:n,:r)');
    $stmt->execute([':u'=>$username,':p'=>$hash,':n'=>$name,':r'=>$role]);
    header('Location: index.php'); exit;
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tambah Pengguna</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Tambah Pengguna</h1>
    <?php if ($error): ?>
      <div style="color:#b00020; margin-bottom:1rem;"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <form method="post" action="">
      <label>Username<input name="username" required value="<?=htmlspecialchars($_POST['username'] ?? '')?>"></label>
      <label>Password<input type="password" name="password" required></label>
      <label>Nama<input name="name" value="<?=htmlspecialchars($_POST['name'] ?? '')?>"></label>
      <label>Role<select name="role">
        <option value="admin" <?=($_POST['role'] ?? '') === 'admin' ? 'selected' : ''?>>Admin</option>
        <option value="editor" <?=($_POST['role'] ?? '') === 'editor' ? 'selected' : ''?>>Editor</option>
      </select></label>
      <button class="btn-primary" type="submit">Simpan</button>
    </form>
  </main>
</body>
</html>