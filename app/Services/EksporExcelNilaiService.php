<?php

namespace App\Services;

use App\Models\HasilRefleksi;
use App\Models\Kelas;
use App\Models\RiwayatKuis;
use Illuminate\Support\Collection;
use RuntimeException;
use ZipArchive;

class EksporExcelNilaiService
{
    /**
     * Menghasilkan file Excel (.xlsx) dengan 2 sheet (Rekap Nilai & Rekap Refleksi).
     */
    public function buatFileRekap(
        Kelas $kelas,
        Collection $mahasiswaKelas,
        Collection $subbabUjian,
        Collection $semuaRiwayat,
        Collection $daftarBab,
        Collection $semuaRefleksi,
        string $namaDosen
    ): string {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive tidak aktif pada server.');
        }

        $sheetNilaiXml = $this->bangunSheetNilai(
            $kelas,
            $mahasiswaKelas,
            $subbabUjian,
            $semuaRiwayat,
            $namaDosen
        );

        $sheetRefleksiXml = $this->bangunSheetRefleksi(
            $kelas,
            $mahasiswaKelas,
            $daftarBab,
            $semuaRefleksi,
            $namaDosen
        );

        $tempFile = tempnam(sys_get_temp_dir(), 'rekap_obe_');
        $zip = new ZipArchive();
        if ($zip->open($tempFile, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat arsip file Excel.');
        }

        $zip->addFromString('[Content_Types].xml', $this->xmlContentTypes());
        $zip->addFromString('_rels/.rels', $this->xmlRels());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->xmlWorkbookRels());
        $zip->addFromString('xl/workbook.xml', $this->xmlWorkbook());
        $zip->addFromString('xl/styles.xml', $this->xmlStyles());
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetNilaiXml);
        $zip->addFromString('xl/worksheets/sheet2.xml', $sheetRefleksiXml);
        $zip->close();

        return $tempFile;
    }

    /**
     * Sheet 1: Rekapitulasi Nilai Kuis & Evaluasi Akhir.
     */
    private function bangunSheetNilai(
        Kelas $kelas,
        Collection $mahasiswaKelas,
        Collection $subbabUjian,
        Collection $semuaRiwayat,
        string $namaDosen
    ): string {
        $kolomHeader = ['No', 'Nama Mahasiswa', 'NIM'];
        foreach ($subbabUjian as $sb) {
            $kolomHeader[] = $sb->jenis === 'evaluasi_akhir'
                ? 'Evaluasi Akhir'
                : 'Kuis Bab ' . ($sb->bab?->nomor_bab ?? '-');
        }
        $kolomHeader[] = 'Rata-rata';
        $kolomHeader[] = 'Status Kelulusan';

        $jumlahKolom = count($kolomHeader);
        $hurufKolomAkhir = $this->indeksKeHurufKolom($jumlahKolom);

        $rowsXml = [];
        $rowsXml[] = $this->buatBarisMerged(1, 'REKAPITULASI NILAI KUIS & EVALUASI PEMBELAJARAN OBE', $jumlahKolom, 1, 26);
        $rowsXml[] = $this->buatBarisMerged(2, 'Kelas: ' . $kelas->nama_kelas . '  |  Tahun Akademik: ' . ($kelas->tahun_akademik ?? '-'), $jumlahKolom, 2, 19);
        $rowsXml[] = $this->buatBarisMerged(3, 'Dosen Pengampu: ' . $namaDosen . '  |  Diunduh pada: ' . now()->format('d/m/Y H:i'), $jumlahKolom, 2, 19);
        $rowsXml[] = '<row r="4" ht="10" customHeight="1"/>';

        $selHeader = [];
        foreach ($kolomHeader as $idxCol => $judulCol) {
            $ref = $this->indeksKeHurufKolom($idxCol + 1) . '5';
            $selHeader[] = $this->selTeks($ref, $judulCol, 3);
        }
        $rowsXml[] = '<row r="5" ht="28" customHeight="1">' . implode('', $selHeader) . '</row>';

        $barisSekarang = 6;
        $totalPerUjian = array_fill(0, $subbabUjian->count(), 0.0);
        $jumlahPesertaPerUjian = array_fill(0, $subbabUjian->count(), 0);
        $totalRataRataSemua = 0.0;

        if ($mahasiswaKelas->isEmpty()) {
            $rowsXml[] = $this->buatBarisMerged($barisSekarang, 'Belum ada mahasiswa terdaftar pada kelas ini.', $jumlahKolom, 5, 22);
            $barisSekarang++;
        } else {
            foreach ($mahasiswaKelas as $idxMhs => $mhs) {
                $isZebra = ($idxMhs % 2 === 1);
                $styleTeks = $isZebra ? 6 : 4;
                $styleTengah = $isZebra ? 7 : 5;
                $styleTebalTengah = $isZebra ? 9 : 8;

                $cells = [];
                $cells[] = $this->selAngka('A' . $barisSekarang, $idxMhs + 1, $styleTengah);
                $cells[] = $this->selTeks('B' . $barisSekarang, (string) $mhs->nama, $styleTeks);
                $cells[] = $this->selTeks('C' . $barisSekarang, (string) ($mhs->nim_nip ?? '-'), $styleTengah);

                $totalNilaiMhs = 0.0;
                $jumlahLulus = 0;

                foreach ($subbabUjian as $idxSb => $sb) {
                    $ref = $this->indeksKeHurufKolom(4 + $idxSb) . $barisSekarang;
                    $riwayatMhsSubbab = $semuaRiwayat
                        ->where('pengguna_id', $mhs->id)
                        ->where('subbab_id', $sb->id);

                    $terpilih = $riwayatMhsSubbab->firstWhere('status_lulus', true)
                        ?? $riwayatMhsSubbab->first();

                    if ($terpilih) {
                        $nilaiAngka = round((float) $terpilih->skor, 2);
                        $cells[] = $this->selAngka($ref, $nilaiAngka, $styleTengah);

                        $totalNilaiMhs += $nilaiAngka;
                        $totalPerUjian[$idxSb] += $nilaiAngka;
                        $jumlahPesertaPerUjian[$idxSb]++;

                        if ($terpilih->status_lulus) {
                            $jumlahLulus++;
                        }
                    } else {
                        $cells[] = $this->selTeks($ref, '-', $styleTengah);
                    }
                }

                $rataRataMhs = $subbabUjian->count() > 0
                    ? round($totalNilaiMhs / $subbabUjian->count(), 2)
                    : 0;
                $totalRataRataSemua += $rataRataMhs;

                $refRata = $this->indeksKeHurufKolom(4 + $subbabUjian->count()) . $barisSekarang;
                $cells[] = $this->selAngka($refRata, $rataRataMhs, $styleTebalTengah);

                $refStatus = $this->indeksKeHurufKolom(5 + $subbabUjian->count()) . $barisSekarang;
                $lulusSemua = $subbabUjian->count() > 0 && $jumlahLulus === $subbabUjian->count();
                $teksStatus = $jumlahLulus . ' / ' . $subbabUjian->count() . ' Lulus';
                $cells[] = $this->selTeks($refStatus, $teksStatus, $lulusSemua ? 10 : 11);

                $rowsXml[] = '<row r="' . $barisSekarang . '" ht="22" customHeight="1">' . implode('', $cells) . '</row>';
                $barisSekarang++;
            }

            // Baris Ringkasan Rata-Rata Kelas
            $cellsRingkasan = [];
            $cellsRingkasan[] = $this->selTeks('A' . $barisSekarang, '', 12);
            $cellsRingkasan[] = $this->selTeks('B' . $barisSekarang, 'Rata-rata Nilai Kelas', 12);
            $cellsRingkasan[] = $this->selTeks('C' . $barisSekarang, '', 12);

            foreach ($subbabUjian as $idxSb => $sb) {
                $ref = $this->indeksKeHurufKolom(4 + $idxSb) . $barisSekarang;
                if ($jumlahPesertaPerUjian[$idxSb] > 0) {
                    $rerataCol = round($totalPerUjian[$idxSb] / $jumlahPesertaPerUjian[$idxSb], 2);
                    $cellsRingkasan[] = $this->selAngka($ref, $rerataCol, 13);
                } else {
                    $cellsRingkasan[] = $this->selTeks($ref, '-', 13);
                }
            }

            $rerataKeseluruhan = round($totalRataRataSemua / $mahasiswaKelas->count(), 2);
            $cellsRingkasan[] = $this->selAngka($this->indeksKeHurufKolom(4 + $subbabUjian->count()) . $barisSekarang, $rerataKeseluruhan, 13);
            $cellsRingkasan[] = $this->selTeks($this->indeksKeHurufKolom(5 + $subbabUjian->count()) . $barisSekarang, $mahasiswaKelas->count() . ' Mahasiswa', 13);

            $rowsXml[] = '<row r="' . $barisSekarang . '" ht="24" customHeight="1">' . implode('', $cellsRingkasan) . '</row>';
        }

        $lebarKolom = [
            1 => 6,
            2 => 32,
            3 => 19,
        ];
        for ($i = 0; $i < $subbabUjian->count(); $i++) {
            $lebarKolom[4 + $i] = 16;
        }
        $lebarKolom[4 + $subbabUjian->count()] = 14;
        $lebarKolom[5 + $subbabUjian->count()] = 18;

        $colsXml = '<cols>';
        foreach ($lebarKolom as $idx => $width) {
            $colsXml .= '<col min="' . $idx . '" max="' . $idx . '" width="' . $width . '" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<dimension ref="A1:' . $hurufKolomAkhir . $barisSekarang . '"/>'
            . '<sheetViews><sheetView tabSelected="1" workbookViewId="0"><pane ySplit="5" topLeftCell="A6" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="20"/>'
            . $colsXml
            . '<sheetData>' . implode('', $rowsXml) . '</sheetData>'
            . '<mergeCells count="3">'
            . '<mergeCell ref="A1:' . $hurufKolomAkhir . '1"/>'
            . '<mergeCell ref="A2:' . $hurufKolomAkhir . '2"/>'
            . '<mergeCell ref="A3:' . $hurufKolomAkhir . '3"/>'
            . '</mergeCells>'
            . '<pageSetup orientation="landscape" paperSize="9" fitToWidth="1" fitToHeight="0"/>'
            . '</worksheet>';
    }

    /**
     * Sheet 2: Rekapitulasi Refleksi Belajar Mahasiswa (Bab 1 - Bab 4).
     */
    private function bangunSheetRefleksi(
        Kelas $kelas,
        Collection $mahasiswaKelas,
        Collection $daftarBab,
        Collection $semuaRefleksi,
        string $namaDosen
    ): string {
        $kolomHeader = [
            'No',
            'Nama Mahasiswa',
            'NIM',
            'Bab Pembelajaran',
            'Status',
            'Waktu Kirim',
            'Pertanyaan 1 (Kendala Konsep)',
            'Pertanyaan 2 (Pemahaman Materi)',
            'Pertanyaan 3 (Penjelasan Konsep)',
            'Pertanyaan 4 (Kendala Perhitungan)',
        ];

        $jumlahKolom = count($kolomHeader);
        $hurufKolomAkhir = $this->indeksKeHurufKolom($jumlahKolom);

        $rowsXml = [];
        $rowsXml[] = $this->buatBarisMerged(1, 'REKAPITULASI REFLEKSI BELAJAR MAHASISWA (BAB 1 - BAB 4)', $jumlahKolom, 1, 26);
        $rowsXml[] = $this->buatBarisMerged(2, 'Kelas: ' . $kelas->nama_kelas . '  |  Tahun Akademik: ' . ($kelas->tahun_akademik ?? '-'), $jumlahKolom, 2, 19);
        $rowsXml[] = $this->buatBarisMerged(3, 'Dosen Pengampu: ' . $namaDosen . '  |  Diunduh pada: ' . now()->format('d/m/Y H:i'), $jumlahKolom, 2, 19);
        $rowsXml[] = '<row r="4" ht="10" customHeight="1"/>';

        $selHeader = [];
        foreach ($kolomHeader as $idxCol => $judulCol) {
            $ref = $this->indeksKeHurufKolom($idxCol + 1) . '5';
            $selHeader[] = $this->selTeks($ref, $judulCol, 3);
        }
        $rowsXml[] = '<row r="5" ht="30" customHeight="1">' . implode('', $selHeader) . '</row>';

        $barisSekarang = 6;
        $nomorBarisData = 0;
        $totalTerisi = 0;
        $totalTarget = $mahasiswaKelas->count() * $daftarBab->count();

        if ($mahasiswaKelas->isEmpty()) {
            $rowsXml[] = $this->buatBarisMerged($barisSekarang, 'Belum ada mahasiswa terdaftar pada kelas ini.', $jumlahKolom, 5, 22);
            $barisSekarang++;
        } else {
            $refleksiByUserBab = $semuaRefleksi->groupBy('pengguna_id')->map(fn ($items) => $items->keyBy('bab_id'));

            foreach ($mahasiswaKelas as $mhs) {
                $refleksiMhs = $refleksiByUserBab->get($mhs->id) ?? collect();

                foreach ($daftarBab as $bab) {
                    $nomorBarisData++;
                    $isZebra = ($nomorBarisData % 2 === 0);

                    $styleWrapKiri = $isZebra ? 15 : 14;
                    $styleTopTengah = $isZebra ? 17 : 16;

                    /** @var HasilRefleksi|null $refBab */
                    $refBab = $refleksiMhs->get($bab->id);
                    $judulBabLengkap = 'Bab ' . $bab->nomor_bab . ': ' . $bab->judul_bab;

                    $p1 = '-';
                    $p2 = '-';
                    $p3 = '-';
                    $p4 = '-';

                    if ($refBab) {
                        $totalTerisi++;
                        $hasil = $refBab->uraikanJawaban();

                        if ($hasil['terstruktur']) {
                            $jwb = $hasil['jawaban'];
                            $p1 = $this->formatJawabanBersyarat($jwb[1] ?? []);
                            $p2 = trim((string) ($jwb[2]['uraian'] ?? '-')) ?: '-';
                            $p3 = trim((string) ($jwb[3]['uraian'] ?? '-')) ?: '-';
                            $p4 = $this->formatJawabanBersyarat($jwb[4] ?? []);
                        } else {
                            $p1 = trim((string) ($hasil['teks_lama'] ?? '-')) ?: '-';
                        }
                    }

                    // Hitung tinggi baris otomatis berdasarkan teks terpanjang agar tidak terpotong
                    $maksKarakter = max(
                        mb_strlen($p1),
                        mb_strlen($p2),
                        mb_strlen($p3),
                        mb_strlen($p4)
                    );
                    $estimasiBaris = max(1, (int) ceil($maksKarakter / 42));
                    $tinggiBaris = $refBab ? min(150, max(28, $estimasiBaris * 15 + 8)) : 22;

                    $cells = [];
                    $cells[] = $this->selAngka('A' . $barisSekarang, $nomorBarisData, $styleTopTengah);
                    $cells[] = $this->selTeks('B' . $barisSekarang, (string) $mhs->nama, $styleWrapKiri);
                    $cells[] = $this->selTeks('C' . $barisSekarang, (string) ($mhs->nim_nip ?? '-'), $styleTopTengah);
                    $cells[] = $this->selTeks('D' . $barisSekarang, $judulBabLengkap, $styleWrapKiri);
                    $cells[] = $this->selTeks('E' . $barisSekarang, $refBab ? 'Sudah Mengisi' : 'Belum Mengisi', $refBab ? 10 : 11);
                    $cells[] = $this->selTeks('F' . $barisSekarang, $refBab?->waktu_kirim?->format('d/m/Y H:i') ?? '-', $styleTopTengah);
                    $cells[] = $this->selTeks('G' . $barisSekarang, $p1, $styleWrapKiri);
                    $cells[] = $this->selTeks('H' . $barisSekarang, $p2, $styleWrapKiri);
                    $cells[] = $this->selTeks('I' . $barisSekarang, $p3, $styleWrapKiri);
                    $cells[] = $this->selTeks('J' . $barisSekarang, $p4, $styleWrapKiri);

                    $rowsXml[] = '<row r="' . $barisSekarang . '" ht="' . $tinggiBaris . '" customHeight="1">' . implode('', $cells) . '</row>';
                    $barisSekarang++;
                }
            }

            // Baris Ringkasan Keterisian Refleksi
            $cellsRingkasan = [
                $this->selTeks('A' . $barisSekarang, '', 12),
                $this->selTeks('B' . $barisSekarang, 'Total Refleksi Terkumpul', 12),
                $this->selTeks('C' . $barisSekarang, '', 12),
                $this->selTeks('D' . $barisSekarang, $totalTerisi . ' / ' . $totalTarget . ' Refleksi Bab', 13),
                $this->selTeks('E' . $barisSekarang, '', 12),
                $this->selTeks('F' . $barisSekarang, '', 12),
                $this->selTeks('G' . $barisSekarang, '', 12),
                $this->selTeks('H' . $barisSekarang, '', 12),
                $this->selTeks('I' . $barisSekarang, '', 12),
                $this->selTeks('J' . $barisSekarang, '', 12),
            ];
            $rowsXml[] = '<row r="' . $barisSekarang . '" ht="24" customHeight="1">' . implode('', $cellsRingkasan) . '</row>';
        }

        $lebarKolom = [
            1 => 6,  // No
            2 => 26, // Nama Mahasiswa
            3 => 18, // NIM
            4 => 28, // Bab Pembelajaran
            5 => 16, // Status
            6 => 17, // Waktu Kirim
            7 => 44, // P1
            8 => 44, // P2
            9 => 44, // P3
            10 => 44, // P4
        ];

        $colsXml = '<cols>';
        foreach ($lebarKolom as $idx => $width) {
            $colsXml .= '<col min="' . $idx . '" max="' . $idx . '" width="' . $width . '" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<dimension ref="A1:' . $hurufKolomAkhir . $barisSekarang . '"/>'
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="5" topLeftCell="A6" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="22"/>'
            . $colsXml
            . '<sheetData>' . implode('', $rowsXml) . '</sheetData>'
            . '<mergeCells count="3">'
            . '<mergeCell ref="A1:' . $hurufKolomAkhir . '1"/>'
            . '<mergeCell ref="A2:' . $hurufKolomAkhir . '2"/>'
            . '<mergeCell ref="A3:' . $hurufKolomAkhir . '3"/>'
            . '</mergeCells>'
            . '<pageSetup orientation="landscape" paperSize="9" fitToWidth="1" fitToHeight="0"/>'
            . '</worksheet>';
    }

    private function formatJawabanBersyarat(array $item): string
    {
        if (empty($item)) {
            return '-';
        }

        $pilihan = ($item['pilihan'] ?? '') === 'ya' ? 'Ya' : 'Tidak';
        $label = trim((string) ($item['label_pilihan'] ?? ''));
        $uraian = trim((string) ($item['uraian'] ?? ''));

        $teks = '[' . $pilihan . '] ' . $label;
        if (($item['pilihan'] ?? '') === 'ya' && $uraian !== '') {
            $teks .= "\nKendala: " . $uraian;
        }

        return $teks;
    }

    private function buatBarisMerged(int $nomorBaris, string $teks, int $jumlahKolom, int $styleIndex, int $tinggi): string
    {
        $cells = [];
        for ($c = 1; $c <= $jumlahKolom; $c++) {
            $ref = $this->indeksKeHurufKolom($c) . $nomorBaris;
            $cells[] = $c === 1
                ? $this->selTeks($ref, $teks, $styleIndex)
                : '<c r="' . $ref . '" s="' . $styleIndex . '"/>';
        }

        return '<row r="' . $nomorBaris . '" ht="' . $tinggi . '" customHeight="1">' . implode('', $cells) . '</row>';
    }

    private function selTeks(string $ref, string $teks, int $styleIndex): string
    {
        $bersih = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $teks) ?? '';
        $escaped = htmlspecialchars($bersih, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<c r="' . $ref . '" s="' . $styleIndex . '" t="inlineStr"><is><t xml:space="preserve">' . $escaped . '</t></is></c>';
    }

    private function selAngka(string $ref, int|float $angka, int $styleIndex): string
    {
        $nilaiTerformat = RiwayatKuis::formatNilai($angka);
        return '<c r="' . $ref . '" s="' . $styleIndex . '"><v>' . $nilaiTerformat . '</v></c>';
    }

    private function indeksKeHurufKolom(int $indeks): string
    {
        $huruf = '';
        while ($indeks > 0) {
            $sisa = ($indeks - 1) % 26;
            $huruf = chr(65 + $sisa) . $huruf;
            $indeks = intdiv($indeks - 1, 26);
        }

        return $huruf;
    }

    private function xmlContentTypes(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    private function xmlRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function xmlWorkbookRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private function xmlWorkbook(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Rekap Nilai" sheetId="1" r:id="rId1"/>'
            . '<sheet name="Rekap Refleksi" sheetId="2" r:id="rId2"/>'
            . '</sheets>'
            . '</workbook>';
    }

    private function xmlStyles(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="7">'
            . '<font><sz val="11"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="14"/><color rgb="FF1E3A8A"/><name val="Calibri"/></font>'
            . '<font><i/><sz val="10"/><color rgb="FF475569"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF166534"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF92400E"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="7">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1E3A8A"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFDBEAFE"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFEF3C7"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="3">'
            . '<border/>'
            . '<border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom></border>'
            . '<border><left style="thin"><color rgb="FF1E3A8A"/></left><right style="thin"><color rgb="FF1E3A8A"/></right><top style="thin"><color rgb="FF1E3A8A"/></top><bottom style="thin"><color rgb="FF1E3A8A"/></bottom></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="18">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="6" fillId="6" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="top" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="top" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="top"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="top"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';
    }
}