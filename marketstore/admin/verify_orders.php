<?php
session_start();
include '../config/database.php';

// Check if user is authenticated and is admin
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['user']['role'] === 'customer') {
    die("Unauthorized access");
}

$total_orders = 0;
$today_orders = 0;
$latest_orders = [];

// Get total orders
$result = $conn->query("SELECT COUNT(*) as count FROM orders");
$row = $result->fetch_assoc();
$total_orders = $row['count'];

// Get today's orders
$result = $conn->query("SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = CURDATE()");
$row = $result->fetch_assoc();
$today_orders = $row['count'];

// Get latest orders with details
$result = $conn->query("
    SELECT o.*, u.email, u.name as user_name,
    (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count,
    (SELECT SUM(qty) FROM order_items WHERE order_id = o.id) as total_qty
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
    LIMIT 20
");

while ($order = $result->fetch_assoc()) {
    $latest_orders[] = $order;
}

// Check if there are any orders with NULL total
$null_total_result = $conn->query("SELECT id, user_id, total, shipping_cost FROM orders WHERE total IS NULL OR total = 0 LIMIT 10");
$problematic_orders = [];
while ($order = $null_total_result->fetch_assoc()) {
    $problematic_orders[] = $order;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Orders - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
        }
        .container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            margin: 30px auto;
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .stats-number {
            font-size: 2.5em;
            font-weight: bold;
        }
        .problem-alert {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        table {
            font-size: 0.9em;
        }
        .status-pending {
            background: #ffc107;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8em;
        }
        .status-processing {
            background: #17a2b8;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8em;
        }
        .status-shipped {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8em;
        }
        .status-delivered {
            background: #007bff;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8em;
        }
        .badge-danger-custom {
            background: #dc3545;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 0.75em;
        }
        h2 {
            color: #667eea;
            margin-bottom: 20px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        h4 {
            color: #667eea;
            margin-top: 30px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container" style="max-width: 1200px;">
    <h2><i class="bi bi-clipboard-check"></i> Verifikasi Orders</h2>
    
    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="stats-card">
                <div class="stats-number"><?= $total_orders ?></div>
                <div>Total Orders</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stats-card">
                <div class="stats-number"><?= $today_orders ?></div>
                <div>Orders Hari Ini</div>
            </div>
        </div>
    </div>

    <!-- Problem Alert -->
    <?php if (count($problematic_orders) > 0): ?>
    <div class="problem-alert">
        <h5><i class="bi bi-exclamation-triangle"></i> Peringatan!</h5>
        <p>Ditemukan <?= count($problematic_orders) ?> order dengan total NULL atau 0:</p>
        <ul>
            <?php foreach ($problematic_orders as $order): ?>
            <li>Order #<?= $order['id'] ?> - User ID: <?= $order['user_id'] ?> - Total: <?= $order['total'] ?> - Shipping: <?= $order['shipping_cost'] ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php else: ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle"></i> Semua orders memiliki total yang valid!
    </div>
    <?php endif; ?>

    <!-- Latest Orders Table -->
    <h4><i class="bi bi-list-check"></i> 20 Orders Terbaru</h4>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Shipping Cost</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latest_orders as $order): ?>
                <tr>
                    <td><strong>#<?= $order['id'] ?></strong></td>
                    <td>
                        <div><?= htmlspecialchars($order['user_name'] ?? 'N/A') ?></div>
                        <small class="text-muted"><?= htmlspecialchars($order['email'] ?? '') ?></small>
                    </td>
                    <td><?= $order['item_count'] ?> item(s)</td>
                    <td>
                        <strong>Rp<?= number_format($order['total'] ?? 0) ?></strong>
                        <?php if ($order['total'] === null || $order['total'] == 0): ?>
                        <span class="badge-danger-custom">NULL/0</span>
                        <?php endif; ?>
                    </td>
                    <td>Rp<?= number_format($order['shipping_cost'] ?? 0) ?></td>
                    <td><?= ucfirst($order['payment_method'] ?? 'N/A') ?></td>
                    <td>
                        <span class="status-<?= $order['status'] ?>">
                            <?= ucfirst($order['status']) ?>
                        </span>
                    </td>
                    <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Back Button -->
    <div class="mt-4">
        <a href="dashboard.php" class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
