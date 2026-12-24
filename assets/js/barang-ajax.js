document.addEventListener('DOMContentLoaded', () => {
    const keywordInput = document.getElementById('keyword');
    const container = document.getElementById('hasil-barang');

    let currentPage = 1;
    let debounceTimer;

    async function loadBarang(page = 1) {
        const keyword = keywordInput.value.trim();

        container.textContent = 'Memuat data...';

        try {
            const params = new URLSearchParams({
                page: page,
                keyword: keyword
            });

            const response = await fetch(
                `/Lab10_php_oop/api/barang-list.php?${params}`
            );

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();

            if (!result.success) {
                throw new Error(result.message || 'Gagal mengambil data.');
            }

            currentPage = result.pagination.current_page;
            container.replaceChildren();

            if (result.data.length === 0) {
                container.textContent = 'Barang tidak ditemukan.';
                return;
            }

            result.data.forEach((barang) => {
                const item = document.createElement('article');
                item.className = 'mb-3';

                const nama = document.createElement('h4');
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

            const pagination = result.pagination;

            const navigation = document.createElement('div');
            navigation.className = 'mt-3';

            if (pagination.current_page > 1) {
                const previous = document.createElement('button');
                previous.textContent = 'Sebelumnya';
                previous.className = 'btn btn-secondary me-2';

                previous.addEventListener('click', () => {
                    loadBarang(currentPage - 1);
                });

                navigation.appendChild(previous);
            }

            const pageInfo = document.createElement('span');
            pageInfo.textContent =
                ` Halaman ${pagination.current_page} dari ${pagination.total_pages} `;

            navigation.appendChild(pageInfo);

            if (pagination.current_page < pagination.total_pages) {
                const next = document.createElement('button');
                next.textContent = 'Selanjutnya';
                next.className = 'btn btn-primary ms-2';

                next.addEventListener('click', () => {
                    loadBarang(currentPage + 1);
                });

                navigation.appendChild(next);
            }

            container.appendChild(navigation);

        } catch (error) {
            container.textContent = 'Gagal memuat data: ' + error.message;
            console.error(error);
        }
    }

    keywordInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(() => {
            loadBarang(1);
        }, 350);
    });

    loadBarang();
});