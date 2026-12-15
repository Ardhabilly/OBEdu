// localStorage menyimpan perubahan sementara; MySQL menyimpan data yang berhasil disinkronkan.
function buatSinkronPengerjaan({ url, key, baca, pulihkan, pulihkanLokal }) {
    let versi = 0;
    let tertunda = null;
    let hasil = null;
    let timer;
    let sedangKirim = null;
    let konflik = false;
    let siap = false;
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
        simpanCache();
        if (konflik) return;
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
                    return false;
                }
                if (!response.ok || response.redirected) throw new Error('Gagal menyimpan');
                const data = await response.json();
                versi = data.versi;
                hasil = data.hasil || null;
                if (hasil) pulihkan(hasil.jawaban, hasil);
                if (tertunda === snapshot || hasil) tertunda = null;
                simpanCache();
                return true;
            } catch (e) {
                simpanCache();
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
            simpanCache();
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

// Menyinkronkan isian teks, pilihan, dan checkbox tanpa menambah indikator visual.
function buatSinkronIsian({ url, key, boxId, pulihkanHasil, selesai }) {
    const box = document.getElementById(boxId);
    const fields = Array.from(box.querySelectorAll('input[type="text"][id], select[id]'));
    const checks = Array.from(box.querySelectorAll('input[type="checkbox"]'));
    const baca = () => Object.fromEntries([
        ...fields.map(el => [el.id, el.value]),
        ...checks.map(el => ['cek-' + el.value, el.checked ? '1' : '0'])
    ]);
    function isi(jawaban) {
        fields.forEach(el => { el.value = jawaban?.[el.id] ?? ''; });
        checks.forEach(el => { el.checked = jawaban?.['cek-' + el.value] === '1'; });
    }
    function pulihkan(jawaban, hasil) {
        isi(jawaban);
        if (hasil?.selesai) pulihkanHasil(hasil);
    }
    function pulihkanLokal(jawaban = null) {
        try {
            const data = JSON.parse(localStorage.getItem(key));
            if (!data?.selesai || !data.jawaban) return false;
            const lama = Object.fromEntries([
                ...fields.map(el => [el.id, data.jawaban[el.id] ?? '']),
                ...checks.map(el => ['cek-' + el.value, data.jawaban.cek?.includes(el.value) ? '1' : '0'])
            ]);
            if (jawaban && !Object.keys(lama).every(id => lama[id] === (jawaban[id] ?? ''))) return false;
            pulihkan(lama, data);
            return selesai();
        } catch (e) {
            return false;
        }
    }
    const sinkron = buatSinkronPengerjaan({url, key: key + '_sinkron', baca, pulihkan, pulihkanLokal});
    box.inert = true;
    box.addEventListener('input', () => sinkron.catat());
    box.addEventListener('change', () => sinkron.catat());
    return {
        ...sinkron,
        async mulai() {
            try { await sinkron.mulai(); } finally { box.inert = false; }
        }
    };
}

async function mulaiSinkronSubbab(daftar, tombolId, perbarui) {
    try {
        await Promise.all(daftar.map(sinkron => sinkron.mulai()));
    } finally {
        perbarui();
    }
    const tombol = document.getElementById(tombolId);
    const form = tombol.form;
    form.addEventListener('submit', async event => {
        event.preventDefault();
        tombol.disabled = true;
        const hasil = await Promise.all(daftar.map(sinkron => sinkron.kirim()));
        if (!hasil.every(Boolean) || !daftar.every(sinkron => sinkron.terverifikasi())) {
            window.alert('Hasil belum terverifikasi di server. Periksa koneksi atau muat ulang sebelum melanjutkan.');
            perbarui();
            return;
        }
        form.submit();
    });
}
