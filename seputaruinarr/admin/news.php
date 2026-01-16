<?php
require_once 'config.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get all news with pagination
$query = "SELECT COUNT(*) as total FROM news";
$result = $db->query($query);
$total_news = $result->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_news / $limit);

$all_news = get_all_news($db, $limit, $offset);

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    delete_news($db, (int)$_GET['id']);
    header('Location: news.php');
    exit;
}

// Handle status update
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $new_status = $_GET['status'] === 'published' ? 'draft' : 'published';
    $query = "UPDATE news SET status = :status WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':status', $new_status);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    header('Location: news.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - Admin Panel SeputarUINAr</title>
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
            <a href="index.php" class="nav-item">
                <span class="icon">📊</span>
                <span class="text">Dashboard</span>
            </a>
            <a href="news.php" class="nav-item active">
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
            <h1>Kelola Berita</h1>
            <a href="create.php" class="btn-primary" style="background: #667eea; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: 600;">+ Berita Baru</a>
        </div>
        
        <div class="admin-container">
            <!-- News Table -->
            <div class="recent-section">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Penulis</th>
                                <th>Status</th>
                                <th>Views</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($all_news as $news): ?>
                            <tr>
                                <td><?php echo $news['id']; ?></td>
                                <td class="title-cell"><?php echo htmlspecialchars(substr($news['title'], 0, 50)); ?></td>
                                <td><?php echo htmlspecialchars($news['category'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($news['full_name'] ?? 'System'); ?></td>
                                <td>
                                    <a href="news.php?action=toggle&id=<?php echo $news['id']; ?>&status=<?php echo $news['status']; ?>" class="badge badge-<?php echo $news['status']; ?>" style="cursor: pointer;">
                                        <?php echo ucfirst($news['status']); ?>
                                    </a>
                                </td>
                                <td><?php echo number_format($news['views']); ?></td>
                                <td><?php echo date('d M Y', strtotime($news['published_at'] ?? date('Y-m-d'))); ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $news['id']; ?>" class="btn-small">Edit</a>
                                    <a href="news.php?action=delete&id=<?php echo $news['id']; ?>" class="btn-small" style="background: #dc3545; margin-left: 5px;" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div style="margin-top: 20px; text-align: center;">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="news.php?page=<?php echo $i; ?>" class="pagination-btn" style="display: inline-block; padding: 8px 12px; margin: 0 4px; background: <?php echo $i === $page ? '#667eea' : '#f0f0f0'; ?>; color: <?php echo $i === $page ? 'white' : '#333'; ?>; text-decoration: none; border-radius: 5px;">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
