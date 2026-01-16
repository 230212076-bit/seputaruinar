<?php
require_once 'config.php';

$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = $db->query($categories_query);
$categories = $categories_result->fetchAll(PDO::FETCH_ASSOC);

$users_query = "SELECT id, full_name FROM users WHERE role IN ('admin', 'editor', 'author')";
$users_result = $db->query($users_query);
$users = $users_result->fetchAll(PDO::FETCH_ASSOC);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $content = isset($_POST['content']) ? $_POST['content'] : '';
    $excerpt = isset($_POST['excerpt']) ? trim($_POST['excerpt']) : '';
    $category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
    $author_id = isset($_POST['author_id']) ? (int)$_POST['author_id'] : $_SESSION['admin_id'];
    $status = isset($_POST['status']) ? $_POST['status'] : 'draft';
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_breaking = isset($_POST['is_breaking']) ? 1 : 0;
    $featured_image = null;
    
    // Handle file upload
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/';
        
        // Create upload directory if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_name = $_FILES['featured_image']['name'];
        $file_tmp = $_FILES['featured_image']['tmp_name'];
        $file_size = $_FILES['featured_image']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Validate file
        $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file_ext, $allowed_ext)) {
            $error = 'Format gambar tidak didukung. Gunakan JPG, PNG, GIF, atau WebP.';
        } elseif ($file_size > $max_size) {
            $error = 'Ukuran gambar terlalu besar. Maksimal 5MB.';
        } else {
            // Generate unique filename
            $new_filename = 'news_' . time() . '_' . uniqid() . '.' . $file_ext;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($file_tmp, $upload_path)) {
                $featured_image = 'uploads/' . $new_filename;
            } else {
                $error = 'Gagal mengupload gambar. Silakan coba lagi.';
            }
        }
    }
    
    if (empty($title) || empty($content) || empty($excerpt)) {
        $error = 'Judul, konten, dan ringkasan harus diisi';
    } elseif (empty($error)) {
        if (create_news($db, $title, $content, $excerpt, $category_id, $author_id, $featured_image, $status, $is_featured, $is_breaking)) {
            $success = 'Berita berhasil ditambahkan';
            // Clear form
            $_POST = array();
        } else {
            $error = 'Gagal menambahkan berita';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Berita Baru - Admin Panel SeputarUINAr</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
            box-sizing: border-box;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 200px;
            font-family: 'Courier New', monospace;
        }
        
        .editor-toolbar {
            background: #f8f9fa;
            padding: 10px;
            border: 1px solid #ddd;
            border-bottom: none;
            border-radius: 5px 5px 0 0;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .editor-toolbar button {
            padding: 6px 10px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
            transition: background 0.2s;
        }
        
        .editor-toolbar button:hover {
            background: #e9ecef;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .checkbox-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .checkbox-item {
            display: flex;
            align-items: center;
        }
        
        .checkbox-item input[type="checkbox"] {
            margin-right: 8px;
        }
        
        .checkbox-item label {
            margin: 0;
            font-weight: normal;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn-primary:hover {
            background: #764ba2;
        }
        
        .btn-secondary {
            background: #ccc;
            color: #333;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        
        .btn-secondary:hover {
            background: #999;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
    <script>
        function insertTag(tag) {
            const textarea = document.getElementById('content');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.substring(start, end) || 'teks';
            const openTag = '<' + tag + '>';
            const closeTag = '</' + tag + '>';
            
            textarea.value = textarea.value.substring(0, start) + openTag + selectedText + closeTag + textarea.value.substring(end);
            textarea.selectionStart = start + openTag.length;
            textarea.selectionEnd = start + openTag.length + selectedText.length;
            textarea.focus();
        }
        
        // Preview gambar
        document.getElementById('featured_image').addEventListener('change', function(e) {
            const preview = document.getElementById('preview');
            preview.innerHTML = '';
            
            if (this.files && this.files[0]) {
                const file = this.files[0];
                
                // Validate file size
                if (file.size > 5 * 1024 * 1024) {
                    preview.innerHTML = '<p style="color: red;">❌ Ukuran file terlalu besar (> 5MB)</p>';
                    this.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(event) {
                    preview.innerHTML = '<img src="' + event.target.result + '" style="max-width: 100%; max-height: 300px; border-radius: 5px; border: 1px solid #ddd;">';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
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
            <h1>Buat Berita Baru</h1>
        </div>
        
        <div class="admin-container">
            <div class="recent-section" style="max-width: 900px;">
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="featured_image">📷 Gambar Unggulan</label>
                        <input type="file" id="featured_image" name="featured_image" accept="image/*" style="padding: 8px; border: 2px dashed #667eea; border-radius: 5px;">
                        <small style="color: #666; display: block; margin-top: 8px;">Format: JPG, PNG, GIF, WebP (Maksimal 5MB)</small>
                        <div id="preview" style="margin-top: 15px;"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="title">Judul Berita *</label>
                        <input type="text" id="title" name="title" placeholder="Masukkan judul berita" value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="category_id">Kategori *</label>
                            <select id="category_id" name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="author_id">Penulis *</label>
                            <select id="author_id" name="author_id" required>
                                <?php foreach($users as $user): ?>
                                    <option value="<?php echo $user['id']; ?>" <?php echo $user['id'] === $_SESSION['admin_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($user['full_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="excerpt">Ringkasan *</label>
                        <textarea id="excerpt" name="excerpt" placeholder="Masukkan ringkasan berita" required><?php echo isset($_POST['excerpt']) ? htmlspecialchars($_POST['excerpt']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Konten Berita *</label>
                        <div class="editor-toolbar">
                            <button type="button" onclick="insertTag('p'); return false;" title="Paragraph">¶</button>
                            <button type="button" onclick="insertTag('h2'); return false;" title="Heading 2">H2</button>
                            <button type="button" onclick="insertTag('h3'); return false;" title="Heading 3">H3</button>
                            <button type="button" onclick="insertTag('strong'); return false;" title="Bold"><strong>B</strong></button>
                            <button type="button" onclick="insertTag('em'); return false;" title="Italic"><em>I</em></button>
                            <button type="button" onclick="insertTag('u'); return false;" title="Underline"><u>U</u></button>
                            <button type="button" onclick="insertTag('ul'); return false;" title="List">• List</button>
                            <button type="button" onclick="insertTag('blockquote'); return false;" title="Quote">" "</button>
                            <button type="button" onclick="insertTag('code'); return false;" title="Code">&lt;&gt;</button>
                            <button type="button" onclick="insertTag('a href=\"#\"'); return false;" title="Link">🔗</button>
                        </div>
                        <textarea id="content" name="content" placeholder="Masukkan konten berita dengan tag HTML" required><?php echo isset($_POST['content']) ? $_POST['content'] : ''; ?></textarea>
                        <small style="color: #666; display: block; margin-top: 8px;">Tip: Gunakan tag HTML seperti &lt;p&gt;, &lt;h2&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;ul&gt;, &lt;li&gt;, dll.</small>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="draft" <?php echo (isset($_POST['status']) && $_POST['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo (isset($_POST['status']) && $_POST['status'] === 'published') ? 'selected' : ''; ?>>Dipublikasikan</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="is_featured" name="is_featured" <?php echo isset($_POST['is_featured']) ? 'checked' : ''; ?>>
                            <label for="is_featured">Jadikan Unggulan</label>
                        </div>
                        
                        <div class="checkbox-item">
                            <input type="checkbox" id="is_breaking" name="is_breaking" <?php echo isset($_POST['is_breaking']) ? 'checked' : ''; ?>>
                            <label for="is_breaking">Berita Breaking News</label>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Simpan Berita</button>
                        <a href="news.php" class="btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
