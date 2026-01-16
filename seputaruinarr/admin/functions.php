<?php
// Admin functions

function get_admin_stats($db) {
    $stats = array();
    
    // Total news
    $query = "SELECT COUNT(*) as count FROM news";
    $result = $db->query($query);
    $stats['total_news'] = $result->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Published news
    $query = "SELECT COUNT(*) as count FROM news WHERE status = 'published'";
    $result = $db->query($query);
    $stats['published_news'] = $result->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Draft news
    $query = "SELECT COUNT(*) as count FROM news WHERE status = 'draft'";
    $result = $db->query($query);
    $stats['draft_news'] = $result->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Total categories
    $query = "SELECT COUNT(*) as count FROM categories";
    $result = $db->query($query);
    $stats['total_categories'] = $result->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Total users
    $query = "SELECT COUNT(*) as count FROM users";
    $result = $db->query($query);
    $stats['total_users'] = $result->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Total views
    $query = "SELECT COALESCE(SUM(views), 0) as total FROM news";
    $result = $db->query($query);
    $stats['total_views'] = $result->fetch(PDO::FETCH_ASSOC)['total'];
    
    return $stats;
}

function get_recent_news($db, $limit = 5) {
    $query = "SELECT n.id, n.title, n.status, n.published_at, u.full_name, c.name as category 
              FROM news n 
              LEFT JOIN users u ON n.author_id = u.id 
              LEFT JOIN categories c ON n.category_id = c.id 
              ORDER BY n.created_at DESC LIMIT :limit";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_all_news($db, $limit = 20, $offset = 0) {
    $query = "SELECT n.id, n.title, n.status, n.is_featured, n.is_breaking, n.views, 
                     n.published_at, u.full_name, c.name as category 
              FROM news n 
              LEFT JOIN users u ON n.author_id = u.id 
              LEFT JOIN categories c ON n.category_id = c.id 
              ORDER BY n.created_at DESC LIMIT :limit OFFSET :offset";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_news_by_id($db, $id) {
    $query = "SELECT * FROM news WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function verify_admin_login($db, $email, $password) {
    $query = "SELECT * FROM users WHERE email = :email AND role = 'admin' AND is_active = 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && hash('sha256', $password) === $user['password']) {
        return $user;
    }
    return false;
}

function create_news($db, $title, $content, $excerpt, $category_id, $author_id, $featured_image = null, $status = 'draft', $is_featured = 0, $is_breaking = 0) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
    
    $query = "INSERT INTO news (title, slug, content, excerpt, category_id, author_id, featured_image, status, is_featured, is_breaking, published_at) 
              VALUES (:title, :slug, :content, :excerpt, :category_id, :author_id, :featured_image, :status, :is_featured, :is_breaking, :published_at)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':slug', $slug);
    $stmt->bindParam(':content', $content);
    $stmt->bindParam(':excerpt', $excerpt);
    $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
    $stmt->bindParam(':author_id', $author_id, PDO::PARAM_INT);
    $stmt->bindParam(':featured_image', $featured_image);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':is_featured', $is_featured, PDO::PARAM_INT);
    $stmt->bindParam(':is_breaking', $is_breaking, PDO::PARAM_INT);
    
    $published_at = ($status === 'published') ? date('Y-m-d H:i:s') : null;
    $stmt->bindParam(':published_at', $published_at);
    
    return $stmt->execute();
}

function update_news($db, $id, $title, $content, $excerpt, $category_id, $status = 'draft', $is_featured = 0, $is_breaking = 0) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
    
    $query = "UPDATE news SET title = :title, slug = :slug, content = :content, excerpt = :excerpt, 
              category_id = :category_id, status = :status, is_featured = :is_featured, 
              is_breaking = :is_breaking, published_at = CASE WHEN status != :status AND :status = 'published' 
              THEN NOW() ELSE published_at END WHERE id = :id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':slug', $slug);
    $stmt->bindParam(':content', $content);
    $stmt->bindParam(':excerpt', $excerpt);
    $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':is_featured', $is_featured, PDO::PARAM_INT);
    $stmt->bindParam(':is_breaking', $is_breaking, PDO::PARAM_INT);
    
    return $stmt->execute();
}

function delete_news($db, $id) {
    $query = "DELETE FROM news WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
}

function logout_admin() {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
