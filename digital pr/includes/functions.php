<?php
// General Helper Functions

function formatPrice($price) {
    return '$' . number_format($price, 2);
}

function sanitize($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getCurrentUser() {
    // Return user data if logged in, else null
    global $pdo;
    if (isLoggedIn()) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    }
    return null;
}

function getFeaturedProducts() {
    // Placeholder data until DB is populated
    return [
        ['id' => 1, 'title' => 'Wooden Chair', 'price' => 120.00, 'image' => 'assets/images/product1.jpg', 'category' => 'Furniture'],
        ['id' => 2, 'title' => 'Smart Watch', 'price' => 250.00, 'image' => 'assets/images/product2.jpg', 'category' => 'Electronics'],
        ['id' => 3, 'title' => 'Running Shoes', 'price' => 89.00, 'image' => 'assets/images/product3.jpg', 'category' => 'Fashion'],
        ['id' => 4, 'title' => 'Ceramic Vase', 'price' => 45.00, 'image' => 'assets/images/product4.jpg', 'category' => 'Decor'],
    ];
}

function getCategories() {
    return [
        ['name' => 'Furniture', 'count' => 120, 'image' => 'assets/images/cat1.jpg'],
        ['name' => 'Fashion', 'count' => 85, 'image' => 'assets/images/cat2.jpg'],
        ['name' => 'Electronics', 'count' => 40, 'image' => 'assets/images/cat3.jpg'],
        ['name' => 'Decor', 'count' => 65, 'image' => 'assets/images/cat4.jpg'],
    ];
}

function getProduct($id) {
    $products = getFeaturedProducts();
    foreach ($products as $product) {
        if ($product['id'] == $id) {
            // Add more details for single product view
            $product['short_desc'] = "Lorem ipsum dolor sit amet, consectetur adipiscing elit.";
            $product['long_desc'] = "<p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Vestibulum tortor quam, feugiat vitae, ultricies eget, tempor sit amet, ante. Donec eu libero sit amet quam egestas semper. Aenean ultricies mi vitae est. Mauris placerat eleifend leo.</p>";
            $product['sku'] = "WOOD-" . $id;
            return $product;
        }
    }
    return null;
}
?>
