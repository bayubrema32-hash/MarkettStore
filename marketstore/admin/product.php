<?php
include 'auth.php';
include '../config/database.php';

$data = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Produk</title>
    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- OPTIONAL ICON -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
        background: rgba(255,255,255,0.9);
        border-radius: 15px;
        padding: 30px;
        margin-top: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        backdrop-filter: blur(10px);
    }

    .table {
        background: rgba(255,255,255,0.8);
        border-radius: 10px;
        overflow: hidden;
    }

    .table th {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        border: none;
    }

    .table td {
        vertical-align: middle;
    }

    .product-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }

    .btn {
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: scale(1.05);
    }

    .btn-success {
        background: linear-gradient(45deg, #56ab2f, #a8e6cf);
        border: none;
    }

    .btn-primary {
        background: linear-gradient(45deg, #667eea, #764ba2);
        border: none;
    }

    .btn-danger {
        background: linear-gradient(45deg, #ff6b6b, #ee5a52);
        border: none;
    }

    .page-header {
        background: rgba(255,255,255,0.9);
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    </style>
</head>
<body>

<div class="container">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0">📦 Kelola Produk</h2>
            <a href="add_product.php" class="btn btn-success">➕ Tambah Produk</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
        <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>

        <?php $no=1; while($p=mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
            <td>Rp<?= number_format($p['price']) ?></td>
            <td>
                <span class="badge bg-<?= $p['stock'] > 10 ? 'success' : ($p['stock'] > 0 ? 'warning' : 'danger') ?>">
                    <?= $p['stock'] ?>
                </span>
            </td>
            <td>
                <img src="../uploads/<?= $p['image'] ?>" class="product-image" alt="Product Image">
            </td>
            <td>
                <div class="btn-group" role="group">
                    <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">✏️ Edit</a>
                    <a href="deleteproduct.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus produk ini?')">🗑️ Hapus</a>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>

        </tbody>
        </table>
    </div>

    <div class="mt-3">
        <a href="dashboard.php" class="btn btn-secondary">⬅ Kembali ke Dashboard</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
