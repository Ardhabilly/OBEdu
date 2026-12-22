// Jalankan dengan node --test tests/js/obe-pengerjaan.test.cjs
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const source = file => fs.readFileSync(path.resolve(__dirname, '../..', file), 'utf8');
const script = source('public/js/obe-pengerjaan.js');
const plain = obj => JSON.parse(JSON.stringify(obj));
const ok = (body, status = 200) => ({ ok: status === 200, status, json: async () => body });
const draft = (versi, jawaban = {}) => ({ versi, jawaban, hasil: null });
const passed = (versi, jawaban) => ({ versi, jawaban, hasil: { selesai: true, jawaban } });

function page(responses = [], storage = new Map()) {
    const calls = [], elements = new Map(), timers = new Map();
    let reloads = 0;
    function element(id) {
        const classes = new Set();
        return {
            id, dataset: {}, value: '', children: [], events: {},
            classList: {
                add: (...names) => names.forEach(name => classes.add(name)),
                remove: (...names) => names.forEach(name => classes.delete(name)),
                contains: name => classes.has(name)
            },
            append(child) { this.children.push(child); },
            after(node) { this.panel = node; },
            remove() { this.removed = true; },
            setAttribute() {},
            addEventListener(name, fn) { this.events[name] = fn; },
            querySelectorAll() { return []; }
        };
    }
    function byId(id) {
        if (!elements.has(id)) elements.set(id, element(id));
        return elements.get(id);
    }
    const context = vm.createContext({
        document: { ...element(), getElementById: byId, createElement: element,
            querySelector: () => ({ content: 'test' }) },
        window: { ...element(), OBEduMath: { siap: () => true } },
        location: { reload: () => reloads++ },
        navigator: { onLine: true }, AbortController,
        localStorage: {
            getItem: key => storage.get(key) ?? null,
            setItem: (key, value) => storage.set(key, value)
        },
        fetch: async (url, options) => {
            const body = options.body && JSON.parse(options.body);
            calls.push({ url, body, method: options.method || 'GET' });
            const next = responses.shift();
            if (!next) throw Error('Permintaan tidak terduga');
            return typeof next === 'function' ? next(options, body) : next;
        },
        setTimeout: (fn, ms) => {
            timers.set(fn, ms);
            if (ms === 600) queueMicrotask(fn);
            return fn;
        },
        clearTimeout: fn => timers.delete(fn)
    });
    vm.runInContext(script, context);
    const box = byId('box');
    const choose = label => {
        const button = box.panel.children[0].children.find(b => b.textContent === label);
        assert.ok(button, label);
        button.events.click();
    };
    const cache = (key = 'sync') => JSON.parse(storage.get(key));
    function setup(config = {}) {
        let form = {};
        const sync = context.buatSinkronPengerjaan({
            key: 'sync', url: '/latihan', boxId: 'box', gabung: context.gabungIsian,
            baca: () => ({ ...form }), pulihkan: data => { form = { ...data }; }, ...config
        });
        return { sync, form: () => form, edit: values => { Object.assign(form, values); sync.catat(); } };
    }
    return { context, box, calls, cache, setup, byId, choose, timers, reloads: () => reloads };
}

test('GET dibatasi 15 detik, ulang satu kali hanya pada kegagalan sementara', async () => {
    const p = page([
        opts => new Promise((resolve, reject) => {
            const abort = [...p.timers].find(([, ms]) => ms === 15000)[0];
            opts.signal.addEventListener('abort', () => reject(Error('timeout')));
            abort();
        }),
        ok(draft(132, { x: '3x' }))
    ]);
    const { sync, form } = p.setup();
    await sync.mulai();
    assert.equal(p.calls.length, 2);
    assert.equal(form().x, '3x');
    assert.equal(p.box.inert, false);
    const auth = page([ok({}, 401)]);
    await auth.setup().sync.mulai();
    assert.equal(auth.calls.length, 1);
    assert.ok(auth.box.panel);
});

test('kegagalan GET tidak memverifikasi hasil lokal dan harus dibaca ulang sebelum PUT', async () => {
    const store = new Map([['sync', JSON.stringify(passed(3, { x: '1' }))]]);
    const p = page([ok({}, 503), ok({}, 503), ok(passed(4, { x: '2' }))], store);
    const { sync, form } = p.setup();
    await sync.mulai();
    assert.equal(form().x, '1');
    assert.equal(sync.terverifikasi(), false);
    assert.equal(p.calls.length, 2);
    await sync.kirim();
    assert.equal(sync.terverifikasi(), true);
    assert.equal(form().x, '2');
    assert.deepEqual(p.calls.map(c => c.method), ['GET', 'GET', 'GET']);
});

