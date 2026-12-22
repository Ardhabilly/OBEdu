// Satu antrean per blok latihan/aktivitas. Hanya hasil dari server yang terverifikasi.
const batasWaktuPengerjaan = 15000;

async function mintaPengerjaan(url, opsi = {}) {
    const pengendali = new AbortController();
    const batas = setTimeout(() => pengendali.abort(), batasWaktuPengerjaan);
    try {
        const respons = await fetch(url, {
            credentials: 'same-origin',
            cache: 'no-store',
            ...opsi,
            headers: { Accept: 'application/json', ...opsi.headers },
            signal: pengendali.signal
        });
        if (respons.redirected || (!respons.ok && respons.status !== 409)) {
            const galat = new Error('Permintaan pengerjaan gagal');
            galat.status = respons.redirected ? 401 : respons.status;
            throw galat;
        }
        const data = await respons.json();
        const konflik = respons.status === 409;
        if (!Number.isInteger(data?.versi) || data.versi < 0 ||
            ((!opsi.method || konflik) && !data.jawaban) ||
            (data.hasil && (data.hasil.selesai !== true || !data.hasil.jawaban))) {
            throw new Error('Respons pengerjaan tidak lengkap');
        }
        return { ...data, konflik };
    } finally {
        clearTimeout(batas);
    }
}

function sementara(galat) {
    return !galat.status || [408, 429].includes(galat.status) || galat.status >= 500;
}

async function ambilPengerjaan(url) {
    try {
        return await mintaPengerjaan(url);
    } catch (galat) {
        if (!sementara(galat) || navigator.onLine === false) throw galat;
        // Beri kesempatan permintaan subbab lain selesai sebelum satu percobaan ulang.
        await new Promise(resolve => setTimeout(resolve, 600));
        return mintaPengerjaan(url);
    }
}

// Laravel menyimpan isian kosong sebagai null. Jangan samakan angka nol dengan kosong.
function jawabanSama(a, b) {
    const ids = new Set([...Object.keys(a), ...Object.keys(b)]);
    return [...ids].every(id => (a[id] ?? '') === (b[id] ?? ''));
}

function gabungIsian(dasar, lokal, server) {
    if (jawabanSama(lokal, server)) return lokal;
    if (!dasar) return null;
    const gabungan = { ...lokal };
    const ids = new Set([...Object.keys(dasar), ...Object.keys(lokal), ...Object.keys(server)]);
    for (const id of ids) {
        const lama = dasar[id] ?? '';
        const baru = server[id] ?? '';
        const saya = lokal[id] ?? '';
        if (baru === lama || baru === saya) continue;
        if (saya !== lama) return null;
        gabungan[id] = baru;
    }
    return gabungan;
}

// Pemberitahuan hanya muncul bila pengguna perlu bertindak.
function pemberitahuanPengerjaan(box) {
    let panel;
    function tutup() {
        panel?.remove();
        panel = null;
    }
    function tampil(teks, tindakan) {
        tutup();
        panel = document.createElement('div');
        panel.className = 'alert alert-warning small my-3';
        panel.setAttribute('role', 'alert');
        panel.textContent = teks;
        const baris = document.createElement('div');
        baris.className = 'd-flex flex-wrap gap-2 mt-2';
        for (const [label, jalankan] of tindakan) {
            const tombol = document.createElement('button');
            tombol.type = 'button';
            tombol.className = 'btn btn-sm btn-outline-dark';
            tombol.textContent = label;
            tombol.addEventListener('click', () => { tutup(); jalankan(); });
            baris.append(tombol);
        }
        panel.append(baris);
        box.after(panel);
    }
    return { tampil, tutup };
}

