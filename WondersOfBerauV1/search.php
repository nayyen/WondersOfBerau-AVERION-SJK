<?php
require_once 'config.php';

$keyword = isset($_GET['q']) ? clean_input($_GET['q']) : '';
$results = array();
$total_results = 0;

if (!empty($keyword)) {
    $results = search_all($keyword);
    $total_results = count($results['destinasi']) + count($results['akomodasi']) + count($results['kuliner']) + count($results['events']);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian: <?php echo htmlspecialchars($keyword); ?> - Wonders of Berau</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>

<body>

    <header>
        <nav class="navbar">
            <a href="index.php" class="nav-logo">Wonders of Berau</a>
            <ul class="nav-menu">
                <li class="nav-item"><a href="destinasi.php" class="nav-link">Destinasi</a></li>
                <li class="nav-item"><a href="akomodasikuliner.php" class="nav-link">Akomodasi & Kuliner</a></li>
                <li class="nav-item"><a href="event.php" class="nav-link">Event</a></li>
            </ul>
            <div class="nav-actions">
                <form action="search.php" method="GET" class="search-form">
                    <input type="text" name="q" placeholder="Cari destinasi, kuliner, event..." class="search-input"
                        value="<?php echo htmlspecialchars($keyword); ?>" required>
                    <button type="submit" class="search-btn">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.5" />
                            <path d="M12.5 12.5L17 17" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" />
                        </svg>
                    </button>
                </form>
                <button id="darkModeToggle" class="dark-mode-toggle" aria-label="Toggle dark mode">
                    <svg class="sun-icon" width="20" height="20" viewBox="0 0 20 20" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <circle cx="10" cy="10" r="4" stroke="currentColor" stroke-width="1.5" />
                        <path
                            d="M10 1V3M10 17V19M19 10H17M3 10H1M16.071 3.929L14.657 5.343M5.343 14.657L3.929 16.071M16.071 16.071L14.657 14.657M5.343 5.343L3.929 3.929"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <svg class="moon-icon" width="20" height="20" viewBox="0 0 20 20" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="page-header">
            <div class="container">
                <h1 class="page-title">Hasil Pencarian</h1>
                <p class="page-subtitle">Menampilkan hasil untuk
                    "<strong><?php echo htmlspecialchars($keyword); ?></strong>"</p>
                <?php if (!empty($keyword)): ?>
                    <p class="search-count"><?php echo $total_results; ?> hasil ditemukan</p>
                <?php endif; ?>
            </div>
        </section>

        <?php if (empty($keyword)): ?>
            <section class="container section">
                <div class="empty-state">
                    <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="40" cy="40" r="30" stroke="currentColor" stroke-width="4" />
                        <path d="M60 60L85 85" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                    </svg>
                    <h2>Cari Sesuatu</h2>
                    <p>Gunakan kolom pencarian di atas untuk menemukan destinasi, akomodasi, kuliner, atau event yang Anda
                        cari.</p>
                </div>
            </section>
        <?php elseif ($total_results == 0): ?>
            <section class="container section">
                <div class="empty-state">
                    <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="40" cy="40" r="30" stroke="currentColor" stroke-width="4" />
                        <path d="M60 60L85 85" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                        <path d="M30 35L50 45M50 35L30 45" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                    </svg>
                    <h2>Tidak Ada Hasil</h2>
                    <p>Maaf, tidak ada hasil yang ditemukan untuk
                        "<strong><?php echo htmlspecialchars($keyword); ?></strong>"</p>
                    <p>Coba gunakan kata kunci yang berbeda atau lebih umum.</p>
                </div>
            </section>
        <?php else: ?>

            <?php if (count($results['destinasi']) > 0): ?>
                <section class="container section">
                    <h2 class="section-title">Destinasi (<?php echo count($results['destinasi']); ?>)</h2>
                    <div class="card-grid">
                        <?php foreach ($results['destinasi'] as $destinasi): ?>
                            <div class="card">
                                <img src="<?php echo htmlspecialchars($destinasi['gambar_utama']); ?>"
                                    alt="<?php echo htmlspecialchars($destinasi['nama']); ?>">
                                <div class="card-content">
                                    <h3><?php echo htmlspecialchars($destinasi['nama']); ?></h3>
                                    <p><?php echo htmlspecialchars($destinasi['deskripsi']); ?></p>
                                    <a href="detail-destinasi.php?id=<?php echo $destinasi['id']; ?>" class="btn-secondary">Lihat
                                        Detail</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if (count($results['akomodasi']) > 0): ?>
                <section class="container section">
                    <h2 class="section-title">Akomodasi (<?php echo count($results['akomodasi']); ?>)</h2>
                    <div class="card-grid">
                        <?php foreach ($results['akomodasi'] as $akomodasi): ?>
                            <div class="card">
                                <img src="<?php echo htmlspecialchars($akomodasi['gambar_utama']); ?>"
                                    alt="<?php echo htmlspecialchars($akomodasi['nama']); ?>">
                                <div class="card-content">
                                    <h3><?php echo htmlspecialchars($akomodasi['nama']); ?></h3>
                                    <p><?php echo htmlspecialchars($akomodasi['deskripsi']); ?></p>
                                    <a href="detail-akomodasi.php?id=<?php echo $akomodasi['id']; ?>" class="btn-secondary">Lihat
                                        Detail</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if (count($results['kuliner']) > 0): ?>
                <section class="container section">
                    <h2 class="section-title">Kuliner & UMKM (<?php echo count($results['kuliner']); ?>)</h2>
                    <div class="card-grid">
                        <?php foreach ($results['kuliner'] as $kuliner): ?>
                            <div class="card">
                                <img src="<?php echo htmlspecialchars($kuliner['gambar_utama']); ?>"
                                    alt="<?php echo htmlspecialchars($kuliner['nama']); ?>">
                                <div class="card-content">
                                    <h3><?php echo htmlspecialchars($kuliner['nama']); ?></h3>
                                    <p><?php echo htmlspecialchars($kuliner['deskripsi']); ?></p>
                                    <a href="detail-kuliner.php?id=<?php echo $kuliner['id']; ?>" class="btn-secondary">Cari
                                        Penjual</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if (count($results['events']) > 0): ?>
                <section class="container section">
                    <h2 class="section-title">Event (<?php echo count($results['events']); ?>)</h2>
                    <div class="card-grid">
                        <?php foreach ($results['events'] as $event): ?>
                            <div class="card">
                                <?php if (!empty($event['gambar_utama'])): ?>
                                    <img src="<?php echo htmlspecialchars($event['gambar_utama']); ?>"
                                        alt="<?php echo htmlspecialchars($event['nama']); ?>">
                                <?php endif; ?>
                                <div class="card-content">
                                    <h3><?php echo htmlspecialchars($event['nama']); ?></h3>
                                    <p><?php echo htmlspecialchars($event['deskripsi']); ?></p>
                                    <a href="detail-event.php?id=<?php echo $event['id']; ?>" class="btn-secondary">Lihat Detail</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2025 Wonders of Berau. All Rights Reserved.</p>
    </footer>

    <script src="translator.js"></script>
    <script src="script.js"></script>
</body>

</html>