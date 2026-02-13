<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        /* Pengaturan Kertas A4 Portrait */
        @page { 
            size: A4 portrait; 
            margin: 10mm; /* Margin diperkecil agar muat */
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 9pt; /* Ukuran font standar diperkecil sedikit */
            color: #333;
            line-height: 1.2;
            margin: 0;
            padding: 0;
        }

        .slip-wrapper {
            border: 1px solid #eee;
            padding: 20px;
            border-radius: 8px;
            position: relative;
        }

        /* Header Ringkas */
        .header {
            text-align: center;
            border-bottom: 2px solid #0d47a1;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .hospital-name {
            font-size: 16pt;
            font-weight: bold;
            color: #0d47a1;
            margin: 0;
        }

        .system-name {
            font-size: 8pt;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .slip-title {
            font-size: 11pt;
            font-weight: bold;
            margin-top: 10px;
            text-decoration: underline;
        }

        /* Tabel Info Pegawai 2 Kolom */
        .info-table {
            width: 100%;
            margin-bottom: 15px;
        }

        .info-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .label { color: #777; width: 100px; }
        .value { font-weight: bold; }

        /* Tabel Rincian */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .data-table th {
            background-color: #f2f2f2;
            text-align: left;
            padding: 8px;
            border-top: 1px solid #ccc;
            border-bottom: 1px solid #ccc;
        }

        .data-table td {
            padding: 5px 8px;
            border-bottom: 1px solid #f9f9f9;
        }

        .row-bruto {
            background-color: #e3f2fd;
            font-weight: bold;
        }

        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        /* Netto Box Modern */
        .netto-container {
            background-color: #0d47a1;
            color: white;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
            margin-bottom: 10px;
        }

        .netto-label { font-size: 8pt; text-transform: uppercase; }
        .netto-amount { font-size: 18pt; font-weight: bold; }

        .terbilang {
            font-style: italic;
            font-size: 8.5pt;
            border-left: 3px solid #0d47a1;
            padding: 8px;
            background-color: #f8f9fa;
            margin-bottom: 20px;
        }

        /* Footer Tanda Tangan */
        .footer-table {
            width: 100%;
            margin-top: 10px;
        }

        .footer-table td {
            text-align: center;
            width: 50%;
        }

        .signature-space {
            height: 50px; /* Diperpendek agar tidak memakan tempat */
        }

        .footer-note {
            font-size: 7pt;
            color: #aaa;
            text-align: center;
            margin-top: 25px;
            border-top: 1px dashed #eee;
            padding-top: 5px;
        }
    </style>
</head>
<body>

<div class="slip-wrapper">
    <div class="header">
        <h1 class="hospital-name">RSUD Dr. AJIDARMO</h1>
        <p class="system-name">Kabupaten Lebak - Banten</p>
        <div class="slip-title">SLIP JASA PELAYANAN</div>
        <p style="margin: 2px 0;">Periode: <strong><?= $row['periode_bulan'] ?></strong></p>
    </div>

    <!-- Informasi Pegawai -->
    <table class="info-table">
        <tr>
            <td class="label">Nama Pegawai</td>
            <td class="value">: <?= $row['nama_pegawai'] ?></td>
            <td class="label">Nama Bank</td>
            <td class="value">: <?= $row['nama_bank'] ?></td>
        </tr>
        <tr>
            <td class="label">Unit/Kategori</td>
            <td class="value">: <?= $row['kategori_staf'] ?></td>
            <td class="label">No. Rekening</td>
            <td class="value">: <?= $row['nomor_rekening'] ?></td>
        </tr>
        <tr>
            <td class="label">Golongan</td>
            <td class="value">: <?= $row['golongan_status'] ?></td>
            <td class="label">Status</td>
            <td class="value" style="color: green;">: TERVERIFIKASI</td>
        </tr>
    </table>

    <!-- Rincian Transaksi -->
    <table class="data-table">
        <thead>
            <tr>
                <th>DESKRIPSI RINCIAN</th>
                <th class="text-right">JUMLAH (IDR)</th>
            </tr>
        </thead>
        <tbody>
            <tr class="row-bruto">
                <td>TOTAL PENERIMAAN JASA (BRUTO)</td>
                <td class="text-right"><?= number_format($row['jasa_bruto'], 0, ',', '.') ?></td>
            </tr>
            <tr><td>01. Pajak PPh 21</td><td class="text-right"><?= number_format($row['pajak_pph21'], 0, ',', '.') ?></td></tr>
            <tr><td>02. Potongan Bank BJB</td><td class="text-right"><?= number_format($row['pot_bank_bjb'], 0, ',', '.') ?></td></tr>
            <tr><td>03. Potongan Koperasi</td><td class="text-right"><?= number_format($row['pot_koperasi'], 0, ',', '.') ?></td></tr>
            <tr><td>04. Potongan Lainnya</td><td class="text-right"><?= number_format($row['pot_lainnya'], 0, ',', '.') ?></td></tr>
            <tr><td>05. Potongan Bendahara</td><td class="text-right"><?= number_format($row['pot_bendahara'], 0, ',', '.') ?></td></tr>
            <tr><td>06. Sharing Penerimaan (1%)</td><td class="text-right"><?= number_format($row['sharing_penerimaan'], 0, ',', '.') ?></td></tr>
            <tr><td>07. Potongan LKM</td><td class="text-right"><?= number_format($row['pot_lkm'], 0, ',', '.') ?></td></tr>
            <tr><td>08. Potongan Ambulance</td><td class="text-right"><?= number_format($row['pot_ambulance'], 0, ',', '.') ?></td></tr>
            <tr><td>09. Potongan Kas IDI</td><td class="text-right"><?= number_format($row['pot_kas_idi'], 0, ',', '.') ?></td></tr>
            <tr><td>10. Potongan BPJS (1%)</td><td class="text-right"><?= number_format($row['pot_bpjs_1persen'], 0, ',', '.') ?></td></tr>
            <tr><td>11. Potongan BPR / LPK</td><td class="text-right"><?= number_format($row['pot_bpr_lpk'], 0, ',', '.') ?></td></tr>
            <tr><td>12. Jasa Yang Sudah Diambil</td><td class="text-right"><?= number_format($row['jasa_diambil'], 0, ',', '.') ?></td></tr>
            <tr class="font-bold">
                <td class="text-right">TOTAL SELURUH POTONGAN</td>
                <td class="text-right" style="color: #d32f2f;">( <?= number_format($row['total_potongan'], 0, ',', '.') ?> )</td>
            </tr>
        </tbody>
    </table>

    <!-- Hasil Akhir -->
    <div class="netto-container">
        <div class="netto-label">Jumlah Bersih Diterima (Take Home Pay)</div>
        <div class="netto-amount">Rp <?= number_format($row['jumlah_bersih'], 0, ',', '.') ?></div>
    </div>

    <?php 
    if (!function_exists('terbilang')) {
        function terbilang($n) {
            $n = abs($n);
            $arr = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];
            if ($n < 12) return " " . $arr[$n];
            if ($n < 20) return terbilang($n - 10) . " belas";
            if ($n < 100) return terbilang($n / 10) . " puluh" . terbilang($n % 10);
            if ($n < 200) return " seratus" . terbilang($n - 100);
            if ($n < 1000) return terbilang($n / 100) . " ratus" . terbilang($n % 100);
            if ($n < 2000) return " seribu" . terbilang($n - 1000);
            if ($n < 1000000) return terbilang($n / 1000) . " ribu" . terbilang($n % 1000);
            if ($n < 1000000000) return terbilang($n / 1000000) . " juta" . terbilang($n % 1000000);
            return "";
        }
    }
    ?>
    <div class="terbilang">
        <strong>Terbilang:</strong> # <?= strtoupper(terbilang($row['jumlah_bersih'])) ?> RUPIAH #
    </div>

    <!-- Tanda Tangan -->
    <table class="footer-table">
        <tr>
            <td>
                Penerima,<br><br>
                <div class="signature-space"></div>
                <strong>( <?= $row['nama_pegawai'] ?> )</strong>
            </td>
            <td>
                Rangkasbitung, <?= date('d F Y') ?><br>
                Bendahara,<br><br>
                <div class="signature-space"></div>
                <strong>( ____________________ )</strong>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Dokumen ini diterbitkan secara otomatis melalui Sistem KIMARU RSUD Dr. Ajidarmo.<br>
        ID Transaksi: JP-<?= date('Ym') ?><?= $row['id'] ?> | Waktu Cetak: <?= date('d/m/Y H:i') ?>
    </div>
</div>

</body>
</html>