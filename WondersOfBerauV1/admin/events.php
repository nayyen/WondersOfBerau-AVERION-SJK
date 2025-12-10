<?php
require_once 'auth.php';
require_admin();

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM events WHERE id = $id");
    $_SESSION['success_message'] = "Event berhasil dihapus!";
    redirect('events.php');
}

if (isset($_GET['action']) && $_GET['action'] == 'toggle' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = mysqli_query($conn, "SELECT status FROM events WHERE id = $id");
    $data = mysqli_fetch_assoc($query);
    $new_status = ($data['status'] == 'aktif') ? 'nonaktif' : 'aktif';
    mysqli_query($conn, "UPDATE events SET status = '$new_status' WHERE id = $id");
    $_SESSION['success_message'] = "Status event berhasil diubah!";
    redirect('events.php');
}

$where = [];
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'tanggal';
$order = isset($_GET['order']) ? $_GET['order'] : 'ASC';

if (!empty($search)) {
    $where[] = "(nama LIKE '%$search%' OR lokasi LIKE '%$search%')";
}

if (!empty($status_filter)) {
    $where[] = "status = '$status_filter'";
}

$where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
$query = "SELECT * FROM events $where_sql ORDER BY $sort $order";
$result = mysqli_query($conn, $query);

function sortUrl($column)
{
    global $sort, $order, $search, $status_filter;
    $newOrder = ($sort == $column && $order == 'ASC') ? 'DESC' : 'ASC';
    $params = [
        'sort' => $column,
        'order' => $newOrder
    ];
    if (!empty($search))
        $params['search'] = $search;
    if (!empty($status_filter))
        $params['status'] = $status_filter;
    return '?' . http_build_query($params);
}

function sortIcon($column)
{
    global $sort, $order;
    if ($sort != $column)
        return '<i class="fas fa-sort"></i>';
    return $order == 'ASC' ? '<i class="fas fa-sort-up"></i>' : '<i class="fas fa-sort-down"></i>';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Event - Admin</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>

        <div class="admin-content">
            <div class="admin-header">
                <h1>Kelola Event & Festival</h1>
                <a href="events-form.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Event</a>
            </div>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['success_message'];
                    unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>

            <div class="filter-section">
                <form method="GET" class="filter-form">
                    <div class="filter-group">
                        <input type="text" name="search" placeholder="Cari event atau lokasi..."
                            value="<?php echo htmlspecialchars($search); ?>" class="filter-input">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
                        <a href="events.php" class="btn btn-secondary"><i class="fas fa-redo"></i> Reset</a>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><a href="<?php echo sortUrl('id'); ?>" class="sort-link">ID
                                    <?php echo sortIcon('id'); ?></a></th>
                            <th>Gambar</th>
                            <th><a href="<?php echo sortUrl('nama'); ?>" class="sort-link">Nama Event
                                    <?php echo sortIcon('nama'); ?></a></th>
                            <th><a href="<?php echo sortUrl('tanggal'); ?>" class="sort-link">Tanggal
                                    <?php echo sortIcon('tanggal'); ?></a></th>
                            <th><a href="<?php echo sortUrl('lokasi'); ?>" class="sort-link">Lokasi
                                    <?php echo sortIcon('lokasi'); ?></a></th>
                            <th><a href="<?php echo sortUrl('status'); ?>" class="sort-link">Status
                                    <?php echo sortIcon('status'); ?></a></th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td>
                                    <?php if (!empty($row['gambar_utama'])): ?>
                                        <img src="<?php echo '../' . htmlspecialchars($row['gambar_utama']); ?>"
                                            alt="<?php echo htmlspecialchars($row['nama']); ?>"
                                            style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/60x40.png?text=No+Img" alt="No Image"
                                            style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td>
                                    <span class="event-date-badge">
                                        <?php echo $row['hari'] . ' ' . $row['bulan']; ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                <td>
                                    <span
                                        class="badge badge-<?php echo $row['status'] == 'aktif' ? 'success' : 'danger'; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td class="action-buttons">
                                    <a href="gallery.php?ref_id=<?php echo $row['id']; ?>&ref_type=event"
                                        class="btn btn-sm btn-success" title="Kelola Galeri"><i
                                            class="fas fa-images"></i></a>
                                    <a href="events-form.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info"><i
                                            class="fas fa-edit"></i></a>
                                    <a href="?action=toggle&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning"
                                        onclick="return confirm('Ubah status?')"><i class="fas fa-toggle-on"></i></a>
                                    <a href="?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>