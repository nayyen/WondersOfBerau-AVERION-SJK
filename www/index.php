<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wonders of Berau - Temukan Keindahan Tersembunyi</title>
    <link rel="stylesheet" href="style.css">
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
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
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
                <div class="card">
                    <img src="https://via.placeholder.com/400x300.png?text=Pulau+Derawan" alt="Pulau Derawan">
                    <div class="card-content">
                        <h3>Pulau Derawan</h3>
                        <p>Nikmati keindahan pantai pasir putih dan biota laut yang memukau.</p>
                        <a href="destinasi.php" class="btn-secondary">Lihat Detail</a>
                    </div>
                </div>
                <div class="card">
                    <img src="https://via.placeholder.com/400x300.png?text=Danau+Labuan+Cermin" alt="Danau Labuan Cermin">
                    <div class="card-content">
                        <h3>Danau Labuan Cermin</h3>
                        <p>Danau dua rasa yang jernih dengan lapisan air tawar dan air asin.</p>
                        <a href="detail-destinasi.php" class="btn-secondary">Lihat Detail</a>
                    </div>
                </div>
                <div class="card">
                    <img src="https://via.placeholder.com/400x300.png?text=Goa+Haji+Mangku" alt="Goa Haji Mangku">
                    <div class="card-content">
                        <h3>Goa Haji Mangku</h3>
                        <p>Tantang adrenalin Anda dengan melompat ke kolam air asin berwarna biru toska.</p>
                        <a href="destinasi.php" class="btn-secondary">Lihat Detail</a>
                    </div>
                </div>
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
                        <div class="card">
                            <img src="https://via.placeholder.com/400x300.png?text=Maratua+Paradise+Resort" alt="Maratua Paradise Resort">
                            <div class="card-content">
                                <h3>Maratua Paradise Resort</h3>
                                <p>Tipe: Resort | Lokasi: Pulau Maratua</p>
                                <a href="detail-akomodasi.php" class="btn-secondary">Lihat Detail</a>
                            </div>
                        </div>
                        <div class="card">
                            <img src="https://via.placeholder.com/400x300.png?text=Derawan+Indah+Homestay" alt="Derawan Indah Homestay">
                            <div class="card-content">
                                <h3>Derawan Indah Homestay</h3>
                                <p>Tipe: Homestay | Lokasi: Pulau Derawan</p>
                                <a href="#" class="btn-secondary">Lihat Detail</a>
                            </div>
                        </div>
                        <div class="card">
                            <img src="https://via.placeholder.com/400x300.png?text=Noah+Maratua" alt="Noah Maratua">
                            <div class="card-content">
                                <h3>Noah Maratua Resort</h3>
                                <p>Tipe: Resort | Lokasi: Pulau Maratua</p>
                                <a href="#" class="btn-secondary">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="Kuliner" class="tab-content">
                     <div class="card-grid">
                        <div class="card">
                            <img src="https://via.placeholder.com/400x300.png?text=Tehe-tehe" alt="Kuliner Tehe-tehe">
                            <div class="card-content">
                                <h3>Tehe-tehe</h3>
                                <p>Kuliner khas ketan yang dimasak dalam cangkang landak laut.</p>
                                <a href="detail-kuliner.php class=" class="btn-secondary">Cari Penjual</a>
                            </div>
                        </div>
                        <div class="card">
                            <img src="https://via.placeholder.com/400x300.png?text=Amplang+Kuku+Macan" alt="UMKM Amplang">
                            <div class="card-content">
                                <h3>Amplang Kuku Macan</h3>
                                <p>Oleh-oleh kerupuk ikan tenggiri yang renyah dan gurih.</p>
                                <a href="#" class="btn-secondary">Cari Penjual</a>
                            </div>
                        </div>
                         <div class="card">
                            <img src="https://via.placeholder.com/400x300.png?text=Kima-Kima" alt="Kuliner Kima-Kima">
                            <div class="card-content">
                                <h3>Kima-Kima</h3>
                                <p>Olahan kerang raksasa yang menjadi santapan lezat khas pesisir.</p>
                                <a href="#" class="btn-secondary">Cari Penjual</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section id="event" class="container section">
            <h2 class="section-title">Kalender Acara & Festival</h2>
             <div class="event-list">
                <div class="event-item">
                    <div class="event-date">
                        <span class="month">OKT</span>
                        <span class="day">25</span>
                    </div>
                    <div class="event-details">
                        <h3>Festival Bahari Berau</h3>
                        <p>Saksikan berbagai pertunjukan budaya dan lomba perahu tradisional di Tepian Sungai Segah.</p>
                    </div>
                </div>
                 <div class="event-item">
                    <div class="event-date">
                        <span class="month">NOV</span>
                        <span class="day">12</span>
                    </div>
                    <div class="event-details">
                        <h3>Upacara Adat Tepung Tawar</h3>
                        <p>Ritual penyambutan tamu agung dan perayaan panen oleh masyarakat lokal di Keraton Sambaliung.</p>
                    </div>
                </div>
                <div class="event-item">
                    <div class="event-date">
                        <span class="month">DES</span>
                        <span class="day">31</span>
                    </div>
                    <div class="event-details">
                        <h3>Pesta Rakyat Tahun Baru</h3>
                        <p>Perayaan malam tahun baru dengan kembang api dan hiburan musik di Lapangan Pemuda.</p>
                    </div>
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