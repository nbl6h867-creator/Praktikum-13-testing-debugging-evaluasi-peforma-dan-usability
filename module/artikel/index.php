<section class="container">
    <div class="list-header">
        <h2>Daftar Artikel</h2>
        <div class="header-actions">
            <a href="/Lab10Web_php_oop/artikel/tambah" class="btn-link">+ Tambah Artikel</a>
            <a href="/Lab10Web_php_oop/artikel/api-demo" class="btn-link btn-secondary">Demo REST API</a>
        </div>
    </div>

    <div class="search-bar">
        <label for="keyword">Cari artikel</label>
        <input type="search" id="keyword" placeholder="Ketik judul artikel..." autocomplete="off">
    </div>

    <p id="status" aria-live="polite"></p>
    <div id="article-list"></div>
    <nav id="pagination" aria-label="Navigasi halaman"></nav>
</section>

<script src="/Lab10Web_php_oop/assets/js/artikel-list.js" defer></script>