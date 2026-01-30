<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] == 'customer') {
    header("Location: ../auth/login.php");
    exit;
}

// Get statistics
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$today_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['count'];
$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total) as sum FROM orders WHERE status != 'cancelled'")->fetch_assoc()['sum'] ?? 0;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .dashboard-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        .stat-number {
            font-size: 2em;
            font-weight: bold;
        }
        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }
        .menu-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .menu-item {
            display: inline-block;
            margin: 10px;
        }
        .menu-item a {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .menu-item a:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
        h1 {
            color: #667eea;
            margin-bottom: 30px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        .header-info {
            background: #e7f3ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<div class="dashboard-container" style="max-width: 1200px; margin: 0 auto;">
    <div class="header-info">
        <h5><i class="bi bi-person-circle"></i> Halo Admin, <strong><?= htmlspecialchars($_SESSION['user']['name']) ?></strong></h5>
        <small>Selamat datang di Dashboard Admin MarketStore</small>
    </div>

    <h1><i class="bi bi-speedometer2"></i> Dashboard Admin</h1>

    <!-- Statistics -->
    <div class="row">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number"><?= $total_orders ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number"><?= $today_orders ?></div>
                <div class="stat-label">Orders Hari Ini</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number"><?= $total_products ?></div>
                <div class="stat-label">Total Produk</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">Rp<?= number_format(round($total_revenue / 1000000), 1) ?>M</div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>
    </div>

    <!-- Menu Section -->
    <div class="menu-section">
        <h5><i class="bi bi-list-ul"></i> Menu Utama</h5>
        <div>
            <div class="menu-item">
                <a href="orders.php">
                    <i class="bi bi-list-check"></i> Lihat Pesanan
                </a>
            </div>
            <div class="menu-item">
                <a href="verify_orders.php">
                    <i class="bi bi-clipboard-check"></i> Verifikasi Orders
                </a>
            </div>
            <div class="menu-item">
                <a href="test_order.php">
                    <i class="bi bi-flask"></i> Test Order
                </a>
            </div>
            <div class="menu-item">
                <a href="../STEP4_TESTING.php">
                    <i class="bi bi-diagram-2"></i> STEP 4 Testing Guide
                </a>
            </div>
            <div class="menu-item">
                <a href="../debug_orders.php">
                    <i class="bi bi-bug"></i> Debug Database
                </a>
            </div>
            <div class="menu-item">
                <a href="product.php">
                    <i class="bi bi-box"></i> Kelola Produk
                </a>
            </div>
            <div class="menu-item">
                <a href="../admin/auth.php">
                    <i class="bi bi-person-check"></i> Admin Auth
                </a>
            </div>
        </div>
    </div>

    <!-- User Info -->
    <div style="text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd;">
        <a href="../auth/logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
