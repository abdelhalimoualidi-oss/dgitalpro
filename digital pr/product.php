<?php
require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$product = getProduct($id);

if (!$product) {
    echo "<div class='container' style='padding:50px 0;'><h2>Product not found</h2></div>";
    require_once 'includes/footer.php';
    exit;
}
?>

<div class="page-title-section">
    <div class="container">
        <h1><?php echo $product['title']; ?></h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a> / <a href="shop.php">Shop</a> / <span><?php echo $product['title']; ?></span>
        </div>
    </div>
</div>

<div class="container main-container single-product-page">
    <div class="product-layout">
        <div class="product-gallery">
             <div style="background:#f4f4f4; height:500px; display:flex; align-items:center; justify-content:center; border-radius:8px;">
                <span style="color:#aaa; font-size:24px;">Product Image</span>
            </div>
            <div class="gallery-thumbnails" style="margin-top:20px; display:flex; gap:10px;">
                <div style="width:80px; height:80px; background:#eee; border-radius:4px;"></div>
                <div style="width:80px; height:80px; background:#eee; border-radius:4px;"></div>
                <div style="width:80px; height:80px; background:#eee; border-radius:4px;"></div>
            </div>
        </div>

        <div class="product-info-summary">
            <h1 class="product-title-single"><?php echo $product['title']; ?></h1>
            <div class="product-price-single"><?php echo formatPrice($product['price']); ?></div>
            <div class="product-short-desc">
                <p><?php echo $product['short_desc']; ?></p>
            </div>
            
            <form class="cart-form" action="cart.php" method="POST">
                <div class="quantity-input">
                    <button type="button" class="minus">-</button>
                    <input type="number" name="quantity" value="1" min="1">
                    <button type="button" class="plus">+</button>
                </div>
                <button type="submit" class="btn btn-primary add-cart-single">ADD TO CART</button>
            </form>

            <div class="product-meta">
                <span>SKU: <span class="sku"><?php echo $product['sku']; ?></span></span>
                <span>Category: <a href="#"><?php echo $product['category']; ?></a></span>
            </div>
        </div>
    </div>

    <div class="product-tabs-wrapper">
        <ul class="tabs-nav">
            <li class="active"><a href="#desc">Description</a></li>
            <li><a href="#info">Additional Information</a></li>
            <li><a href="#reviews">Reviews (0)</a></li>
        </ul>
        <div class="tab-content" id="desc">
            <h2>Description</h2>
            <?php echo $product['long_desc']; ?>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
