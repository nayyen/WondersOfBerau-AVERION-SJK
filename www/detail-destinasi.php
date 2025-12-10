<?php
require_once 'config.php';

// Pastikan ID ada di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("location: destinasi.php");
    exit;
}

$id = escape_data($conn, $_GET['id']);
$result = $conn->query("SELECT * FROM destinasi WHERE id = '$id'");

if ($result->num_rows == 0) {
    // Destinasi tidak ditemukan
    header("location: destinasi.php");
    exit;
}

$destinasi = $result->fetch_assoc();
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
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </nav>
    </header>

    <main>
        <section class="detail-hero" style="background-image: url('<?php echo htmlspecialchars($destinasi['gambar_url']); ?>');">
            <div class="hero-overlay">
                <h1><?php echo htmlspecialchars($destinasi['nama']); ?></h1>
                <p><?php echo htmlspecialchars($destinasi['lokasi']); ?></p>
            </div>
        </section>

        <section class="container section">
            <div class="detail-grid">
                <div class="detail-content">
                    <h2 class="section-title" style="text-align: left; font-size: 2rem;">Deskripsi</h2>

                    <p class="detail-text"><?php echo nl2br(htmlspecialchars($destinasi['deskripsi'])); ?></p>
                    <button class="btn-secondary share-btn"
                        data-title="<?php echo htmlspecialchars($destinasi['nama']); ?>"
                        data-text="Yuk cek destinasi ini di Wonders of Berau!"
                        data-url="detail-destinasi.php?id=<?php echo $destinasi['id']; ?>"
                        aria-label="Bagikan halaman ini">Bagikan
                    </button>

                </div>
                <div class="detail-gallery">
                    <h2 class="section-title" style="text-align: left; font-size: 2rem;">Galeri Foto</h2>
                    <div class="gallery-grid">
                        <img src="https://via.placeholder.com/400x300.png?text=Galeri+1" alt="Galeri Labuan Cermin 1">
                        <img src="https://via.placeholder.com/400x300.png?text=Galeri+2" alt="Galeri Labuan Cermin 2">
                        <img src="https://via.placeholder.com/400x300.png?text=Galeri+3" alt="Galeri Labuan Cermin 3">
                        <img src="https://via.placeholder.com/400x300.png?text=Galeri+4" alt="Galeri Labuan Cermin 4">
                    </div>
                </div>
            </div>
        </section>

        <section class="container section" style="background-color: #fff; padding-top: 4rem; padding-bottom: 4rem; border-radius: 10px;">
            <h2 class="section-title">Informasi Kunjungan</h2>
            <div class="info-grid">
                <div class="info-item">
                    <i class="fa-solid fa-ticket"></i>
                    <h3>Tiket Masuk</h3>
                    <p>Rp 25.000 / orang (belum termasuk sewa perahu)</p>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-bell-concierge"></i>
                    <h3>Fasilitas</h3>
                    <p>Toilet, Ruang Ganti, Warung Makan, Sewa Pelampung & Perahu</p>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-clock"></i>
                    <h3>Jam Buka</h3>
                    <p>Setiap Hari, 08:00 - 17:00 WITA</p>
                </div>
            </div>
        </section>

        <section class="container section">
            <h2 class="section-title">Panduan Do's & Don'ts</h2>
            <div class="dos-donts-grid">
                <div class="dos-list">
                    <h3><i class="fa-solid fa-circle-check"></i> Yang Boleh Dilakukan (Do's)</h3>
                    <ul>
                        <li>Menggunakan pelampung saat berenang.</li>
                        <li>Menjaga kebersihan dan membuang sampah pada tempatnya.</li>
                        <li>Membawa kamera bawah air untuk foto terbaik.</li>
                        <li>Menghormati adat dan budaya lokal.</li>
                    </ul>
                </div>
                <div class="donts-list">
                    <h3><i class="fa-solid fa-circle-xmark"></i> Yang Tidak Boleh Dilakukan (Don'ts)</h3>
                    <ul>
                        <li>Menggunakan sabun atau sampo di danau.</li>
                        <li>Merusak terumbu karang atau biota danau.</li>
                        <li>Membuat keributan yang mengganggu pengunjung lain.</li>
                        <li>Melompat ke danau dari tebing yang curam.</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="container section">
            <h2 class="section-title">Lokasi & Peta Digital</h2>
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3833.05041961285!2d118.68136897477746!3d1.2522192987358636!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x32734cb76f07da33%3A0x5e898623450bccae!2sLabuan%20Cermin!5e1!3m2!1sid!2sid!4v1759678682023!5m2!1sid!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>

        <section class="reviews" data-id="labuan-cermin" data-type="destinasi">
            <h2 class="section-title">Ulasan Pengunjung</h2>

            <div class="rev-summary">
                <div class="rev-score"><span id="revAvg">0.0</span>/5</div>
                <div class="rev-meta"><span id="revCount">0</span> ulasan</div>
                <select id="revSort" class="rev-select" aria-label="Urutkan">
                    <option value="newest">Terbaru</option>
                    <option value="highest">Rating Tertinggi</option>
                    <option value="lowest">Rating Terendah</option>
                </select>
            </div>

            <form id="revForm" class="rev-form" novalidate>
                <div class="rev-field">
                    <label>Nama (opsional)</label>
                    <input type="text" id="revName" placeholder="Anonim">
                </div>

                <div class="rev-field">
                    <label>Rating</label>
                    <div class="rev-stars" id="revStars" aria-label="Beri rating">
                        <button type="button" data-val="1" aria-label="1">★</button>
                        <button type="button" data-val="2" aria-label="2">★</button>
                        <button type="button" data-val="3" aria-label="3">★</button>
                        <button type="button" data-val="4" aria-label="4">★</button>
                        <button type="button" data-val="5" aria-label="5">★</button>
                    </div>
                    <input type="hidden" id="revRating" value="0">
                </div>

                <div class="rev-field">
                    <label>Komentar</label>
                    <textarea id="revText" rows="3" placeholder="Bagikan pengalamanmu..." required></textarea>
                </div>

                <div class="rev-actions">
                    <button class="btn-primary" type="submit">Kirim Ulasan</button>
                    <button class="btn-secondary" id="revClearMine" type="button" hidden>Hapus Ulasan Saya</button>
                </div>
            </form>

            <ul id="revList" class="rev-list"></ul>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Wonders of Berau. All Rights Reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
<div id="toast" role="status" aria-live="polite" hidden>Link disalin!</div>

</html>