function buatSinkronPengerjaan({ url, key, boxId, baca, pulihkan, bacaLama, gabung, bertahap = false }) {
    const box = document.getElementById(boxId);
    const pesan = pemberitahuanPengerjaan(box);
    const lokal = bacaCache(key);
    let versi = lokal?.versi ?? 0;
    let tertunda = lokal?.tertunda ?? null;
    let dasar = lokal?.dasar ?? (tertunda ? null : lokal?.jawaban ?? null);
    let terakhir = lokal;
    let hasil = null;
    let siap = false;
    let perluBaca = true;
    let pilihan = null;
    let timer, sedangKirim;
    let perbarui = () => {};
    box.inert = true;

    function bacaCache(kunci) {
        try { return JSON.parse(localStorage.getItem(kunci)); } catch { return null; }
    }

    function tulis(kunci, data) {
        try {
            localStorage.setItem(kunci, JSON.stringify(data));
            return true;
        } catch {
            return false;
        }
    }

    function simpan() {
        const jawaban = tertunda?.jawaban ?? hasil?.jawaban ?? dasar ?? {};
        // Tab lain bisa menulis selama permintaan berjalan. Lindungi drafnya.
        const lain = bacaCache(key);
        if (lain?.tertunda && JSON.stringify(lain.tertunda) !== JSON.stringify(terakhir?.tertunda)
            && !jawabanSama(lain.tertunda.jawaban, jawaban)) {
            if (!tulis(key + '_tab', lain)) return false;
        }
        const salinan = { versi, dasar, jawaban, hasil, tertunda };
        if (!tulis(key, salinan)) return false;
        terakhir = salinan;
        return true;
    }

    function cadangkan() {
        if (!tertunda) return true;
        return tulis(key + '_konflik', { versi, dasar, jawaban: tertunda.jawaban, tertunda });
    }

    function aturBox() {
        box.inert = !siap || Boolean(pilihan || tertunda?.tuntas || tertunda?.reset);
    }

    function catat(periksa = false, tuntas = false) {
        if (!siap || hasil || pilihan || tertunda?.tuntas || tertunda?.reset) return;
        tertunda = { jawaban: baca(), periksa, tuntas };
        const tersimpan = simpan();
        aturBox();
        clearTimeout(timer);
        if (tuntas || !tersimpan) return kirim();
        timer = setTimeout(kirim, 450);
    }

    function terimaHasil(data) {
        if (tertunda && !jawabanSama(tertunda.jawaban, data.hasil.jawaban)) cadangkan();
        versi = data.versi;
        hasil = data.hasil;
        dasar = hasil.jawaban;
        tertunda = null;
        perluBaca = false;
        pesan.tutup();
        simpan();
        pulihkan(hasil.jawaban, hasil);
        perbarui();
    }

    function pakaiServer(data) {
        if (!cadangkan() && !window.confirm('Salinan lokal gagal disimpan. Buang jawaban di tab ini dan muat draf server?')) {
            return pilihDraf(data);
        }
        versi = data.versi;
        dasar = data.jawaban;
        tertunda = null;
        pilihan = null;
        perluBaca = false;
        simpan();
        // Muat ulang agar kartu terkunci dan riwayat yang dirender ikut dipulihkan.
        location.reload();
    }

    function pilihDraf(data) {
        pilihan = data;
        cadangkan();
        simpan();
        aturBox();
        const tindakan = [['Gunakan draf server', () => pakaiServer(data)]];
        // Percobaan yang sudah tercatat tidak boleh ditimpa atau digabung otomatis.
        const riwayatBerbeda = bertahap && Object.entries(data.jawaban).some(
            ([id, nilai]) => /^[mi]-/.test(id) && tertunda.jawaban[id] !== nilai
        );
        if (!riwayatBerbeda && !tertunda.reset) {
            tindakan.push(['Gunakan jawaban saya', () => {
                if (!tulis(key + '_server', { versi: data.versi, jawaban: data.jawaban })) {
                    pesan.tampil('Ruang penyimpanan lokal tidak tersedia. Draf server tetap dipertahankan.',
                        [['Kembali', () => pilihDraf(data)]]);
                    return;
                }
                versi = data.versi;
                dasar = data.jawaban;
                pilihan = null;
                perluBaca = false;
                simpan();
                kirim();
            }]);
        }
        let teks = 'Draf di perangkat ini berbeda dari draf server. Pilih “Gunakan jawaban saya” untuk mengganti draf server dengan isian di perangkat ini.';
        if (riwayatBerbeda || tertunda.reset) {
            teks = 'Riwayat di server telah berubah. Muat draf server untuk melanjutkan tanpa menimpa percobaan yang sudah tercatat.';
        }
        pesan.tampil(teks, tindakan);
        return false;
    }

    // Gunakan versi server hanya setelah membandingkan isinya dengan draf yang dikirim.
    function selaraskan(data) {
        perluBaca = false;
        if (data.hasil) {
            terimaHasil(data);
            return true;
        }
        const server = data.jawaban;
        if (!tertunda) {
            versi = data.versi;
            dasar = server;
            pulihkan(server, null);
        } else {
            const sama = jawabanSama(tertunda.jawaban, server);
            if (tertunda.reset && versi !== data.versi) {
                if (Object.keys(server).length) return pilihDraf(data);
                tertunda = null;
            } else if (sama && !tertunda.periksa && !tertunda.reset) {
                tertunda = null;
            } else if (versi !== data.versi && !sama && !(dasar && jawabanSama(dasar, server))) {
                const gabungan = gabung?.(dasar, tertunda.jawaban, server);
                if (!gabungan) return pilihDraf(data);
                if (!jawabanSama(gabungan, tertunda.jawaban)) {
                    // Jangan mengubah jawaban yang hendak dinilai tanpa persetujuan.
                    if (tertunda.periksa) return pilihDraf(data);
                    pulihkan(gabungan, null);
                    tertunda = jawabanSama(gabungan, server) ? null : { ...tertunda, jawaban: gabungan };
                }
            }
            versi = data.versi;
            dasar = server;
        }
        simpan();
        pesan.tutup();
        return true;
    }

    function gagal(teks, tindakan = [['Coba lagi', kirim]]) {
        const aman = simpan();
        if (!aman) teks += ' Penyimpanan lokal tidak tersedia. Jangan tutup halaman ini.';
        pesan.tampil(teks, tindakan);
        return false;
    }

    async function proses() {
        let ulang = false;
        try {
            if (perluBaca && !selaraskan(await ambilPengerjaan(url))) return false;
            while (tertunda) {
                const snapshot = tertunda;
                let data;
                try {
                    const { jawaban, periksa, reset } = snapshot;
                    const body = JSON.stringify({ versi, jawaban, periksa, reset });
                    data = await mintaPengerjaan(url, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body, keepalive: body.length < 16000
                    });
                } catch (galat) {
                    perluBaca = true;
                    if (!sementara(galat) || navigator.onLine === false) throw galat;
                    // PUT mungkin sudah tersimpan walaupun respons terputus.
                    data = await ambilPengerjaan(url);
                    // Pengguna mungkin sudah mengetik lagi sebelum PUT pertama selesai.
                    if (snapshot !== tertunda && jawabanSama(data.jawaban, snapshot.jawaban)) {
                        dasar = snapshot.jawaban;
                    }
                    data.konflik = true;
                }
                if (data.konflik) {
                    if (!selaraskan(data)) return false;
                    if (!tertunda) break;
                    if (ulang) return gagal('Perubahan belum terkonfirmasi. Periksa koneksi dan coba lagi.');
                    ulang = true;
                    continue;
                }
                if (data.hasil) {
                    terimaHasil(data);
                    break;
                }
                versi = data.versi;
                dasar = snapshot.jawaban;
                if (snapshot.reset) hasil = null;
                if (tertunda === snapshot) {
                    if (snapshot.tuntas) {
                        // Draf diterima, tetapi penilaian server belum menyatakan selesai.
                        perluBaca = true;
                        return gagal('Server menyimpan jawaban sebagai draf. Silakan tinjau kembali jawaban atau coba lagi.', [
                            ['Tinjau draf', () => pakaiServer({ versi, jawaban: dasar })],
                            ['Coba lagi', kirim]
                        ]);
                    }
                    tertunda = null;
                }
                simpan();
                pesan.tutup();
                ulang = false;
            }
            return true;
        } catch (galat) {
            perluBaca = true;
            if ([401, 419].includes(galat.status) && simpan()) {
                return gagal('Sesi berakhir. Login kembali dengan akun yang sama, lalu muat ulang halaman ini.',
                    [['Muat ulang', () => location.reload()]]);
            }
            return gagal('Sinkronisasi belum berhasil. Periksa koneksi lalu coba lagi.');
        }
    }

    function kirim() {
        clearTimeout(timer);
        if (sedangKirim) return sedangKirim;
        if (!siap || pilihan) return Promise.resolve(false);
        if (!tertunda && !perluBaca) return Promise.resolve(true);
        sedangKirim = proses().finally(() => {
            sedangKirim = null;
            aturBox();
        });
        return sedangKirim;
    }

    function migrasi() {
        try { return bacaLama?.(); } catch { return null; }
    }

    async function mulai() {
        try {
            let data;
            try {
                data = await ambilPengerjaan(url);
            } catch {
                // Salinan lokal boleh ditampilkan, tetapi tidak membuktikan status server.
                const jawaban = tertunda?.jawaban ?? lokal?.jawaban ?? migrasi();
                if (jawaban) pulihkan(jawaban, null);
                if (!lokal && jawaban) tertunda = { jawaban, periksa: true };
                gagal('Data server belum dapat dimuat. Jawaban baru akan disimpan sementara di perangkat ini.');
                return;
            }
            if (!data.hasil && !tertunda && data.versi === 0 && !lokal) {
                const lama = migrasi();
                if (lama) tertunda = { jawaban: lama, periksa: true };
            }
            if (!data.hasil && tertunda) pulihkan(tertunda.jawaban, null);
            if (!selaraskan(data)) return;
            if (tertunda) await proses();
        } finally {
            siap = true;
            aturBox();
        }
    }

    async function reset() {
        if (!(await kirim())) return false;
        tertunda = { jawaban: {}, periksa: false, reset: true };
        simpan();
        aturBox();
        return kirim();
    }

    window.addEventListener('online', kirim);
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden' && tertunda) kirim();
    });

    return {
        mulai, catat, kirim, reset,
        konfirmasi: () => catat(true, true),
        terverifikasi: () => hasil?.selesai === true,
        saatBerubah: fn => { perbarui = fn; }
    };
}

