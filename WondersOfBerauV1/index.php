<?php
require_once 'config.php';

$destinasi_unggulan = get_destinasi(null, 3);

$akomodasi_list = get_akomodasi(null, 3);

$kuliner_list = get_kuliner(null, null, 3);

$events_list = get_events(null, 3);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wonders of Berau - Temukan Keindahan Tersembunyi</title>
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
        <section class="hero">
            <div class="hero-content">
                <h1>Jelajahi Pesona Alam Berau</h1>
                <p>Dari surga bawah laut di Derawan hingga hutan hujan yang lebat, temukan petualangan Anda di sini.</p>
                <a href="#unggulan" class="btn-primary">Lihat Destinasi Unggulan</a>
            </div>
        </section>

        <section id="unggulan" class="container section">
            <h2 class="section-title">Destinasi Unggulan</h2>
            <div class="card-grid">
                <?php foreach ($destinasi_unggulan as $destinasi): ?>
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

        <section id="akomodasi" class="container section">
            <div class="container">
                <h2 class="section-title">Akomodasi & Kuliner</h2>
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


        <section id="event" class="container section">
            <h2 class="section-title">Kalender Acara & Festival</h2>
            <div class="event-timeline">
                <?php foreach ($events_list as $index => $event): ?>
                    <div class="timeline-item" data-index="<?php echo $index; ?>">
                        <div class="timeline-marker">
                            <div class="timeline-date-badge">
                                <span class="timeline-month"><?php echo strtoupper($event['bulan']); ?></span>
                                <span class="timeline-day"><?php echo $event['hari']; ?></span>
                            </div>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-card">
                                <?php if (!empty($event['gambar_utama'])): ?>
                                    <div class="timeline-image">
                                        <img src="<?php echo htmlspecialchars($event['gambar_utama']); ?>"
                                            alt="<?php echo htmlspecialchars($event['nama']); ?>">
                                    </div>
                                <?php endif; ?>
                                <div class="timeline-info">
                                    <h3><?php echo htmlspecialchars($event['nama']); ?></h3>
                                    <p class="timeline-desc"><?php echo htmlspecialchars($event['deskripsi']); ?></p>
                                    <a href="detail-event.php?id=<?php echo $event['id']; ?>" class="btn-timeline">Lihat
                                        Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Wonders of Berau. All Rights Reserved.</p>
    </footer>

    <script src="translator.js"></script>
    <div id="feedbackModal" class="feedback-modal">
        <div class="feedback-modal-content">
            <button class="feedback-close" id="closeFeedback">&times;</button>
            <div class="feedback-image">
                <img src="img/Alya.jpg" alt="Feedback"
                    title="Hai! Aku Alya, salah satu tim di balik Wonders of Berau. Terima kasih sudah mengunjungi website kami!">
            </div>
            <div class="feedback-body">
                <h2>Boleh Pinjam Waktu Kamu Sebentar?</h2>
                <p>Masukan kecil dari kamu punya dampak besar untuk pengembangan website ini.<br>
                    Luangkan sedikit waktu untuk isi kuisioner singkat, ya?</p>
                <div class="feedback-benefits">
                    <div class="benefit-item">
                        <span class="benefit-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="10" cy="10" r="10" fill="#4CAF50" />
                                <path d="M6 10L8.5 12.5L14 7" stroke="white" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span>Biar Website Makin Nyaman</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="10" cy="10" r="10" fill="#4CAF50" />
                                <path d="M6 10L8.5 12.5L14 7" stroke="white" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span>Nggak Ribet</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="10" cy="10" r="10" fill="#4CAF50" />
                                <path d="M6 10L8.5 12.5L14 7" stroke="white" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span>Singkat</span>
                    </div>
                </div>
                <div class="feedback-actions">
                    <a href="https://forms.gle/X5bEEhTwmcyhuEwy7" target="_blank" class="btn-feedback-primary"
                        id="fillSurvey">Mulai Isi Kuisioner</a>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script src="analytics.js"></script>
</body>

</html>