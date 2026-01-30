<?php
include 'auth.php';
include '../config/database.php';

$id = (int)$_GET['id'];

$order_stmt = $conn->prepare("
    SELECT orders.*, users.name 
    FROM orders 
    JOIN users ON orders.user_id = users.id
    WHERE orders.id=?
");
$order_stmt->bind_param("i", $id);
$order_stmt->execute();
$order = $order_stmt->get_result();
$o = $order->fetch_assoc();
$order_stmt->close();

$items_stmt = $conn->prepare("
    SELECT order_items.*, products.name 
    FROM order_items
    JOIN products ON order_items.product_id = products.id
    WHERE order_items.order_id=?
");
$items_stmt->bind_param("i", $id);
$items_stmt->execute();
$items = $items_stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Order</title>
</head>
<body>

<h2>🧾 Detail Order #<?= $o['id'] ?></h2>
<p>Customer: <b><?= $o['name'] ?></b></p>
<p>Total: <b>Rp<?= number_format($o['total']) ?></b></p>

<hr>

<table border="1" cellpadding="10">
<tr>
    <th>Produk</th>
    <th>Harga</th>
    <th>Qty</th>
    <th>Subtotal</th>
</tr>

<?php while($i = $items->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($i['name']) ?></td>
    <td>Rp<?= number_format($i['price']) ?></td>
    <td><?= $i['qty'] ?></td>
    <td>Rp<?= number_format($i['price'] * $i['qty']) ?></td>
</tr>
<?php endwhile; ?>
<?php if ($o['payment_proof']): ?>
<p>
Bukti Pembayaran:<br>
<img src="../uploads/payments/<?= $o['payment_proof'] ?>" width="200">
</p>
<?php endif; ?>

</table>

<br>
<a href="orders.php">⬅ Kembali</a>

</body>
</html>
