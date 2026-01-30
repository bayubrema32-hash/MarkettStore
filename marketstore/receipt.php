<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$order_id = (int)($_GET['order_id'] ?? 0);

if (!$order_id) {
    header("Location: user/orders.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// Get order details with prepared statement
$order_query = $conn->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
$order_query->bind_param("ii", $order_id, $user_id);
$order_query->execute();
$order_result = $order_query->get_result();
$order = $order_result->fetch_assoc();
$order_query->close();

if (!$order) {
    header("Location: user/orders.php");
    exit;
}

// Get order items
$items_query = $conn->prepare("SELECT oi.*, p.name, p.image FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id=?");
$items_query->bind_param("i", $order_id);
$items_query->execute();
$items_result = $items_query->get_result();
$order_items = [];
while ($item = $items_result->fetch_assoc()) {
    $order_items[] = $item;
}
$items_query->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - MarketStore</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    :root {
        --primary-dark: #0a0a0a;
        --secondary-dark: #1a1a1a;
        --accent-gray: #2a2a2a;
        --text-light: #e0e0e0;
        --text-muted: #a0a0a0;
        --border-color: #333333;
        --success-color: #28a745;
        --print-bg: #ffffff;
        --print-text: #000000;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: var(--primary-dark);
        color: var(--text-light);
        font-family: 'Courier New', monospace;
        line-height: 1.4;
        padding: 20px;
    }

    .receipt-container {
        max-width: 400px;
        margin: 0 auto;
        background: var(--secondary-dark);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    .receipt-header {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
        text-align: center;
        padding: 20px;
    }

    .receipt-header h1 {
        font-size: 1.5rem;
        margin-bottom: 5px;
        font-weight: bold;
    }

    .receipt-header .subtitle {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .receipt-body {
        padding: 20px;
    }

    .receipt-section {
        margin-bottom: 20px;
        border-bottom: 1px dashed var(--border-color);
        padding-bottom: 15px;
    }

    .receipt-section:last-child {
        border-bottom: none;
    }

    .section-title {
        font-weight: bold;
        color: var(--text-light);
        margin-bottom: 10px;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }

    .receipt-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 5px;
        font-size: 0.85rem;
    }

    .receipt-row.label {
        font-weight: bold;
    }

    .receipt-row.total {
        font-weight: bold;
        font-size: 1rem;
        color: #2a5298;
        border-top: 2px solid var(--border-color);
        padding-top: 10px;
        margin-top: 10px;
    }

    .item-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        padding: 8px 0;
        border-bottom: 1px dotted var(--border-color);
    }

    .item-name {
        flex: 1;
        font-size: 0.8rem;
        margin-right: 10px;
    }

    .item-qty {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-right: 10px;
    }

    .item-price {
        font-size: 0.8rem;
        text-align: right;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-completed { background: rgba(40, 167, 69, 0.2); color: #28a745; }
    .status-processing { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
    .status-pending { background: rgba(220, 53, 69, 0.2); color: #dc3545; }

    .payment-method {
        text-align: center;
        margin: 15px 0;
    }

    .payment-icon {
        font-size: 2rem;
        margin-bottom: 5px;
    }

    .receipt-footer {
        text-align: center;
        padding: 15px;
        background: var(--accent-gray);
        border-top: 1px solid var(--border-color);
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .receipt-footer .date {
        margin-bottom: 5px;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-print, .btn-download, .btn-back {
        flex: 1;
        padding: 10px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        text-align: center;
        transition: all 0.3s ease;
    }

    .btn-print {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
    }

    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(42, 82, 152, 0.4);
    }

    .btn-download {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }

    .btn-download:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
    }

    .btn-back {
        background: var(--accent-gray);
        color: var(--text-light);
        border: 1px solid var(--border-color);
    }

    .btn-back:hover {
        background: var(--light-gray);
        color: var(--text-light);
    }

    /* Print styles */
    @media print {
        body {
            background: var(--print-bg) !important;
            color: var(--print-text) !important;
            padding: 0;
        }

        .receipt-container {
            box-shadow: none;
            border: 1px solid #000;
            background: var(--print-bg) !important;
        }

        .receipt-header {
            background: #f8f9fa !important;
            color: var(--print-text) !important;
            -webkit-print-color-adjust: exact;
        }

        .action-buttons {
            display: none !important;
        }

        .receipt-footer {
            background: var(--print-bg) !important;
            border-top: 1px solid #000;
            color: var(--print-text) !important;
        }
    }

    @media (max-width: 480px) {
        body {
            padding: 10px;
        }

        .receipt-container {
            max-width: 100%;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
    </style>
</head>
<body>

<div class="receipt-container">
    <div class="receipt-header">
        <h1>🛒 MarketStore</h1>
        <div class="subtitle">Struk Pembayaran</div>
    </div>

    <div class="receipt-body">
        <!-- Order Info -->
        <div class="receipt-section">
            <div class="section-title">Informasi Pesanan</div>
            <div class="receipt-row">
                <span>No. Pesanan:</span>
                <span>#<?= str_pad($order['id'], 8, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="receipt-row">
                <span>Tanggal:</span>
                <span><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
            </div>
            <div class="receipt-row">
                <span>Status:</span>
                <span class="status-badge status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="receipt-section">
            <div class="section-title">Informasi Pelanggan</div>
            <div class="receipt-row">
                <span>Nama:</span>
                <span><?= htmlspecialchars($order['shipping_name']) ?></span>
            </div>
            <div class="receipt-row">
                <span>Telepon:</span>
                <span><?= htmlspecialchars($order['shipping_phone']) ?></span>
            </div>
            <div class="receipt-row">
                <span>Alamat:</span>
                <span style="max-width: 150px; word-wrap: break-word; text-align: right;">
                    <?= htmlspecialchars($order['shipping_address']) ?>
                </span>
            </div>
        </div>

        <!-- Items -->
        <div class="receipt-section">
            <div class="section-title">Detail Produk</div>
            <?php foreach ($order_items as $item): ?>
            <div class="item-row">
                <div class="item-name">
                    <?= htmlspecialchars($item['name']) ?>
                </div>
                <div class="item-qty">x<?= $item['qty'] ?></div>
                <div class="item-price">
                    Rp<?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Payment Summary -->
        <div class="receipt-section">
            <div class="section-title">Ringkasan Pembayaran</div>
            <?php 
                $subtotal_calc = 0;
                foreach ($order_items as $item) {
                    $subtotal_calc += $item['price'] * $item['qty'];
                }
            ?>
            <div class="receipt-row">
                <span>Subtotal:</span>
                <span>Rp<?= number_format($subtotal_calc, 0, ',', '.') ?></span>
            </div>
            <div class="receipt-row">
                <span>Ongkir (<?= htmlspecialchars($order['shipping_courier']) ?>):</span>
                <span>Rp<?= number_format($order['shipping_cost'], 0, ',', '.') ?></span>
            </div>
            <div class="receipt-row total">
                <span>TOTAL:</span>
                <span>Rp<?= number_format($order['total'], 0, ',', '.') ?></span>
            </div>
        </div>

        <!-- Payment Method -->
        <div class="payment-method">
            <div class="payment-icon">
                <?php if ($order['payment_method'] == 'qris'): ?>
                    <i class="bi bi-qr-code-scan text-success"></i>
                <?php elseif ($order['payment_method'] == 'transfer'): ?>
                    <i class="bi bi-bank text-primary"></i>
                <?php elseif ($order['payment_method'] == 'cod'): ?>
                    <i class="bi bi-cash text-info"></i>
                <?php endif; ?>
            </div>
            <div style="font-weight: bold; margin-top: 5px;">
                <?= ucfirst($order['payment_method']) ?>
            </div>
            <?php if ($order['payment_method'] == 'qris'): ?>
            <div style="font-size: 0.7rem; margin-top: 5px; color: var(--text-muted);">
                ID: QR<?= str_pad($order['id'], 8, '0', STR_PAD_LEFT) ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="receipt-footer">
        <div class="date">Dicetak pada: <?= date('d/m/Y H:i:s') ?></div>
        <div>Terima kasih telah berbelanja di MarketStore</div>
        <div>Simpan struk ini sebagai bukti pembayaran</div>
    </div>
</div>

<!-- Action Buttons -->
<div class="action-buttons">
    <button onclick="window.print()" class="btn-print">
        <i class="bi bi-printer"></i> Cetak
    </button>
    <a href="user/orders.php" class="btn-back">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Auto print on mobile or when requested
if (window.location.search.includes('print=1')) {
    window.print();
}

// Download as PDF (basic implementation)
function downloadReceipt() {
    // In a real implementation, you would use a library like jsPDF
    // For now, we'll just print
    window.print();
}
</script>

</body>
</html>