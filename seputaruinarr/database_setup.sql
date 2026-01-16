-- Create tables for SeputarUINAr project

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor', 'author') DEFAULT 'author',
    avatar VARCHAR(255),
    bio TEXT,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    icon VARCHAR(50),
    color VARCHAR(7),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- News table
CREATE TABLE IF NOT EXISTS news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT NOT NULL,
    excerpt TEXT,
    featured_image VARCHAR(255),
    category_id INT,
    author_id INT,
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    is_featured BOOLEAN DEFAULT 0,
    is_breaking BOOLEAN DEFAULT 0,
    views INT DEFAULT 0,
    published_at TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_published (published_at),
    INDEX idx_featured (is_featured),
    INDEX idx_breaking (is_breaking)
);

-- Announcements table
CREATE TABLE IF NOT EXISTS announcements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    type ENUM('info', 'warning', 'success', 'danger') DEFAULT 'info',
    is_active BOOLEAN DEFAULT 1,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO categories (name, slug, description, icon, color) VALUES
('Berita', 'berita', 'Berita terkini dari UIN Ar-Raniry', '📰', '#FF6B6B'),
('Akademik', 'akademik', 'Informasi akademik dan pendidikan', '📚', '#4ECDC4'),
('Kemahasiswaan', 'kemahasiswaan', 'Kegiatan dan informasi kemahasiswaan', '👥', '#45B7D1'),
('Penelitian', 'penelitian', 'Hasil penelitian dan inovasi', '🔬', '#96CEB4'),
('Pengumuman', 'pengumuman', 'Pengumuman resmi universitas', '📢', '#FFEAA7'),
('Galeri', 'galeri', 'Galeri foto dan video', '📸', '#DDA0DD'),
('Kontak', 'kontak', 'Informasi kontak', '📞', '#B0E0E6');

INSERT INTO users (full_name, email, password, role) VALUES
('Admin Berita', 'admin@uinar.ac.id', SHA2('admin123', 256), 'admin'),
('Editor Berita', 'editor@uinar.ac.id', SHA2('editor123', 256), 'editor');

INSERT INTO announcements (title, content, type, is_active) VALUES
('Selamat Datang di Portal Berita UIN Ar-Raniry', 'Portal berita resmi UIN Ar-Raniry menyediakan informasi terkini tentang berita, akademik, dan kegiatan kampus.', 'info', 1);

-- Insert sample news
INSERT INTO news (title, slug, content, excerpt, category_id, author_id, status, published_at) VALUES
('Selamat Datang di Portal Berita UIN Ar-Raniry', 'selamat-datang-portal-berita', 
'<p>Portal Berita UIN Ar-Raniry adalah platform informasi terkini dari Universitas Islam Negeri Ar-Raniry Banda Aceh.</p><p>Portal ini menyediakan berbagai informasi mengenai:</p><ul><li>Berita dan pengumuman terkini</li><li>Informasi akademik</li><li>Kegiatan kemahasiswaan</li><li>Hasil penelitian</li><li>Galeri foto dan video</li></ul>',
'Portal berita resmi UIN Ar-Raniry dengan berbagai informasi terkini', 
1, 1, 'published', NOW());
