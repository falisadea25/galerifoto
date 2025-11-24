<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'database.php';
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } else {
        try {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hashed]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = "Username sudah digunakan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Galeri Foto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <h1>📸 Daftar Akun</h1>
    </div>
    <div class="container">
        <div class="card">
            <h2>Buat Akun Baru</h2>
            <?php if (isset($error)): ?>
                <div class="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password (min. 6 karakter)" required>
                </div>
                <div class="form-group">
                    <button type="submit">Daftar</button>
                </div>
            </form>
            <p>Sudah punya akun? <a href="index.php">Login di sini</a></p>
        </div>
    </div>
</body>
</html>