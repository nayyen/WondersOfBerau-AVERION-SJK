<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

require_once 'config.php';

// Cek ID yang dikirim
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("location: admin_destinasi.php");
    exit;
}

$id = escape_data($conn, $_GET['id']);
$destinasi = null;

// --- Proses UPDATE/EDIT ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = escape_data($conn, $_POST['nama']);
    $deskripsi = escape_data($conn, $_POST['deskripsi']);
    $lokasi = escape_data($conn, $_POST['lokasi']);
    $gambar_url = escape_data($conn, $_POST['gambar_url']);

    $sql = "UPDATE destinasi SET nama='$nama', deskripsi='$deskripsi', lokasi='$lokasi', gambar_url='$gambar_url' WHERE id='$id'";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Destinasi berhasil diupdate.";
    } else {
        $_SESSION['error'] = "Error mengupdate: " . $conn->error;
    }
    header("location: admin_destinasi.php");
    exit;
}

// --- Ambil data destinasi untuk ditampilkan di form ---
$result = $conn->query("SELECT * FROM destinasi WHERE id='$id'");
if ($result->num_rows == 1) {
    $destinasi = $result->fetch_assoc();
} else {
    $_SESSION['error'] = "Data destinasi tidak ditemukan.";
    header("location: admin_destinasi.php");
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Destinasi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { max-width: 800px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-edit input, .form-edit textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .btn-primary { background-color: #007bff; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; }
        .btn-secondary { background-color: #6c757d; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; text-decoration: none; }
    </style>
</head>
<body>
    <div class="admin-container">
        <h2>Edit Destinasi: <?php echo htmlspecialchars($destinasi['nama']); ?></h2>
        
        <form method="POST" action="edit_destinasi.php?id=<?php echo $id; ?>" class="form-edit">
            <div class="form-group">
                <label>Nama Destinasi</label>
                <input type="text" name="nama" value="<?php echo htmlspecialchars($destinasi['nama']); ?>" required>
            </div>
            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="4" required><?php echo htmlspecialchars($destinasi['deskripsi']); ?></textarea>
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="lokasi" value="<?php echo htmlspecialchars($destinasi['lokasi']); ?>" required>
            </div>
            <div class="form-group">
                <label>URL Gambar</label>
                <input type="text" name="gambar_url" value="<?php echo htmlspecialchars($destinasi['gambar_url']); ?>" required>
            </div>
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
            <a href="admin_destinasi.php" class="btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>