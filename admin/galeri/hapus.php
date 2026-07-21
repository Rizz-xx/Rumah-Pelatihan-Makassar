<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$id = $_GET['id'] ?? null;
if ($id) {
	$stmt = $pdo->prepare('SELECT filename FROM galeri WHERE id = :id');
	$stmt->execute([':id'=>$id]);
	$row = $stmt->fetch();
	if ($row && !empty($row['filename'])) {
		$path = __DIR__ . '/../../uploads/' . $row['filename'];
		if (is_file($path)) @unlink($path);
	}
	$stmt = $pdo->prepare('DELETE FROM galeri WHERE id = :id');
	$stmt->execute([':id'=>$id]);
}
header('Location: index.php');
exit;
?>