// Menyinkronkan isian, pilihan, dan checkbox tanpa indikator permanen.
function buatSinkronIsian({ url, key, boxId, pulihkanHasil }) {
    const box = document.getElementById(boxId);
    const fields = Array.from(box.querySelectorAll('input[type="text"][id], select[id]'));
    const checks = Array.from(box.querySelectorAll('input[type="checkbox"]'));
    const baca = () => Object.fromEntries([
        ...fields.map(el => [el.id, el.value]),
        ...checks.map(el => ['cek-' + el.value, el.checked ? '1' : '0'])
    ]);
    function pulihkan(jawaban, hasil) {
        fields.forEach(el => { el.value = jawaban?.[el.id] ?? ''; });
        checks.forEach(el => { el.checked = jawaban?.['cek-' + el.value] === '1'; });
        if (hasil?.selesai) pulihkanHasil(hasil);
    }
    function bacaLama() {
        const data = jawabanLama(key);
        if (!data) return null;
        return Object.fromEntries([
            ...fields.map(el => [el.id, data[el.id] ?? '']),
            ...checks.map(el => ['cek-' + el.value, data.cek?.includes(el.value) ? '1' : '0'])
        ]);
    }
    function gabung(dasar, lokal, server) {
        const data = gabungIsian(dasar, lokal, server);
        if (!data) return null;
        // Jangan mengganti isi kolom yang sudah ditandai benar di tab ini.
        const berubah = id => (data[id] ?? '') !== (lokal[id] ?? '');
        if (fields.some(el => el.disabled && berubah(el.id)) ||
            checks.some(el => el.disabled && berubah('cek-' + el.value))) return null;
        return data;
    }
    const sinkron = buatSinkronPengerjaan({
        url, key: key + '_sinkron', boxId, baca, pulihkan, bacaLama, gabung
    });
    box.addEventListener('input', () => sinkron.catat());
    box.addEventListener('change', () => sinkron.catat());
    return sinkron;
}

