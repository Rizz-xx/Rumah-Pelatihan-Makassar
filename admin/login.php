<?php
// Admin login (PDO + password_verify)
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  if ($username === '' || $password === '') {
    $error = 'Isi username dan password.';
  } else {
    $stmt = $pdo->prepare('SELECT id, username, password_hash, name, role FROM users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
      // authenticated
      $_SESSION['admin'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'name' => $user['name'],
        'role' => $user['role']
      ];
      header('Location: dashboard.php');
      exit;
    } else {
      $error = 'Username atau password salah.';
    }
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login - RPM</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <main style="min-height:100vh;display:grid;place-items:center;padding:2rem;">
    <div style="max-width:420px;width:100%;background:#fff;padding:2rem;border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,.06);">
      <h2>Masuk Admin</h2>
      <?php if (!empty($error)): ?>
        <div style="color:#b00020;margin-bottom:1rem;"><?=htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="post" action="">
        <label>Username<input name="username" required value="<?=htmlspecialchars($_POST['username'] ?? '')?>"></label>
        <label style="display:block;margin-top:.5rem;">Password<input type="password" name="password" required></label>
        <button type="submit" style="margin-top:1rem;" class="btn-primary">Masuk</button>
      </form>
      <p style="margin-top:1rem;font-size:0.9rem;color:#555;">Gunakan akun admin dari database. Untuk membuat akun, tambahkan record ke tabel `users`.</p>
    </div>
  </main>
</body>
</html>