test('konflik 409 dengan hasil final memulihkan server dan menyimpan salinan lokal', async () => {
    const p = page([ok(draft(131)), ok(passed(165, { x: 'baru' }), 409)]);
    const { sync, edit, form } = p.setup();
    await sync.mulai();
    edit({ x: 'lokal' });
    await sync.konfirmasi();
    assert.equal(sync.terverifikasi(), true);
    assert.equal(form().x, 'baru');
    assert.equal(p.cache('sync_konflik').jawaban.x, 'lokal');
    assert.equal(p.cache().tertunda, null);
    assert.equal(p.calls.length, 2);
});

test('perubahan terpisah digabung, angka 0 dan pengosongan kolom dipertahankan', async () => {
    const p = page([ok(draft(1, { a: '1', b: '', c: '3' })),
        ok(draft(2, { a: '1', b: '0', c: '3' }), 409), ok({ versi: 3, hasil: null })]);
    const { sync, edit, form } = p.setup();
    await sync.mulai();
    edit({ a: '2', c: '' });
    assert.ok(await sync.kirim());
    assert.deepEqual(p.calls[2].body.jawaban, { a: '2', b: '0', c: '' });
    assert.equal(p.calls[2].body.versi, 2);
    assert.equal(form().b, '0');
    assert.equal(p.cache().tertunda, null);
});

test('tidak menimpa perubahan di kotak yang sama sampai pengguna memilih', async () => {
    for (const useLocal of [false, true]) {
        const p = page([ok(draft(1)), ok(draft(2, { x: 'lain' }), 409), ok(passed(3, { x: 'saya' }))]);
        const { sync, edit } = p.setup();
        await sync.mulai();
        edit({ x: 'saya' });
        assert.equal(await sync.konfirmasi(), false);
        assert.equal(await sync.kirim(), false);
        assert.equal(p.calls.length, 2);
        assert.equal(p.cache().tertunda.jawaban.x, 'saya');
        if (useLocal) {
            p.choose('Gunakan jawaban saya');
            await sync.kirim();
            assert.equal(p.calls[2].body.versi, 2);
            assert.equal(p.calls[2].body.periksa, true);
            assert.equal(p.cache('sync_server').jawaban.x, 'lain');
            assert.equal(sync.terverifikasi(), true);
        } else {
            p.choose('Gunakan draf server');
            assert.equal(p.reloads(), 1);
            assert.equal(p.cache().jawaban.x, 'lain');
            assert.equal(p.cache('sync_konflik').jawaban.x, 'saya');
            assert.equal(p.calls.length, 2);
        }
    }
});

test('draf identik tidak dikirim dua kali, pemeriksaan akhir tetap diproses', async () => {
    for (const periksa of [true, false]) {
        const a = { x: '0' };
        const p = page([ok(draft(2)), ok(draft(3, a), 409), ok(passed(4, a))]);
        const { sync, edit } = p.setup();
        await sync.mulai();
        edit(a);
        if (periksa) await sync.konfirmasi();
        else await sync.kirim();
        assert.equal(p.calls.length, periksa ? 3 : 2);
        assert.equal(sync.terverifikasi(), periksa);
        assert.equal(p.cache().tertunda, null);
    }
});

test('PUT terputus setelah server menyimpan hasil hanya diikuti GET', async () => {
    const p = page([ok(draft(8)), () => { throw Error('putus'); }, ok(passed(9, { x: '4' }))]);
    const { sync, edit } = p.setup();
    await sync.mulai();
    edit({ x: '4' });
    await sync.konfirmasi();
    assert.equal(sync.terverifikasi(), true);
    assert.deepEqual(p.calls.map(c => c.method), ['GET', 'PUT', 'GET']);
});

