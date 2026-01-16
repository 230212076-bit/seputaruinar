-- Insert sample news for all categories

-- BERITA (News) - category_id: 1
INSERT INTO news (title, slug, content, excerpt, category_id, author_id, status, is_featured, is_breaking, published_at) VALUES
('Universitas Terus Tingkatkan Fasilitas Kampus', 'universitas-tingkatkan-fasilitas-kampus', 
'<p>UIN Ar-Raniry terus melakukan peningkatan fasilitas untuk mendukung kegiatan akademik dan kemahasiswaan. Pembangunan gedung baru telah mencapai 80% dan direncanakan selesai pada akhir tahun ini.</p><p>Fasilitas yang dibangun antara lain laboratorium komputer, ruang kuliah modern, dan perpustakaan digital.</p>',
'UIN Ar-Raniry terus meningkatkan fasilitas kampus untuk mendukung pembelajaran yang lebih baik.', 
1, 1, 'published', 1, 0, NOW()),

('Mahasiswa UIN Raih Penghargaan Tingkat Nasional', 'mahasiswa-uin-raih-penghargaan-nasional',
'<p>Tiga mahasiswa UIN Ar-Raniry berhasil meraih penghargaan bergengsi di kompetisi tingkat nasional. Mereka memenangkan kategori inovasi teknologi dan desain grafis.</p><p>Rektor UIN Ar-Raniry memberikan apresiasi tinggi atas prestasi cemerlang ini dan berkomitmen terus mendorong mahasiswa berprestasi.</p>',
'Mahasiswa UIN Ar-Raniry berhasil meraih prestasi di tingkat nasional.',
1, 1, 'published', 0, 1, NOW()),

('Kerjasama Akademik dengan Universitas Internasional', 'kerjasama-akademik-universitas-internasional',
'<p>UIN Ar-Raniry menjalin kerjasama akademik dengan beberapa universitas terkemuka dari luar negeri. Kesepakatan ini mencakup program pertukaran pelajar dan penelitian bersama.</p><p>Diharapkan kerjasama ini dapat meningkatkan kualitas akademik dan memberikan pengalaman internasional kepada mahasiswa.</p>',
'UIN Ar-Raniry membuka program kerjasama dengan universitas internasional.',
1, 1, 'published', 0, 0, DATE_SUB(NOW(), INTERVAL 1 DAY)),

-- AKADEMIK (Academic) - category_id: 2
('Penerimaan Mahasiswa Baru TA 2026/2027 Dibuka', 'penerimaan-mahasiswa-baru-ta-2026-2027',
'<p>Panitia Penerimaan Mahasiswa Baru UIN Ar-Raniry resmi membuka pendaftaran untuk Tahun Akademik 2026/2027. Pendaftaran dilakukan secara online melalui portal resmi universitas.</p><p>Tersedia berbagai program studi di tingkat Sarjana dan Pascasarjana dengan berbagai jalur penerimaan.</p>',
'Pendaftaran mahasiswa baru TA 2026/2027 UIN Ar-Raniry telah dibuka.',
2, 1, 'published', 1, 0, NOW()),

('Kurikulum Baru Program Studi Teknik Informatika', 'kurikulum-baru-teknik-informatika',
'<p>Program Studi Teknik Informatika meluncurkan kurikulum baru yang lebih relevan dengan industri 4.0. Kurikulum ini mengedepankan pembelajaran praktis dan kolaborasi dengan industri.</p><p>Perubahan kurikulum berlaku mulai Tahun Akademik 2026/2027.</p>',
'Teknik Informatika meluncurkan kurikulum baru yang lebih modern dan relevan.',
2, 1, 'published', 0, 0, DATE_SUB(NOW(), INTERVAL 2 DAY)),

('Beasiswa Penuh untuk Mahasiswa Berprestasi', 'beasiswa-penuh-mahasiswa-berprestasi',
'<p>UIN Ar-Raniry menawarkan program beasiswa penuh untuk mahasiswa berprestasi akademik. Program ini mencakup biaya pendidikan, uang hidup bulanan, dan asuransi kesehatan.</p><p>Pendaftaran beasiswa dibuka hingga akhir bulan Januari 2026.</p>',
'Program beasiswa penuh tersedia untuk mahasiswa berprestasi di UIN Ar-Raniry.',
2, 1, 'published', 0, 0, DATE_SUB(NOW(), INTERVAL 3 DAY)),

