<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'wondersofberau');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");

function clean_input($data)
{
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Fungsi untuk mengambil data destinasi
function get_destinasi($id = null, $limit = null)
{
    global $conn;
    $query = "SELECT * FROM destinasi WHERE status = 'aktif'";

    if ($id) {
        $query .= " AND id = " . intval($id);
    }

    $query .= " ORDER BY created_at DESC";

    if ($limit) {
        $query .= " LIMIT " . intval($limit);
    }

    $result = mysqli_query($conn, $query);

    if ($id) {
        return mysqli_fetch_assoc($result);
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// Fungsi untuk mengambil data akomodasi
function get_akomodasi($id = null, $limit = null)
{
    global $conn;
    $query = "SELECT * FROM akomodasi WHERE status = 'aktif'";

    if ($id) {
        $query .= " AND id = " . intval($id);
    }

    $query .= " ORDER BY created_at DESC";

    if ($limit) {
        $query .= " LIMIT " . intval($limit);
    }

    $result = mysqli_query($conn, $query);

    if ($id) {
        return mysqli_fetch_assoc($result);
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// Fungsi untuk mengambil data kuliner
function get_kuliner($id = null, $kategori = null, $limit = null)
{
    global $conn;
    $query = "SELECT * FROM kuliner WHERE status = 'aktif'";

    if ($id) {
        $query .= " AND id = " . intval($id);
    }

    if ($kategori) {
        $query .= " AND kategori = '" . clean_input($kategori) . "'";
    }

    $query .= " ORDER BY created_at DESC";

    if ($limit) {
        $query .= " LIMIT " . intval($limit);
    }

    $result = mysqli_query($conn, $query);

    if ($id) {
        return mysqli_fetch_assoc($result);
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// Fungsi untuk mengambil data event
function get_events($id = null, $limit = null)
{
    global $conn;
    $query = "SELECT * FROM events WHERE status = 'aktif'";

    if ($id) {
        $query .= " AND id = " . intval($id);
    }

    $query .= " ORDER BY tanggal ASC";

    if ($limit) {
        $query .= " LIMIT " . intval($limit);
    }

    $result = mysqli_query($conn, $query);

    if ($id) {
        return mysqli_fetch_assoc($result);
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// Fungsi untuk mengambil galeri foto
function get_gallery($ref_id, $ref_type)
{
    global $conn;
    $query = "SELECT * FROM gallery 
              WHERE ref_id = " . intval($ref_id) . " 
              AND ref_type = '" . clean_input($ref_type) . "' 
              ORDER BY urutan ASC";

    $result = mysqli_query($conn, $query);

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// Fungsi untuk format rupiah
function format_rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi untuk cek login admin
function is_admin_logged_in()
{
    return isset($_SESSION['admin_id']) && $_SESSION['admin_logged_in'] === true;
}

// Fungsi untuk redirect
function redirect($url)
{
    header("Location: " . $url);
    exit();
}

// Fungsi untuk upload gambar
function upload_image($file, $folder = 'general')
{
    $target_dir = "../uploads/" . $folder . "/";
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;

    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return array('success' => false, 'message' => 'File bukan gambar!');
    }

    if ($file["size"] > 5000000) {
        return array('success' => false, 'message' => 'File terlalu besar! Maksimal 5MB');
    }

    if ($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg" && $file_extension != "gif") {
        return array('success' => false, 'message' => 'Hanya file JPG, JPEG, PNG & GIF yang diizinkan!');
    }

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return array('success' => true, 'filename' => $new_filename, 'path' => 'uploads/' . $folder . '/' . $new_filename);
    } else {
        return array('success' => false, 'message' => 'Terjadi error saat upload file!');
    }
}

// Fungsi untuk hapus file gambar
function delete_image($filepath)
{
    if (file_exists('../' . $filepath)) {
        return unlink('../' . $filepath);
    }
    return false;
}

// Fungsi untuk search semua konten
function search_all($keyword)
{
    global $conn;
    $keyword = clean_input($keyword);
    $results = array(
        'destinasi' => [],
        'akomodasi' => [],
        'kuliner' => [],
        'events' => []
    );

    $query = "SELECT * FROM destinasi 
              WHERE status = 'aktif' 
              AND (nama LIKE '%$keyword%' OR deskripsi LIKE '%$keyword%' OR lokasi LIKE '%$keyword%')
              ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $results['destinasi'][] = $row;
    }

    $query = "SELECT * FROM akomodasi 
              WHERE status = 'aktif' 
              AND (nama LIKE '%$keyword%' OR deskripsi LIKE '%$keyword%' OR lokasi LIKE '%$keyword%')
              ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $results['akomodasi'][] = $row;
    }

    $query = "SELECT * FROM kuliner 
              WHERE status = 'aktif' 
              AND (nama LIKE '%$keyword%' OR deskripsi LIKE '%$keyword%' OR kategori LIKE '%$keyword%')
              ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $results['kuliner'][] = $row;
    }

    $query = "SELECT * FROM events 
              WHERE status = 'aktif' 
              AND (nama LIKE '%$keyword%' OR deskripsi LIKE '%$keyword%' OR lokasi LIKE '%$keyword%')
              ORDER BY tanggal ASC";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $results['events'][] = $row;
    }

    return $results;
}
?>