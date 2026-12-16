<h2>Integrasi REST API & Fetch/AJAX Artikel</h2>

<form id="form-artikel" class="form-auth" style="margin-bottom: 16px;">
    <label for="judul">Judul</label>
    <input type="text" id="judul" required>

    <label for="isi">Isi</label>
    <textarea id="isi" rows="4" required></textarea>

    <button type="submit" id="btn-submit-api">Simpan Artikel</button>
    <button type="button" id="btn-batal-edit" style="display:none; background:#607d8b; margin-left:6px;">Batal
        Edit</button>
</form>

<p id="pesan-api" aria-live="polite" style="font-weight: bold;"></p>

<hr style="border:0; border-top:1px solid #cfd8dc; margin: 18px 0;">

<h3>Daftar Artikel dari API</h3>
<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/Lab10Web_php_oop/assets/js/artikel-api.js" defer></script>