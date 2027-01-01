// Peta 30 kecamatan: batas wilayah, tanda bernomor, dan keterangan saat diklik
(() => {
    const WARNA = { Utara: '#1d4ed8', Tengah: '#b45309', Selatan: '#15803d' };
    // Gulir halaman tidak ikut memperbesar peta. Gunakan tombol + dan -
    const peta = L.map('peta', { zoomSnap: 0.25, scrollWheelZoom: false, minZoom: 8, maxZoom: 17 });
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(peta);

    const wilayah = {};
    const semua = L.featureGroup().addTo(peta);
    let aktif = null;

    const gaya = (k, dipilih) => ({ color: WARNA[k.bagian], weight: dipilih ? 4 : 1.5, fillColor: WARNA[k.bagian], fillOpacity: dipilih ? 0.45 : 0.18 });

    const keterangan = (k) => {
        const kotak = document.createElement('div');
        const tambah = (jenis, teks, kelas) => {
            const el = document.createElement(jenis);
            el.textContent = teks;
            if (kelas) el.className = kelas;
            kotak.append(el);
            return el;
        };
        tambah('strong', `${k.nomor}. Kecamatan ${k.nama}`, 'd-block fs-6');
        tambah('span', `Subang bagian ${k.bagian.toLowerCase()}`, 'd-block');
        tambah('span', k.arah, 'd-block mb-1');
        if (k.berita) tambah('a', `Lihat ${k.berita} berita`).href = k.url;
        else tambah('span', 'Belum ada berita');
        return kotak;
    };

    const pilih = (slug, geser) => {
        const w = wilayah[slug];
        if (!w) return;
        if (aktif) aktif.area.setStyle(gaya(aktif.k, false));
        aktif = w;
        w.area.setStyle(gaya(w.k, true)).bringToFront();
        document.querySelectorAll('.pilih-kecamatan').forEach((t) => t.setAttribute('aria-pressed', t.dataset.slug === slug));
        if (geser) peta.fitBounds(w.area.getBounds(), { maxZoom: 12, padding: [30, 30], animate: false });
        w.tanda.openPopup();
    };

    window.KECAMATAN.forEach((k) => {
        const area = L.polygon(k.batas.map((potongan) => [potongan]), gaya(k, false)).addTo(semua);
        const tanda = L.marker(k.titik, {
            title: `Kecamatan ${k.nama}`,
            alt: `Kecamatan ${k.nama}`,
            icon: L.divIcon({ className: `tanda-peta ${k.bagian.toLowerCase()}`, html: `<span>${k.nomor}</span>`, iconSize: [30, 30], iconAnchor: [15, 36], popupAnchor: [0, -34] }),
        }).addTo(peta);
        tanda.bindTooltip(k.nama, { permanent: true, direction: 'bottom', offset: [0, -3], className: 'nama-peta' });
        tanda.bindPopup(keterangan(k));
        tanda.on('click', () => pilih(k.slug, false));
        area.on('click', () => pilih(k.slug, false));
        wilayah[k.slug] = { k, area, tanda };
    });

    // Nama disembunyikan saat peta terlalu kecil supaya tidak bertumpuk
    const aturNama = () => peta.getContainer().classList.toggle('tanpa-nama', peta.getZoom() < 10.5);
    peta.on('zoomend', aturNama);
    const lihatSemua = () => { peta.closePopup(); peta.fitBounds(semua.getBounds(), { padding: [12, 12], animate: false }); aturNama(); };
    lihatSemua();

    document.getElementById('peta-semua').addEventListener('click', lihatSemua);
    document.querySelectorAll('.pilih-kecamatan').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            pilih(tombol.dataset.slug, true);
            if (window.innerWidth < 992) document.getElementById('peta').scrollIntoView({ block: 'start' });
        });
    });
})();
