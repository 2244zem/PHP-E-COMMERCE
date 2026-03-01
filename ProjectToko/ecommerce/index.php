<?php
// index.php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Ambil produk terbaru
$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          ORDER BY p.created_at DESC 
          LIMIT 8";
$stmt = $db->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; padding: 4rem 2rem; text-align: center;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1 style="font-size: 3rem; margin-bottom: 1rem;">Selamat Datang di ModernShop</h1>
        <p style="font-size: 1.2rem; margin-bottom: 2rem;">Temukan produk terbaik dengan harga terjangkau</p>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="auth/register.php" class="btn btn-primary" style="background: white; color: var(--primary-color);">Mulai Belanja</a>
        <?php else: ?>
            <a href="shop.php" class="btn btn-primary" style="background: white; color: var(--primary-color);">Lihat Produk</a>
        <?php endif; ?>
    </div>
</section>

<!-- Products Section -->
<section style="padding: 4rem 2rem;">
    <h2 style="text-align: center; margin-bottom: 2rem; font-size: 2rem;">Produk Terbaru</h2>
    
    <div class="products-grid">
        <?php foreach($products as $product): ?>
            <div class="product-card">
                <img src="assets/images/<?php echo $product['image'] ?? 'default-product.jpg'; ?>" 
                     alt="<?php echo $product['name']; ?>" 
                     class="product-image">
                <div class="product-info">
                    <h3 class="product-title"><?php echo $product['name']; ?></h3>
                    <p style="color: #6b7280; margin-bottom: 0.5rem;"><?php echo $product['category_name']; ?></p>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="product-price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></span>
                        <button class="btn btn-primary" style="padding: 0.5rem 1rem;" 
                                onclick="addToCart(<?php echo $product['id']; ?>)">
                            <i class="fas fa-shopping-cart"></i>
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
function addToCart(productId) {
    <?php if(isset($_SESSION['user_id'])): ?>
        alert('Produk ditambahkan ke keranjang! (Demo)');
    <?php else: ?>
        window.location.href = 'auth/login.php';
    <?php endif; ?>
}
</script>

<?php include 'includes/footer.php'; ?>