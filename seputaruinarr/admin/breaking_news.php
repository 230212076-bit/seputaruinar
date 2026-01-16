<?php
require_once 'config.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Get all breaking news
$query = "SELECT COUNT(*) as total FROM news WHERE is_breaking = 1";
$result = $db->query($query);
$total_news = $result->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_news / $limit);

$all_breaking_news = "SELECT n.id, n.title, n.status, n.published_at, u.full_name, c.name as category 
                      FROM news n 
                      LEFT JOIN users u ON n.author_id = u.id 
                      LEFT JOIN categories c ON n.category_id = c.id 
                      WHERE n.is_breaking = 1
                      ORDER BY n.published_at DESC LIMIT :limit OFFSET :offset";
$stmt = $db->prepare($all_breaking_news);
$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$breaking_news_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle add breaking news
if (isset($_GET['action']) && $_GET['action'] === 'add' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $update_query = "UPDATE news SET is_breaking = 1 WHERE id = :id";
    $stmt = $db->prepare($update_query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    if ($stmt->execute()) {
        header('Location: breaking_news.php?success=1');
        exit;
    }
}

// Handle toggle breaking news
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query = "SELECT is_breaking FROM news WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $news = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($news) {
        $new_breaking = $news['is_breaking'] ? 0 : 1;
        $update_query = "UPDATE news SET is_breaking = :is_breaking WHERE id = :id";
        $stmt = $db->prepare($update_query);
        $stmt->bindParam(':is_breaking', $new_breaking, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
    header('Location: breaking_news.php');
    exit;
}

// Get available news to add as breaking
$available_query = "SELECT n.id, n.title, n.status FROM news n 
                   WHERE n.is_breaking = 0 AND n.status = 'published'
                   ORDER BY n.published_at DESC LIMIT 50";
$available_result = $db->query($available_query);
$available_news = $available_result->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Breaking News - Admin Panel SeputarUINAr</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        .running-text-preview {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            color: white;
            font-weight: 600;
            overflow: hidden;
            height: 50px;
            display: flex;
            align-items: center;
        }
        
        .running-text-content {
            display: flex;
            gap: 3rem;
            animation: scroll-left 15s linear infinite;
            white-space: nowrap;
        }
        
        .running-text-content:hover {
            animation-play-state: paused;
        }
        
        @keyframes scroll-left {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        
        .running-item {
            display: inline-flex;
            gap: 0.5rem;
            align-items: center;
        }
        
        .quick-add-form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            align-items: flex-end;
        }
        
        .form-row select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }
        
        .btn-add {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .btn-add:hover {
            background: #764ba2;
        }
        
        .breaking-badge {
            display: inline-block;
            background: #dc2626;
            color: white;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 8px;
        }
        
        .stats-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .stat-item h3 {
            margin: 0 0 8px 0;
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
        }
        
        .stat-item p {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            color: #333;
        }
    </style>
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
            <a href="news.php" class="nav-item">
                <span class="icon">📝</span>
                <span class="text">Berita</span>
            </a>
            <a href="breaking_news.php" class="nav-item active">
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
            <h1>🔥 Kelola Breaking News / Running Text</h1>
        </div>
        
        <div class="admin-container">
            <!-- Success Message -->
            <?php if (isset($_GET['success'])): ?>
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                    ✅ Berita berhasil ditambahkan ke Running Text
                </div>
            <?php endif; ?>
            
            <!-- Preview -->
            <div class="running-text-preview">
                <div class="running-text-content">
                    <?php foreach($breaking_news_list as $bn): ?>
                        <div class="running-item">
                            <span>🔴</span>
                            <span><?php echo htmlspecialchars(substr($bn['title'], 0, 50)); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Statistics -->
            <div class="stats-box">
                <div class="stat-item">
                    <h3>Total Breaking News</h3>
                    <p><?php echo $total_news; ?></p>
                </div>
                <div class="stat-item">
                    <h3>Published</h3>
                    <p><?php echo count(array_filter($breaking_news_list, fn($n) => $n['status'] === 'published')); ?></p>
                </div>
                <div class="stat-item">
                    <h3>Draft</h3>
                    <p><?php echo count(array_filter($breaking_news_list, fn($n) => $n['status'] === 'draft')); ?></p>
                </div>
            </div>
            
            <!-- Quick Add Form -->
            <div class="quick-add-form">
                <h3 style="margin-top: 0;">➕ Tambah Berita ke Running Text</h3>
                <form method="GET" action="breaking_news.php">
                    <div class="form-row">
                        <input type="hidden" name="action" value="add">
                        <select name="id" id="newsSelect" required>
                            <option value="">Pilih berita untuk ditambahkan ke Running Text...</option>
                            <?php foreach($available_news as $news): ?>
                                <option value="<?php echo $news['id']; ?>">
                                    <?php echo htmlspecialchars(substr($news['title'], 0, 60)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn-add">Tambah ke Running Text</button>
                    </div>
                </form>
            </div>
            
            <!-- Breaking News Table -->
            <div class="recent-section">
                <div class="section-header">
                    <h2>Berita di Running Text</h2>
                </div>
                
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Penulis</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($breaking_news_list)): ?>
                                <?php foreach($breaking_news_list as $news): ?>
                                <tr>
                                    <td><?php echo $news['id']; ?></td>
                                    <td class="title-cell"><?php echo htmlspecialchars(substr($news['title'], 0, 50)); ?></td>
                                    <td><?php echo htmlspecialchars($news['category'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($news['full_name'] ?? 'System'); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $news['status']; ?>">
                                            <?php echo ucfirst($news['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($news['published_at'])); ?></td>
                                    <td>
                                        <a href="edit.php?id=<?php echo $news['id']; ?>" class="btn-small">Edit</a>
                                        <a href="breaking_news.php?action=toggle&id=<?php echo $news['id']; ?>" class="btn-small" style="background: #6c757d; margin-left: 5px;" onclick="return confirm('Hapus dari Running Text?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 30px; color: #999;">
                                        Belum ada berita di Running Text. Tambahkan berita untuk ditampilkan di Running Text.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div style="margin-top: 20px; text-align: center;">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="breaking_news.php?page=<?php echo $i; ?>" class="pagination-btn" style="display: inline-block; padding: 8px 12px; margin: 0 4px; background: <?php echo $i === $page ? '#667eea' : '#f0f0f0'; ?>; color: <?php echo $i === $page ? 'white' : '#333'; ?>; text-decoration: none; border-radius: 5px;">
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
