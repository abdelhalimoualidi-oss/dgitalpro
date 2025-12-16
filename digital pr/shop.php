<?php
require_once 'includes/header.php';
$products = getFeaturedProducts(); // Utilizing the same dummy data for now
$categories = getCategories();
?>

<div class="page-title-section">
    <div class="container">
        <h1>Shop</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a> / <span>Shop</span>
        </div>
    </div>
</div>

<div class="container main-container">
    <div class="shop-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="widget">
                <h4 class="widget-title">Categories</h4>
                <ul class="widget-list">
                    <?php foreach($categories as $cat): ?>
                    <li><a href="#"><?php echo $cat['name']; ?> <span>(<?php echo $cat['count']; ?>)</span></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="widget">
                <h4 class="widget-title">Filter by Price</h4>
                <div class="price-filter">
                    <input type="range" min="0" max="1000">
                    <div class="price-inputs">
                        <span>Price: $0 — $1000</span>
                        <button>FILTER</button>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Product Grid -->
        <div class="shop-content">
            <div class="shop-toolbar">
                <p>Showing 1–4 of 10 results</p>
                <select>
                    <option>Default sorting</option>
                    <option>Sort by popularity</option>
                    <option>Sort by price: low to high</option>
                </select>
            </div>

            <div class="products-grid custom-grid-cols">
                <?php foreach($products as $product): ?>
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
                <!-- Duplicate for demo effect -->
                <?php foreach($products as $product): ?>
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
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
