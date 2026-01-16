<?php
// Helper functions untuk frontend

function time_ago($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) {
        return $diff . ' detik yang lalu';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' menit yang lalu';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' jam yang lalu';
    } elseif ($diff < 604800) {
        return floor($diff / 86400) . ' hari yang lalu';
    } else {
        return date('d M Y', $time);
    }
}

function truncate_text($text, $length = 150) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}

function get_featured_news($db, $limit = 1) {
    $query = "SELECT n.*, c.name as category_name, c.icon as category_icon, u.full_name as author_name 
              FROM news n 
              LEFT JOIN categories c ON n.category_id = c.id 
              LEFT JOIN users u ON n.author_id = u.id 
              WHERE n.status = 'published' AND n.is_featured = 1 
              ORDER BY n.published_at DESC LIMIT :limit";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_breaking_news($db, $limit = 4) {
    $query = "SELECT * FROM news WHERE is_breaking = 1 AND status = 'published' 
              ORDER BY published_at DESC LIMIT :limit";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_latest_news($db, $limit = 6, $offset = 0) {
    $query = "SELECT n.*, c.name as category_name, c.icon as category_icon, u.full_name as author_name 
              FROM news n 
              LEFT JOIN categories c ON n.category_id = c.id 
              LEFT JOIN users u ON n.author_id = u.id 
              WHERE n.status = 'published' 
              ORDER BY n.published_at DESC LIMIT :limit OFFSET :offset";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_categories($db) {
    $query = "SELECT * FROM categories ORDER BY name";
    $stmt = $db->query($query);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_popular_news($db, $limit = 5) {
    $query = "SELECT n.*, c.name as category_name 
              FROM news n 
              LEFT JOIN categories c ON n.category_id = c.id 
              WHERE n.status = 'published' 
              ORDER BY n.views DESC LIMIT :limit";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_announcements($db, $limit = 5) {
    $query = "SELECT * FROM announcements WHERE is_active = 1 
              ORDER BY created_at DESC LIMIT :limit";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_category_icon($category_id, $category_name = null) {
    $icons = [
        1 => '📰', // Berita
        2 => '🎓', // Akademik
        3 => '👥', // Kemahasiswaan
        4 => '🔬', // Penelitian
        5 => '📢', // Pengumuman
        6 => '🖼️', // Galeri
        7 => '📞', // Kontak
    ];
    
    if (isset($icons[$category_id])) {
        return $icons[$category_id];
    }
    
    // Fallback to emoji based on category name
    if ($category_name) {
        $name = strtolower($category_name);
        if (strpos($name, 'akademik') !== false) return '🎓';
        if (strpos($name, 'kemahasiswaan') !== false) return '👥';
        if (strpos($name, 'penelitian') !== false) return '🔬';
        if (strpos($name, 'pengumuman') !== false) return '📢';
        if (strpos($name, 'galeri') !== false) return '🖼️';
        if (strpos($name, 'kontak') !== false) return '📞';
        if (strpos($name, 'berita') !== false) return '📰';
    }
    
    return '📌'; // Default fallback
}
?>
