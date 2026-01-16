// js/script.js
(() => {
  const DATA = window.SEPUTAR_DATA;
  if (!DATA) {
    console.error("SEPUTAR_DATA tidak ditemukan. Pastikan js/data.js dipanggil sebelum script.js");
    return;
  }

  // ---------- Helpers ----------
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  const LS = {
    user: "su_user",
    newsletter: "su_newsletter_emails",
    notifRead: "su_notif_read",
  };

  const getJSON = (key, fallback) => {
    try {
      const v = localStorage.getItem(key);
      return v ? JSON.parse(v) : fallback;
    } catch {
      return fallback;
    }
  };

  const setJSON = (key, value) => localStorage.setItem(key, JSON.stringify(value));

  const toast = (msg, type = "info") => {
    const wrap = $("#toastContainer");
    if (!wrap) return;

    const el = document.createElement("div");
    el.className = `toast toast-${type}`;
    el.textContent = msg;

    wrap.appendChild(el);
    requestAnimationFrame(() => el.classList.add("show"));

    setTimeout(() => {
      el.classList.remove("show");
      setTimeout(() => el.remove(), 200);
    }, 2500);
  };

  const formatDateLong = (dateStr) => {
    const d = new Date(dateStr);
    return new Intl.DateTimeFormat("id-ID", { day: "numeric", month: "long", year: "numeric" }).format(d);
  };

  const formatDateShort = (dateStr) => {
    const d = new Date(dateStr);
    return new Intl.DateTimeFormat("id-ID", { day: "2-digit", month: "short", year: "numeric" }).format(d);
  };

  const monthShort = (dateStr) => {
    const d = new Date(dateStr);
    return new Intl.DateTimeFormat("id-ID", { month: "short" }).format(d).toUpperCase();
  };

  const day2 = (dateStr) => String(new Date(dateStr).getDate()).padStart(2, "0");

  const escapeHTML = (s) =>
    String(s).replace(/[&<>"']/g, (m) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" }[m]));

  const goArticle = (id) => {
    window.location.href = `article.html?id=${encodeURIComponent(id)}`;
  };

  // ---------- State ----------
  let activeCategory = "Trending";
  let user = getJSON(LS.user, null);
  let notifRead = getJSON(LS.notifRead, {}); // { notifId: true }

  // ---------- Rendering ----------
  function renderTopDate() {
    const el = $("#topDate");
    if (!el) return;
    const now = new Date();
    const dayName = new Intl.DateTimeFormat("id-ID", { weekday: "long" }).format(now);
    const dateLong = new Intl.DateTimeFormat("id-ID", { day: "numeric", month: "long", year: "numeric" }).format(now);
    el.textContent = `🗓️ ${dayName}, ${dateLong}`;
  }

  function renderTicker() {
    const wrap = $("#tickerItems");
    if (!wrap) return;

    const items = [
      { text: "🎓 Pendaftaran Beasiswa Tahfidz 2026 dibuka mulai hari ini", articleId: "beasiswa-tahfidz-2026" },
      { text: "📅 Wisuda Periode I akan dilaksanakan 15 Februari 2026", eventId: "wisuda-periode-1-2026" },
      { text: "🏆 Mahasiswa UIN raih juara 1 kompetisi debat nasional", articleId: "debat-nasional-2026" },
      { text: "💻 Portal akademik baru telah diluncurkan", articleId: "portal-akademik-terintegrasi" },
    ];

    // Duplicate for smooth infinite-like animation
    const doubled = [...items, ...items];

    wrap.innerHTML = doubled
      .map((it) => {
        const data =
          it.articleId ? `data-article="${escapeHTML(it.articleId)}"` : it.eventId ? `data-event="${escapeHTML(it.eventId)}"` : "";
        return `<button class="ticker-item ticker-btn" type="button" ${data} aria-label="Buka item breaking">${escapeHTML(it.text)}</button>`;
      })
      .join("");

    wrap.addEventListener("click", (e) => {
      const btn = e.target.closest(".ticker-btn");
      if (!btn) return;

      const articleId = btn.getAttribute("data-article");
      const eventId = btn.getAttribute("data-event");

      if (articleId) goArticle(articleId);
      if (eventId) openEventModal(eventId);
    });
  }

  function heroSlideHTML(a) {
    return `
      <div class="hero-slide">
        <div class="container">
          <div class="hero-content">
            <div class="hero-text">
              <span class="hero-category">🏆 BERITA UTAMA</span>
              <h2>${escapeHTML(a.title)}</h2>
              <p>${escapeHTML(a.excerpt)}</p>
              <div class="hero-meta">
                <span>📅 ${escapeHTML(formatDateLong(a.date))}</span>
                <span>✍️ ${escapeHTML(a.author)}</span>
                <span>👁️ ${escapeHTML(String(a.stats?.views ?? 0))} views</span>
              </div>
              <div class="hero-buttons">
                <button class="btn btn-primary" type="button" data-open-article="${escapeHTML(a.id)}">Baca Selengkapnya →</button>
                ${
                  a.video
                    ? `<button class="btn btn-outline" type="button" data-video="${escapeHTML(a.id)}">📹 Lihat Video</button>`
                    : `<button class="btn btn-outline" type="button" data-share-site>🔗 Bagikan</button>`
                }
              </div>
            </div>
            <div class="hero-featured">
              <div class="featured-image">${escapeHTML(a.icon || "📰")}</div>
              <h3 class="featured-title">Sorotan</h3>
              <p class="featured-excerpt">${escapeHTML(a.excerpt)}</p>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  function renderHero() {
    const slider = $("#heroSlider");
    const dots = $("#heroDots");
    if (!slider || !dots) return;

    const heroArticles = DATA.articles.filter((a) => a.hero).slice(0, 3);
    const slides = heroArticles.length ? heroArticles : DATA.articles.slice(0, 3);

    slider.innerHTML = slides.map(heroSlideHTML).join("");
    dots.innerHTML = slides.map((_, i) => `<span class="dot ${i === 0 ? "active" : ""}" data-dot="${i}"></span>`).join("");

    const slideEls = $$(".hero-slide", slider);
    let current = 0;
    const show = (idx) => {
      slideEls.forEach((s) => s.classList.remove("active"));
      $$(".dot", dots).forEach((d) => d.classList.remove("active"));
      current = (idx + slideEls.length) % slideEls.length;
      slideEls[current].classList.add("active");
      $(`.dot[data-dot="${current}"]`, dots)?.classList.add("active");
    };

    // default first active
    if (slideEls[0]) slideEls[0].classList.add("active");

    dots.addEventListener("click", (e) => {
      const d = e.target.closest(".dot");
      if (!d) return;
      show(Number(d.getAttribute("data-dot")));
    });

    slider.addEventListener("click", (e) => {
      const open = e.target.closest("[data-open-article]");
      if (open) return goArticle(open.getAttribute("data-open-article"));

      const vid = e.target.closest("[data-video]");
      if (vid) return toast("Demo video: di versi produksi, arahkan ke halaman video/YouTube.", "info");

      const share = e.target.closest("[data-share-site]");
      if (share) return shareLink({ title: DATA.site.name, text: DATA.site.tagline, url: location.href });
    });

    setInterval(() => show(current + 1), 5000);
  }

  function renderTabs() {
    const wrap = $("#categoryTabs");
    if (!wrap) return;

    wrap.innerHTML = DATA.categories
      .map((c) => {
        const label =
          c === "Trending" ? "🔥 Trending" :
          c === "Akademik" ? "📚 Akademik" :
          c === "Kemahasiswaan" ? "🎓 Kemahasiswaan" :
          c === "Penelitian" ? "🔬 Penelitian" :
          c === "Prestasi" ? "🏆 Prestasi" :
          c === "Beasiswa" ? "💼 Beasiswa" :
          c === "Pengumuman" ? "📢 Pengumuman" :
          c === "Seni & Budaya" ? "🎨 Seni & Budaya" :
          c === "Olahraga" ? "⚽ Olahraga" :
          c === "Internasional" ? "🌍 Internasional" :
          c === "Teknologi" ? "💻 Teknologi" :
          c === "Perpustakaan" ? "📚 Perpustakaan" : c;

        return `<button class="tab ${c === activeCategory ? "active" : ""}" type="button" data-cat="${escapeHTML(c)}">${escapeHTML(label)}</button>`;
      })
      .join("");

    wrap.addEventListener("click", (e) => {
      const t = e.target.closest(".tab");
      if (!t) return;

      activeCategory = t.getAttribute("data-cat");
      $$(".tab", wrap).forEach((x) => x.classList.remove("active"));
      t.classList.add("active");

      renderMain();
      toast(`Filter: ${activeCategory}`, "info");
    });
  }

  function pickArticlesByCategory() {
    if (activeCategory === "Trending") {
      return DATA.articles.filter((a) => a.trending);
    }
    return DATA.articles.filter((a) => a.category === activeCategory);
  }

  function featuredMainHTML(a) {
    return `
      <a class="card-link" href="article.html?id=${encodeURIComponent(a.id)}">
        <article class="main-featured">
          <div class="main-featured-image">
            ${escapeHTML(a.icon || "📰")}
            ${a.video ? `<span class="video-badge">▶️ Video</span>` : ""}
          </div>
          <div class="main-featured-content">
            <span class="category-badge">${escapeHTML(a.category)}</span>
            <h3 class="featured-big-title">${escapeHTML(a.title)}</h3>
            <div class="article-meta">
              <div class="author-info">
                <div class="author-avatar">${escapeHTML((a.author || "TR").slice(0, 2).toUpperCase())}</div>
                <span>${escapeHTML(a.author || "Tim Redaksi")}</span>
              </div>
              <span>📅 ${escapeHTML(formatDateShort(a.date))}</span>
              <span>⏱️ ${escapeHTML(String(a.readTime || 3))} min read</span>
            </div>
            <p class="article-excerpt">${escapeHTML(a.excerpt)}</p>
            <div class="article-stats">
              <div class="stat-item"><span>👁️</span><span>${escapeHTML(String(a.stats?.views ?? 0))} views</span></div>
              <div class="stat-item"><span>💬</span><span>${escapeHTML(String(a.stats?.comments ?? 0))} komentar</span></div>
              <div class="stat-item"><span>❤️</span><span>${escapeHTML(String(a.stats?.likes ?? 0))} likes</span></div>
            </div>
          </div>
        </article>
      </a>
    `;
  }

  function sideCardHTML(a) {
    return `
      <a class="card-link" href="article.html?id=${encodeURIComponent(a.id)}">
        <article class="side-card">
          <div class="side-card-image">${escapeHTML(a.icon || "📰")}</div>
          <div class="side-card-content">
            <span class="category-badge">${escapeHTML(a.category)}</span>
            <h3 class="side-card-title">${escapeHTML(a.title)}</h3>
            <div class="article-meta">
              <span>📅 ${escapeHTML(new Intl.DateTimeFormat("id-ID", { day: "2-digit", month: "short" }).format(new Date(a.date)))}</span>
              <span>👁️ ${escapeHTML(String(a.stats?.views ?? 0))}</span>
            </div>
          </div>
        </article>
      </a>
    `;
  }

  function newsCardHTML(a) {
    return `
      <a class="card-link" href="article.html?id=${encodeURIComponent(a.id)}">
        <article class="news-card">
          <div class="news-card-image">
            ${escapeHTML(a.icon || "📰")}
            ${a.trending ? `<span class="trending-badge">🔥 Trending</span>` : ""}
          </div>
          <div class="news-card-content">
            <span class="category-badge">${escapeHTML(a.category)}</span>
            <h3 class="news-card-title">${escapeHTML(a.title)}</h3>
            <div class="article-meta">
              <span>📅 ${escapeHTML(formatDateShort(a.date))}</span>
              <span>👁️ ${escapeHTML(String(a.stats?.views ?? 0))} views</span>
            </div>
            <p class="news-excerpt">${escapeHTML(a.excerpt)}</p>
            <span class="read-more">Baca Selengkapnya →</span>
          </div>
        </article>
      </a>
    `;
  }

  function renderMain() {
    const list = pickArticlesByCategory();
    const featuredMain = $("#featuredMain");
    const featuredSide = $("#featuredSide");
    const newsGrid = $("#newsGrid");
    const empty = $("#emptyState");

    if (!featuredMain || !featuredSide || !newsGrid || !empty) return;

    // Jika kategori kosong, fallback ke trending
    const effective = list.length ? list : DATA.articles.filter((a) => a.trending);

    // Featured main: prioritas featuredMain, lalu terbaru
    const mainPick =
      effective.find((a) => a.featuredMain) ||
      effective.slice().sort((a, b) => new Date(b.date) - new Date(a.date))[0];

    const sidePicks = effective
      .filter((a) => a.id !== mainPick?.id)
      .slice()
      .sort((a, b) => (b.stats?.views ?? 0) - (a.stats?.views ?? 0))
      .slice(0, 2);

    featuredMain.innerHTML = mainPick ? featuredMainHTML(mainPick) : "";
    featuredSide.innerHTML = sidePicks.map(sideCardHTML).join("");

    const news = effective
      .filter((a) => a.id !== mainPick?.id && !sidePicks.some((s) => s.id === a.id))
      .slice()
      .sort((a, b) => new Date(b.date) - new Date(a.date))
      .slice(0, 6);

    newsGrid.innerHTML = news.map(newsCardHTML).join("");
    empty.hidden = news.length > 0;
  }

  function sidebarItemHTML(item) {
    const meta = `
      <div class="sidebar-meta">
        <span>📅 ${escapeHTML(formatDateShort(item.date))}</span>
        ${typeof item.views === "number" ? `<span>👁️ ${escapeHTML(String(item.views))}</span>` : ""}
      </div>
    `;

    if (item.link === "article") {
      return `
        <a class="card-link" href="article.html?id=${encodeURIComponent(item.articleId)}">
          <div class="sidebar-item">
            <h4 class="sidebar-item-title">${escapeHTML(item.title)}</h4>
            ${meta}
          </div>
        </a>
      `;
    }

    if (item.link === "event") {
      return `
        <button class="sidebar-item sidebar-btn" type="button" data-event="${escapeHTML(item.eventId)}">
          <h4 class="sidebar-item-title">${escapeHTML(item.title)}</h4>
          ${meta}
        </button>
      `;
    }

    return `
      <div class="sidebar-item">
        <h4 class="sidebar-item-title">${escapeHTML(item.title)}</h4>
        ${meta}
      </div>
    `;
  }

  function renderSidebar() {
    const imp = $("#importantAnnouncements");
    const pop = $("#popularNews");
    const eventsWrap = $("#upcomingEvents");
    const tagsWrap = $("#popularTags");
    if (!imp || !pop || !eventsWrap || !tagsWrap) return;

    imp.innerHTML = DATA.announcements.map(sidebarItemHTML).join("");
    pop.innerHTML = DATA.popular.map(sidebarItemHTML).join("");

    eventsWrap.innerHTML = DATA.events
      .slice()
      .sort((a, b) => new Date(a.date) - new Date(b.date))
      .map((ev) => {
        return `
          <button class="calendar-event" type="button" data-event="${escapeHTML(ev.id)}" aria-label="Buka detail kegiatan">
            <div class="event-date">
              <div class="event-day">${escapeHTML(day2(ev.date))}</div>
              <div class="event-month">${escapeHTML(monthShort(ev.date))}</div>
            </div>
            <div class="event-details">
              <div class="event-title">${escapeHTML(ev.title)}</div>
              <div class="event-time">${escapeHTML(ev.time)}</div>
            </div>
          </button>
        `;
      })
      .join("");

    // tags: kumpulkan dari artikel
    const tagCount = new Map();
    DATA.articles.forEach((a) => (a.tags || []).forEach((t) => tagCount.set(t, (tagCount.get(t) || 0) + 1)));
    const tags = Array.from(tagCount.entries()).sort((a, b) => b[1] - a[1]).slice(0, 10).map((x) => x[0]);

    tagsWrap.innerHTML = tags.map((t) => `<button class="tag" type="button" data-tag="${escapeHTML(t)}">${escapeHTML(t)}</button>`).join("");

    // event delegation: sidebar event click
    document.body.addEventListener("click", (e) => {
      const btn = e.target.closest("[data-event]");
      if (!btn) return;
      openEventModal(btn.getAttribute("data-event"));
    });

    tagsWrap.addEventListener("click", (e) => {
      const tg = e.target.closest(".tag");
      if (!tg) return;
      // filter sederhana: cari artikel yg punya tag tsb -> tampilkan sebagai kategori Trending (custom)
      const tag = tg.getAttribute("data-tag");
      renderByTag(tag);
      toast(`Tag: ${tag}`, "info");
    });
  }

  // ---------- Search ----------
  function setupSearch() {
    const input = $("#searchInput");
    const results = $("#searchResults");
    if (!input || !results) return;

    const doSearch = (q) => {
      const query = q.trim().toLowerCase();
      if (query.length < 2) return [];
      return DATA.articles
        .filter((a) => {
          const hay = `${a.title} ${a.excerpt} ${a.category} ${(a.tags || []).join(" ")}`.toLowerCase();
          return hay.includes(query);
        })
        .slice(0, 6);
    };

    const renderResults = (items, query) => {
      if (!query || query.trim().length < 2) {
        results.hidden = true;
        results.innerHTML = "";
        return;
      }

      if (items.length === 0) {
        results.hidden = false;
        results.innerHTML = `<div class="search-result-empty">Tidak ada hasil untuk "<b>${escapeHTML(query)}</b>"</div>`;
        return;
      }

      results.hidden = false;
      results.innerHTML = items
        .map(
          (a) => `
          <button class="search-result-item" type="button" data-article="${escapeHTML(a.id)}">
            <span class="sr-icon">${escapeHTML(a.icon || "📰")}</span>
            <span class="sr-text">
              <span class="sr-title">${escapeHTML(a.title)}</span>
              <span class="sr-meta">${escapeHTML(a.category)} • ${escapeHTML(formatDateShort(a.date))}</span>
            </span>
          </button>
        `
        )
        .join("");
    };

    input.addEventListener("input", () => {
      const q = input.value;
      const items = doSearch(q);
      renderResults(items, q);
    });

    input.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        const q = input.value;
        const items = doSearch(q);
        if (items[0]) {
          goArticle(items[0].id);
        } else {
          toast("Tidak ada hasil. Coba kata kunci lain.", "warn");
        }
      }

      if (e.key === "Escape") {
        results.hidden = true;
      }
    });

    results.addEventListener("click", (e) => {
      const btn = e.target.closest("[data-article]");
      if (!btn) return;
      goArticle(btn.getAttribute("data-article"));
    });

    document.addEventListener("click", (e) => {
      if (!e.target.closest(".search-box")) {
        results.hidden = true;
      }
    });

    // UI efek kecil
    input.addEventListener("focus", function () {
      this.parentElement.style.transform = "scale(1.02)";
    });
    input.addEventListener("blur", function () {
      this.parentElement.style.transform = "scale(1)";
    });
  }

  function renderByTag(tag) {
    const featuredMain = $("#featuredMain");
    const featuredSide = $("#featuredSide");
    const newsGrid = $("#newsGrid");
    const empty = $("#emptyState");
    if (!featuredMain || !featuredSide || !newsGrid || !empty) return;

    const list = DATA.articles.filter((a) => (a.tags || []).includes(tag));
    const mainPick = list[0];
    const sidePicks = list.filter((a) => a.id !== mainPick?.id).slice(0, 2);
    const rest = list.filter((a) => a.id !== mainPick?.id && !sidePicks.some((s) => s.id === a.id)).slice(0, 6);

    featuredMain.innerHTML = mainPick ? featuredMainHTML(mainPick) : "";
    featuredSide.innerHTML = sidePicks.map(sideCardHTML).join("");
    newsGrid.innerHTML = rest.map(newsCardHTML).join("");
    empty.hidden = list.length > 0;
  }

  // ---------- Notifications ----------
  function setupNotifications() {
    const btn = $("#notificationBtn");
    const badge = $("#notificationBadge");
    const dropdown = $("#notificationDropdown");
    if (!btn || !badge || !dropdown) return;

    const unreadCount = () => DATA.notifications.filter((n) => !notifRead[n.id]).length;

    const renderDropdown = () => {
      const unread = unreadCount();
      badge.style.display = unread > 0 ? "block" : "none";

      const items = DATA.notifications
        .slice()
        .sort((a, b) => new Date(b.date) - new Date(a.date))
        .map((n) => {
          const isRead = !!notifRead[n.id];
          const time = new Intl.DateTimeFormat("id-ID", { dateStyle: "medium", timeStyle: "short" }).format(new Date(n.date));
          return `
            <button class="dropdown-item ${isRead ? "" : "unread"}" type="button" data-notif="${escapeHTML(n.id)}">
              <div class="di-title">${escapeHTML(n.title)}</div>
              <div class="di-meta">${escapeHTML(time)}</div>
            </button>
          `;
        })
        .join("");

      dropdown.innerHTML = `
        <div class="dropdown-header">
          <strong>Notifikasi</strong>
          <span class="pill">${unread} belum dibaca</span>
        </div>
        <div class="dropdown-body">
          ${items || `<div class="dropdown-empty">Tidak ada notifikasi.</div>`}
        </div>
        <div class="dropdown-footer">
          <button class="btn-small" type="button" id="markAllReadBtn">Tandai semua dibaca</button>
        </div>
      `;
    };

    const toggle = () => {
      const isHidden = dropdown.hasAttribute("hidden");
      if (isHidden) {
        renderDropdown();
        dropdown.removeAttribute("hidden");
      } else {
        dropdown.setAttribute("hidden", "");
      }
    };

    btn.addEventListener("click", (e) => {
      e.stopPropagation();
      toggle();
    });

    dropdown.addEventListener("click", (e) => {
      const markAll = e.target.closest("#markAllReadBtn");
      if (markAll) {
        DATA.notifications.forEach((n) => (notifRead[n.id] = true));
        setJSON(LS.notifRead, notifRead);
        renderDropdown();
        toast("Semua notifikasi ditandai dibaca.", "success");
        return;
      }

      const item = e.target.closest("[data-notif]");
      if (!item) return;

      const id = item.getAttribute("data-notif");
      notifRead[id] = true;
      setJSON(LS.notifRead, notifRead);

      const n = DATA.notifications.find((x) => x.id === id);
      if (n?.articleId) goArticle(n.articleId);
      if (n?.eventId) openEventModal(n.eventId);
    });

    document.addEventListener("click", () => dropdown.setAttribute("hidden", ""));

    // initial badge
    renderDropdown();
    dropdown.setAttribute("hidden", "");
  }

  // ---------- Auth ----------
  function setupAuth() {
    const loginBtn = $("#loginBtn");
    const overlay = $("#authOverlay");
    const closeBtn = $("#authCloseBtn");
    const cancelBtn = $("#authCancelBtn");
    const form = $("#authForm");
    if (!loginBtn || !overlay || !closeBtn || !cancelBtn || !form) return;

    const updateUI = () => {
      if (user) {
        loginBtn.textContent = `👤 ${user.name}`;
        loginBtn.classList.add("user-btn");
        loginBtn.setAttribute("data-logged", "1");
      } else {
        loginBtn.textContent = "Masuk";
        loginBtn.classList.remove("user-btn");
        loginBtn.removeAttribute("data-logged");
      }
    };

    const open = () => overlay.removeAttribute("hidden");
    const close = () => overlay.setAttribute("hidden", "");

    loginBtn.addEventListener("click", () => {
      // kalau sudah login → tampilkan opsi logout (simple)
      if (user) {
        if (confirm("Keluar dari akun?")) {
          user = null;
          localStorage.removeItem(LS.user);
          updateUI();
          toast("Berhasil logout.", "info");
        }
        return;
      }
      open();
    });

    closeBtn.addEventListener("click", close);
    cancelBtn.addEventListener("click", close);

    overlay.addEventListener("click", (e) => {
      if (e.target === overlay) close();
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") close();
    });

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const name = $("#authName")?.value.trim();
      const email = $("#authEmail")?.value.trim();

      if (!name || !email) return toast("Nama dan email wajib diisi.", "warn");

      user = { name, email, at: new Date().toISOString() };
      setJSON(LS.user, user);
      updateUI();
      close();
      toast(`Selamat datang, ${name}!`, "success");
    });

    updateUI();
  }

  // ---------- Newsletter ----------
  function setupNewsletter() {
    const form = $("#newsletterForm");
    const emailInput = $("#newsletterEmail");
    if (!form || !emailInput) return;

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const email = emailInput.value.trim().toLowerCase();
      if (!email) return;

      const list = getJSON(LS.newsletter, []);
      if (list.includes(email)) {
        toast("Email ini sudah terdaftar newsletter.", "warn");
        return;
      }

      list.push(email);
      setJSON(LS.newsletter, list);

      form.reset();
      toast("Terima kasih! Anda berhasil berlangganan.", "success");
    });
  }

  // ---------- Mobile nav ----------
  function setupMobileNav() {
    const header = $("#siteHeader");
    const btn = $("#mobileMenuBtn");
    const overlay = $("#navOverlay");
    const nav = $("#mainNav");
    if (!header || !btn || !overlay || !nav) return;

    const open = () => {
      header.classList.add("nav-open");
      overlay.hidden = false;
      document.body.classList.add("no-scroll");
    };

    const close = () => {
      header.classList.remove("nav-open");
      overlay.hidden = true;
      document.body.classList.remove("no-scroll");
    };

    btn.addEventListener("click", () => {
      if (header.classList.contains("nav-open")) close();
      else open();
    });

    overlay.addEventListener("click", close);

    nav.addEventListener("click", (e) => {
      if (e.target.closest("a")) close();
    });
  }

  // ---------- Share ----------
  async function shareLink({ title, text, url }) {
    try {
      if (navigator.share) {
        await navigator.share({ title, text, url });
        return;
      }
    } catch {
      // user cancel → abaikan
      return;
    }
    // fallback: copy link
    try {
      await navigator.clipboard.writeText(url);
      toast("Link disalin ke clipboard.", "success");
    } catch {
      toast("Gagal menyalin link. Silakan salin manual.", "warn");
    }
  }

  function setupShareWidget() {
    document.body.addEventListener("click", (e) => {
      const btn = e.target.closest("[data-share]");
      if (!btn) return;

      const platform = btn.getAttribute("data-share");
      const url = location.href;
      const text = `${DATA.site.name} - ${DATA.site.tagline}`;

      // coba web share dulu
      if (navigator.share) {
        shareLink({ title: DATA.site.name, text, url });
        return;
      }

      // fallback per platform
      const u = encodeURIComponent(url);
      const t = encodeURIComponent(text);

      let shareUrl = "";
      if (platform === "facebook") shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${u}`;
      if (platform === "twitter") shareUrl = `https://twitter.com/intent/tweet?text=${t}&url=${u}`;
      if (platform === "whatsapp") shareUrl = `https://wa.me/?text=${t}%20${u}`;
      if (platform === "telegram") shareUrl = `https://t.me/share/url?url=${u}&text=${t}`;

      if (shareUrl) window.open(shareUrl, "_blank", "noopener,noreferrer");
    });
  }

  // ---------- Event Modal ----------
  function openEventModal(eventId) {
    const overlay = $("#eventOverlay");
    const body = $("#eventBody");
    const title = $("#eventTitle");
    const goBtn = $("#eventGoBtn");
    const okBtn = $("#eventOkBtn");
    const closeBtn = $("#eventCloseBtn");

    if (!overlay || !body || !title || !goBtn || !okBtn || !closeBtn) return;

    const ev = DATA.events.find((x) => x.id === eventId);
    if (!ev) return toast("Event tidak ditemukan.", "warn");

    title.textContent = ev.title;
    body.innerHTML = `
      <div class="event-detail">
        <div><b>Tanggal:</b> ${escapeHTML(formatDateLong(ev.date))}</div>
        <div><b>Waktu:</b> ${escapeHTML(ev.time)}</div>
        <div><b>Lokasi:</b> ${escapeHTML(ev.location)}</div>
        <div style="margin-top: 10px;"><b>Deskripsi:</b><br/>${escapeHTML(ev.description)}</div>
      </div>
    `;

    const close = () => overlay.setAttribute("hidden", "");
    const open = () => overlay.removeAttribute("hidden");

    goBtn.onclick = () => {
      if (ev.relatedArticleId) goArticle(ev.relatedArticleId);
      else toast("Tidak ada artikel terkait.", "info");
    };

    okBtn.onclick = close;
    closeBtn.onclick = close;

    overlay.onclick = (e) => {
      if (e.target === overlay) close();
    };

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") close();
    }, { once: true });

    open();
  }

  // expose for other handlers
  window.openEventModal = openEventModal;

  // ---------- Init ----------
  document.addEventListener("DOMContentLoaded", () => {
    renderTopDate();
    renderTicker();
    renderHero();
    renderTabs();
    renderMain();
    renderSidebar();

    setupSearch();
    setupNotifications();
    // setupAuth();  // Disabled to hide modals
    setupNewsletter();
    setupMobileNav();
    setupShareWidget();

    // Force hide modals
    const authOverlay = $("#authOverlay");
    const eventOverlay = $("#eventOverlay");
    if (authOverlay) authOverlay.setAttribute("hidden", "");
    if (eventOverlay) eventOverlay.setAttribute("hidden", "");
  });
})();
