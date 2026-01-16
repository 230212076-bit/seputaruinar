<?php
require_once 'config.php';

$stats = get_admin_stats($db);
$recent_news = get_recent_news($db, 5);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel SeputarUINAr</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-body">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>📰 SeputarUINAr</h2>
            <p>Admin Panel</p>
        </div>
        
        <nav class="sidebar-nav">
            <a href="index.php" class="nav-item active">
                <span class="icon">📊</span>
                <span class="text">Dashboard</span>
            </a>
            <a href="news.php" class="nav-item">
                <span class="icon">📝</span>
                <span class="text">Berita</span>
            </a>
            <a href="breaking_news.php" class="nav-item">
                <span class="icon">🔥</span>
                <span class="text">Breaking News</span>
            </a>
            <a href="categories.php" class="nav-item">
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
    
    <!-- Main Content -->
    <main class="admin-main">
        <!-- Top Bar -->
        <div class="top-bar-admin">
            <div class="top-bar-content">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <span>👋 <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
                </div>
            </div>
        </div>
        
        <!-- Stats Grid -->
        <div class="admin-container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e3f2fd;">📰</div>
                    <div class="stat-content">
                        <h3>Total Berita</h3>
                        <p class="stat-number"><?php echo $stats['total_news']; ?></p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #f3e5f5;">✅</div>
                    <div class="stat-content">
                        <h3>Dipublikasikan</h3>
                        <p class="stat-number"><?php echo $stats['published_news']; ?></p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #fff3e0;">📋</div>
                    <div class="stat-content">
                        <h3>Draft</h3>
                        <p class="stat-number"><?php echo $stats['draft_news']; ?></p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e8f5e9;">👁️</div>
                    <div class="stat-content">
                        <h3>Total Views</h3>
                        <p class="stat-number"><?php echo number_format($stats['total_views']); ?></p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #fce4ec;">🏷️</div>
                    <div class="stat-content">
                        <h3>Kategori</h3>
                        <p class="stat-number"><?php echo $stats['total_categories']; ?></p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #f1f8e9;">👥</div>
                    <div class="stat-content">
                        <h3>Pengguna</h3>
                        <p class="stat-number"><?php echo $stats['total_users']; ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Recent News Section -->
            <div class="recent-section">
                <div class="section-header">
                    <h2>Berita Terbaru</h2>
                    <a href="news.php" class="btn-link">Lihat Semua →</a>
                </div>
                
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Penulis</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_news as $news): ?>
                            <tr>
                                <td class="title-cell"><?php echo htmlspecialchars(substr($news['title'], 0, 40)); ?></td>
                                <td><?php echo htmlspecialchars($news['category'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($news['full_name'] ?? 'System'); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $news['status']; ?>">
                                        <?php echo ucfirst($news['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($news['published_at'] ?? $news['created_at'])); ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $news['id']; ?>" class="btn-small">Edit</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
