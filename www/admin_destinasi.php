<?php
// PASTIKAN BARIS INI BENAR-BENAR ADA DI BARIS PERTAMA (Tanpa spasi di depannya)
session_start(); 

// 1. INCLUDE KONFIGURASI DAN KONEKSI DATABASE
require 'config.php'; 

// 2. FUNGSI ESCAPE DATA (Asumsi fungsi ini ada di config.php atau didefinisikan di suatu tempat)
// Jika escape_data tidak ada, pastikan untuk menggantinya dengan fungsi yang tepat,
// seperti mysqli_real_escape_string($conn, $data)

// 3. CEK AUTHENTIKASI
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php'); 
    exit;
}

// 4. LOGIKA CRUD
// Pastikan semua logika PHP yang melakukan header() berada di atas HTML!

// --- Proses CREATE / INSERT ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $nama = escape_data($conn, $_POST['nama']);
    $deskripsi = escape_data($conn, $_POST['deskripsi']);
    $lokasi = escape_data($conn, $_POST['lokasi']);
    $gambar_url = escape_data($conn, $_POST['gambar_url']);
    
    // PERHATIAN: PENGGUNAAN prepared statements sangat dianjurkan untuk mencegah SQL Injection
    $sql = "INSERT INTO destinasi (nama, deskripsi, lokasi, gambar_url) VALUES ('$nama', '$deskripsi', '$lokasi', '$gambar_url')";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Destinasi berhasil ditambahkan.";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }
    header("location: admin_destinasi.php");
    exit;
}

// --- Proses DELETE ---
if (isset($_GET['delete_id']) && !empty($_GET['delete_id'])) {
    $id = escape_data($conn, $_GET['delete_id']);
    
    // PERHATIAN: PENGGUNAAN prepared statements sangat dianjurkan untuk mencegah SQL Injection
    $sql = "DELETE FROM destinasi WHERE id='$id'";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Destinasi berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Error menghapus: " . $conn->error;
    }
    header("location: admin_destinasi.php");
    exit;
}

// --- Proses READ / TAMPILKAN DATA ---
// Data ini akan digunakan di bagian HTML
$destinasi_data = $conn->query("SELECT * FROM destinasi ORDER BY id DESC");

// 5. PENUTUPAN KONEKSI (DIPINDAHKAN ke paling akhir file PHP)
// Koneksi ditutup setelah semua query (termasuk $destinasi_data) berhasil dieksekusi.
// Kita tidak akan menutupnya sekarang, tapi di akhir block HTML.
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Destinasi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS Sederhana untuk Admin */
        body { background-color: #f4f7f9; }
        .admin-container { max-width: 1200px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h1, h2, h3 { color: #333; }
        h2 { border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 0.9em; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; vertical-align: top; }
        th { background-color: #007bff; color: white; }
        td:nth-child(1), th:nth-child(1) { width: 5%; }
        td:nth-child(5), th:nth-child(5) { width: 15%; }
        .btn-action { padding: 8px 15px; margin: 3px; text-decoration: none; border-radius: 5px; display: inline-block; transition: background-color 0.3s; font-size: 0.9em; }
        .btn-primary { background-color: #007bff; color: white; }
        .btn-danger { background-color: #dc3545; color: white; }
        .btn-success { background-color: #28a745; color: white; }
        .btn-primary:hover { background-color: #0056b3; }
        .btn-danger:hover { background-color: #c82333; }
        .btn-success:hover { background-color: #1e7e34; }
        .form-add input, .form-add textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; font-weight: bold; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .logout { float: right; margin-top: -5px; }
        .form-add { border: 1px solid #eee; padding: 20px; border-radius: 5px; background: #f9f9f9; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="admin-container">
        <a href="logout.php" class="btn-action btn-danger logout">Logout</a>
        <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
        <h2>Kelola Destinasi Wisata</h2>
        
        <?php
        // Tampilkan pesan sukses atau error
        if (isset($_SESSION['message'])) {
            echo '<div class="alert alert-success">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <h3>Tambah Destinasi Baru</h3>
        <form method="POST" action="admin_destinasi.php" class="form-add">
            <input type="hidden" name="action" value="add">
            <input type="text" name="nama" placeholder="Nama Destinasi" required>
            <textarea name="deskripsi" placeholder="Deskripsi Singkat" required></textarea>
            <input type="text" name="lokasi" placeholder="Lokasi (misal: Pulau Derawan)" required>
            <input type="text" name="gambar_url" placeholder="URL Gambar (misal: https://via.placeholder.com/...)" required>
            <button type="submit" class="btn-action btn-success">Tambah Destinasi</button>
        </form>

        <h3>Daftar Destinasi</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($destinasi_data->num_rows > 0) {
                    while($row = $destinasi_data->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                        echo "<td>" . htmlspecialchars(substr($row['deskripsi'], 0, 100)) . "...</td>";
                        echo "<td>" . htmlspecialchars($row['lokasi']) . "</td>";
                        echo "<td>";
                        echo "<a href='edit_destinasi.php?id=" . $row['id'] . "' class='btn-action btn-primary'>Edit</a>";
                        // PENTING: Gunakan confirm() agar user tidak terkejut
                        echo "<a href='admin_destinasi.php?delete_id=" . $row['id'] . "' class='btn-action btn-danger' onclick='return confirm(\"Yakin ingin menghapus destinasi " . htmlspecialchars($row['nama']) . "?\")'>Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Belum ada data destinasi.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
// TUTUP KONEKSI DI SINI, SETELAH SEMUA PROSES DATABASE SELESAI
$conn->close();
?>