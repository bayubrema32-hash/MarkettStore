<?php
include 'auth.php';
include '../config/database.php';

$id = (int)$_GET['id'];
$get_product = $conn->prepare("SELECT * FROM products WHERE id = ?");
$get_product->bind_param("i", $id);
$get_product->execute();
$result = $get_product->get_result();
$data = $result->fetch_assoc();
$get_product->close();

if (isset($_POST['update'])) {
    $name = trim($_POST['name'] ?? '');
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category_id = (int)$_POST['category_id'];
    $description = trim($_POST['description'] ?? '');
    $rating = (float)$_POST['rating'];

    // Handle image upload if new image is provided
    if (!empty($_FILES['image']['name'])) {
        $img = basename($_FILES['image']['name']);
        $tmp = $_FILES['image']['tmp_name'];

        if (!is_dir("../uploads")) {
            mkdir("../uploads");
        }

        move_uploaded_file($tmp, "../uploads/$img");
        $update_stmt = $conn->prepare("UPDATE products SET
            name=?,
            price=?,
            stock=?,
            description=?,
            rating=?,
            image=?,
            category_id=? WHERE id=?"
        );
        $update_stmt->bind_param("sdisdsii", $name, $price, $stock, $description, $rating, $img, $category_id, $id);
        $update_stmt->execute();
        $update_stmt->close();
    } else {
        $update_stmt = $conn->prepare("UPDATE products SET
            name=?,
            price=?,
            stock=?,
            description=?,
            rating=?,
            category_id=? WHERE id=?"
        );
        $update_stmt->bind_param("sdisdii", $name, $price, $stock, $description, $rating, $category_id, $id);
        $update_stmt->execute();
        $update_stmt->close();
    }

    header("Location: product.php");
    exit;
}

// Get categories for dropdown
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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
        margin-top: 50px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        backdrop-filter: blur(10px);
        max-width: 600px;
    }

    .form-control {
        border-radius: 10px;
        border: 1px solid #ddd;
        padding: 12px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn {
        border-radius: 10px;
        padding: 12px 30px;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: scale(1.05);
    }

    .current-image {
        max-width: 100px;
        border-radius: 10px;
        margin-bottom: 10px;
    }
    </style>
</head>
<body>

<div class="container">
<h2 class="mb-4">✏️ Edit Produk</h2>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="price" class="form-control" value="<?= $data['price'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" class="form-control" value="<?= $data['stock'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-control" required>
            <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                <option value="<?= $c['id'] ?>" <?= $c['id'] == $data['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi Produk</label>
        <textarea name="description" class="form-control" rows="4" placeholder="Masukkan deskripsi lengkap produk..."><?= htmlspecialchars($data['description'] ?? '') ?></textarea>
        <small class="text-muted">Deskripsikan produk secara detail untuk membantu pelanggan memahami produk ini</small>
    </div>

    <div class="mb-3">
        <label class="form-label">Rating Produk</label>
        <input type="number" name="rating" class="form-control" value="<?= $data['rating'] ?? 0 ?>" min="0" max="5" step="0.1" required>
        <small class="text-muted">Rating dari 0.0 sampai 5.0 (contoh: 4.5)</small>
    </div>

    <div class="mb-3">
        <label class="form-label">Gambar Saat Ini</label><br>
        <img src="../uploads/<?= $data['image'] ?>" class="current-image" alt="Current Image">
        <input type="file" name="image" class="form-control" accept="image/*">
        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar</small>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" name="update" class="btn btn-success">💾 Update Produk</button>
        <a href="product.php" class="btn btn-secondary">⬅ Kembali</a>
    </div>
</form>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>