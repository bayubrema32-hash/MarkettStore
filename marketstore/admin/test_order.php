<?php
session_start();
include '../config/database.php';

// Check if user is authenticated and is admin/superadmin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] === 'customer') {
    die("Unauthorized");
}

// Handle test order creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_test_order'])) {
    $user_id = $_SESSION['user']['id'];
    
    // Create test order
    $insert_order = $conn->prepare("
        INSERT INTO orders (
            user_id, total, status,
            shipping_name, shipping_phone, shipping_address,
            shipping_province, shipping_city, shipping_postal,
            shipping_courier, shipping_cost, payment_method, order_notes, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $order_id = null;
    $total = 250000;
    $status = 'pending';
    $name = 'Test Admin';
    $phone = '08123456789';
    $address = 'Jalan Test No 123, Jakarta';
    $province = 'DKI Jakarta';
    $city = 'Jakarta Pusat';
    $postal = '12190';
    $courier = 'jne';
    $cost = 15000;
    $payment_method = 'transfer';
    $notes = 'Test order dari admin';
    
    $insert_order->bind_param(
        "idsssssssdsss",
        $user_id, $total, $status, $name, $phone, $address,
        $province, $city, $postal, $courier, $cost, $payment_method, $notes
    );
    
    if ($insert_order->execute()) {
        $order_id = $insert_order->insert_id;
        $insert_order->close();
        
        // Add test product
        $products_result = $conn->query("SELECT id, price FROM products LIMIT 1");
        if ($products_result && $products_result->num_rows > 0) {
            $product = $products_result->fetch_assoc();
            $insert_item = $conn->prepare("
                INSERT INTO order_items (order_id, product_id, price, qty)
                VALUES (?, ?, ?, ?)
            ");
            $qty = 1;
            $price = (float)$product['price'];
            $insert_item->bind_param("idii", $order_id, $product['id'], $price, $qty);
            $insert_item->execute();
            $insert_item->close();
        }
        
        $success_msg = "✅ Test order berhasil dibuat! Order ID: #$order_id";
    } else {
        $error_msg = "❌ Gagal membuat test order: " . $insert_order->error;
    }
}

// Get recent orders
$recent = $conn->query("
    SELECT id, user_id, total, status, created_at FROM orders 
    ORDER BY created_at DESC LIMIT 10
");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Order - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px 20px;
        }
        .container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h2 {
            color: #667eea;
            margin-bottom: 20px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container" style="max-width: 800px; margin: 0 auto;">
    <h2><i class="bi bi-flask"></i> Test Order Creation</h2>

    <?php if (isset($success_msg)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $success_msg ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if (isset($error_msg)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $error_msg ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Test Order Form -->
    <div class="card mb-4">
        <div class="card-body">
            <h5>Buat Test Order</h5>
            <form method="POST">
                <button type="submit" name="create_test_order" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Buat Test Order
                </button>
            </form>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-list-check"></i> 10 Orders Terbaru</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>User ID</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $recent->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?= $order['id'] ?></strong></td>
                            <td><?= $order['user_id'] ?></td>
                            <td>
                                <strong>Rp<?= number_format($order['total'] ?? 0) ?></strong>
                                <?php if ($order['total'] === null): ?>
                                <span class="badge bg-danger">NULL</span>
                                <?php endif; ?>
                            </td>
                            <td><?= ucfirst($order['status']) ?></td>
                            <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="verify_orders.php" class="btn btn-info">
            <i class="bi bi-clipboard-check"></i> Lihat Verifikasi Orders
        </a>
        <a href="dashboard.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali Dashboard
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
