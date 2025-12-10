<button class="hamburger-menu" id="hamburgerBtn" aria-label="Toggle Menu">
    <span></span>
    <span></span>
    <span></span>
</button>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <h2>Wonders of Berau</h2>
        <p>Admin Panel</p>
    </div>

    <nav class="sidebar-menu">
        <a href="index.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="destinasi.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'destinasi.php' ? 'active' : ''; ?>">
            <i class="fas fa-map-marked-alt"></i> Destinasi Wisata
        </a>
        <a href="akomodasi.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'akomodasi.php' ? 'active' : ''; ?>">
            <i class="fas fa-hotel"></i> Akomodasi
        </a>
        <a href="kuliner.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'kuliner.php' ? 'active' : ''; ?>">
            <i class="fas fa-utensils"></i> Kuliner & UMKM
        </a>
        <a href="events.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'events.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-alt"></i> Event
        </a>
        <a href="analytics.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'analytics.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-line"></i> Web Analytics
        </a>
        <a href="settings.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i> Pengaturan Sistem
        </a>
        <a href="account-settings.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'account-settings.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-cog"></i> Pengaturan Akun
        </a>
        <a href="../index.php" class="menu-item" target="_blank">
            <i class="fas fa-external-link-alt"></i> Lihat Website
        </a>
    </nav>
</div>

<script>
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const sidebar = document.getElementById('adminSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        const isActive = sidebar.classList.contains('active');

        if (isActive) {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
            hamburgerBtn.classList.remove('active');
            document.body.style.overflow = '';
        } else {
            sidebar.classList.add('active');
            sidebarOverlay.classList.add('active');
            hamburgerBtn.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeSidebar() {
        sidebar.classList.remove('active');
        sidebarOverlay.classList.remove('active');
        hamburgerBtn.classList.remove('active');
        document.body.style.overflow = '';
    }

    hamburgerBtn.addEventListener('click', toggleSidebar);

    sidebarOverlay.addEventListener('click', closeSidebar);

    const menuItems = document.querySelectorAll('.menu-item');
    menuItems.forEach(item => {
        item.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
        });
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            closeSidebar();
        }
    });
</script>