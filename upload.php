<?php
include 'auth.php';
include 'database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        $error = "Tidak ada file yang diupload.";
    } else {
        $file = $_FILES['photo'];
        $original_name = $file['name'];
        $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed)) {
            $error = "Format file tidak diizinkan. Gunakan JPG, PNG, atau GIF.";
        } else {
            $safe_name = preg_replace('/[^a-zA-Z0-9._-]/', '_', $original_name);
            $filename = uniqid() . '_' . $safe_name;
            $target_file = $target_dir . $filename;

            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $description = trim($_POST['description'] ?? '');
            $stmt = $pdo->prepare("INSERT INTO photos (user_id, filename, description) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $filename, $description]);
                header('Location: dashboard.php?upload=success');
                exit;
            } else {
                $error = "Gagal menyimpan file. Pastikan folder 'uploads' tersedia.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Foto - Galeri Foto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <h1>📸 Upload Foto</h1>
        <div class="navbar-links">
            <a href="dashboard.php">Kembali ke Galeri</a> |
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="card">
            <h2>Unggah Foto Baru</h2>
            <?php if ($error): ?>
                <div class="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <input type="file" name="photo" accept="image/*" required>
    </div>
    <div class="form-group">
        <textarea name="description" placeholder="Tambahkan deskripsi (opsional)" rows="3"></textarea>
    </div>
    <div class="form-group">
        <button type="submit">Upload Foto</button>
    </div>
</form>
        </div>
    </div>
</body>
</html>