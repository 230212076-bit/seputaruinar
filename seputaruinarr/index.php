<?php
$page_title = "Beranda";
include 'includes/header.php';

// Get data
$featured_news = get_featured_news($db, 1);
$breaking_news = get_breaking_news($db, 4);
$latest_news = get_latest_news($db, 6);
$popular_news = get_popular_news($db, 5);
$announcements = get_announcements($db, 4);
$categories = get_categories($db);
?>

<!-- Breaking News Ticker -->
<div class="breaking-ticker">
    <div class="container">
        <div class="ticker-content">
            <span class="ticker-label">🔴 BREAKING NEWS</span>
            <div class="ticker-items" id="tickerItems">
                <?php if (!empty($breaking_news)): ?>
                    <?php foreach($breaking_news as $bn): ?>
                        <span class="ticker-item">
                            <span style="color: #fbbf24;">▸</span>
                            <a href="news_detail.php?slug=<?php echo $bn['slug']; ?>" style="color: white; text-decoration: none; hover: underline;">
                                <?php echo htmlspecialchars($bn['title']); ?>
                            </a>
                        </span>
                    <?php endforeach; ?>
                    <!-- Duplicate for seamless loop -->
                    <?php foreach($breaking_news as $bn): ?>
                        <span class="ticker-item">
                            <span style="color: #fbbf24;">▸</span>
                            <a href="news_detail.php?slug=<?php echo $bn['slug']; ?>" style="color: white; text-decoration: none;">
                                <?php echo htmlspecialchars($bn['title']); ?>
                            </a>
                        </span>
                    <?php endforeach; ?>
                <?php else: ?>
                    <span class="ticker-item">📰 Tidak ada berita breaking news saat ini</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-loop the ticker
document.addEventListener('DOMContentLoaded', function() {
    const tickerItems = document.getElementById('tickerItems');
    if (tickerItems) {
        // Duplicate items for seamless scrolling
        const items = tickerItems.querySelectorAll('.ticker-item');
        if (items.length > 0) {
            items.forEach(item => {
                const clone = item.cloneNode(true);
                tickerItems.appendChild(clone);
            });
        }
    }
});
</script>

<!-- Hero Section -->
<?php if (!empty($featured_news)): 
    $hero = $featured_news[0];
