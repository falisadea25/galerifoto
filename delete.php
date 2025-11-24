<?php
include 'includes/auth.php';
if ($_SESSION['role'] !== 'admin') die("Akses ditolak!");

include 'config/database.php';
$id = $_GET['id'] ?? 0;

// Hapus file fisik
$stmt = $pdo->prepare("SELECT filename FROM photos WHERE id = ?");
$stmt->execute([$id]);
$file = $stmt->fetch();
if ($file) {
    unlink("uploads/" . $file['filename']);
}

// Hapus dari DB
$pdo->prepare("DELETE FROM photos WHERE id = ?")->execute([$id]);
header("Location: dashboard.php");
exit;
?>