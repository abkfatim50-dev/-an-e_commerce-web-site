<?php require_once 'includes/header.php'; 
require_once 'config/database.php';

// Fetch categories
$stmt = $pdo->query("SELECT * FROM categories WHERE status=1 LIMIT 6");
$categories = $stmt->fetchAll();

// Featured products (newest 8)
$stmt = $pdo->query("SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON p.category_id=c.id WHERE p.status=1 ORDER BY p.created_at DESC LIMIT 8");
$featured = $stmt->fetchAll();
?>
<div class="hero">
    <div class="hero-content">
        <div class="brand-circle-section"><div class="brand-circle"><img src="assets/images/logo.jpg" alt="Logo"></div></div>
        <p class="hero-tag">Spring/Summer 2025</p>
        <h1>Modest Fashion<br><span>For The Modern Woman</span></h1>
        <p>Discover Zaifat Collection — curated modest wear from Keffi, Nigeria.</p>
        <a href="shop.php" class="btn-primary">Shop Now</a>
    </div>
</div>

<div class="categories" id="categoriesGrid">
    <?php foreach($categories as $cat): ?>
    <div class="category-card" onclick="location.href='shop.php?category=<?= $cat['id'] ?>'">
        <div class="category-icon"><i class="fas <?= $cat['icon'] ?>"></i></div>
        <h4><?= htmlspecialchars($cat['name']) ?></h4>
    </div>
    <?php endforeach; ?>
</div>

<div class="section">
    <div class="section-header"><h2>Featured Collections</h2><a href="shop.php" class="view-all">View All →</a></div>
    <div class="products-grid">
        <?php foreach($featured as $p): ?>
        <div class="product-card">
            <div class="product-image">
                <img src="assets/uploads/<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
                <?php if($p['old_price']): ?><span class="product-badge">SALE</span><?php endif; ?>
            </div>
            <div class="product-info">
                <div class="product-category"><?= $p['cat_name'] ?></div>
                <div class="product-name"><?= $p['name'] ?></div>
                <div class="product-price">₦<?= number_format($p['price']) ?><?= $p['old_price'] ? '<span class="old-price">₦'.number_format($p['old_price']).'</span>' : '' ?></div>
            </div>
            <div class="product-actions">
                <button class="add-cart" data-id="<?= $p['id'] ?>">Add to Cart</button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>