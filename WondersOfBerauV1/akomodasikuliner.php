<?php
require_once 'config.php';

$akomodasi_list = get_akomodasi();

$kuliner_list = get_kuliner();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akomodasi & Kuliner - Wonders of Berau</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <nav class="navbar">
            <a href="index.php" class="nav-logo">Wonders of Berau</a>
            <ul class="nav-menu">
                <li class="nav-item"><a href="destinasi.php" class="nav-link">Destinasi</a></li>
                <li class="nav-item"><a href="akomodasikuliner.php" class="nav-link active">Akomodasi & Kuliner</a></li>
                <li class="nav-item"><a href="event.php" class="nav-link">Event</a></li>
            </ul>
            <div class="nav-actions">
                <form action="search.php" method="GET" class="search-form">
                    <input type="text" name="q" placeholder="Cari destinasi, kuliner, event..." class="search-input"
                        required>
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
        <section id="akomodasi" class="section page-header">
            <div class="container">
                <h1 class="page-title">Akomodasi & Kuliner</h1>
                <p class="section-subtitle">Temukan tempat menginap yang nyaman dan cicipi kuliner lokal yang menggugah
                    selera.</p>
                <div class="tabs">
                    <button class="tab-link active" onclick="openTab(event, 'Penginapan')">Penginapan</button>
                    <button class="tab-link" onclick="openTab(event, 'Kuliner')">Kuliner & UMKM</button>
                </div>

                <div id="Penginapan" class="tab-content active">
                    <div class="card-grid">
                        <?php foreach ($akomodasi_list as $akomodasi): ?>
                            <div class="card">
                                <img src="<?php echo htmlspecialchars($akomodasi['gambar_utama']); ?>"
                                    alt="<?php echo htmlspecialchars($akomodasi['nama']); ?>">
                                <div class="card-content">
                                    <h3><?php echo htmlspecialchars($akomodasi['nama']); ?></h3>
                                    <p><?php echo htmlspecialchars($akomodasi['deskripsi']); ?></p>
                                    <a href="detail-akomodasi.php?id=<?php echo $akomodasi['id']; ?>"
                                        class="btn-secondary">Lihat Detail</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div id="Kuliner" class="tab-content">
                    <div class="card-grid">
                        <?php foreach ($kuliner_list as $kuliner): ?>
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
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Wonders of Berau. All Rights Reserved.</p>
    </footer>

    <script src="translator.js"></script>
    <script src="script.js"></script>
    <script src="analytics.js"></script>
</body>

</html>