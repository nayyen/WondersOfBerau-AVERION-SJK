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
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </nav>
    </header>

    <main>
        <section id="akomodasi" class="section page-header">
            <div class="container">
                <h1 class="page-title">Akomodasi & Kuliner</h1>
                <p class="section-subtitle">Temukan tempat menginap yang nyaman dan cicipi kuliner lokal yang menggugah selera.</p>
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
                                <a href="detail-kuliner.php" class="btn-secondary">Cari Penjual</a>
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
    </main>

    <footer>
        <p>&copy; 2025 Wonders of Berau. All Rights Reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>