-- KEMAHASISWAAN (Student Affairs) - category_id: 3
('Festival Seni dan Budaya Mahasiswa UIN Ar-Raniry', 'festival-seni-budaya-mahasiswa',
'<p>Mahasiswa UIN Ar-Raniry mengadakan Festival Seni dan Budaya yang meriah dengan menampilkan berbagai talenta mahasiswa. Acara ini berlangsung selama tiga hari dengan ratusan peserta.</p><p>Kegiatan ini menjadi wadah apresiasi seni dan pengenalan budaya lokal kepada seluruh civitas akademika.</p>',
'Festival seni dan budaya mahasiswa UIN Ar-Raniry menampilkan beragam talenta.',
3, 1, 'published', 1, 0, NOW()),

('Pelantikan Pengurus BEM Periode 2026', 'pelantikan-pengurus-bem-2026',
'<p>Pengurus Badan Eksekutif Mahasiswa (BEM) UIN Ar-Raniry periode 2026 telah dilantik secara resmi. Para pengurus siap membawa misi untuk meningkatkan keberdayaan mahasiswa dan partisipasi dalam organisasi kemahasiswaan.</p>',
'Pengurus BEM UIN Ar-Raniry periode 2026 telah dilantik resmi.',
3, 1, 'published', 0, 0, DATE_SUB(NOW(), INTERVAL 1 DAY)),

('Kegiatan Pengabdian Masyarakat Mahasiswa', 'kegiatan-pengabdian-masyarakat-mahasiswa',
'<p>Mahasiswa UIN Ar-Raniry melaksanakan program pengabdian masyarakat di desa-desa terpencil. Program ini mencakup pelatihan keterampilan, pemberian beasiswa, dan perbaikan infrastruktur.</p><p>Kegiatan ini merupakan bentuk kepedulian mahasiswa terhadap masyarakat sekitar.</p>',
'Mahasiswa UIN Ar-Raniry aktif melaksanakan pengabdian kepada masyarakat.',
3, 1, 'published', 0, 0, DATE_SUB(NOW(), INTERVAL 2 DAY)),

-- PENELITIAN (Research) - category_id: 4
('Hasil Penelitian tentang Perubahan Iklim di Aceh', 'penelitian-perubahan-iklim-aceh',
'<p>Tim peneliti dari Fakultas Sains UIN Ar-Raniry telah menyelesaikan penelitian mendalam tentang dampak perubahan iklim terhadap ekosistem laut di Aceh. Hasil penelitian ini dipublikasikan di jurnal internasional terkemuka.</p><p>Penelitian ini diharapkan dapat menjadi dasar kebijakan konservasi laut.</p>',
'Penelitian dampak perubahan iklim di Aceh mendapat publikasi internasional.',
4, 1, 'published', 1, 0, NOW()),

('Inovasi Teknologi Pertanian Berkelanjutan', 'inovasi-teknologi-pertanian-berkelanjutan',
'<p>Peneliti UIN Ar-Raniry berhasil mengembangkan teknologi pertanian berkelanjutan yang ramah lingkungan. Teknologi ini telah diuji cobakan kepada petani lokal dengan hasil yang memuaskan.</p><p>Inovasi ini diharapkan dapat meningkatkan produktivitas pertanian tanpa merusak lingkungan.</p>',
'Peneliti UIN Ar-Raniry mengembangkan teknologi pertanian berkelanjutan.',
4, 1, 'published', 0, 0, DATE_SUB(NOW(), INTERVAL 1 DAY)),

