<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

if (!$slug) {
    header("Location: index.php");
    exit();
}

// Get news detail
$query = "SELECT n.*, c.id as category_id, c.name as category_name, c.color as category_color, u.full_name as author_name 
          FROM news n 
          LEFT JOIN categories c ON n.category_id = c.id 
          LEFT JOIN users u ON n.author_id = u.id 
          WHERE n.slug = :slug AND n.status = 'published'";
$stmt = $db->prepare($query);
$stmt->bindParam(':slug', $slug);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    header("Location: index.php");
    exit();
}

$news = $stmt->fetch(PDO::FETCH_ASSOC);

// Update views
$update = "UPDATE news SET views = views + 1 WHERE id = :id";
$stmt = $db->prepare($update);
$stmt->bindParam(':id', $news['id']);
$stmt->execute();

$page_title = $news['title'];
include 'includes/header.php';
?>

<style>
.article-container {
    max-width: 900px;
    margin: 3rem auto;
    padding: 0 20px;
}

.article-header {
    background: white;
    padding: 3rem;
    border-radius: 16px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.08);
    margin-bottom: 2rem;
}

.featured-image {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 2rem;
    display: block;
}

.article-category {
    display: inline-block;
    background: <?php echo $news['category_color']; ?>;
    color: white;
    padding: 0.5rem 1.2rem;
    border-radius: 25px;
    font-weight: 700;
    margin-bottom: 1.5rem;
}

.article-title {
    font-size: 2.5rem;
    color: #0f4c23;
    margin-bottom: 1.5rem;
    line-height: 1.3;
}

.article-meta {
    display: flex;
    gap: 2rem;
    color: #666;
    padding: 1.5rem 0;
    border-top: 2px solid #e5e7eb;
    border-bottom: 2px solid #e5e7eb;
}

.article-body {
    background: white;
    padding: 3rem;
    border-radius: 16px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.08);
}

.article-content {
    font-size: 1.1rem;
    line-height: 1.9;
    color: #374151;
}

.article-content p {
    margin-bottom: 1.5rem;
}

.back-link {
    display: inline-block;
    background: #16a34a;
    color: white;
    padding: 0.8rem 1.5rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    margin-bottom: 2rem;
}

.back-link:hover {
    background: #15803d;
}
</style>

<div class="article-container">
    <a href="index.php" class="back-link">← Kembali ke Beranda</a>
    
    <article class="article-header">
        <?php if ($news['featured_image']): ?>
            <img src="<?php echo htmlspecialchars($news['featured_image']); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>" class="featured-image">
        <?php endif; ?>
        <span class="article-category">
            <?php echo get_category_icon($news['category_id'], $news['category_name']) . ' ' . $news['category_name']; ?>
        </span>
        <h1 class="article-title"><?php echo htmlspecialchars($news['title']); ?></h1>
        <div class="article-meta">
            <span>✍️ <?php echo htmlspecialchars($news['author_name']); ?></span>
            <span>📅 <?php echo date('d F Y, H:i', strtotime($news['published_at'])); ?> WIB</span>
            <span>👁️ <?php echo number_format($news['views']); ?> views</span>
        </div>
    </article>

    <div class="article-body">
        <div class="article-content">
            <?php echo nl2br(htmlspecialchars($news['content'])); ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>