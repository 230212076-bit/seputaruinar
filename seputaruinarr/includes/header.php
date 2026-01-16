<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>SeputarUINAr - Portal Berita UIN Ar-Raniry</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-left">
                    <span>📧 seputaruinar@gmail.com</span>
                    <span>📞 (0651) 7552921</span>
                    <div class="weather-widget">
                        <span>☀️</span>
                        <span>Banda Aceh, 28°C</span>
                    </div>
                </div>
                <div class="top-bar-right">
                    <span>🗓️ <?php echo date('l, d F Y'); ?></span>
                    <a href="#">Instagram</a>
                    <a href="#">Facebook</a>
                    <a href="#">Twitter</a>
                    <a href="#">YouTube</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-main">
                <div class="logo">
                    <div class="logo-icon">S</div>
                    <div class="logo-text">
                        <h1><a href="index.php" style="color: inherit; text-decoration: none;">SEPUTARUINAR</a></h1>
                        <p>Seputaran UIN Ar-Raniry Banda Aceh</p>
                    </div>
                </div>
                <div class="header-actions">
                    <div class="search-box">
                        <span class="search-icon">🔍</span>
                        <form action="search.php" method="GET">
                            <input type="text" name="q" class="search-input" placeholder="Cari berita, artikel, pengumuman..." required>
                        </form>
                    </div>
                    <button class="notification-btn">
                        🔔
                        <span class="notification-badge"></span>
                    </button>
                    <a href="admin/login.php" class="login-btn">Masuk</a>
                </div>
                <button class="mobile-menu-btn">☰</button>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">🏠 Beranda</a></li>
                    <li><a href="category.php?cat=akademik">📚 Akademik</a></li>
                    <li><a href="category.php?cat=kemahasiswaan">🎓 Kemahasiswaan</a></li>
                    <li><a href="category.php?cat=penelitian">🔬 Penelitian</a></li>
                    <li><a href="category.php?cat=pengumuman">📢 Pengumuman</a></li>
                    <li><a href="#galeri">📷 Galeri</a></li>
                    <li><a href="#kontak">📧 Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>