test('perubahan saat PUT masih berjalan tidak dibuang', async () => {
    let done;
    const p = page([ok(draft(6)), () => new Promise(resolve => { done = resolve; }), ok(passed(8, { x: '12' }))]);
    const { sync, edit } = p.setup();
    await sync.mulai();
    edit({ x: '1' });
    const pending = sync.kirim();
    edit({ x: '12' });
    sync.konfirmasi();
    done(ok({ versi: 7, hasil: null }));
    await pending;
    assert.equal(p.calls[2].body.jawaban.x, '12');
    assert.equal(p.calls[2].body.versi, 7);
    assert.equal(sync.terverifikasi(), true);
});

test('konflik berulang berhenti setelah satu kali pengiriman ulang dan dapat dipulihkan', async () => {
    const storage = new Map();
    const p = page([ok(draft(3)), ok(draft(4), 409), ok(draft(5), 409)], storage);
    const { sync, edit } = p.setup();
    await sync.mulai();
    edit({ x: '9' });
    assert.equal(await sync.konfirmasi(), false);
    assert.equal(p.calls.length, 3);
    assert.equal(p.cache().tertunda.jawaban.x, '9');
    const q = page([ok(draft(5)), ok(passed(6, { x: '9' }))], storage);
    const restored = q.setup().sync;
    await restored.mulai();
    assert.equal(q.calls[1].body.periksa, true);
    assert.ok(restored.terverifikasi());
});

test('riwayat percobaan yang sudah tercatat tidak boleh diganti', async () => {
    const p = page([ok(draft(8)), ok(draft(9, { 'i-1-1-0': '7' }), 409)]);
    const { sync, edit } = p.setup({ bertahap: true, gabung: null });
    await sync.mulai();
    edit({ 'i-1-1-0': '1' });
    await sync.kirim();
    assert.deepEqual(p.box.panel.children[0].children.map(b => b.textContent), ['Gunakan draf server']);
    assert.equal(p.cache('sync_konflik').jawaban['i-1-1-0'], '1');
});

test('latihan bertahap hanya menutup tahapan setelah riwayat terverifikasi', async () => {
    const p = page([ok(draft(1)), ok(passed(2, { 'i-1-1-0': '4' }))]);
    const input = p.byId('isian');
    let tuntas = 0;
    p.box.querySelectorAll = sel => sel.includes('mcq') ? [] : [input];
    const sync = p.context.buatSinkronBertahap({
        url: '/langkah', key: 'lat', boxId: 'box', prefix: 'x', total: 1, aktif: () => 1,
        selesai: () => false, periksaIsian: () => assert.fail('Percobaan diputar dua kali'),
        saatTuntas: () => { tuntas++; }
    });
    await sync.mulai();
    input.value = '4';
    sync.catatIsian(1, 1);
    input.disabled = true;
    const task = sync.konfirmasi();
    assert.equal(tuntas, 0);
    await task;
    assert.equal(tuntas, 1);
    assert.deepEqual(p.calls[1].body.jawaban, { 'i-1-1-0': '4' });
});

function scriptSubbab(bab, subbab) {
    const blade = source('resources/views/pembelajaran/bab' + bab + '/subbab' + subbab + '.blade.php');
    return [...blade.matchAll(/<script>([\s\S]*?)<\/script>/g)].map(m => m[1])
        .join('\n').replace(/\{\{[^{}]*\}\}/g, '1');
}

test('seluruh skrip subbab yang memakai sinkronisasi bisa dikompilasi', () => {
    for (const id of ['11', '12', '13', '14', '22', '31', '32', '33', '41', '42', '43']) {
        const kode = scriptSubbab(...id);
        assert.match(kode, /mulaiSinkronSubbab/);
        new vm.Script(kode, { filename: 'Subbab ' + id });
    }
});

