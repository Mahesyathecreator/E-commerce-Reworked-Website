<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan - Rexbrill</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; margin: 0; padding: 0; }
        .container { width: 100%; max-width: 800px; margin: 0 auto; }
        .header { text-align: center; padding: 20px 0; border-bottom: 4px solid #10b981; margin-bottom: 30px; }
        .logo { font-size: 27px; font-weight: bold; color: black; }
        .title { font-size: 24px; margin: 10px 0; }
        .info-box { background: #f0fdf4; padding: 20px; border-radius: 10px; margin: 20px 0; border: 1px solid #86efac; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { background: #10b981; color: white; padding: 12px; }
        td { padding: 12px; border: 1px solid #e5e7eb; }
        .text-right { text-align: right; }
        .chart { text-align: center; margin: 40px 0; }
        .footer { margin-top: 60px; text-align: center; color: #6b7280; font-size: 12px; border-top: 1px solid #e5e7eb; padding-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">REXBRILL</div>
            <div class="title">Laporan Penjualan</div>
            <p><strong><?= esc($date_range) ?></strong></p>
        </div>

        <div class="info-box">
            <h3>Ringkasan Periode</h3>
            <table>
                <tr>
                    <td><strong>Total Pendapatan</strong></td>
                    <td class="text-right"><strong>Rp <?= number_format($total_revenue, 0, ',', '.') ?></strong></td>
                </tr>
                <tr>
                    <td><strong>Jumlah Order</strong></td>
                    <td class="text-right"><?= number_format($total_orders) ?> order</td>
                </tr>
                <tr>
                    <td><strong>Rata-rata per Hari</strong></td>
                    <td class="text-right">Rp <?= number_format($total_revenue / max(1, $period), 0, ',', '.') ?></td>
                </tr>
            </table>
        </div>

        <div class="chart">
            <h3>Grafik Penjualan Harian</h3>
            <img src="<?= $chartImage ?>" style="max-width: 100%; border: 1px solid #e5e7eb; border-radius: 8px;">
        </div>

    </div>
</body>
</html>