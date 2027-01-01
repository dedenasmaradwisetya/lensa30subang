// Tombol mata: lihat atau sembunyikan password
document.querySelectorAll('.lihat-sandi').forEach((tombol) => {
    tombol.addEventListener('click', () => {
        const kolom = tombol.parentElement.querySelector('input');
        const lihat = kolom.type === 'password';
        kolom.type = lihat ? 'text' : 'password';
        tombol.setAttribute('aria-pressed', lihat);
        tombol.setAttribute('aria-label', lihat ? 'Sembunyikan password' : 'Tampilkan password');
    });
});

// Petunjuk langsung saat membuat password baru
const sandi = document.querySelector('.petunjuk-sandi[data-untuk="password"]');
const ulang = document.querySelector('.petunjuk-sandi[data-untuk="password_confirmation"]');
if (sandi && ulang) {
    const isi = document.getElementById('password');
    const isiUlang = document.getElementById('password_confirmation');
    const tulis = (el, benar, teksBenar, teksSalah) => {
        el.textContent = benar ? teksBenar : teksSalah;
        el.classList.toggle('text-success', benar);
    };
    const cek = () => {
        tulis(sandi, isi.value.length >= 8, 'Panjang password sudah cukup.', 'Minimal 8 karakter.');
        if (isiUlang.value) tulis(ulang, isi.value === isiUlang.value, 'Password sama.', 'Password belum sama.');
        else ulang.textContent = '';
    };
    isi.addEventListener('input', cek);
    isiUlang.addEventListener('input', cek);
    cek();
}

// Pratinjau foto sebelum disimpan, sekaligus cek ukurannya
document.querySelectorAll('input[type="file"]').forEach((kolom) => {
    const gambar = document.createElement('img');
    gambar.className = 'pratinjau mb-3';
    gambar.alt = 'Pratinjau foto';
    gambar.hidden = true;
    kolom.after(gambar);
    kolom.addEventListener('change', () => {
        const file = kolom.files[0];
        const terlaluBesar = file && file.size > 2 * 1024 * 1024;
        kolom.setCustomValidity(terlaluBesar ? 'Ukuran foto maksimal 2 MB.' : '');
        kolom.reportValidity();
        gambar.hidden = !file || terlaluBesar;
        if (!gambar.hidden) gambar.src = URL.createObjectURL(file);
    });
});

// Mode gelap, diingat di browser
const halaman = document.documentElement;
document.querySelectorAll('.tombol-tema').forEach((tombol) => {
    const tampil = () => {
        const gelap = halaman.dataset.bsTheme === 'dark';
        tombol.textContent = gelap ? 'Mode terang' : 'Mode gelap';
        tombol.setAttribute('aria-pressed', gelap);
    };
    tombol.addEventListener('click', () => {
        halaman.dataset.bsTheme = halaman.dataset.bsTheme === 'dark' ? 'light' : 'dark';
        try { localStorage.setItem('tema', halaman.dataset.bsTheme); } catch (e) { /* penyimpanan diblokir */ }
        tampil();
    });
    tampil();
});

// Kolom kategori baru hanya tampil saat "Lainnya" dipilih
const pilihKategori = document.getElementById('kategori_id');
const kotakKategori = document.getElementById('kotak-kategori-baru');
if (pilihKategori && kotakKategori) {
    const kolom = document.getElementById('kategori_baru');
    const atur = () => {
        const lainnya = pilihKategori.value === 'lainnya';
        kotakKategori.hidden = !lainnya;
        kolom.required = lainnya;
    };
    pilihKategori.addEventListener('change', () => {
        atur();
        if (!kotakKategori.hidden) kolom.focus();
    });
    atur();
}
