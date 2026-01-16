<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

$cat_slug = isset($_GET['cat']) ? $_GET['cat'] : '';

if (!$cat_slug) {
    header("Location: index.php");
    exit();
}

// Get category info
$query = "SELECT * FROM categories WHERE slug = :slug";
$stmt = $db->prepare($query);
$stmt->bindParam(':slug', $cat_slug);
$stmt->execute();
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header("Location: index.php");
    exit();
}

// Get news by category
$query = "SELECT n.*, c.name as category_name, c.icon as category_icon, u.full_name as author_name 
          FROM news n 
          LEFT JOIN categories c ON n.category_id = c.id 
          LEFT JOIN users u ON n.author_id = u.id 
          WHERE c.slug = :slug AND n.status = 'published' 
          ORDER BY n.published_at DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(':slug', $cat_slug);
$stmt->execute();
$news_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = $category['name'];
include 'includes/header.php';
?>

<style>
.category-header {
    background: linear-gradient(135deg, <?php echo $category['color']; ?> 0%, #0f4c23 100%);
    padding: 3rem 0;
    color: white;
    text-align: center;
}

.category-header h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
}
</style>

<div class="category-header">
    <div class="container">
        <h1><?php echo get_category_icon($category['id'], $category['name']) . ' ' . htmlspecialchars($category['name']); ?></h1>
        <p>Berita terkini seputar <?php echo strtolower($category['name']); ?></p>
    </div>
</div>

<main class="main-content">
    <div class="container">
        <div class="news-grid">
            <?php foreach($news_list as $news): ?>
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
</main>

<?php include 'includes/footer.php';