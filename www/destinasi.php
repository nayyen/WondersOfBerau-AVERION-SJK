<?php
require_once 'config.php';
// Ambil semua data destinasi
$result = $conn->query("SELECT * FROM destinasi ORDER BY id DESC");
$destinasi_data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $destinasi_data[] = $row;
    }
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Destinasi - Wonders of Berau</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <nav class="navbar">
            <a href="index.php" class="nav-logo">Wonders of Berau</a>
            <ul class="nav-menu">
                <li class="nav-item"><a href="destinasi.php" class="nav-link active">Destinasi</a></li>
                <li class="nav-item"><a href="akomodasikuliner.php" class="nav-link">Akomodasi & Kuliner</a></li>
                <li class="nav-item"><a href="event.php" class="nav-link">Event</a></li>
            </ul>
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </nav>
    </header>

    <main>
        <section id="destinasi-list" class="section page-header">
            <div class="container">
                <h1 class="page-title">Semua Destinasi Wisata</h1>
                <p class="section-subtitle">Temukan semua keajaiban yang ditawarkan Berau, dari pantai hingga pegunungan.</p>
                <div class="card-grid">
                    <?php if (count($destinasi_data) > 0): ?>
                        <?php foreach ($destinasi_data as $destinasi): ?>
                            <div class="card">
                                <img src="<?php echo htmlspecialchars($destinasi['gambar_url']); ?>" alt="<?php echo htmlspecialchars($destinasi['nama']); ?>">
                                <div class="card-content">
                                    <h3><?php echo htmlspecialchars($destinasi['nama']); ?></h3>
                                    <p><?php echo htmlspecialchars(substr($destinasi['deskripsi'], 0, 80)); ?>...</p>
                                    <a href="detail-destinasi.php?id=<?php echo $destinasi['id']; ?>" class="btn-secondary">Lihat Detail</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Belum ada destinasi yang tersedia saat ini.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Wonders of Berau. All Rights Reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>

</html>