// Migrasikan hasil lokal sebelum fitur sinkronisasi melalui penilaian server.
function jawabanLama(key) {
    try {
        const data = JSON.parse(localStorage.getItem(key));
        return data?.selesai ? data.jawaban : null;
    } catch { return null; }
}

async function mulaiSinkronSubbab(daftar, tombolId, perbarui) {
    const tombol = document.getElementById(tombolId);
    const form = tombol.form;
    const lengkap = () => daftar.every(sinkron => sinkron.terverifikasi());
    function perbaruiStatus() {
        perbarui();
        if (!lengkap()) tombol.disabled = true;
    }
    daftar.forEach(sinkron => sinkron.saatBerubah(perbaruiStatus));
    form.addEventListener('submit', async event => {
        event.preventDefault();
        tombol.disabled = true;
        const hasil = await Promise.all(daftar.map(sinkron => sinkron.kirim()));
        if (!hasil.every(Boolean) || !lengkap()) {
            window.alert('Hasil belum terverifikasi di server. Periksa koneksi dan coba lagi.');
            perbaruiStatus();
            return;
        }
        form.submit();
    });
    await Promise.all(daftar.map(sinkron => sinkron.mulai()));
    perbaruiStatus();
}

// Catat jawaban sebelum pemeriksaan, lalu pulihkan melalui fungsi penilaian asli.
// Tidak menyimpan HTML, kelas CSS, skor dari klien, atau nilai hasil koreksi sebagai percobaan.
function buatSinkronBertahap({ url, key, boxId, prefix, total, aktif, selesai, periksaIsian, saatTuntas }) {
    const box = document.getElementById(boxId);
    let riwayat = {};
    let memulihkan = false;
    const fields = step => Array.from(box.querySelectorAll('.inp-' + prefix + '-' + step));
    const radios = step => Array.from(box.querySelectorAll('input[name="' + prefix + '_mcq_' + step + '"]'));

    function catatMcq(step, usaha, pilihan) {
        if (!memulihkan) riwayat['m-' + step + '-' + usaha] = pilihan;
    }

    function catatIsian(step, usaha) {
        if (memulihkan) return;
        fields(step).forEach((el, idx) => {
            riwayat['i-' + step + '-' + usaha + '-' + idx] = el.value;
        });
    }

    function baca() {
        const data = { ...riwayat };
        const step = aktif();
        const pilihan = radios(step);
        if (!selesai() && (!pilihan.length || pilihan.every(el => el.disabled))) {
            fields(step).forEach((el, idx) => {
                if (!el.disabled) data['d-' + step + '-' + idx] = el.value;
            });
        }
        return data;
    }

    function pulihkanRiwayat(jawaban) {
        const data = jawaban || {};
        const riwayatBaru = Object.fromEntries(Object.entries(data).filter(([id]) => /^[mi]-/.test(id)));
        if (Object.keys(riwayat).length) {
            // Hasil biasanya merupakan konfirmasi atas tampilan yang sudah diperiksa.
            if (Object.keys(riwayat).length === Object.keys(riwayatBaru).length
                && Object.entries(riwayat).every(([id, nilai]) => riwayatBaru[id] === nilai)) return;
            // Jangan menjalankan ulang riwayat di atas DOM yang sudah berubah.
            location.reload();
            return;
        }
        memulihkan = true;
        try {
            for (let step = 1; step <= total; step++) {
                for (let usaha = 1; usaha <= 2; usaha++) {
                    const pilihan = data['m-' + step + '-' + usaha];
                    if (!pilihan) break;
                    const radio = radios(step).find(el => el.value === pilihan);
                    if (!radio || radio.disabled) break;
                    radio.checked = true;
                    radio.onchange();
                }
                for (let usaha = 1; usaha <= 2; usaha++) {
                    if (!Object.hasOwn(data, 'i-' + step + '-' + usaha + '-0')) break;
                    fields(step).forEach((el, idx) => {
                        if (!el.disabled) el.value = data['i-' + step + '-' + usaha + '-' + idx] ?? '';
                    });
                    periksaIsian(step);
                }
                fields(step).forEach((el, idx) => {
                    const id = 'd-' + step + '-' + idx;
                    if (!el.disabled && Object.hasOwn(data, id)) el.value = data[id] ?? '';
                });
            }
            riwayat = riwayatBaru;
        } finally {
            memulihkan = false;
        }
    }

    const sinkron = buatSinkronPengerjaan({
        url, key: key + '_sinkron_riwayat', boxId, bertahap: true, baca,
        pulihkan(jawaban, hasil) {
            pulihkanRiwayat(jawaban);
            if (hasil?.selesai) saatTuntas(hasil);
        }
    });
    return {
        ...sinkron, catatMcq, catatIsian,
        sedangPulih: () => memulihkan,
        catat(periksa = false) {
            if (!memulihkan) sinkron.catat(periksa);
        },
        konfirmasi() {
            if (!memulihkan) return sinkron.konfirmasi();
        },
        async mulai() {
            if (!window.OBEduMath?.siap()) {
                window.alert('Komponen matematika belum tersedia. Muat ulang halaman sebelum melanjutkan.');
                return;
            }
            await sinkron.mulai();
        },
        async ulang() {
            if (await sinkron.reset()) location.reload();
        }
    };
}
