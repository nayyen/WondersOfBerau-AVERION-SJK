<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    redirect('akomodasikuliner.php');
}

$id = intval($_GET['id']);
$akomodasi = get_akomodasi($id);

if (!$akomodasi) {
    redirect('akomodasikuliner.php');
}

$gallery = get_gallery($id, 'akomodasi');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Akomodasi: <?php echo htmlspecialchars($akomodasi['nama']); ?> - Wonders of Berau</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
        <section class="detail-hero"
            style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?php echo htmlspecialchars($akomodasi['gambar_utama']); ?>');">
            <div class="container">
                <h1 class="page-title"><?php echo htmlspecialchars($akomodasi['nama']); ?></h1>
                <p class="section-subtitle" style="color: #fff;">
                    <?php echo htmlspecialchars($akomodasi['deskripsi']); ?>
                </p>
            </div>
        </section>

        <section class="container section">
            <div class="detail-grid">
                <div class="detail-content">
                    <h2 class="section-title" style="text-align: left; font-size: 2rem;">Tentang
                        <?php echo ucfirst($akomodasi['tipe']); ?>
                    </h2>
                    <p><?php echo nl2br(htmlspecialchars($akomodasi['deskripsi_lengkap'])); ?></p>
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
            <h2 class="section-title">Informasi & Fasilitas</h2>
            <div class="info-grid">
                <div class="info-item">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    <h3>Rentang Harga</h3>
                    <p><?php echo htmlspecialchars($akomodasi['harga_mulai']); ?></p>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-wifi"></i>
                    <h3>Fasilitas Utama</h3>
                    <p><?php echo htmlspecialchars($akomodasi['fasilitas']); ?></p>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-bed"></i>
                    <h3>Tipe Kamar</h3>
                    <p><?php echo htmlspecialchars($akomodasi['tipe_kamar']); ?></p>
                </div>
            </div>
        </section>

        <section class="container section">
            <h2 class="section-title">Kontak & Reservasi</h2>
            <div class="contact-info">
                <p><i class="fa-solid fa-phone"></i> <strong>Telepon:</strong>
                    <?php echo htmlspecialchars($akomodasi['telepon']); ?></p>
                <p><i class="fa-solid fa-envelope"></i> <strong>Email:</strong>
                    <?php echo htmlspecialchars($akomodasi['email']); ?></p>
                <?php if (!empty($akomodasi['website'])): ?>
                    <p><i class="fa-solid fa-globe"></i> <strong>Website:</strong>
                        <?php echo htmlspecialchars($akomodasi['website']); ?></p>
                <?php endif; ?>
            </div>
        </section>

        <?php if (!empty($akomodasi['maps_embed'])): ?>
            <section class="container section">
                <h2 class="section-title">Lokasi <?php echo ucfirst($akomodasi['tipe']); ?></h2>
                <div class="map-container">
                    <iframe src="<?php echo htmlspecialchars($akomodasi['maps_embed']); ?>" width="100%" height="450"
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