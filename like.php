<?php
include 'auth.php';
include 'database.php';

$photo_id = $_GET['id'] ?? 0;

// Cek apakah sudah like
$stmt = $pdo->prepare("SELECT id FROM likes WHERE user_id = ? AND photo_id = ?");
$stmt->execute([$_SESSION['user_id'], $photo_id]);
$liked = $stmt->fetch();

if ($liked) {
    // Batal like
    $pdo->prepare("DELETE FROM likes WHERE user_id = ? AND photo_id = ?")->execute([$_SESSION['user_id'], $photo_id]);
} else {
    // Like
    $pdo->prepare("INSERT INTO likes (user_id, photo_id) VALUES (?, ?)")->execute([$_SESSION['user_id'], $photo_id]);
}

header("Location: dashboard.php");
exit;
?>