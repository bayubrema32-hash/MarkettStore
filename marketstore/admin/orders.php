<?php
include 'auth.php';
include '../config/database.php';

$orders = mysqli_query($conn, "
    SELECT orders.*, users.name, users.email
    FROM orders 
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.created_at DESC
");

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Order - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .main-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 30px;
            margin-bottom: 30px;
        }
        .page-title {
            color: #667eea;
            margin-bottom: 30px;
            font-weight: 700;
            border-bottom: 3px solid #667eea;
            padding-bottom: 15px;
        }
        .order-card {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            margin-bottom: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .order-card:hover {
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
            transform: translateY(-2px);
        }
        .order-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .order-id {
            font-size: 18px;
            font-weight: 700;
        }
        .order-customer {
            font-size: 14px;
            opacity: 0.9;
        }
        .order-body {
            padding: 20px;
        }
        .order-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        .info-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .info-value {
            font-size: 16px;
            font-weight: 700;
            color: #333;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending {
            background-color: #ffd700;
            color: #333;
        }
        .status-processing {
            background-color: #4da6ff;
            color: white;
        }
        .status-completed {
            background-color: #28a745;
            color: white;
        }
        .status-delivered {
            background-color: #20c997;
            color: white;
        }
        .btn-group-custom {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }
        .btn-custom {
            padding: 10px 15px;
            font-size: 13px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-detail {
            background: #667eea;
            color: white;
        }
        .btn-detail:hover {
            background: #5568d3;
            transform: scale(1.05);
        }
        .btn-process {
            background: #4da6ff;
            color: white;
        }
        .btn-process:hover {
            background: #2e8fd8;
            transform: scale(1.05);
        }
        .btn-complete {
            background: #28a745;
            color: white;
        }
        .btn-complete:hover {
            background: #218838;
            transform: scale(1.05);
        }
        .total-amount {
            font-size: 20px;
            font-weight: 700;
            color: #667eea;
        }
        .no-orders {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .back-btn:hover {
            background: #5568d3;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
<div class="container-lg">
    <div class="main-container">
        <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali</a>
        
        <h2 class="page-title"><i class="fas fa-box"></i> Daftar Pesanan</h2>
        
        <?php if(mysqli_num_rows($orders) > 0): ?>
            <?php while($o = mysqli_fetch_assoc($orders)): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <div class="order-id">#<?= $o['id'] ?></div>
                            <div class="order-customer"><?= htmlspecialchars($o['name']) ?></div>
                        </div>
                        <div style="text-align: right;">
                            <div class="status-badge status-<?= strtolower($o['status']) ?>">
                                <?= ucfirst($o['status']) ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="order-body">
                        <div class="order-info">
                            <div class="info-item">
                                <div class="info-label">📧 Email</div>
                                <div class="info-value" style="font-size: 14px; color: #555; font-weight: 500;">
                                    <?= htmlspecialchars($o['email']) ?>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">💰 Total</div>
                                <div class="total-amount">Rp<?= number_format($o['total']) ?></div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">🚚 Kurir</div>
                                <div class="info-value"><?= htmlspecialchars($o['shipping_courier']) ?></div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">💳 Metode Pembayaran</div>
                                <div class="info-value" style="font-size: 14px;">
                                    <?php 
                                        $payment = htmlspecialchars($o['payment_method']);
                                        $icons = ['qris' => '📱', 'transfer' => '🏦', 'cod' => '💵'];
                                        $icon = $icons[strtolower($payment)] ?? '💳';
                                        echo $icon . ' ' . ucfirst($payment);
                                    ?>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">📅 Tanggal Pesan</div>
                                <div class="info-value" style="font-size: 14px;">
                                    <?= date('d/m/Y H:i', strtotime($o['created_at'])) ?>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">📍 Lokasi</div>
                                <div class="info-value" style="font-size: 13px;">
                                    <?= htmlspecialchars($o['shipping_city']) ?>, <?= htmlspecialchars($o['shipping_province']) ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="btn-group-custom">
                            <a href="order_detail.php?id=<?= $o['id'] ?>" class="btn-custom btn-detail">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <a href="order_status.php?id=<?= $o['id'] ?>&status=processing" class="btn-custom btn-process">
                                <i class="fas fa-cog"></i> Proses
                            </a>
                            <a href="order_status.php?id=<?= $o['id'] ?>&status=delivered" class="btn-custom btn-complete">
                                <i class="fas fa-check"></i> Selesai
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-orders">
                <i class="fas fa-inbox" style="font-size: 50px; opacity: 0.5; margin-bottom: 20px; display: block;"></i>
                <p>Belum ada pesanan</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
