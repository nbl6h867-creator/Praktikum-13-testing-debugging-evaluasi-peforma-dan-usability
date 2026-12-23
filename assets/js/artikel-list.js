document.addEventListener("DOMContentLoaded", () => {
  const API_LIST_URL = "/Lab10Web_php_oop/api/artikel-list.php";
  const keywordInput = document.getElementById("keyword");
  const listContainer = document.getElementById("article-list");
  const statusElement = document.getElementById("status");
  const paginationContainer = document.getElementById("pagination");

  if (
    !keywordInput ||
    !listContainer ||
    !statusElement ||
    !paginationContainer
  ) {
    return;
  }

  let currentPage = 1;
  let debounceTimer = null;

  async function loadArticles(page = 1) {
    currentPage = page;
    const keyword = keywordInput.value.trim();
    statusElement.textContent = "Memuat data...";

    const params = new URLSearchParams({
      q: keyword,
      page: String(currentPage),
    });

    try {
      const response = await fetch(`${API_LIST_URL}?${params}`);
      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
      }

      const result = await response.json();
      if (!result.success) {
        throw new Error(result.message || "Permintaan gagal");
      }

      renderArticles(result.data, result.pagination);
      renderPagination(result.pagination);

      const { total, total_pages } = result.pagination;
      if (total > 0 && currentPage > total_pages) {
        statusElement.textContent = `${total} data ditemukan (halaman ${currentPage} di luar rentang).`;
      } else {
        statusElement.textContent = `${total} data ditemukan.`;
      }
    } catch (error) {
      listContainer.textContent = "Data gagal dimuat.";
      paginationContainer.replaceChildren();
      statusElement.textContent = "Terjadi kesalahan saat mengambil data.";
      console.error(error);
    }
  }

  function renderArticles(items) {
    listContainer.replaceChildren();

    if (!items || items.length === 0) {
      listContainer.textContent = "Data tidak ditemukan.";
      return;
    }

    items.forEach((item) => {
      const article = document.createElement("article");
      article.className = "api-article-card";

      const title = document.createElement("h3");
      title.textContent = item.judul;

      const meta = document.createElement("small");
      meta.className = "article-meta";
      meta.textContent = `${item.kategori || "Umum"} • ${item.status || "Publish"}`;

      const excerpt = document.createElement("p");
      excerpt.textContent = item.isi;

      const actions = document.createElement("div");
      actions.className = "article-actions";

      const editLink = document.createElement("a");
      editLink.href = `/Lab10Web_php_oop/artikel/ubah?id=${encodeURIComponent(item.id)}`;
      editLink.textContent = "Ubah";
      editLink.className = "btn-link";

      actions.appendChild(editLink);
      article.append(title, meta, excerpt, actions);
      listContainer.appendChild(article);
    });
  }

  function renderPagination(info) {
    paginationContainer.replaceChildren();
    if (info.total_pages <= 1) return;

    const prev = document.createElement("button");
    prev.type = "button";
    prev.textContent = "Sebelumnya";
    prev.disabled = info.current_page <= 1;
    prev.addEventListener("click", () => loadArticles(info.current_page - 1));
    paginationContainer.append(prev);

    const label = document.createElement("span");
    label.className = "pagination-label";
    label.textContent = `Halaman ${info.current_page} dari ${info.total_pages}`;
    paginationContainer.append(label);

    const next = document.createElement("button");
    next.type = "button";
    next.textContent = "Berikutnya";
    next.disabled = info.current_page >= info.total_pages;
    next.addEventListener("click", () => loadArticles(info.current_page + 1));
    paginationContainer.append(next);
  }

  keywordInput.addEventListener("input", () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
      loadArticles(1); // Kata kunci baru selalu kembali ke halaman 1
    }, 350);
  });

  // Muat halaman pertama saat halaman dibuka
  loadArticles(1);
});
