<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Pembelian REXBRILL</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .header { background: #10b981; color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; }
        .total { font-size: 1.4rem; font-weight: bold; color: #10b981; text-align: right; }
        .footer { background: #1a1a1a; color: #f5f5f5; padding: 20px; text-align: center; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Terima Kasih!</h1>
            <p>Pesanan Anda telah berhasil</p>
        </div>
        <div class="content">
            <h2>REXBRILL - Struk Pembelian</h2>
            <p><strong>ID Order:</strong> <?= esc($order['order_id']) ?></p>
            <p><strong>Tanggal:</strong> <?= date('d F Y H:i', strtotime($order['created_at'])) ?></p>
            
            <h3>Item yang Dipesan</h3>
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Ukuran</th>
                        <th>Qty</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= esc($item['name']) ?></td>
                        <td><?= $item['size'] ?? '-' ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <p class="total">
                Total Pembayaran: <strong>Rp <?= number_format($order['total'], 0, ',', '.') ?></strong>
            </p>
            
            <p>Terima kasih telah berbelanja di REXBRILL. Semoga hari Anda penuh gaya!</p>
        </div>
        <div class="footer">
            © <?= date('Y') ?> REXBRILL — Born from Street, Built for Legends
        </div>
    </div>
</body>
</html>