?>
<section class="hero">
    <div class="hero-slider">
        <div class="hero-slide active">
            <div class="container">
                <div class="hero-content">
                    <div class="hero-text">
                        <span class="hero-category">🏆 BERITA UTAMA</span>
                        <h2><?php echo htmlspecialchars($hero['title']); ?></h2>
                        <p><?php echo htmlspecialchars($hero['excerpt']); ?></p>
                        <div class="hero-meta">
                            <span>📅 <?php echo date('d M Y', strtotime($hero['published_at'])); ?></span>
                            <span>✍️ <?php echo htmlspecialchars($hero['author_name']); ?></span>
                            <span>👁️ <?php echo number_format($hero['views']); ?> views</span>
                        </div>
                        <div class="hero-buttons">
                            <a href="news_detail.php?slug=<?php echo $hero['slug']; ?>" class="btn btn-primary">Baca Selengkapnya →</a>
                        </div>
                    </div>
                    <div class="hero-featured">
                        <div class="featured-image">
                            <?php if ($hero['featured_image']): ?>
                                <img src="<?php echo htmlspecialchars($hero['featured_image']); ?>" alt="<?php echo htmlspecialchars($hero['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <div style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; font-size: 3em; background: #f0f0f0;">
                                    <?php echo get_category_icon($hero['category_id'], $hero['category_name']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h3 class="featured-title"><?php echo htmlspecialchars($hero['title']); ?></h3>
                        <p class="featured-excerpt"><?php echo truncate_text($hero['excerpt'], 150); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Category Tabs -->
<div class="category-tabs">
    <div class="container">
        <div class="tabs-container">
            <a href="index.php" class="tab active">🔥 Trending</a>
            <?php foreach($categories as $cat): ?>
                <a href="category.php?cat=<?php echo $cat['slug']; ?>" class="tab">
                    <?php echo get_category_icon($cat['id'], $cat['name']); ?> <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Main Content -->
<main class="main-content">
    <div class="container">
        <div class="content-grid">
            <!-- Main Content Area -->
            <div>
                <!-- Section: Berita Terkini -->
                <div class="section-header">
                    <h2 class="section-title">Berita Terkini</h2>
                    <a href="#" class="view-all">Lihat Semua →</a>
                </div>
                <div class="news-grid">
                    <?php foreach($latest_news as $news): ?>
                    <article class="news-card">
                        <div class="news-card-image">
                            <?php if ($news['featured_image']): ?>
                                <img src="<?php echo htmlspecialchars($news['featured_image']); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <div style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; font-size: 2em; background: #f0f0f0;">
                                    <?php echo get_category_icon($news['category_id'], $news['category_name']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="news-card-content">
                            <span class="category-badge"><?php echo htmlspecialchars($news['category_name']); ?></span>
                            <h3 class="news-card-title"><?php echo htmlspecialchars($news['title']); ?></h3>
                            <div class="article-meta">
                                <span>📅 <?php echo date('d M Y', strtotime($news['published_at'])); ?></span>
                                <span>👁️ <?php echo number_format($news['views']); ?> views</span>
                            </div>
                            <p class="news-excerpt">
                                <?php echo truncate_text($news['excerpt'], 120); ?>
                            </p>
                            <a href="news_detail.php?slug=<?php echo $news['slug']; ?>" class="read-more">Baca Selengkapnya →</a>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- Pengumuman Penting -->
                <div class="sidebar-widget">
                    <h3 class="widget-title">📢 Pengumuman Penting</h3>
                    <?php foreach($announcements as $announcement): ?>
                    <div class="sidebar-item">
                        <h4 class="sidebar-item-title"><?php echo htmlspecialchars($announcement['title']); ?></h4>
                        <div class="sidebar-meta">
                            <span>📅 <?php echo date('d M Y', strtotime($announcement['created_at'])); ?></span>
                            <span>👁️ <?php echo number_format($announcement['views']); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Berita Populer -->
                <div class="sidebar-widget">
                    <h3 class="widget-title">🔥 Berita Populer</h3>
                    <?php foreach($popular_news as $popular): ?>
                    <div class="sidebar-item">
                        <h4 class="sidebar-item-title">
                            <a href="news_detail.php?slug=<?php echo $popular['slug']; ?>" style="color: inherit; text-decoration: none;">
                                <?php echo htmlspecialchars($popular['title']); ?>
                            </a>
                        </h4>
                        <div class="sidebar-meta">
                            <span>📅 <?php echo date('d M', strtotime($popular['published_at'])); ?></span>
                            <span>👁️ <?php echo number_format($popular['views']); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Newsletter -->
                <div class="sidebar-widget newsletter-widget">
                    <h3 class="widget-title">📧 Newsletter</h3>
                    <p style="margin-bottom: 1.5rem; opacity: 0.95;">Dapatkan berita terbaru langsung ke email Anda!</p>
                    <form class="newsletter-form" method="POST" action="subscribe.php">
                        <input type="email" name="email" class="newsletter-input" placeholder="Email Anda" required>
                        <button type="submit" class="newsletter-btn">Berlangganan</button>
                    </form>
                </div>

                <!-- Tag Populer -->
                <div class="sidebar-widget">
                    <h3 class="widget-title">🏷️ Tag Populer</h3>
                    <div class="tags-container">
                        <span class="tag">Akademik</span>
                        <span class="tag">Kemahasiswaan</span>
                        <span class="tag">Penelitian</span>
                        <span class="tag">Beasiswa</span>
                        <span class="tag">Pengumuman</span>
                        <span class="tag">Prestasi</span>
                        <span class="tag">Event</span>
                        <span class="tag">Wisuda</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>