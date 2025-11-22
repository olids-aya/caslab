<?php include 'db_connect.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informatics Laboratory</title>
</head>
<body>

   <nav class="navbar">
        <div class="nav-logo">
            <img src="assets/img/logo.png" alt="Logo" onerror="this.style.display='none'"> 
            <span>Informatics Laboratory</span>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="#" class="nav-link">Tentang IFLAB ▾</a>
                <div class="dropdown-content">
                    <a href="#">Sumber Daya</a>
                    <a href="#">Kegiatan dan Foto</a>
                    <a href="#">Organisasi</a>
                    <a href="#">Sejarah</a>
                </div>
            </li>
            
            <li class="nav-item">
                <a href="#" class="nav-link">Layanan ▾</a>
                <div class="dropdown-content">
                    <a href="#">Jadwal</a>
                    <a href="#">Nilai</a>
                </div>
            </li>
            
            <li class="nav-item"><a href="#pengumuman" class="nav-link">Pengumuman & Informasi</a></li>

            <li class="nav-item">
                <a href="#" class="nav-link">Member ▾</a>
                <div class="dropdown-content">
                    <a href="#">Kaur dan Laboran</a>
                    <a href="#">Asisten Laboratorium</a>
                    <a href="#">Asisten Praktikum</a>
                </div>
            </li>
        </ul>
    </nav>

    <header class="hero">
        <h1>Selamat Datang di Website Informatics Lab</h1>
        <a href="#pengumuman" class="btn-cta">Lihat Pengumuman Terbaru</a>
    </header>

    <section id="pengumuman" class="section-container">
        <div class="section-title">
            <h2>Pengumuman & Informasi</h2>
            <hr>
            <p>Daftar Tugas Pendahuluan dan Informasi Praktikum Terbaru</p>
        </div>

        <div class="admin-actions">
            <a href="add.php" class="btn-add">+ Tambah</a>
        </div>

        <div class="grid">
            <?php
            $result = $conn->query("SELECT * FROM tp ORDER BY id DESC");
            
            if ($result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
                    $desc_short = substr($row['description'], 0, 100) . (strlen($row['description']) > 100 ? "..." : "");
            ?>
                <div class="card">
                    <div class="card-header">
                        TP / Tugas
                    </div>
                    <div class="card-body">
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <p><?= htmlspecialchars($desc_short) ?></p>
                    </div>
                    <div class="card-footer">
                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn-small">Lihat Detail</a>
                    </div>
                </div>
            <?php 
                endwhile; 
            else:
            ?>
                <p style="grid-column: 1/-1; text-align: center;">Belum ada pengumuman</p>
            <?php endif; ?>
        </div>
    </section>

    <footer style="background: #333; color: white; text-align: center; padding: 20px; margin-top: 50px;">
        <p>&copy; 2025 Informatics Laboratory. All Rights Reserved.</p>
    </footer>

</body>
</html>