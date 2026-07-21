<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';
if (empty($_SESSION['admin'])) header('Location: ../login.php');

$id = $_GET['id'] ?? null;
if ($id) {
	// optionally remove image file
	$stmt = $pdo->prepare('SELECT image FROM produk WHERE id = :id');
	$stmt->execute([':id'=>$id]);
	$row = $stmt->fetch();
	if ($row && !empty($row['image'])) {
		$path = __DIR__ . '/../../uploads/' . $row['image'];
		if (is_file($path)) @unlink($path);
	}
	$stmt = $pdo->prepare('DELETE FROM produk WHERE id = :id');
	$stmt->execute([':id' => $id]);
}
header('Location: index.php');
exit;
?>