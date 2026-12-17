// assets/js/barang-api.js - Fetch API untuk data barang (Praktikum 12)

// Path relatif terhadap app.php, jadi tidak perlu menulis nama folder project
const API_URL = 'api/barang.php';
const formatAngka = new Intl.NumberFormat('id-ID');

function tokenCsrf() {
    return document.getElementById('form-barang').dataset.csrf;
}

function tampilPesan(teks, tipe) {
    const pesan = document.getElementById('pesan-api');
    pesan.textContent = teks;
    pesan.className = tipe ? 'alert alert-' + tipe : '';
}

// Satu fungsi untuk semua request: cek JSON, cek response.ok, cek success
async function panggilApi(url, options = {}) {
    const response = await fetch(url, { credentials: 'same-origin', ...options });

    let result;
    try {
        result = await response.json();
    } catch (e) {
        throw new Error('Respons server bukan JSON (HTTP ' + response.status + ')');
    }

    if (!response.ok || !result.success) {
        throw new Error(result.message || 'HTTP ' + response.status);
    }
    return result;
}

function buatSel(teks) {
    const td = document.createElement('td');
    td.textContent = teks; // textContent: HTML apa pun tampil sebagai teks biasa
    return td;
}

function buatTabel(daftar) {
    const tabel = document.createElement('table');
    tabel.className = 'data-table';

    const thead = tabel.createTHead().insertRow();
    ['#', 'Nama', 'Kategori', 'Harga Beli', 'Harga Jual', 'Stok', 'Aksi'].forEach((judul) => {
        const th = document.createElement('th');
        th.textContent = judul;
        thead.appendChild(th);
    });

    const tbody = tabel.createTBody();
    daftar.forEach((barang, i) => {
        const tr = tbody.insertRow();
        tr.append(
            buatSel(i + 1),
            buatSel(barang.nama),
            buatSel(barang.kategori),
            buatSel('Rp ' + formatAngka.format(barang.harga_beli)),
            buatSel('Rp ' + formatAngka.format(barang.harga_jual)),
            buatSel(barang.stok)
        );

        const aksi = document.createElement('td');
        const tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.className = 'btn btn-danger btn-sm';
        tombol.textContent = '🗑️ Hapus';
        tombol.addEventListener('click', () => hapusBarang(barang.id_barang, barang.nama));
        aksi.appendChild(tombol);
        tr.appendChild(aksi);
    });

    return tabel;
}

async function loadBarang() {
    const wadah = document.getElementById('daftar-barang');
    wadah.textContent = 'Memuat data...'; // loading state

    try {
        const result = await panggilApi(API_URL);
        wadah.replaceChildren();

        if (result.data.length === 0) {
            wadah.textContent = 'Belum ada barang.'; // empty state
            return;
        }
        wadah.appendChild(buatTabel(result.data));
    } catch (error) {
        wadah.textContent = 'Gagal memuat data: ' + error.message; // error state
        console.error(error);
    }
}

async function kirimForm(event) {
    event.preventDefault();
    const form = event.currentTarget;
    const tombol = form.querySelector('button[type="submit"]');

    const payload = {
        nama: document.getElementById('api-nama').value.trim(),
        kategori: document.getElementById('api-kategori').value.trim(),
        harga_beli: document.getElementById('api-harga-beli').value.trim(),
        harga_jual: document.getElementById('api-harga-jual').value.trim(),
        stok: document.getElementById('api-stok').value.trim()
    };

    tampilPesan('Mengirim data...', '');
    tombol.disabled = true;

    try {
        const result = await panggilApi(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': tokenCsrf()
            },
            body: JSON.stringify(payload)
        });

        tampilPesan(result.message, 'success');
        form.reset();
        await loadBarang();
    } catch (error) {
        tampilPesan('Gagal: ' + error.message, 'danger');
    } finally {
        tombol.disabled = false;
    }
}

async function hapusBarang(id, nama) {
    if (!confirm('Hapus barang "' + nama + '"?')) return;

    tampilPesan('Menghapus data...', '');
    try {
        const result = await panggilApi(API_URL + '?id=' + encodeURIComponent(id), {
            method: 'DELETE',
            headers: { 'X-CSRF-Token': tokenCsrf() }
        });
        tampilPesan(result.message, 'success');
        await loadBarang();
    } catch (error) {
        tampilPesan('Gagal: ' + error.message, 'danger');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-barang');
    if (!form) return;

    form.addEventListener('submit', kirimForm);
    document.getElementById('btn-muat').addEventListener('click', loadBarang);
    loadBarang();
});