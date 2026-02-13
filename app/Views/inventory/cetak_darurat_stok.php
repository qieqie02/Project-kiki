<!DOCTYPE html>
<html>
<head>
    <title>Cetak Darurat Stok</title>
    <style>
        body { font-family: Tahoma; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 4px; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2><?= $namars ?></h2>
        <p><?= $alamat ?></p>
        <hr>
        <h3>DATA DARURAT STOK OBAT/BHP/ALKES</h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Jenis</th>
                <th>Minimal</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php $i=1; foreach($stok as $row): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $row['kode_brng'] ?></td>
                <td><?= $row['nama_brng'] ?></td>
                <td><?= $row['satuan'] ?></td>
                <td><?= $row['jenis_nama'] ?></td>
                <td><?= $row['stokminimal'] ?></td>
                <td><?= $row['stok_saat_ini'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>