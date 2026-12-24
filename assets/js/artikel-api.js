async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');

    container.textContent = 'Memuat data...';

    try {
        const response = await fetch('/Lab10_php_oop/api/artikel.php');

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        result.data.forEach((barang) => {
            const item = document.createElement('article');

            const nama = document.createElement('h3');
            const kategori = document.createElement('p');
            const harga = document.createElement('p');
            const stok = document.createElement('p');

            nama.textContent = barang.nama;
            kategori.textContent = 'Kategori: ' + barang.kategori;
            harga.textContent = 'Harga jual: Rp' + barang.harga_jual;
            stok.textContent = 'Stok: ' + barang.stok;

            item.append(nama, kategori, harga, stok);
            container.appendChild(item);
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada barang.';
        }

    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', loadArtikel);