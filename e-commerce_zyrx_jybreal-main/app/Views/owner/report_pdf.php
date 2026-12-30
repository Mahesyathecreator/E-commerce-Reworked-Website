<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan - REXBRILL</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 40px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #2e7d32;
            margin: 0;
            font-size: 28px;
        }
        .header p {
            margin: 5px 0;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #333;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .text-right { text-align: right; }
        .total-row {
            background-color: #e8f5e9 !important;
            font-weight: bold;
            font-size: 16px;
        }
        .footer {
            margin-top: 60px;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>LAPORAN PENJUALAN</h1>
    <p><strong>REXBRILL</strong></p>
    <p>Periode: <?= $period ?> Hari Terakhir (sampai <?= date('d F Y') ?>)</p>
    <p>Dicetak pada: <?= $generated ?></p>
</div>

<table>
    <thead>
        <tr>
            <th width="25%">Tanggal</th>
            <th width="25%">Jumlah Order</th>
            <th width="50%" class="text-right">Total Penjualan</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($sales as $row): ?>
        <tr>
            <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
            <td><?= $row['jumlah_order'] ?></td>
            <td class="text-right">Rp <?= number_format($row['total_harian'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>

        <?php if (empty($sales)): ?>
        <tr>
            <td colspan="3" style="text-align:center; color:#999;">Tidak ada data penjualan pada periode ini.</td>
        </tr>
        <?php endif; ?>

        <tr class="total-row">
            <td colspan="2"><strong>TOTAL KESELURUHAN</strong></td>
            <td class="text-right"><strong>Rp <?= number_format($grandTotal, 0, ',', '.') ?></strong></td>
        </tr>
    </tbody>
</table>

<div class="footer">
    © <?= date('Y') ?> REXBRILL - All Rights Reserved<br>
    Laporan ini digenerate otomatis oleh sistem.
</div>

</body>
</html>