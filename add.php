<?php include 'db_connect.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah TP Baru</title>
</head>
<body>

    <nav class="navbar">
        <div class="nav-logo">
            <span>Tambahkan Tugas Pendahuluan</span>
        </div>
    </nav>

    <div class="container">
        <center><h2>Tambah Tugas Pendahuluan Baru</h2></center>

        <form action="" method="POST">
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="title" placeholder="Contoh: Modul 1 - Algoritma Pemrograman" required>
            </div>

            <div class="form-group">
                <label>Sub Judul</label>
                <input type="text" name="subtitle" placeholder="" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <textarea name="category" placeholder="" required></textarea>
            </div>

            <div class="form-group">
                <label>Tanggal Post</label>
                <textarea name="datepost" placeholder="" required></textarea>
            </div>

            <div class="form-group">
                <label>Deadline</label>
                <textarea name="deadline" placeholder="" required></textarea>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" placeholder="Tuliskan detail tugas atau pengumuman di sini..." required></textarea>
            </div>

            <button type="submit" name="submit" class="btn-submit">Simpan Data</button>
            <a href="index.php" class="btn-back">Batal & Kembali</a>
        </form>
    </div>

    <?php
    if (isset($_POST['submit'])) {
        $title = $_POST['title'];
        $subtitle = $_POST['subtitle'];
        $category = $_POST['category'];
        $datepost = $_POST['datepost'];
        $deadline = $_POST['deadline'];
        $description  = $_POST['description'];

        $stmt = $conn->prepare("INSERT INTO tp(title, subtitle, category, datepost, deadline, description) VALUES(?,?,?,?,?,?)");
        $stmt->bind_param("sss", $title, $subtitle, $category, $datepost, $deadline, $description);
        
        if($stmt->execute()){
            echo "<script>alert('Berhasil Ditambahkan!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal menambah data.');</script>";
        }
    }
    ?>

</body>
</html>