// localStorage menyimpan perubahan sementara; MySQL menyimpan data yang berhasil disinkronkan.
function buatSinkronPengerjaan({ url, key, baca, pulihkan, pulihkanLokal, statusId }) {
    let versi = 0;
    let tertunda = null;
    let hasil = null;
    let timer;
    let sedangKirim = null;
    let konflik = false;
    let siap = false;
    const status = document.getElementById(statusId);

    function pesan(teks) {
        if (status) status.textContent = teks;
    }

    function cache(data) {
        try {
            localStorage.setItem(key, JSON.stringify(data));
            return true;
        } catch (e) {
            return false;
        }
    }

    function bacaCache() {
        try {
            return JSON.parse(localStorage.getItem(key)) || null;
        } catch (e) {
            return null;
        }
    }

    function simpanCache() {
        return cache({ versi, jawaban: baca(), hasil, tertunda });
    }

    function catat(periksa = false) {
        if (!siap || hasil) return;
        tertunda = { jawaban: baca(), periksa };
        const tersimpan = simpanCache();
        if (konflik) {
            pesan('Draf server lebih baru. Muat ulang halaman untuk mengambil data terbaru.');
            return;
        }
        pesan(tersimpan ? 'Menyimpan perubahan…' : 'Penyimpanan lokal tidak tersedia. Mencoba menyimpan ke server…');
        clearTimeout(timer);
        timer = setTimeout(kirim, 450);
    }

    function kirim() {
        clearTimeout(timer);
        if (sedangKirim) return sedangKirim;
        if (!siap || konflik || !tertunda) return Promise.resolve(!konflik);
        const snapshot = tertunda;
        sedangKirim = (async () => {
            const abort = new AbortController();
            const batas = setTimeout(() => abort.abort(), 8000);
            try {
                const response = await fetch(url, {
                    method: 'PUT',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ versi, ...snapshot }),
                    keepalive: true,
                    signal: abort.signal
                });
                if (response.status === 409) {
                    konflik = true;
                    pesan('Draf server lebih baru. Muat ulang halaman untuk mengambil data terbaru.');
                    return false;
                }
                if (!response.ok || response.redirected) throw new Error('Gagal menyimpan');
                const data = await response.json();
                versi = data.versi;
                hasil = data.hasil || null;
                if (hasil) pulihkan(hasil.jawaban, hasil);
                if (tertunda === snapshot || hasil) tertunda = null;
                simpanCache();
                pesan(tertunda ? 'Menyimpan perubahan…' : 'Tersimpan di server.');
                return true;
            } catch (e) {
                pesan(simpanCache() ? 'Tersimpan di perangkat ini, belum tersinkron.' : 'Belum tersimpan. Periksa koneksi dan coba kembali.');
                return false;
            } finally {
                clearTimeout(batas);
            }
        })().then(berhasil => {
            sedangKirim = null;
            if (berhasil && tertunda) return kirim();
            return berhasil;
        });
        return sedangKirim;
    }

    async function mulai() {
        const lokal = bacaCache();
        const abort = new AbortController();
        const batas = setTimeout(() => abort.abort(), 5000);
        try {
            pesan('Memuat data pengerjaan…');
            const response = await fetch(url, {
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' },
                cache: 'no-store',
                signal: abort.signal
            });
            if (!response.ok || response.redirected) throw new Error('Gagal mengambil data');
            const data = await response.json();
            versi = data.versi;
            hasil = data.hasil || null;
            siap = true;

            if (hasil) {
                if (lokal?.tertunda && lokal.versi !== versi) {
                    try { localStorage.setItem(key + '_konflik', JSON.stringify(lokal)); } catch (e) {}
                }
                pulihkan(hasil.jawaban, hasil);
                pesan('Tersimpan di server.');
            } else if (lokal?.tertunda && lokal.versi === versi) {
                tertunda = lokal.tertunda;
                pulihkan(tertunda.jawaban, null);
                if (tertunda.periksa) pulihkanLokal(tertunda.jawaban);
                await kirim();
            } else if (versi === 0 && !lokal?.tertunda && pulihkanLokal()) {
                catat(true);
                await kirim();
            } else {
                if (lokal?.tertunda) {
                    try { localStorage.setItem(key + '_konflik', JSON.stringify(lokal)); } catch (e) {}
                    pesan('Draf server lebih baru. Data lokal lama tidak dikirim.');
                } else {
                    pesan(versi > 0 ? 'Tersimpan di server.' : '');
                }
                pulihkan(data.jawaban, null);
            }
            simpanCache();
        } catch (e) {
            versi = lokal?.versi ?? 0;
            hasil = lokal?.hasil ?? null;
            tertunda = lokal?.tertunda ?? null;
            if (lokal) {
                pulihkan(tertunda?.jawaban ?? lokal.jawaban, hasil);
                if (!hasil && tertunda?.periksa) pulihkanLokal(tertunda.jawaban);
            } else if (pulihkanLokal()) {
                tertunda = { jawaban: baca(), periksa: true };
            }
            siap = true;
            pesan(simpanCache() ? 'Data lokal digunakan. Sinkronisasi belum tersedia.' : 'Penyimpanan belum tersedia.');
        } finally {
            clearTimeout(batas);
        }
    }

    window.addEventListener('online', kirim);
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden') kirim();
    });

    return { mulai, catat, kirim, terverifikasi: () => hasil?.selesai === true };
}
