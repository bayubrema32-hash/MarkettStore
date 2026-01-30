<?php
include 'config/database.php';
session_start();

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

// Ambil kategori
$categories = mysqli_query($conn, "SELECT * FROM categories");

// Ambil produk sesuai kategori
if (isset($_GET['cat'])) {
    $cat_id = (int)$_GET['cat'];
    $products = mysqli_query($conn, "SELECT * FROM products WHERE category_id=$cat_id");
} else {
    $products = mysqli_query($conn, "SELECT * FROM products");
}

// Get cart count
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarketStore - Belanja Online Modern</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    :root {
        --primary-dark: #0a0a0a;
        --secondary-dark: #1a1a1a;
        --accent-gray: #2a2a2a;
        --light-gray: #404040;
        --text-light: #e0e0e0;
        --text-muted: #a0a0a0;
        --border-color: #333333;
        --shadow-color: rgba(0, 0, 0, 0.5);
        --gradient-primary: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        --gradient-secondary: linear-gradient(135deg, #434343 0%, #000000 100%);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: var(--primary-dark);
        color: var(--text-light);
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        overflow-x: hidden;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: var(--primary-dark);
    }

    ::-webkit-scrollbar-thumb {
        background: var(--light-gray);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--text-muted);
    }

    /* Navbar */
    .navbar {
        background: var(--secondary-dark) !important;
        backdrop-filter: blur(20px);
        border-bottom: 1px solid var(--border-color);
        box-shadow: 0 2px 20px var(--shadow-color);
        padding: 1rem 0;
        transition: all 0.3s ease;
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
        color: var(--text-light) !important;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .navbar-brand:hover {
        color: #ffffff !important;
        transform: scale(1.02);
    }

    .navbar-nav .nav-link {
        color: var(--text-muted) !important;
        font-weight: 500;
        padding: 0.5rem 1rem;
        margin: 0 0.25rem;
        border-radius: 8px;
        transition: all 0.3s ease;
        position: relative;
    }

    .navbar-nav .nav-link:hover {
        color: var(--text-light) !important;
        background: var(--accent-gray);
        transform: translateY(-1px);
    }

    .navbar-nav .nav-link.active {
        color: #ffffff !important;
        background: var(--gradient-primary);
    }

    /* Cart Badge */
    .cart-badge {
        position: relative;
        display: inline-block;
    }

    .cart-badge .badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: linear-gradient(45deg, #ff4757, #ff3838);
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: bold;
        border: 2px solid var(--secondary-dark);
    }

    /* Hero Section */
    .hero-section {
        background: var(--gradient-secondary);
        padding: 4rem 0 3rem;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background:
            radial-gradient(circle at 20% 30%, rgba(30, 60, 114, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(42, 82, 152, 0.1) 0%, transparent 50%);
        animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        33% { transform: translateY(-10px) rotate(1deg); }
        66% { transform: translateY(5px) rotate(-1deg); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
    }

    .hero-title {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, #ffffff 0%, #e0e0e0 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    .hero-subtitle {
        font-size: 1.2rem;
        color: var(--text-muted);
        margin-bottom: 2rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .user-info {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--border-color);
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        backdrop-filter: blur(10px);
    }

    .user-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--gradient-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 1.2rem;
        margin-right: 1rem;
    }

    /* Categories Section */
    .categories-section {
        padding: 3rem 0;
        background: var(--secondary-dark);
    }

    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-light);
        margin-bottom: 2rem;
        text-align: center;
        position: relative;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: var(--gradient-primary);
        border-radius: 2px;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .category-card {
        background: var(--accent-gray);
        border: 1px solid var(--border-color);
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        position: relative;
        overflow: hidden;
        text-decoration: none;
        color: var(--text-light);
    }

    .category-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        transition: left 0.5s;
    }

    .category-card:hover::before {
        left: 100%;
    }

    .category-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px var(--shadow-color);
        border-color: #2a5298;
        background: linear-gradient(135deg, #2a2a2a 0%, #3a3a3a 100%);
    }

    .category-icon {
        font-size: 3rem;
        color: #2a5298;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .category-card:hover .category-icon {
        transform: scale(1.1);
        color: #3a6bc7;
    }

    .category-name {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .category-desc {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    /* Products Section */
    .products-section {
        padding: 3rem 0;
        background: var(--primary-dark);
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
    }

    .product-card {
        background: var(--secondary-dark);
        border: 1px solid var(--border-color);
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        text-decoration: none;
        color: var(--text-light);
        cursor: pointer;
        display: flex;
        flex-direction: column;
    }

    .product-link {
        text-decoration: none;
        color: var(--text-light);
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .product-link:hover {
        text-decoration: none;
        color: var(--text-light);
    }

    .product-card:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 0 25px 50px var(--shadow-color);
        border-color: #2a5298;
    }

    .product-actions {
        padding: 1rem;
        background: var(--secondary-dark);
        border-top: 1px solid var(--border-color);
    }

    .product-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: all 0.4s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.1);
    }

    .product-content {
        padding: 1.5rem;
    }

    .product-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--text-light);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2a5298;
        margin-bottom: 0.5rem;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        margin-bottom: 0.5rem;
    }

    .product-rating .bi {
        font-size: 0.9rem;
    }

    .rating-text {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-left: 0.25rem;
    }

    .product-stock {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        margin-bottom: 1rem;
    }

    .stock-high { background: rgba(40, 167, 69, 0.2); color: #28a745; }
    .stock-medium { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
    .stock-low { background: rgba(220, 53, 69, 0.2); color: #dc3545; }

    .btn-add-cart {
        width: 100%;
        background: var(--gradient-primary);
        border: none;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-add-cart::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .btn-add-cart:hover::before {
        left: 100%;
    }

    .btn-add-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(42, 82, 152, 0.4);
    }

    /* CTA Section */
    .cta-section {
        background: var(--gradient-secondary);
        padding: 3rem 0;
        text-align: center;
    }

    .cta-button {
        display: inline-block;
        background: var(--gradient-primary);
        color: white;
        padding: 1rem 2rem;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(42, 82, 152, 0.3);
    }

    .cta-button:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 12px 35px rgba(42, 82, 152, 0.5);
        color: white;
        text-decoration: none;
    }

    /* Animations */
    .fade-in {
        animation: fadeIn 0.8s ease-out;
    }

    .slide-up {
        animation: slideUp 0.8s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2rem;
        }

        .category-grid {
            grid-template-columns: 1fr;
        }

        .products-grid {
            grid-template-columns: 1fr;
        }

        .navbar-nav .nav-link {
            margin: 0.25rem 0;
        }
    }

    /* Loading Animation */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: var(--primary-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        transition: opacity 0.3s ease;
    }

    .loading-overlay.hidden {
        opacity: 0;
        pointer-events: none;
    }

    .spinner {
        width: 50px;
        height: 50px;
        border: 3px solid var(--border-color);
        border-top: 3px solid #2a5298;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    </style>
</head>
<body>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-shop"></i>
            MarketStore
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        <i class="bi bi-house"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="cart.php">
                        <i class="bi bi-cart3"></i> Keranjang
                        <?php if ($cart_count > 0): ?>
                        <span class="badge"><?= $cart_count ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="user/orders.php">
                        <i class="bi bi-receipt"></i> Pesanan Saya
                    </a>
                </li>
                <?php if ($_SESSION['user']['role'] !== 'customer'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="admin/dashboard.php">
                        <i class="bi bi-gear"></i> Admin Panel
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <div class="user-info d-none d-lg-flex align-items-center">
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['user']['name'], 0, 1)) ?>
                    </div>
                    <div>
                        <div class="fw-bold small"><?= htmlspecialchars($_SESSION['user']['name']) ?></div>
                        <div class="text-muted small"><?= htmlspecialchars($_SESSION['user']['role']) ?></div>
                    </div>
                </div>
                <a href="auth/logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="d-none d-lg-inline">Logout</span>
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content fade-in">
            <h1 class="hero-title">Selamat Datang di MarketStore</h1>
            <p class="hero-subtitle">Temukan produk berkualitas dengan pengalaman belanja modern dan aman</p>

            <div class="user-info slide-up">
                <div class="d-flex align-items-center justify-content-center">
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['user']['name'], 0, 1)) ?>
                    </div>
                    <div class="text-start">
                        <div class="fw-bold">Halo, <?= htmlspecialchars($_SESSION['user']['name']) ?>!</div>
                        <div class="text-muted">Role: <?= htmlspecialchars($_SESSION['user']['role']) ?> | Status: <span class="text-success">Online</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Kategori Produk</h2>

        <div class="category-grid">
            <?php
            $category_icons = [
                1 => 'bi-laptop', // Elektronik
                2 => 'bi-handbag', // Fashion
                3 => 'bi-cup-hot', // Makanan
                4 => 'bi-headphones' // Aksesoris
            ];
            $category_descriptions = [
                1 => 'Perangkat elektronik terbaru',
                2 => 'Fashion dan gaya hidup modern',
                3 => 'Makanan dan minuman berkualitas',
                4 => 'Aksesoris dan gadget pendukung'
            ];
            ?>

            <?php
            mysqli_data_seek($categories, 0); // Reset pointer
            while ($c = mysqli_fetch_assoc($categories)):
                $icon = $category_icons[$c['id']] ?? 'bi-grid';
                $desc = $category_descriptions[$c['id']] ?? 'Koleksi produk unggulan';
            ?>
            <a href="index.php?cat=<?= $c['id'] ?>" class="category-card slide-up">
                <div class="category-icon">
                    <i class="bi <?= $icon ?>"></i>
                </div>
                <div class="category-name"><?= htmlspecialchars($c['name']) ?></div>
                <div class="category-desc"><?= $desc ?></div>
            </a>
            <?php endwhile; ?>
        </div>

        <div class="text-center">
            <a href="index.php" class="cta-button">
                <i class="bi bi-grid-3x3-gap"></i> Lihat Semua Produk
            </a>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Produk Terbaru</h2>

        <div class="products-grid">
            <?php while($p = mysqli_fetch_assoc($products)): ?>
            <div class="product-card slide-up">
                <a href="product_detail.php?id=<?= $p['id'] ?>" class="product-link">
                    <img src="uploads/<?= $p['image'] ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="product-image">
                    <div class="product-content">
                        <h3 class="product-title"><?= htmlspecialchars($p['name']) ?></h3>
                        <div class="product-price">Rp<?= number_format($p['price'], 0, ',', '.') ?></div>

                        <?php
                        $rating = $p['rating'] ?? 0;
                        if ($rating > 0):
                        ?>
                        <div class="product-rating">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $rating) {
                                    echo '<i class="bi bi-star-fill text-warning"></i>';
                                } elseif ($i - 0.5 <= $rating) {
                                    echo '<i class="bi bi-star-half text-warning"></i>';
                                } else {
                                    echo '<i class="bi bi-star text-muted"></i>';
                                }
                            }
                            ?>
                            <span class="rating-text">(<?= number_format($rating, 1) ?>)</span>
                        </div>
                        <?php endif; ?>

                        <?php
                        $stock_class = 'stock-high';
                        if ($p['stock'] <= 5) $stock_class = 'stock-low';
                        elseif ($p['stock'] <= 15) $stock_class = 'stock-medium';
                        ?>
                        <span class="product-stock <?= $stock_class ?>">
                            Stok: <?= $p['stock'] ?>
                        </span>
                    </div>
                </a>
                <div class="product-actions">
                    <form method="POST" action="cart.add.php" onsubmit="addToCart(this)">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button type="submit" class="btn-add-cart">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </form>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <?php if (mysqli_num_rows($products) == 0): ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox display-1 text-muted mb-3"></i>
            <h4 class="text-muted">Tidak ada produk ditemukan</h4>
            <p class="text-muted">Coba pilih kategori lain atau kembali ke beranda</p>
            <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="mb-3">Siap untuk Belanja?</h2>
        <p class="mb-4 text-muted">Lihat keranjang Anda dan selesaikan pembelian dengan mudah</p>
        <a href="cart.php" class="cta-button">
            <i class="bi bi-cart-check"></i> Lihat Keranjang Saya
        </a>
    </div>
</section>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Loading overlay
window.addEventListener('load', function() {
    setTimeout(() => {
        document.getElementById('loadingOverlay').classList.add('hidden');
    }, 500);
});

// Add to cart animation
function addToCart(form) {
    const button = form.querySelector('.btn-add-cart');
    const originalText = button.innerHTML;

    button.innerHTML = '<i class="bi bi-check-circle"></i> Ditambahkan!';
    button.style.background = 'linear-gradient(135deg, #28a745 0%, #20c997 100%)';

    setTimeout(() => {
        button.innerHTML = originalText;
        button.style.background = '';
    }, 2000);
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.style.background = 'rgba(26, 26, 26, 0.95)';
        navbar.style.backdropFilter = 'blur(20px)';
    } else {
        navbar.style.background = 'var(--secondary-dark)';
    }
});

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.slide-up').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'all 0.8s ease-out';
    observer.observe(el);
});
</script>

</body>
</html>
