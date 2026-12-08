/* Validasi numerik pembelajaran OBEdu menggunakan Math.js 13.2.0. */
(function (global) {
    'use strict';

    function siap() {
        return ['fraction', 'number', 'divide', 'subtract', 'abs']
            .every((nama) => typeof global.math?.[nama] === 'function');
    }

    function normalisasiAngka(str) {
        if (!siap()) throw new Error('Math.js belum tersedia.');

        const s = String(str ?? '').trim().replace(/\s+/g, '').replace(',', '.');
        if (s === '') return null;

        try {
            const math = global.math;
            let nilai;
            if (/^-?\d+\/-?\d+$/.test(s)) {
                const [pemb, peny] = s.split('/').map((bagian) => math.number(bagian));
                if (!Number.isFinite(pemb) || !Number.isFinite(peny) || peny === 0) return null;
                // Pecahan biasa menggunakan tipe Fraction; angka di luar rentang
                // integer aman tetap menggunakan operasi Number dari Math.js.
                nilai = Number.isSafeInteger(pemb) && Number.isSafeInteger(peny)
                    ? math.number(math.fraction(pemb, peny))
                    : math.divide(pemb, peny);
            } else {
                // Pertahankan format angka yang sebelumnya diterima Number().
                if (!Number.isFinite(Number(s))) return null;
                nilai = math.number(s);
            }
            return Number.isFinite(nilai) ? nilai : null;
        } catch (e) {
            return null;
        }
    }

    function cocokAngka(inputVal, kunciVal) {
        const a = normalisasiAngka(inputVal);
        const b = normalisasiAngka(kunciVal);
        if (a === null || b === null) return false;

        // Gunakan batas absolut ketat yang sama dengan implementasi sebelumnya.
        return global.math.abs(global.math.subtract(a, b)) < 1e-6;
    }

    global.OBEduMath = Object.freeze({ siap, normalisasiAngka, cocokAngka });
})(window);
