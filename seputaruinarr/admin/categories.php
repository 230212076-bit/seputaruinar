<?php
require_once 'config.php';

// Placeholder pages
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Admin Panel SeputarUINAr</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-body">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>📰 SeputarUINAr</h2>
            <p>Admin Panel</p>
        </div>
        
        <nav class="sidebar-nav">
            <a href="index.php" class="nav-item">
                <span class="icon">📊</span>
                <span class="text">Dashboard</span>
            </a>
            <a href="news.php" class="nav-item">
                <span class="icon">📝</span>
                <span class="text">Berita</span>
            </a>
            <a href="categories.php" class="nav-item active">
                <span class="icon">🏷️</span>
                <span class="text">Kategori</span>
            </a>
            <a href="users.php" class="nav-item">
                <span class="icon">👥</span>
                <span class="text">Pengguna</span>
            </a>
            <a href="announcements.php" class="nav-item">
                <span class="icon">📢</span>
                <span class="text">Pengumuman</span>
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <a href="profile.php" class="nav-item">
                <span class="icon">👤</span>
                <span class="text">Profil</span>
            </a>
            <a href="logout.php" class="nav-item logout">
                <span class="icon">🚪</span>
                <span class="text">Keluar</span>
            </a>
        </div>
    </aside>
    
    <main class="admin-main">
        <div class="top-bar-admin">
            <h1>Kelola Kategori</h1>
        </div>
        
        <div class="admin-container">
            <div class="recent-section" style="text-align: center; padding: 40px 0;">
                <p style="color: #666;">Halaman kelola kategori sedang dalam pengembangan.</p>
            </div>
        </div>
    </main>
</body>
</html>