test('Subbab 1.4: Ulang, pemulihan 78 kotak, dan lencana Selesai menunggu server', async () => {
    let done;
    const p = page([ok(draft(132)), () => new Promise(resolve => { done = resolve; })]);
    const blade = source('resources/views/pembelajaran/bab1/subbab4.blade.php');
    const inputs = [...blade.matchAll(/<input [^>]*id="(l14c-[^"]+)"/g)].map(m => p.byId(m[1]));
    assert.equal(inputs.length, 78);
    const box = p.byId('box-lat14-c');
    box.querySelectorAll = sel => sel.includes('checkbox') ? [] : inputs;
    const badge = p.byId('badge-status-lat14-c');
    badge.classList.add('d-none');
    vm.runInContext(source('public/js/obe-isian.js') + '\n' + scriptSubbab(1, 4), p.context);
    const sync = vm.runInContext('sinkronLat14C', p.context);
    const expected = vm.runInContext('({...kunciLatCMatriks, ...kunciLatCPersamaan})', p.context);
    await sync.mulai();
    inputs.forEach(el => { el.value = expected[el.id]; });
    const a = p.byId('l14c-1e-34'), b = p.byId('l14c-2e-4');
    a.value = '-3';
    b.value = 'z=-4';
    p.context.cekLat14C();
    p.context.ulangLat14C();
    assert.equal(inputs.filter(el => el.disabled).length, 76);
    assert.deepEqual([a.value, b.value], ['', '']);
    a.value = '3';
    b.value = 'z=4';
    const task = p.context.cekLat14C();
    assert.equal(inputs.filter(el => el.disabled).length, 78);
    assert.equal(sync.terverifikasi(), false);
    assert.ok(badge.classList.contains('d-none'));
    assert.equal(p.calls[1].body.periksa, true);
    assert.deepEqual(p.calls[1].body.jawaban, plain(expected));
    done(ok(passed(165, plain(expected))));
    await task;
    assert.ok(sync.terverifikasi());
    assert.equal(badge.classList.contains('d-none'), false);
});

test('draf yang diterima tanpa hasil final tidak membuka tombol lanjut', async () => {
    const p = page([ok(draft(0)), ok({ versi: 1, hasil: null })]);
    const tombol = p.byId('next');
    tombol.form = p.byId('form');
    const { sync, edit } = p.setup();
    await p.context.mulaiSinkronSubbab([sync], 'next', () => { tombol.disabled = false; });
    edit({ x: 'yes' });
    assert.equal(await sync.konfirmasi(), false);
    assert.ok(tombol.disabled);
    assert.equal(sync.terverifikasi(), false);
    assert.ok(p.cache().tertunda.periksa);
    assert.ok(p.box.panel);
});

test('Subbab 1.4: empat latihan pulih saat GET aktivitas harus diulang', async () => {
    const p = page([1, 2, 3, 4].map(() => ok(passed(165, { x: '3' })))
        .concat([ok({}, 503), ok(draft(0))]));
    const list = Array.from({ length: 5 }, (_, i) => p.setup({ url: 'blok-' + i, key: 'k' + i,
        boxId: 'b' + i }).sync);
    const btn = p.byId('next');
    btn.form = p.byId('form');
    await p.context.mulaiSinkronSubbab(list, 'next', () => { btn.disabled = false; });
    assert.deepEqual(list.map(s => s.terverifikasi()), [true, true, true, true, false]);
    assert.deepEqual(p.calls.map(c => c.url), ['blok-0', 'blok-1', 'blok-2', 'blok-3', 'blok-4', 'blok-4']);
    assert.equal(btn.disabled, true);
    assert.equal(p.byId('b4').inert, false);
});

test('konfirmasi 78 isian dari cache lama dipulihkan tanpa menimpa versi 165', async () => {
    const answers = vm.runInContext('({...kunciLatCMatriks, ...kunciLatCPersamaan})',
        (() => {
            const p = page();
            vm.runInContext(scriptSubbab(1, 4), p.context);
            return p.context;
        })());
    const lokal = { versi: 131, jawaban: answers, hasil: null, tertunda: { jawaban: answers, periksa: true } };
    const storage = new Map([['sync', JSON.stringify(lokal)]]);
    const draf = { ...answers, 'l14c-1e-34': '-3', 'l14c-2d-1': '3x' };
    for (const id of ['2d-2','2d-3','2e-1','2e-2','2e-3','2e-4']) draf['l14c-' + id] = null;
    const p = page([ok(draft(132, draf)), ok(passed(165, answers), 409)], storage);
    const { sync, form } = p.setup();
    await sync.mulai();
    assert.equal(sync.terverifikasi(), false);
    assert.equal(p.calls.length, 1);
    assert.equal(Object.keys(form()).length, 78);
    p.choose('Gunakan jawaban saya');
    await sync.kirim();
    assert.equal(p.calls[1].body.versi, 132);
    assert.ok(sync.terverifikasi());
    assert.equal(p.cache().versi, 165);
    assert.equal(p.cache().tertunda, null);
    assert.equal(p.calls.length, 2);
});

