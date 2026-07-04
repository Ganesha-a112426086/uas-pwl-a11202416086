<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk Burjo Kekinian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        h2 {
            text-align: center;
            color: #d63031;
            margin-bottom: 5px;
        }
        p.subtitle {
            text-align: center;
            margin-top: 0;
            color: #666;
            margin-bottom: 25px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #d63031;
            color: white;
            text-align: center;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>

    <h2>Daftar Menu - Burjo Kekinian</h2>
    <p class="subtitle">Buka 24 Jam Nonstop - Tanggal Cetak: <?= date('d-m-Y H:i'); ?></p>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Nama Menu</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 40%;">Deskripsi</th>
                <th style="width: 15%;">Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($semua_menu as $m) : ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td style="font-weight: bold;"><?= esc($m['nama_menu']); ?></td>
                    <td class="text-center"><?= esc($m['kategori']); ?></td>
                    <td><?= esc($m['deskripsi']); ?></td>
                    <td class="text-right">Rp <?= number_format($m['harga'], 0, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat otomatis oleh Sistem Burjo Kekinian.
    </div>

</body>
</html>
