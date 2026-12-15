// Pemeriksaan kelengkapan sebelum penilaian latihan dan aktivitas.
function isianLengkap(inputs, feedbackId) {
    const lengkap = Array.from(inputs).every(input => input && input.value.trim() !== '');
    if (!lengkap) {
        tampilkanPesanIsian(feedbackId, 'Lengkapi seluruh isian jawaban sebelum melakukan pemeriksaan.');
    }
    return lengkap;
}

function tampilkanPesanIsian(feedbackId, pesan) {
    const feedback = document.getElementById(feedbackId);
    if (feedback) {
        feedback.className = 'small fw-semibold text-warning-emphasis';
        feedback.textContent = pesan;
    }
}

function pilihanLengkap(selector, feedbackId) {
    if (document.querySelector(selector + ':checked')) return true;
    tampilkanPesanIsian(feedbackId, 'Pilih sekurang-kurangnya satu jawaban pada bagian pilihan majemuk.');
    return false;
}
