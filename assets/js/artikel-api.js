const API_URL = "/Lab10Web_php_oop/api/artikel.php";
let editId = null;

async function loadArtikel() {
    const container = document.getElementById("daftar-artikel");
    if (!container) return;

    container.textContent = "Memuat data...";

    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || "Gagal mengambil data");
        }

        container.replaceChildren();

        if (!result.data || result.data.length === 0) {
            container.textContent = "Belum ada artikel.";
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement("article");
            item.className = "api-article-card";

            const judul = document.createElement("h3");
            judul.textContent = artikel.judul;

            const isi = document.createElement("p");
            isi.textContent = artikel.isi;

            const aksi = document.createElement("div");
            aksi.style.marginTop = "8px";

            const btnEdit = document.createElement("button");
            btnEdit.type = "button";
            btnEdit.textContent = "Edit (PUT)";
            btnEdit.style.marginRight = "6px";
            btnEdit.addEventListener("click", () => mulaiEdit(artikel));

            const btnHapus = document.createElement("button");
            btnHapus.type = "button";
            btnHapus.textContent = "Hapus (DELETE)";
            btnHapus.style.background = "#c62828";
            btnHapus.addEventListener("click", () => hapusArtikel(artikel.id));

            aksi.append(btnEdit, btnHapus);
            item.append(judul, isi, aksi);
            container.appendChild(item);
        });
    } catch (error) {
        container.textContent = "Gagal memuat data: " + error.message;
        console.error(error);
    }
}

function mulaiEdit(artikel) {
    editId = artikel.id;
    document.getElementById("judul").value = artikel.judul;
    document.getElementById("isi").value = artikel.isi;
    document.getElementById("btn-submit-api").textContent =
        "Update Artikel (PUT)";
    document.getElementById("btn-batal-edit").style.display = "inline-block";
    document.getElementById("pesan-api").textContent =
        `Mode edit untuk artikel ID #${artikel.id}`;
}

function resetModeForm() {
    editId = null;
    document.getElementById("form-artikel").reset();
    document.getElementById("btn-submit-api").textContent = "Simpan Artikel";
    document.getElementById("btn-batal-edit").style.display = "none";
}

async function hapusArtikel(id) {
    const pesan = document.getElementById("pesan-api");
    pesan.textContent = "Menghapus artikel...";

    try {
        const response = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, {
            method: "DELETE",
        });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }

        pesan.textContent = result.message;
        if (editId === id) {
            resetModeForm();
        }
        await loadArtikel();
    } catch (error) {
        pesan.textContent = "Gagal: " + error.message;
    }
}

document.addEventListener("DOMContentLoaded", () => {
    loadArtikel();

    const form = document.getElementById("form-artikel");
    const btnBatal = document.getElementById("btn-batal-edit");

    if (btnBatal) {
        btnBatal.addEventListener("click", () => {
            resetModeForm();
            document.getElementById("pesan-api").textContent = "";
        });
    }

    if (form) {
        form.addEventListener("submit", async (event) => {
            event.preventDefault();

            const payload = {
                judul: document.getElementById("judul").value.trim(),
                isi: document.getElementById("isi").value.trim(),
            };

            const pesan = document.getElementById("pesan-api");
            pesan.textContent = "Mengirim data...";

            const url = editId
                ? `${API_URL}?id=${encodeURIComponent(editId)}`
                : API_URL;
            const method = editId ? "PUT" : "POST";

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(payload),
                });

                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.message || `HTTP ${response.status}`);
                }

                pesan.textContent = result.message;
                resetModeForm();
                await loadArtikel();
            } catch (error) {
                pesan.textContent = "Gagal: " + error.message;
            }
        });
    }
});
