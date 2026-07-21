<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$id = $_GET['id'] ?? null;
if (!$id) {
  header('Location: index.php'); exit;
}

$stmt = $pdo->prepare('SELECT id, username, name, role FROM users WHERE id = :id');
$stmt->execute([':id'=>$id]);
$user = $stmt->fetch();
if (!$user) {
  header('Location: index.php'); exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $name = trim($_POST['name'] ?? '');
  $role = trim($_POST['role'] ?? 'admin');
  if ($username === '') {
    $error = 'Username wajib diisi.';
  } else {
    if ($password !== '') {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare('UPDATE users SET username=:u, password_hash=:p, name=:n, role=:r WHERE id=:id');
      $stmt->execute([':u'=>$username,':p'=>$hash,':n'=>$name,':r'=>$role,':id'=>$id]);
    } else {
      $stmt = $pdo->prepare('UPDATE users SET username=:u, name=:n, role=:r WHERE id=:id');
      $stmt->execute([':u'=>$username,':n'=>$name,':r'=>$role,':id'=>$id]);
    }
    header('Location: index.php'); exit;
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Pengguna</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <main class="container" style="padding:2rem;">
    <h1>Edit Pengguna</h1>
    <?php if ($error): ?>
      <div style="color:#b00020; margin-bottom:1rem;"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <form method="post" action="">
      <label>Username<input name="username" required value="<?=htmlspecialchars($_POST['username'] ?? $user['username'])?>"></label>
      <label>Password (kosongkan jika tidak ingin mengubah)<input type="password" name="password"></label>
      <label>Nama<input name="name" value="<?=htmlspecialchars($_POST['name'] ?? $user['name'])?>"></label>
      <label>Role<select name="role">
        <option value="admin" <?=($_POST['role'] ?? $user['role']) === 'admin' ? 'selected' : ''?>>Admin</option>
        <option value="editor" <?=($_POST['role'] ?? $user['role']) === 'editor' ? 'selected' : ''?>>Editor</option>
      </select></label>
      <button class="btn-primary" type="submit">Simpan</button>
    </form>
  </main>
</body>
</html>