<?php require_once 'includes/header.php'; require_once 'config/database.php';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;
$cat_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

$sql = "SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON p.category_id=c.id WHERE p.status=1";
$countSql = "SELECT COUNT(*) FROM products p WHERE p.status=1";
$params = [];

if($cat_id) {
    $sql .= " AND p.category_id = ?";
    $countSql .= " AND category_id = ?";
    $params[] = $cat_id;
}
if($search) {
    $sql .= " AND p.name LIKE ?";
    $countSql .= " AND name LIKE ?";
    $params[] = "%$search%";
}

// Sorting
if($sort == 'price_asc') $sql .= " ORDER BY p.price ASC";
elseif($sort == 'price_desc') $sql .= " ORDER BY p.price DESC";
else $sql .= " ORDER BY p.created_at DESC";

$sql .= " LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$totalStmt = $pdo->prepare($countSql);
$totalStmt->execute(array_slice($params, 0, $cat_id ? 1 : 0)); // simplified – use proper binding
$total = $totalStmt->fetchColumn();
$totalPages = ceil($total / $limit);

// Fetch categories for filter dropdown
$cats = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<div style="background:#111; color:white; padding:4rem 5%; text-align:center;"><h1>Our Collection</h1></div>
<div style="padding:2rem 5%">
    <div class="filters">
        <select id="categoryFilter" onchange="location.href='shop.php?category='+this.value">
            <option value="">All Categories</option>
            <?php foreach($cats as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $cat_id == $c['id'] ? 'selected' : '' ?>><?= $c['name'] ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" id="searchInput" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
        <select id="sortSelect" onchange="updateSort()">
            <option value="newest" <?= $sort=='newest'?'selected':'' ?>>Newest</option>
            <option value="price_asc" <?= $sort=='price_asc'?'selected':'' ?>>Price: Low to High</option>
            <option value="price_desc" <?= $sort=='price_desc'?'selected':'' ?>>Price: High to Low</option>
        </select>
    </div>
    <div class="products-grid">
        <?php foreach($products as $p): ?>
        <div class="product-card">
            <div class="product-image"><img src="assets/uploads/<?= $p['image'] ?>"></div>
            <div class="product-info">
                <div class="product-name"><?= $p['name'] ?></div>
                <div class="product-price">₦<?= number_format($p['price']) ?></div>
            </div>
            <button class="add-cart" data-id="<?= $p['id'] ?>">Add to Cart</button>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="pagination"><?php for($i=1;$i<=$totalPages;$i++): ?><a href="?page=<?= $i ?>&category=<?= $cat_id ?>&search=<?= urlencode($search) ?>&sort=<?= $sort ?>"><?= $i ?></a><?php endfor; ?></div>
</div>
<script>
document.getElementById('searchInput').addEventListener('keyup', function(e) {
    if(e.key === 'Enter') location.href='shop.php?search='+encodeURIComponent(this.value);
});
function updateSort() {
    let sortVal = document.getElementById('sortSelect').value;
    let url = new URL(window.location.href);
    url.searchParams.set('sort', sortVal);
    window.location.href = url;
}
</script>
<?php require_once 'includes/footer.php'; ?>