('Jurnal Ilmiah Edisi Terbaru Dipublikasikan', 'jurnal-ilmiah-edisi-terbaru',
'<p>Jurnal Ilmiah UIN Ar-Raniry edisi terbaru kini telah dipublikasikan dengan 25 artikel riset dari berbagai disiplin ilmu. Jurnal ini terindeks dalam basis data internasional dan dapat diakses secara gratis.</p>',
'Jurnal ilmiah terbaru UIN Ar-Raniry dengan 25 artikel riset dipublikasikan.',
4, 1, 'published', 0, 0, DATE_SUB(NOW(), INTERVAL 2 DAY)),

-- PENGUMUMAN (Announcements) - category_id: 5
('Libur Semester Genap TA 2025/2026', 'libur-semester-genap-2025-2026',
'<p>Pengumuman resmi bahwa libur semester genap Tahun Akademik 2025/2026 dimulai tanggal 1 Februari 2026 hingga 15 Februari 2026. Kegiatan akademik dimulai kembali tanggal 16 Februari 2026.</p><p>Seluruh mahasiswa, dosen, dan karyawan diminta mencatat jadwal penting ini.</p>',
'Libur semester genap UIN Ar-Raniry mulai 1-15 Februari 2026.',
5, 1, 'published', 0, 0, NOW()),

('Penutupan Gedung Rektorat untuk Renovasi', 'penutupan-gedung-rektorat-renovasi',
'<p>Gedung Rektorat akan ditutup mulai tanggal 20 Januari hingga 28 Februari 2026 untuk keperluan renovasi dan perawatan. Selama masa penutupan, pelayanan administratif dipindahkan ke lokasi sementara.</p><p>Kami memohon maaf atas ketidaknyamanan yang ditimbulkan.</p>',
'Gedung Rektorat ditutup untuk renovasi bulan Januari-Februari 2026.',
5, 1, 'published', 0, 0, DATE_SUB(NOW(), INTERVAL 1 DAY)),

('Jadwal Ujian Akhir Semester Genap', 'jadwal-ujian-akhir-semester-genap',
'<p>Jadwal Ujian Akhir Semester (UAS) Genap Tahun Akademik 2025/2026 sudah tersedia di portal akademik. UAS akan dilaksanakan dari tanggal 26 Januari hingga 6 Februari 2026.</p><p>Mahasiswa diminta untuk mengecek jadwal kuliah masing-masing melalui portal akademik.</p>',
'Jadwal UAS semester genap dapat diakses di portal akademik.',
5, 1, 'published', 0, 0, DATE_SUB(NOW(), INTERVAL 2 DAY)),

-- GALERI (Gallery) - category_id: 6
('Dokumentasi Wisuda Angkatan 2022', 'dokumentasi-wisuda-angkatan-2022',
'<p>Galeri foto resmi Wisuda Angkatan 2022 UIN Ar-Raniry telah dibuka untuk publik. Puluhan foto berkualitas tinggi mendokumentasikan momen spesial kelulusan ribuan mahasiswa.</p><p>Foto-foto dapat diunduh secara gratis melalui portal galeri online kami.</p>',
'Galeri wisuda angkatan 2022 telah dibuka dengan ratusan foto berkualitas.',
6, 1, 'published', 0, 0, NOW()),

('Video Dokumentasi Dies Natalis UIN Ar-Raniry', 'video-dies-natalis-uin-ar-raniry',
'<p>Video lengkap perayaan Dies Natalis UIN Ar-Raniry tahun ini kini tersedia di channel YouTube resmi universitas. Video ini menampilkan berbagai acara dan prestasi yang dicapai sepanjang tahun ini.</p>',
'Video Dies Natalis UIN Ar-Raniry tersedia di YouTube.',
6, 1, 'published', 0, 0, DATE_SUB(NOW(), INTERVAL 1 DAY)),

('Album Foto Kegiatan Mahasiswa di Bulan Januari', 'album-foto-kegiatan-mahasiswa-januari',
'<p>Galeri foto dokumentasi kegiatan mahasiswa selama bulan Januari 2026 telah diperbarui. Album ini menampilkan berbagai acara akademik dan kegiatan kemahasiswaan yang menarik.</p>',
'Album foto kegiatan mahasiswa bulan Januari tersedia di galeri.',
6, 1, 'published', 0, 0, DATE_SUB(NOW(), INTERVAL 2 DAY));
