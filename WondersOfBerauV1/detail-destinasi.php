<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    redirect('destinasi.php');
}

$id = intval($_GET['id']);
$destinasi = get_destinasi($id);

if (!$destinasi) {
    redirect('destinasi.php');
}

$gallery = get_gallery($id, 'destinasi');

$dos_list = !empty($destinasi['dos']) ? explode('|', $destinasi['dos']) : [];
$donts_list = !empty($destinasi['donts']) ? explode('|', $destinasi['donts']) : [];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Destinasi: <?php echo htmlspecialchars($destinasi['nama']); ?> - Wonders of Berau</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
        <section class="detail-hero"
            style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?php echo htmlspecialchars($destinasi['gambar_utama']); ?>');">
            <div class="container">
                <h1 class="page-title"><?php echo htmlspecialchars($destinasi['nama']); ?></h1>
                <p class="section-subtitle" style="color: #fff;">
                    <?php echo htmlspecialchars($destinasi['deskripsi']); ?>
                </p>
            </div>
        </section>

        <section class="container section">
            <div class="detail-grid">
                <div class="detail-content">
                    <h2 class="section-title" style="text-align: left; font-size: 2rem;">Deskripsi</h2>
                    <p><?php echo nl2br(htmlspecialchars($destinasi['deskripsi_lengkap'])); ?></p>
                    <button class="btn-secondary share-btn"
                        data-title="<?php echo htmlspecialchars($destinasi['nama']); ?>"
                        data-text="Yuk cek destinasi ini!" data-url="detail-destinasi.php?id=<?php echo $id; ?>"
                        aria-label="Bagikan halaman ini">Bagikan
                    </button>
                </div>
                <div class="detail-gallery">
                    <h2 class="section-title" style="text-align: left; font-size: 2rem;">Galeri Foto</h2>
                    <div class="gallery-grid">
                        <?php if (count($gallery) > 0): ?>
                            <?php foreach ($gallery as $foto): ?>
                                <img src="<?php echo htmlspecialchars($foto['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($foto['caption']); ?>">
                            <?php endforeach; ?>
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x300.png?text=Galeri+1" alt="Galeri 1">
                            <img src="https://via.placeholder.com/400x300.png?text=Galeri+2" alt="Galeri 2">
                            <img src="https://via.placeholder.com/400x300.png?text=Galeri+3" alt="Galeri 3">
                            <img src="https://via.placeholder.com/400x300.png?text=Galeri+4" alt="Galeri 4">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="container section info-section">
            <h2 class="section-title">Informasi Kunjungan</h2>
            <div class="info-grid">
                <div class="info-item">
                    <i class="fa-solid fa-ticket"></i>
                    <h3>Tiket Masuk</h3>
                    <p><?php echo htmlspecialchars($destinasi['tiket_masuk']); ?></p>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-bell-concierge"></i>
                    <h3>Fasilitas</h3>
                    <p><?php echo htmlspecialchars($destinasi['fasilitas']); ?></p>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-clock"></i>
                    <h3>Jam Buka</h3>
                    <p><?php echo htmlspecialchars($destinasi['jam_buka']); ?></p>
                </div>
            </div>
        </section>

        <?php if (!empty($dos_list) || !empty($donts_list)): ?>
            <section class="container section">
                <h2 class="section-title">Panduan Do's & Don'ts</h2>
                <div class="dos-donts-grid">
                    <?php if (!empty($dos_list)): ?>
                        <div class="dos-list">
                            <h3><i class="fa-solid fa-circle-check"></i> Yang Boleh Dilakukan (Do's)</h3>
                            <ul>
                                <?php foreach ($dos_list as $dos): ?>
                                    <li><?php echo htmlspecialchars($dos); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($donts_list)): ?>
                        <div class="donts-list">
                            <h3><i class="fa-solid fa-circle-xmark"></i> Yang Tidak Boleh Dilakukan (Don'ts)</h3>
                            <ul>
                                <?php foreach ($donts_list as $dont): ?>
                                    <li><?php echo htmlspecialchars($dont); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($destinasi['maps_embed'])): ?>
            <section class="container section">
                <h2 class="section-title">Lokasi & Peta Digital</h2>
                <div class="map-container">
                    <iframe src="<?php echo htmlspecialchars($destinasi['maps_embed']); ?>" width="100%" height="450"
                        style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <footer>
        <p>© 2025 Wonders of Berau. All Rights Reserved.</p>
    </footer>

    <script src="translator.js"></script>
    <script src="script.js"></script>
    <script src="analytics.js"></script>
</body>

</html>