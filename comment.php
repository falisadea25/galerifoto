<?php
include 'auth.php';
include 'database.php';

$photo_id = $_GET['id'] ?? 0;
if (!$photo_id) {
    die("Foto tidak ditemukan.");
}

// Ambil data foto
$photoStmt = $pdo->prepare("SELECT filename FROM photos WHERE id = ?");
$photoStmt->execute([$photo_id]);
$photo = $photoStmt->fetch();
if (!$photo) {
    die("Foto tidak ditemukan.");
}

// Ambil komentar
$commentStmt = $pdo->prepare("
    SELECT c.content, c.comment_at, u.username
    FROM comments c
    JOIN users u ON c.user_id = u.id
    WHERE c.photo_id = ?
    ORDER BY c.comment_at DESC
");
$commentStmt->execute([$photo_id]);
$comments = $commentStmt->fetchAll();

// Kirim komentar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['content']);
    if (!empty($content)) {
        $ins = $pdo->prepare("INSERT INTO comments (user_id, photo_id, content) VALUES (?, ?, ?)");
        $ins->execute([$_SESSION['user_id'], $photo_id, $content]);
        header("Location: comment.php?id=$photo_id");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komentar - Galeri Foto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <h1>💬 Komentar Foto</h1>
        <div class="navbar-links">
            <a href="dashboard.php">Kembali ke Galeri</a> |
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="card">
            <h2>Lihat & Beri Komentar</h2>
            <img src="uploads/<?= htmlspecialchars($photo['filename']) ?>" alt="Foto" style="max-width:100%; height:auto; border-radius:8px;">
            <br><br>

            <form method="POST">
                <div class="form-group">
                    <textarea name="content" placeholder="Tulis komentar Anda..." rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <button type="submit">Kirim Komentar</button>
                </div>
            </form>

            <h3>Komentar (<?= count($comments) ?>):</h3>
            <?php if (empty($comments)): ?>
                <p>Belum ada komentar.</p>
            <?php else: ?>
                <?php foreach ($comments as $c): ?>
                <div class="comment">
                    <strong><?= htmlspecialchars($c['username']) ?>:</strong>
                    <?= htmlspecialchars($c['content']) ?>
                    <small><?= $c['comment_at'] ?></small>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>