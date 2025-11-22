<?php 
include 'db_connect.php'; 
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM tp WHERE id=$id");
$data = $result->fetch_assoc();

if(!$data) { header("Location: index.php"); exit; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit TP - IFLAB</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        :root { --primary-blue: #3D4B96; --accent-yellow: #F9CF00; --text-white: #ffffff; }
        a { text-decoration: none; color: inherit; }
        
        .navbar { background-color: var(--primary-blue); color: var(--text-white); display: flex; align-items: center; padding: 0 50px; height: 80px; }
        .nav-logo { font-size: 24px; font-weight: bold; display: flex; align-items: center; }
        .nav-logo img { height: 50px; margin-right: 15px; }
        
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); flex: 1; }
        h2 { text-align: center; color: var(--primary-blue); margin-bottom: 30px; border-bottom: 4px solid var(--accent-yellow); display: inline-block; padding-bottom: 10px; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        input[type="text"], textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
        input[type="text"]:focus, textarea:focus { border-color: var(--primary-blue); outline: none; }
        textarea { height: 150px; resize: vertical; }

        .btn-submit { background-color: var(--accent-yellow); color: var(--primary-blue); padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; transition: background 0.3s; }
        .btn-submit:hover { background-color: #e6bf00; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #777; font-size: 0.9rem; }
    </style>
</head>
<body>

    <div class="container">
        <center><h2>Edit</h2></center>

        <form method="POST">
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="title" value="<?= htmlspecialchars($data['title']) ?>" required>
            </div>

            <div class="form-group">
                <label>Sub Judul</label>
                <input type="text" name="subtitle" value="<?= htmlspecialchars($data['subtitle']) ?>" required>
            </div>

             <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="category" value="<?= htmlspecialchars($data['category']) ?>" required>
            </div>

            <div class="form-group">
                <label>Tanggal Post</label>
                <input type="text" name="datepost" value="<?= htmlspecialchars($data['datepost']) ?>" required>
            </div>

            <div class="form-group">
                <label>Deadline</label>
                <input type="text" name="deadline" value="<?= htmlspecialchars($data['deadline']) ?>" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" required><?= htmlspecialchars($data['description']) ?></textarea>
            </div>

            <button type="submit" name="update" class="btn-submit">Update Data</button>
            <a href="detail.php?id=<?= $id ?>" class="btn-back">Batal & Kembali</a>
        </form>
    </div>

    <?php
    if (isset($_POST['update'])) {
        $title = $_POST['title'];
        $subtitle = $_POST['subtitle'];
        $category = $_POST['category'];
        $datepost = $_POST['datepost'];
        $deadline = $_POST['deadline'];
        $description  = $_POST['description'];

        $stmt = $conn->prepare("UPDATE tp SET title=?, subtitle=?, category=?, datepost=?, deadline=?, description=? WHERE id=?");
        $stmt->bind_param("sssi", $title, $subtitle, $category, $datepost, $deadline, $description, $id);
        
        if($stmt->execute()){
            echo "<script>alert('Data Berhasil Diupdate!'); window.location='detail.php?id=$id';</script>";
        } else {
            echo "<script>alert('Gagal update data.');</script>";
        }
    }
    ?>

</body>
</html>