test('draf dari tab lain dan draf sendiri tetap ada setelah perubahan bersamaan', async () => {
    const shared = new Map();
    const a = page([ok(draft(1))], shared).setup();
    const b = page([ok(draft(1))], shared);
    const second = b.setup();
    await Promise.all([a.sync.mulai(), second.sync.mulai()]);
    a.edit({ a: 'satu' });
    second.edit({ a: 'dua' });
    assert.equal(b.cache('sync_tab').jawaban.a, 'satu');
    assert.equal(b.cache().tertunda.jawaban.a, 'dua');
});

test('PUT yang terputus saat mengetik tetap mengirim perubahan paling baru', async () => {
    let putus;
    const p = page([ok(draft(1)), () => new Promise((_, reject) => { putus = reject; }),
        ok(draft(2, { x: '3x' })), ok({ versi: 3, hasil: null })]);
    const { sync, edit } = p.setup();
    await sync.mulai();
    edit({ x: '3x' });
    const sent = sync.kirim();
    edit({ x: '3x-2z=5' });
    putus(Error('putus'));
    assert.ok(await sent);
    assert.equal(p.calls[3].body.versi, 2);
    assert.equal(p.calls[3].body.jawaban.x, '3x-2z=5');
});

test('jawaban dengan koneksi offline bertahan hingga peristiwa online', async () => {
    const p = page([ok({}, 503), ok(draft(0)), ok(passed(1, { x: '4' }))]);
    p.context.navigator.onLine = false;
    const { sync, edit } = p.setup();
    await sync.mulai();
    assert.equal(p.calls.length, 1);
    edit({ x: '4' });
    assert.equal(p.cache().tertunda.jawaban.x, '4');
    p.context.navigator.onLine = true;
    await p.context.window.events.online();
    assert.ok(sync.terverifikasi());
    assert.equal(p.box.panel.removed, true);
});

test('gagal menulis localStorage tidak memblokir konfirmasi yang diterima server', async () => {
    const p = page([ok(draft(0)), ok(passed(1, { x: '3' }))]);
    p.context.localStorage.setItem = () => { throw Error('quota'); };
    const { sync, form } = p.setup();
    await sync.mulai();
    form().x = '3';
    assert.equal(await sync.konfirmasi(), true);
    assert.equal(sync.terverifikasi(), true);
});

test('draf yang belum lulus dapat dibuka lagi tanpa menghapus jawaban atau memaksa PUT berulang', async () => {
    const storage = new Map();
    const p = page([ok(draft(0)), ok({ versi: 1, hasil: null })], storage);
    const { sync, edit } = p.setup();
    await sync.mulai();
    edit({ x: 'cek' });
    assert.equal(await sync.konfirmasi(), false);
    p.choose('Tinjau draf');
    assert.equal(p.reloads(), 1);
    assert.equal(p.cache().tertunda, null);
    assert.equal(p.cache().jawaban.x, 'cek');
    const next = page([ok(draft(1, { x: 'cek' }))], storage);
    const reopened = next.setup();
    await reopened.sync.mulai();
    assert.equal(reopened.form().x, 'cek');
    assert.equal(next.calls.length, 1);
    assert.equal(next.box.inert, false);
});

test('sesi kedaluwarsa tidak mengulangi PUT dengan token lama', async () => {
    const p = page([ok(draft(1)), ok({}, 419)]);
    const { sync, edit } = p.setup();
    await sync.mulai();
    edit({ x: '4' });
    assert.equal(await sync.konfirmasi(), false);
    assert.equal(p.cache().tertunda.jawaban.x, '4');
    p.choose('Muat ulang');
    assert.equal(p.reloads(), 1);
    assert.equal(p.calls.length, 2);
});

test('penggabungan otomatis tidak mengubah kolom yang sudah terkunci', async () => {
    const p = page([ok(draft(1, { a: '3' })), ok(draft(2, { a: '-3' }), 409)]);
    const a = p.byId('a'), b = p.byId('b');
    p.box.querySelectorAll = sel => sel.includes('checkbox') ? [] : [a, b];
    const sync = p.context.buatSinkronIsian({ url: '/latihan', key: 'form', boxId: 'box' });
    await sync.mulai();
    a.disabled = true;
    b.value = '7';
    sync.catat();
    assert.equal(await sync.kirim(), false);
    assert.equal(a.value, '3');
    assert.equal(b.value, '7');
    assert.equal(p.calls.length, 2);
    assert.ok(p.box.panel);
});
