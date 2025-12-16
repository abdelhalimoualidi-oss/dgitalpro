<?php
require_once 'includes/header.php';
$featuredProducts = getFeaturedProducts();
$categories = getCategories();
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-banner" style="background-image: url('assets/images/hero-bg.jpg');">
            <div class="hero-content">
                <h2>Minimalist <br> & Modern Design</h2>
                <p>New collection 2024 available now.</p>
                <a href="shop.php" class="btn btn-primary">SHOP NOW</a>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section-categories">
    <div class="container">
        <div class="section-title">
            <h3>POPULAR CATEGORIES</h3>
        </div>
        <div class="categories-grid">
            <?php foreach($categories as $cat): ?>
            <div class="category-card">
                <div class="cat-image">
                    <!-- Placeholder color block if image missing -->
                    <div style="background:#eee; height:150px; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-box" style="font-size:40px; color:#ccc;"></i>
                    </div>
                </div>
                <div class="cat-info">
                    <h4><?php echo $cat['name']; ?></h4>
                    <p><?php echo $cat['count']; ?> Products</p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="section-products">
    <div class="container">
        <div class="section-title">
            <h3>FEATURED PRODUCTS</h3>
            <p>Made with love for you</p>
        </div>
        <div class="products-grid">
            <?php foreach($featuredProducts as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <div style="background:#f4f4f4; height:250px; display:flex; align-items:center; justify-content:center;">
                        <span style="color:#aaa;">Product Image</span>
                    </div>
                    <div class="product-actions">
                        <a href="#"><i class="far fa-heart"></i></a>
                        <a href="#"><i class="fas fa-random"></i></a>
                        <a href="#"><i class="fas fa-search"></i></a>
                    </div>
                </div>
                <div class="product-details">
                    <div class="product-cat"><?php echo $product['category']; ?></div>
                    <h4 class="product-title"><a href="product.php?id=<?php echo $product['id']; ?>"><?php echo $product['title']; ?></a></h4>
                    <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                    <a href="#" class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
