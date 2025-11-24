<?php
include 'auth.php';
include 'database.php';

// Ambil semua foto dengan jumlah like & komentar
$stmt = $pdo->prepare("
    SELECT p.id, p.filename, p.user_id, u.username,
           (SELECT COUNT(*) FROM likes WHERE photo_id = p.id) AS like_count,
           (SELECT COUNT(*) FROM comments WHERE photo_id = p.id) AS comment_count,
           (SELECT id FROM likes WHERE photo_id = p.id AND user_id = ?) AS user_liked
    FROM photos p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.upload_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <h1>📸 Galeri Foto</h1>
        <div class="navbar-links">
            <a href="upload.php">Upload Foto</a> |
            <a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <?php if (empty($photos)): ?>
                <p>Belum ada foto. <a href="upload.php">Upload sekarang!</a></p>
            <?php else: ?>
                <div class="gallery">
    <?php foreach ($photos as $photo): ?>
    <div class="photo-card">
        <a href="comment.php?id=<?= $photo['id'] ?>">
            <img src="uploads/<?= htmlspecialchars($photo['filename']) ?>" 
                 alt="Foto oleh <?= htmlspecialchars($photo['username']) ?>" 
                 style="cursor: pointer; width:100%; height:200px; object-fit:cover; display:block;">
        </a>
        <div class="info">
            <p><strong>oleh: <?= htmlspecialchars($photo['username']) ?></strong></p>
            <div class="actions">
                <a href="like.php?id=<?= $photo['id'] ?>" class="like-btn <?= $photo['user_liked'] ? 'liked' : '' ?>">
                    ❤️ <?= $photo['like_count'] ?>
                </a>
                <a href="comment.php?id=<?= $photo['id'] ?>">💬 <?= $photo['comment_count'] ?></a>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="delete.php?id=<?= $photo['id'] ?>" 
                       onclick="return confirm('Hapus foto ini?')" 
                       style="color: #dc3545;">🗑️ Hapus</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>