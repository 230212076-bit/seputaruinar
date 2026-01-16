// js/data.js
// Data dummy agar semua fitur bisa berfungsi tanpa backend.
window.SEPUTAR_DATA = {
  site: {
    name: "SeputarUINAr",
    tagline: "Portal Berita Resmi UIN Ar-Raniry Banda Aceh",
  },

  categories: [
    "Trending",
    "Akademik",
    "Kemahasiswaan",
    "Penelitian",
    "Prestasi",
    "Beasiswa",
    "Pengumuman",
    "Seni & Budaya",
    "Olahraga",
    "Internasional",
    "Teknologi",
    "Perpustakaan",
  ],

  articles: [
    {
      id: "debat-nasional-2026",
      title: "Mahasiswa UIN Juara Debat Nasional 2026",
      category: "Prestasi",
      date: "2026-01-13",
      author: "Tim Redaksi",
      readTime: 6,
      icon: "🏆",
      trending: true,
      hero: true,
      video: true,
      excerpt:
        "Tim debat UIN Ar-Raniry meraih juara pertama dalam kompetisi debat mahasiswa tingkat nasional.",
      content: `
        <p>Tim debat UIN Ar-Raniry menorehkan prestasi membanggakan dengan meraih juara pertama dalam kompetisi debat mahasiswa tingkat nasional tahun 2026.</p>
        <p>Kompetisi ini diikuti oleh puluhan perguruan tinggi dari berbagai provinsi dan berlangsung selama 3 hari di Jakarta. UIN Ar-Raniry tampil konsisten dari babak penyisihan hingga final.</p>
        <h3>Highlights</h3>
        <ul>
          <li>Strategi argumentasi dan penyusunan kasus dinilai paling solid.</li>
          <li>Penampilan final mendapatkan apresiasi juri atas kedalaman analisis.</li>
          <li>Tim membawa pulang trofi, sertifikat, dan program pembinaan lanjutan.</li>
        </ul>
        <p>Kampus mengapresiasi capaian ini dan mendorong pembinaan lebih intens untuk kompetisi berikutnya.</p>
      `,
      stats: { views: 4521, comments: 45, likes: 287 },
      tags: ["Prestasi", "Debat", "Mahasiswa"],
    },

    {
      id: "pendaftaran-semester-genap-2025-2026",
      title: "Pendaftaran Semester Genap 2025/2026 Resmi Dibuka",
      category: "Akademik",
      date: "2026-01-13",
      author: "Tim Redaksi",
      readTime: 5,
      icon: "🎓",
      trending: true,
      featuredMain: true,
      excerpt:
        "UIN Ar-Raniry membuka pendaftaran semester genap 2025/2026 dengan berbagai jalur penerimaan dan proses online.",
      content: `
        <p>Pendaftaran semester genap tahun akademik 2025/2026 resmi dibuka. Pendaftaran dilakukan secara online melalui portal kampus.</p>
        <h3>Informasi penting</h3>
        <ul>
          <li>Periode pendaftaran: 13–31 Januari 2026</li>
          <li>Jalur penerimaan: reguler, prestasi, dan afirmasi</li>
          <li>Dokumen: identitas, ijazah/rapor, dan berkas pendukung</li>
        </ul>
        <p>Pastikan data diisi dengan benar. Jika mengalami kendala, hubungi helpdesk akademik.</p>
      `,
      stats: { views: 3210, comments: 45, likes: 287 },
      tags: ["Akademik", "Pendaftaran"],
    },

    {
      id: "hibah-penelitian-internasional",
      title: "Dosen UIN Raih Hibah Penelitian Internasional",
      category: "Penelitian",
      date: "2026-01-12",
      author: "Tim Redaksi",
      readTime: 4,
      icon: "🔬",
      trending: false,
      featuredSide: true,
      excerpt:
        "Salah satu dosen UIN Ar-Raniry berhasil memperoleh hibah penelitian internasional untuk kolaborasi lintas negara.",
      content: `
        <p>UIN Ar-Raniry kembali mencatat prestasi akademik. Salah satu dosen berhasil memperoleh hibah penelitian internasional.</p>
        <p>Hibah ini mendukung riset kolaboratif dan publikasi pada jurnal bereputasi. Program juga mencakup pertukaran peneliti.</p>
      `,
      stats: { views: 1823, comments: 12, likes: 95 },
      tags: ["Penelitian", "Hibah"],
    },

    {
      id: "portal-akademik-terintegrasi",
      title: "Launching Portal Akademik Terintegrasi",
      category: "Teknologi",
      date: "2026-01-11",
      author: "Tim Redaksi",
      readTime: 3,
      icon: "💻",
      trending: true,
      featuredSide: true,
      excerpt:
        "Portal akademik baru diluncurkan untuk integrasi KRS, KHS, pembayaran UKT, dan layanan administrasi.",
      content: `
        <p>Portal akademik terintegrasi resmi diluncurkan untuk memudahkan layanan mahasiswa dan dosen.</p>
        <h3>Fitur utama</h3>
        <ul>
          <li>KRS/KHS</li>
          <li>Pembayaran UKT</li>
          <li>Pengajuan surat & tracking layanan</li>
        </ul>
        <p>Silakan login menggunakan akun akademik masing-masing.</p>
      `,
      stats: { views: 2105, comments: 18, likes: 120 },
      tags: ["Teknologi", "Akademik"],
    },

    {
      id: "ukm-2026",
      title: "Penerimaan Anggota UKM Baru Periode 2026",
      category: "Kemahasiswaan",
      date: "2026-01-11",
      author: "Tim Redaksi",
      readTime: 3,
      icon: "🌟",
      trending: true,
      excerpt:
        "Berbagai UKM membuka pendaftaran anggota baru sesuai minat dan bakat mahasiswa.",
      content: `
        <p>UKM kampus membuka rekrutmen anggota baru. Mahasiswa dapat memilih UKM sesuai minat: seni, olahraga, kewirausahaan, dan lainnya.</p>
        <p>Ikuti jadwal open recruitment dan seleksi yang diumumkan tiap UKM.</p>
      `,
      stats: { views: 2105, comments: 9, likes: 66 },
      tags: ["UKM", "Kemahasiswaan"],
    },

    {
      id: "koleksi-ebook-5000",
      title: "Perpustakaan Tambah 5000 Koleksi E-Book",
      category: "Perpustakaan",
      date: "2026-01-10",
      author: "Tim Redaksi",
      readTime: 2,
      icon: "📚",
      trending: false,
      excerpt:
        "Perpustakaan pusat menambah 5000 judul e-book baru dari berbagai disiplin ilmu.",
      content: `
        <p>Perpustakaan pusat menambah ribuan koleksi e-book untuk mendukung pembelajaran.</p>
        <p>Akses melalui portal perpustakaan dengan akun kampus.</p>
      `,
      stats: { views: 1654, comments: 4, likes: 28 },
      tags: ["Perpustakaan", "E-book"],
    },

    {
      id: "festival-seni-islam-2026",
      title: "Festival Seni Islam 2026 Siap Digelar",
      category: "Seni & Budaya",
      date: "2026-01-09",
      author: "Tim Redaksi",
      readTime: 3,
      icon: "🎨",
      trending: false,
      excerpt:
        "Festival tahunan menampilkan pertunjukan seni dari mahasiswa dan seniman profesional.",
      content: `
        <p>Festival Seni Islam 2026 akan menghadirkan berbagai pertunjukan: nasyid, kaligrafi, teatrikal, dan pameran karya.</p>
        <p>Pendaftaran peserta dibuka untuk mahasiswa seluruh fakultas.</p>
      `,
      stats: { views: 987, comments: 3, likes: 17 },
      tags: ["Event", "Seni"],
    },

    {
      id: "futsal-juara-aceh-2026",
      title: "Tim Futsal UIN Juara Liga Kampus",
      category: "Olahraga",
      date: "2026-01-07",
      author: "Tim Redaksi",
      readTime: 3,
      icon: "⚽",
      trending: true,
      excerpt:
        "Tim futsal UIN Ar-Raniry meraih juara pertama Liga Futsal antar Kampus se-Aceh 2026.",
      content: `
        <p>Tim futsal UIN Ar-Raniry tampil dominan dan meraih juara pertama pada liga kampus se-Aceh.</p>
        <p>Final berlangsung sengit dan disambut antusias civitas kampus.</p>
      `,
      stats: { views: 1234, comments: 6, likes: 54 },
      tags: ["Olahraga", "Prestasi"],
    },

    {
      id: "kerjasama-malaysia-2026",
      title: "Kerjasama dengan Universitas Malaysia",
      category: "Internasional",
      date: "2026-01-06",
      author: "Tim Redaksi",
      readTime: 4,
      icon: "🌍",
      trending: false,
      excerpt:
        "Kerjasama akademik dan penelitian dengan universitas Malaysia untuk program pertukaran dan joint research.",
      content: `
        <p>UIN Ar-Raniry menjalin kerjasama dengan universitas mitra di Malaysia dalam bidang akademik dan penelitian.</p>
        <p>Program meliputi pertukaran mahasiswa/dosen, joint research, dan seminar bersama.</p>
      `,
      stats: { views: 876, comments: 2, likes: 20 },
      tags: ["Internasional", "Kerjasama"],
    },

    {
      id: "beasiswa-tahfidz-2026",
      title: "Beasiswa Tahfidz Al-Quran Dibuka",
      category: "Beasiswa",
      date: "2026-01-08",
      author: "Tim Redaksi",
      readTime: 3,
      icon: "💼",
      trending: true,
      excerpt:
        "Program beasiswa khusus penghafal Al-Quran dengan benefit dan fasilitas lengkap.",
      content: `
        <p>Beasiswa Tahfidz dibuka bagi mahasiswa penghafal Al-Quran. Program mencakup bantuan UKT dan pembinaan.</p>
        <h3>Syarat umum</h3>
        <ul>
          <li>Mahasiswa aktif</li>
          <li>Memenuhi target hafalan minimal sesuai ketentuan</li>
          <li>Lolos seleksi administrasi dan uji tahfidz</li>
        </ul>
      `,
      stats: { views: 3421, comments: 22, likes: 180 },
      tags: ["Beasiswa", "Tahfidz"],
    },
  ],

  announcements: [
    { title: "Jadwal UTS Semester Genap 2026", date: "2026-01-12", views: 2341, link: "article", articleId: "pendaftaran-semester-genap-2025-2026" },
    { title: "Pembayaran UKT Gelombang 2", date: "2026-01-11", views: 1987, link: "article", articleId: "portal-akademik-terintegrasi" },
    { title: "Rekrutmen Asisten Dosen 2026", date: "2026-01-10", views: 1543, link: "article", articleId: "hibah-penelitian-internasional" },
    { title: "Seminar Nasional Pendidikan Islam", date: "2026-01-08", views: 1234, link: "event", eventId: "seminar-nasional-pendidikan" },
  ],

  popular: [
    { title: "Tips Sukses Mengikuti Ujian Tengah Semester", date: "2026-01-05", views: 5432, link: "article", articleId: "pendaftaran-semester-genap-2025-2026" },
    { title: "Profil Mahasiswa Berprestasi 2025", date: "2026-01-04", views: 4876, link: "article", articleId: "debat-nasional-2026" },
    { title: "Panduan Lengkap KKN 2026", date: "2026-01-03", views: 4234, link: "article", articleId: "ukm-2026" },
  ],

  events: [
    {
      id: "wisuda-periode-1-2026",
      date: "2026-02-15",
      title: "Wisuda Periode I 2026",
      time: "08:00 - 12:00 WIB",
      location: "Auditorium Kampus",
      description: "Pelaksanaan wisuda periode I tahun 2026 untuk seluruh fakultas.",
      relatedArticleId: "pendaftaran-semester-genap-2025-2026",
    },
    {
      id: "seminar-nasional-pendidikan",
      date: "2026-01-20",
      title: "Seminar Nasional Pendidikan",
      time: "09:00 - 16:00 WIB",
      location: "Gedung Serbaguna",
      description: "Seminar nasional menghadirkan pembicara dari berbagai universitas.",
      relatedArticleId: "festival-seni-islam-2026",
    },
    {
      id: "festival-seni-islam-event",
      date: "2026-01-25",
      title: "Festival Seni Islam",
      time: "10:00 - 17:00 WIB",
      location: "Area Kampus",
      description: "Festival seni tahunan menampilkan pertunjukan mahasiswa.",
      relatedArticleId: "festival-seni-islam-2026",
    },
  ],

  notifications: [
    { id: "n1", title: "Beasiswa Tahfidz 2026 dibuka", date: "2026-01-14T08:10:00", articleId: "beasiswa-tahfidz-2026" },
    { id: "n2", title: "Wisuda Periode I: 15 Februari 2026", date: "2026-01-14T07:30:00", eventId: "wisuda-periode-1-2026" },
    { id: "n3", title: "Portal akademik baru telah diluncurkan", date: "2026-01-13T20:05:00", articleId: "portal-akademik-terintegrasi" },
  ],
};
