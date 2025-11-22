<?php
include 'db_connect.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM tp WHERE id=$id");
$data = $result->fetch_assoc();

// Jika data tidak ditemukan (misal ID salah), redirect ke index
if (!$data) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['title']) ?> - IFLAB</title>
</head>
<body>

    <nav class="navbar">
        <div class="nav-logo">
            <a href="index.php" style="display:flex; align-items:center;">
                <span>Informatics Laboratory</span>
            </a>
        </div>
        <ul class="nav-menu">
            <li><a href="index.php" class="nav-link">Kembali ke Home</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="card-detail">
            <h1><?= htmlspecialchars($data['title']) ?></h1>
            <span class="meta-date">Detail Informasi Tugas Pendahuluan</span>

            <div class="content-body">
                <?= htmlspecialchars($data['description']) ?>
            </div>

            <div style="margin-bottom: 30px; background: #f9f9f9; padding: 15px; border-left: 5px solid var(--accent-yellow);">
                <strong>File / Link Terkait:</strong><br>
                <a href="<?= htmlspecialchars($data['file_link']) ?>" target="_blank" style="color: var(--primary-blue); text-decoration: underline;">
                    <?= htmlspecialchars($data['file_link']) ?>
                </a>
            </div>

            <div class="btn-group">
                <a href="update.php?id=<?= $data['id'] ?>" class="btn btn-warning">Edit TP</a>
                <a href="delete.php?id=<?= $data['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus TP ini?')">Hapus</a>
                <a href="index.php" class="btn btn-outline">Kembali</a>
            </div>
        </div>
    </div>

    <footer style="background: #333; color: white; text-align: center; padding: 20px; margin-top: auto;">
        <p>&copy; 2025 Informatics Laboratory. All Rights Reserved.</p>
    </footer>

</body>
</html>