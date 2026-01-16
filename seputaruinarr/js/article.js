// js/article.js
(() => {
  const DATA = window.SEPUTAR_DATA;
  if (!DATA) return;

  const $ = (sel, root = document) => root.querySelector(sel);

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

  const getParam = (name) => new URLSearchParams(location.search).get(name);

  const getJSON = (key, fallback) => {
    try {
      const v = localStorage.getItem(key);
      return v ? JSON.parse(v) : fallback;
    } catch {
      return fallback;
    }
  };

  const setJSON = (key, value) => localStorage.setItem(key, JSON.stringify(value));

  async function shareLink({ title, text, url }) {
    try {
      if (navigator.share) {
        await navigator.share({ title, text, url });
        return;
      }
    } catch {
      return;
    }
    try {
      await navigator.clipboard.writeText(url);
      toast("Link disalin ke clipboard.", "success");
    } catch {
      toast("Gagal menyalin link.", "warn");
    }
  }

  function render() {
    const id = getParam("id");
    const a = DATA.articles.find((x) => x.id === id);

    const container = $("#articleContainer");
    const actions = $("#articleActions");
    const likeBtn = $("#likeBtn");
    const shareBtn = $("#shareBtn");
    const relatedGrid = $("#relatedGrid");

    if (!container) return;

    if (!a) {
      container.innerHTML = `
        <div class="article-not-found">
          <h2>Artikel tidak ditemukan</h2>
          <p>Periksa kembali link atau kembali ke beranda.</p>
          <a class="btn btn-primary" href="index.html">Kembali</a>
        </div>
      `;
      return;
    }

    document.title = `${a.title} - SeputarUINAr`;

    // views (simulasi)
    const viewKey = `su_views_${a.id}`;
    const extraViews = Number(localStorage.getItem(viewKey) || "0") + 1;
    localStorage.setItem(viewKey, String(extraViews));

    const totalViews = (a.stats?.views ?? 0) + extraViews;

    container.innerHTML = `
      <div class="article-head">
        <span class="category-badge">${a.category}</span>
        <h2 class="article-title">${a.title}</h2>
        <div class="article-meta">
          <span>📅 ${formatDateLong(a.date)}</span>
          <span>✍️ ${a.author}</span>
          <span>⏱️ ${a.readTime || 3} min read</span>
          <span>👁️ ${totalViews} views</span>
        </div>
      </div>

      <div class="article-body">
        ${a.content}
      </div>
    `;

    // Actions
    if (actions && likeBtn && shareBtn) {
      actions.hidden = false;

      const likeKey = `su_like_${a.id}`;
      const liked = localStorage.getItem(likeKey) === "1";
      likeBtn.textContent = liked ? "❤️ Disukai" : "❤️ Suka";

      likeBtn.onclick = () => {
        const nowLiked = !(localStorage.getItem(likeKey) === "1");
        localStorage.setItem(likeKey, nowLiked ? "1" : "0");
        likeBtn.textContent = nowLiked ? "❤️ Disukai" : "❤️ Suka";
        toast(nowLiked ? "Anda menyukai artikel ini." : "Like dibatalkan.", "success");
      };

      shareBtn.onclick = () => {
        shareLink({ title: a.title, text: a.excerpt, url: location.href });
      };
    }

    // Comments (localStorage)
    setupComments(a);

    // Related
    if (relatedGrid) {
      const related = DATA.articles
        .filter((x) => x.id !== a.id && (x.category === a.category || x.trending))
        .slice(0, 4);

      relatedGrid.innerHTML = related
        .map((x) => {
          return `
            <a class="card-link" href="article.html?id=${encodeURIComponent(x.id)}">
              <article class="news-card">
                <div class="news-card-image">
                  ${x.icon || "📰"}
                  ${x.trending ? `<span class="trending-badge">🔥 Trending</span>` : ""}
                </div>
                <div class="news-card-content">
                  <span class="category-badge">${x.category}</span>
                  <h3 class="news-card-title">${x.title}</h3>
                  <p class="news-excerpt">${x.excerpt}</p>
                  <span class="read-more">Baca Selengkapnya →</span>
                </div>
              </article>
            </a>
          `;
        })
        .join("");
    }
  }

  function setupComments(article) {
    const form = $("#commentForm");
    const list = $("#commentList");
    if (!form || !list) return;

    const key = `su_comments_${article.id}`;
    const renderList = () => {
      const comments = getJSON(key, []);
      if (comments.length === 0) {
        list.innerHTML = `<div class="comment-empty">Belum ada komentar. Jadilah yang pertama!</div>`;
        return;
      }

      list.innerHTML = comments
        .slice()
        .reverse()
        .map((c) => {
          const time = new Intl.DateTimeFormat("id-ID", { dateStyle: "medium", timeStyle: "short" }).format(new Date(c.at));
          return `
            <div class="comment-item">
              <div class="comment-head">
                <b>${c.name}</b>
                <span class="comment-time">${time}</span>
              </div>
              <div class="comment-text">${c.text}</div>
            </div>
          `;
        })
        .join("");
    };

    renderList();

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const name = $("#commentName")?.value.trim();
      const text = $("#commentText")?.value.trim();

      if (!name || !text) return toast("Nama dan komentar wajib diisi.", "warn");

      const comments = getJSON(key, []);
      comments.push({ name, text, at: new Date().toISOString() });
      setJSON(key, comments);

      form.reset();
      renderList();
      toast("Komentar terkirim (tersimpan di browser).", "success");
    });
  }

  document.addEventListener("DOMContentLoaded", render);
})();
