<aside class="sidebar">
    <nav>
        <?php if (Auth::check()): ?>
            <a href="/Lab10Web_php_oop/artikel/api-demo">Demo REST API</a>
            <a href="/Lab10Web_php_oop/dashboard/index">Dashboard</a>
            <a href="/Lab10Web_php_oop/profil/index">Profil Saya</a>
            <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
                <a href="/Lab10Web_php_oop/admin/kelola">Kelola Admin</a>
            <?php endif; ?>
            <hr style="border:0; border-top:1px solid #cfd8dc; margin:10px 0;">
            <a href="/Lab10Web_php_oop/barang/index">Daftar Barang</a>
            <a href="/Lab10Web_php_oop/barang/tambah">Tambah Barang</a>
            <hr style="border:0; border-top:1px solid #cfd8dc; margin:10px 0;">
            <a href="/Lab10Web_php_oop/artikel/index">Daftar Artikel</a>
            <a href="/Lab10Web_php_oop/artikel/tambah">Tambah Artikel</a>
            <hr style="border:0; border-top:1px solid #cfd8dc; margin:10px 0;">
            <a href="/Lab10Web_php_oop/kategori/index">Daftar Kategori</a>
            <a href="/Lab10Web_php_oop/kategori/tambah">Tambah Kategori</a>
            <hr style="border:0; border-top:1px solid #cfd8dc; margin:10px 0;">
            <a href="/Lab10Web_php_oop/auth/logout" style="color:#c62828;">Logout</a>
        <?php else: ?>
            <a href="/Lab10Web_php_oop/artikel/api-demo">Demo REST API</a>
            <a href="/Lab10Web_php_oop/auth/login">Login</a>
            <a href="/Lab10Web_php_oop/auth/register">Registrasi</a>
            <hr style="border:0; border-top:1px solid #cfd8dc; margin:10px 0;">
            <a href="/Lab10Web_php_oop/barang/index">Daftar Barang</a>
            <a href="/Lab10Web_php_oop/artikel/index">Daftar Artikel</a>
            <a href="/Lab10Web_php_oop/kategori/index">Daftar Kategori</a>
        <?php endif; ?>
    </nav>
</aside>