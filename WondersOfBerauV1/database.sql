CREATE DATABASE IF NOT EXISTS wondersofberau;
USE wondersofberau;

-- Tabel untuk admin
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admin_users (username, password, email) VALUES 
('wondersadmin', '$2y$10$YJGwXqBz4RfJbiKjYT5.LuMvKl0BLlQfQqE5dGqVNPUqB6E6sQxHe', 'admin@wondersofberau.com');

-- Tabel untuk destinasi wisata
CREATE TABLE IF NOT EXISTS destinasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    deskripsi_lengkap TEXT,
    lokasi VARCHAR(200),
    gambar_utama VARCHAR(255),
    tiket_masuk VARCHAR(100),
    fasilitas TEXT,
    jam_buka VARCHAR(100),
    dos TEXT,
    donts TEXT,
    maps_embed TEXT,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO destinasi (nama, deskripsi, deskripsi_lengkap, lokasi, gambar_utama, tiket_masuk, fasilitas, jam_buka, dos, donts, maps_embed) VALUES
('Pulau Derawan', 'Nikmati keindahan pantai pasir putih dan biota laut yang memukau.', 'Pulau Derawan merupakan salah satu destinasi wisata bahari terbaik di Indonesia dengan keindahan alam bawah laut yang menakjubkan.', 'Kepulauan Derawan, Berau', 'https://via.placeholder.com/400x300.png?text=Pulau+Derawan', 'Rp 10.000 / orang', 'Toilet, Warung Makan, Sewa Alat Snorkeling', '24 Jam', 'Menjaga kebersihan pantai|Menggunakan sunblock ramah lingkungan|Menghormati habitat penyu', 'Menginjak terumbu karang|Memberi makan ikan sembarangan|Membuang sampah di laut', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3831!2d118.24!3d2.28!5e0!3m2!1sid!2sid'),
('Danau Labuan Cermin', 'Danau dua rasa yang jernih dengan lapisan air tawar dan air asin.', 'Danau Labuan Cermin adalah sebuah fenomena alam unik yang terletak di Desa Labuan Kelambu, Kecamatan Biduk-Biduk. Disebut sebagai danau dua rasa karena memiliki lapisan air tawar di permukaan dan air asin di dasarnya.', 'Biduk-Biduk, Berau', 'https://via.placeholder.com/400x300.png?text=Danau+Labuan+Cermin', 'Rp 25.000 / orang', 'Toilet, Ruang Ganti, Warung Makan, Sewa Pelampung & Perahu', 'Setiap Hari, 08:00 - 17:00 WITA', 'Menggunakan pelampung saat berenang|Menjaga kebersihan danau|Membawa kamera bawah air|Menghormati adat lokal', 'Menggunakan sabun di danau|Merusak terumbu karang|Membuat keributan|Melompat dari tebing curam', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3833!2d118.68!3d1.25!5e0!3m2!1sid!2sid'),
('Goa Haji Mangku', 'Tantang adrenalin Anda dengan melompat ke kolam air asin berwarna biru toska.', 'Goa Haji Mangku menawarkan pengalaman unik dengan kolam alami berwarna biru toska yang dikelilingi stalaktit dan stalagmit.', 'Berau', 'https://via.placeholder.com/400x300.png?text=Goa+Haji+Mangku', 'Rp 15.000 / orang', 'Pemandu Wisata, Sewa Pelampung, Area Parkir', '08:00 - 16:00 WITA', 'Menggunakan pemandu lokal|Memakai pelampung|Berhati-hati saat melompat', 'Melompat tanpa persiapan|Merusak formasi goa|Berenang sendirian', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3832!2d118.45!3d2.15!5e0!3m2!1sid!2sid'),
('Pulau Sangalaki', 'Pusat konservasi penyu dan spot menyelam yang menakjubkan.', 'Pulau Sangalaki dikenal sebagai tempat konservasi penyu hijau dan penyu sisik. Pulau ini juga menjadi surga bagi penyelam dengan keindahan terumbu karang yang luar biasa.', 'Kepulauan Derawan, Berau', 'https://via.placeholder.com/400x300.png?text=Pulau+Sangalaki', 'Rp 20.000 / orang', 'Pusat Konservasi Penyu, Dive Center, Homestay', '24 Jam', 'Ikut program konservasi|Diving dengan pemandu|Mengikuti aturan konservasi', 'Mengganggu penyu bertelur|Mengambil telur penyu|Menyentuh terumbu karang', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3830!2d118.34!3d2.08!5e0!3m2!1sid!2sid'),
('Pulau Maratua', 'Resort eksotis di atas air dan laguna tersembunyi yang indah.', 'Pulau Maratua menawarkan pengalaman menginap di atas air dengan pemandangan laut yang spektakuler. Pulau ini memiliki laguna tersembunyi yang sangat indah.', 'Kepulauan Derawan, Berau', 'https://via.placeholder.com/400x300.png?text=Pulau+Maratua', 'Rp 15.000 / orang', 'Water Villa, Dive Center, Restaurant, Spa', '24 Jam', 'Snorkeling di laguna|Diving dengan instruktur|Menikmati sunset', 'Merusak ekosistem laut|Berenang di area berbahaya|Memberi makan ikan', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3831!2d118.56!3d2.23!5e0!3m2!1sid!2sid'),
('Air Terjun Tembalang', 'Air terjun bertingkat dengan kolam alami yang menyegarkan.', 'Air Terjun Tembalang memiliki beberapa tingkat dengan kolam-kolam alami yang jernih dan segar. Tempat yang sempurna untuk berenang dan bersantai.', 'Berau', 'https://via.placeholder.com/400x300.png?text=Air+Terjun+Tembalang', 'Rp 5.000 / orang', 'Area Parkir, Warung, Gazebo', '07:00 - 18:00 WITA', 'Berenang di kolam aman|Membawa bekal makanan|Menjaga kebersihan', 'Berenang saat hujan deras|Melompat dari ketinggian|Meninggalkan sampah', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3829!2d118.12!3d2.42!5e0!3m2!1sid!2sid');

-- Tabel untuk akomodasi (hotel, resort, homestay)
CREATE TABLE IF NOT EXISTS akomodasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    tipe ENUM('hotel', 'resort', 'homestay', 'villa') NOT NULL,
    deskripsi TEXT,
    deskripsi_lengkap TEXT,
    lokasi VARCHAR(200),
    gambar_utama VARCHAR(255),
    harga_mulai VARCHAR(100),
    fasilitas TEXT,
    tipe_kamar TEXT,
    telepon VARCHAR(50),
    email VARCHAR(100),
    website VARCHAR(200),
    maps_embed TEXT,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO akomodasi (nama, tipe, deskripsi, deskripsi_lengkap, lokasi, gambar_utama, harga_mulai, fasilitas, tipe_kamar, telepon, email, website, maps_embed) VALUES
('Maratua Paradise Resort', 'resort', 'Tipe: Resort | Lokasi: Pulau Maratua', 'Maratua Paradise Resort menawarkan pengalaman menginap yang tak terlupakan dengan villa-villa mewah yang dibangun di atas air (water villa). Setiap kamar memiliki akses langsung ke laut, memungkinkan Anda untuk berenang dan snorkeling kapan saja.', 'Pulau Maratua', 'https://via.placeholder.com/400x300.png?text=Maratua+Paradise+Resort', 'Mulai dari Rp 1.500.000 / malam', 'AC, WiFi, Restoran, Antar-Jemput Bandara, Dive Center', 'Water Villa, Beach Villa', '(0551) 123-4567', 'reservation@maratuaparadise.com', 'www.maratuaparadise.com', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3831!2d118.56!3d2.23!5e0!3m2!1sid!2sid'),
('Derawan Indah Homestay', 'homestay', 'Tipe: Homestay | Lokasi: Pulau Derawan', 'Homestay yang nyaman dan ramah di tengah Pulau Derawan dengan akses mudah ke pantai dan spot snorkeling terbaik.', 'Pulau Derawan', 'https://via.placeholder.com/400x300.png?text=Derawan+Indah+Homestay', 'Mulai dari Rp 250.000 / malam', 'WiFi, AC, Fan, Kamar Mandi Dalam, Breakfast', 'Standard Room, Family Room', '(0551) 234-5678', 'info@derawanhomestay.com', 'www.derawanhomestay.com', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3831!2d118.24!3d2.28!5e0!3m2!1sid!2sid'),
('Noah Maratua Resort', 'resort', 'Tipe: Resort | Lokasi: Pulau Maratua', 'Resort mewah dengan fasilitas lengkap dan pemandangan laut yang menakjubkan. Sempurna untuk honeymoon atau liburan keluarga.', 'Pulau Maratua', 'https://via.placeholder.com/400x300.png?text=Noah+Maratua', 'Mulai dari Rp 2.000.000 / malam', 'AC, WiFi, Restaurant, Spa, Dive Center, Water Sports', 'Deluxe Room, Suite, Water Villa', '(0551) 345-6789', 'booking@noahmaratua.com', 'www.noahmaratua.com', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3831!2d118.58!3d2.24!5e0!3m2!1sid!2sid');

-- Tabel untuk kuliner & UMKM
CREATE TABLE IF NOT EXISTS kuliner (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    kategori ENUM('kuliner', 'umkm') DEFAULT 'kuliner',
    deskripsi TEXT,
    deskripsi_lengkap TEXT,
    gambar_utama VARCHAR(255),
    cita_rasa VARCHAR(200),
    bahan_utama TEXT,
    harga_kisaran VARCHAR(100),
    tempat_rekomendasi TEXT,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO kuliner (nama, kategori, deskripsi, deskripsi_lengkap, gambar_utama, cita_rasa, bahan_utama, harga_kisaran, tempat_rekomendasi) VALUES
('Tehe-tehe', 'kuliner', 'Kuliner khas ketan yang dimasak dalam cangkang landak laut.', 'Tehe-tehe adalah salah satu kuliner paling unik dan wajib dicoba di Berau, khususnya di wilayah pesisir seperti Kepulauan Derawan. Makanan ini terbuat dari beras ketan yang dimasak dengan santan dan bumbu, lalu dimasukkan ke dalam cangkang bulu babi (landak laut) yang sudah dibersihkan.', 'https://via.placeholder.com/400x300.png?text=Tehe-tehe', 'Gurih, sedikit manis, dengan aroma khas laut dari cangkangnya', 'Beras Ketan, Santan, Bumbu Rempah, Cangkang Bulu Babi', 'Rp 5.000 - Rp 10.000 / buah', 'Pasar Sanggam Adji Dilayas|Warung Tepi Sungai di Tepian Sungai Segah|Pusat Oleh-Oleh Khas Berau'),
('Amplang Kuku Macan', 'umkm', 'Oleh-oleh kerupuk ikan tenggiri yang renyah dan gurih.', 'Amplang Kuku Macan adalah produk UMKM unggulan Berau berupa kerupuk ikan yang terbuat dari ikan tenggiri pilihan dengan rasa yang gurih dan tekstur yang renyah.', 'https://via.placeholder.com/400x300.png?text=Amplang+Kuku+Macan', 'Gurih, renyah, dengan rasa ikan yang kuat', 'Ikan Tenggiri, Tepung Tapioka, Bumbu Rempah', 'Rp 25.000 - Rp 50.000 / kemasan', 'Toko Oleh-Oleh Berau|Bandara Kalimarau|Pasar Tradisional'),
('Kima-Kima', 'kuliner', 'Olahan kerang raksasa yang menjadi santapan lezat khas pesisir.', 'Kima-kima adalah kerang raksasa yang diolah menjadi berbagai masakan lezat. Dagingnya yang kenyal dan gurih menjadi favorit wisatawan.', 'https://via.placeholder.com/400x300.png?text=Kima-Kima', 'Gurih, kenyal, segar dengan rasa laut yang khas', 'Kerang Kima, Bumbu Rempah, Cabai, Bawang', 'Rp 50.000 - Rp 100.000 / porsi', 'Restoran Seafood di Derawan|Warung Makan Tepi Pantai|Pasar Ikan Tanjung Redeb');

-- Tabel untuk event/festival
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    deskripsi_lengkap TEXT,
    tanggal DATE,
    bulan VARCHAR(20),
    hari INT,
    lokasi VARCHAR(200),
    gambar_utama VARCHAR(255),
    jam_pelaksanaan VARCHAR(100),
    penyelenggara VARCHAR(200),
    kontak VARCHAR(100),
    maps_embed TEXT,
    tips TEXT,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO events (nama, deskripsi, deskripsi_lengkap, tanggal, bulan, hari, lokasi, gambar_utama, jam_pelaksanaan, penyelenggara, kontak, tips) VALUES
('Festival Bahari Berau', 'Saksikan berbagai pertunjukan budaya dan lomba perahu tradisional di Tepian Sungai Segah.', 'Festival Bahari Berau adalah perayaan tahunan yang menampilkan berbagai pertunjukan budaya maritim, lomba perahu tradisional, dan pameran hasil laut. Acara ini menjadi ajang untuk melestarikan budaya maritim masyarakat Berau dan memperkenalkan kekayaan laut kepada wisatawan. Festival ini juga diisi dengan bazaar kuliner khas Berau, pameran kerajinan tangan, dan pertunjukan musik tradisional.', '2025-10-25', 'OKT', 25, 'Tepian Sungai Segah', 'https://via.placeholder.com/800x600.png?text=Festival+Bahari', '09:00 - 17:00 WITA', 'Dinas Pariwisata Berau', '0812-3456-7890', 'Datang lebih pagi untuk mendapat spot terbaik|Jangan lupa bawa kamera untuk dokumentasi|Coba berbagai kuliner khas di bazaar|Kenakan pakaian yang nyaman dan topi'),
('Upacara Adat Tepung Tawar', 'Ritual penyambutan tamu agung dan perayaan panen oleh masyarakat lokal di Keraton Sambaliung.', 'Upacara Adat Tepung Tawar adalah ritual tradisional masyarakat Berau yang dilakukan untuk menyambut tamu penting atau merayakan hasil panen. Dalam upacara ini, tepung tawar yang terbuat dari beras dicampur dengan air bunga akan ditaburkan sebagai simbol berkah dan harapan baik. Wisatawan dapat menyaksikan prosesi adat lengkap dengan pakaian tradisional dan tarian khas Berau.', '2025-11-12', 'NOV', 12, 'Keraton Sambaliung', 'https://via.placeholder.com/800x600.png?text=Tepung+Tawar', '14:00 - 16:00 WITA', 'Keraton Sambaliung', '0813-5678-9012', 'Hormati adat dan tradisi setempat|Kenakan pakaian sopan dan tertutup|Jangan melewati area upacara tanpa izin|Matikan flash kamera saat prosesi'),
('Pesta Rakyat Tahun Baru', 'Perayaan malam tahun baru dengan kembang api dan hiburan musik di Lapangan Pemuda.', 'Pesta Rakyat Tahun Baru adalah perayaan pergantian tahun terbesar di Berau. Acara ini dimeriahkan dengan panggung hiburan yang menampilkan artis lokal dan nasional, bazaar kuliner dan kerajinan, serta puncak acara pelepasan lampion dan kembang api spektakuler tepat saat pergantian tahun. Ribuan warga dan wisatawan berkumpul untuk menyambut tahun baru dengan penuh suka cita.', '2025-12-31', 'DES', 31, 'Lapangan Pemuda', 'https://via.placeholder.com/800x600.png?text=Tahun+Baru', '19:00 - 01:00 WITA', 'Pemkab Berau', '0541-1234567', 'Datang lebih awal karena akan sangat ramai|Parkir kendaraan di tempat yang aman|Jaga barang berharga Anda|Siapkan jaket karena udara malam cukup dingin'),
('Maratua Jazz & Dive Fiesta', 'Menikmati alunan musik jazz di tepi pantai eksotis Maratua, dipadukan dengan kegiatan menyelam.', 'Maratua Jazz & Dive Fiesta adalah festival musik dan diving tahunan yang menggabungkan keindahan musik jazz dengan keajaiban bawah laut Maratua. Di siang hari, peserta dapat mengikuti diving trip ke spot-spot terbaik di Maratua, sedangkan malam harinya diramaikan dengan pertunjukan jazz dari musisi lokal dan internasional di tepi pantai. Festival ini menjadi daya tarik bagi pencinta musik dan penyelam dari berbagai negara.', '2026-01-22', 'JAN', 22, 'Pulau Maratua', 'https://via.placeholder.com/800x600.png?text=Jazz+Dive', '10:00 - 22:00 WITA', 'Maratua Paradise Resort', '0821-9876-5432', 'Booking akomodasi jauh-jauh hari|Bawa sertifikat diving jika ingin menyelam|Nikmati sunset sambil mendengar jazz|Siapkan budget untuk merchandise eksklusif');

-- Tabel untuk galeri foto (untuk detail destinasi, akomodasi, kuliner, events)
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ref_id INT NOT NULL,
    ref_type ENUM('destinasi', 'akomodasi', 'kuliner', 'event') NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    caption VARCHAR(200),
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO gallery (ref_id, ref_type, gambar, caption, urutan) VALUES
(2, 'destinasi', 'https://via.placeholder.com/400x300.png?text=Galeri+1', 'Galeri Labuan Cermin 1', 1),
(2, 'destinasi', 'https://via.placeholder.com/400x300.png?text=Galeri+2', 'Galeri Labuan Cermin 2', 2),
(2, 'destinasi', 'https://via.placeholder.com/400x300.png?text=Galeri+3', 'Galeri Labuan Cermin 3', 3),
(2, 'destinasi', 'https://via.placeholder.com/400x300.png?text=Galeri+4', 'Galeri Labuan Cermin 4', 4);

INSERT INTO gallery (ref_id, ref_type, gambar, caption, urutan) VALUES
(1, 'akomodasi', 'https://via.placeholder.com/400x300.png?text=Water+Villa', 'Water Villa', 1),
(1, 'akomodasi', 'https://via.placeholder.com/400x300.png?text=Pemandangan', 'Pemandangan Resort', 2),
(1, 'akomodasi', 'https://via.placeholder.com/400x300.png?text=Restoran', 'Restoran', 3),
(1, 'akomodasi', 'https://via.placeholder.com/400x300.png?text=Interior', 'Interior Kamar', 4);

INSERT INTO gallery (ref_id, ref_type, gambar, caption, urutan) VALUES
(1, 'kuliner', 'https://via.placeholder.com/400x300.png?text=Sajian+Tehe-tehe', 'Sajian Tehe-tehe', 1),
(1, 'kuliner', 'https://via.placeholder.com/400x300.png?text=Cangkang+Bulu+Babi', 'Cangkang Bulu Babi', 2),
(1, 'kuliner', 'https://via.placeholder.com/400x300.png?text=Proses+Memasak', 'Proses Memasak', 3),
(1, 'kuliner', 'https://via.placeholder.com/400x300.png?text=Detail+Isi', 'Detail Isi', 4);

-- Tabel untuk pengaturan sistem
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO settings (setting_key, setting_value, description) VALUES
('translator_enabled', '1', 'Aktifkan/nonaktifkan fitur penerjemah bahasa (1 = aktif, 0 = nonaktif)');

-- Tabel untuk web analytics (legacy - untuk kompatibilitas)
CREATE TABLE IF NOT EXISTS analytics_pageviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_url VARCHAR(500) NOT NULL,
    page_title VARCHAR(255),
    referrer VARCHAR(500),
    ip_address VARCHAR(45),
    user_agent TEXT,
    browser VARCHAR(100),
    device_type ENUM('desktop', 'mobile', 'tablet', 'other') DEFAULT 'other',
    os VARCHAR(100),
    country VARCHAR(100),
    city VARCHAR(100),
    session_id VARCHAR(100),
    visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_visited_at (visited_at),
    INDEX idx_page_url (page_url(255)),
    INDEX idx_session_id (session_id)
);

-- Tabel untuk unique visitors (daily)
CREATE TABLE IF NOT EXISTS analytics_visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    session_id VARCHAR(100) NOT NULL,
    first_visit TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_visit TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    total_pageviews INT DEFAULT 1,
    user_agent TEXT,
    UNIQUE KEY unique_session (session_id),
    INDEX idx_ip (ip_address),
    INDEX idx_first_visit (first_visit)
);
