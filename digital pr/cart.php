<?php
require_once 'includes/header.php';
?>

<div class="page-title-section">
    <div class="container">
        <h1>Shopping Cart</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a> / <span>Cart</span>
        </div>
    </div>
</div>

<div class="container main-container">
    <div class="cart-wrapper">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>&nbsp;</th>
                </tr>
            </thead>
            <tbody>
                <!-- Dummy Item -->
                <tr>
                    <td class="product-col">
                        <div class="cart-product-info">
                            <div class="cart-product-img" style="width:60px; height:60px; background:#eee;"></div>
                            <span class="cart-product-name">Wooden Chair</span>
                        </div>
                    </td>
                    <td>$120.00</td>
                    <td>
                        <div class="quantity-input" style="height:35px;">
                            <button>-</button>
                            <input type="text" value="1" style="width:40px;">
                            <button>+</button>
                        </div>
                    </td>
                    <td class="cart-subtotal">$120.00</td>
                    <td class="remove-col"><a href="#"><i class="fas fa-times"></i></a></td>
                </tr>
                <!-- Dummy Item 2 -->
                <tr>
                    <td class="product-col">
                        <div class="cart-product-info">
                            <div class="cart-product-img" style="width:60px; height:60px; background:#eee;"></div>
                            <span class="cart-product-name">Smart Watch</span>
                        </div>
                    </td>
                    <td>$250.00</td>
                    <td>
                        <div class="quantity-input" style="height:35px;">
                            <button>-</button>
                            <input type="text" value="1" style="width:40px;">
                            <button>+</button>
                        </div>
                    </td>
                    <td class="cart-subtotal">$250.00</td>
                    <td class="remove-col"><a href="#"><i class="fas fa-times"></i></a></td>
                </tr>
            </tbody>
        </table>

        <div class="cart-totals">
            <h3>Cart Totals</h3>
            <div class="totals-table">
                <div class="total-row">
                    <span>Subtotal</span>
                    <span>$370.00</span>
                </div>
                <div class="total-row">
                    <span>Shipping</span>
                    <span>Free Shipping</span>
                </div>
                <div class="total-row total-final">
                    <span>Total</span>
                    <span>$370.00</span>
                </div>
            </div>
            <a href="checkout.php" class="btn btn-primary btn-block" style="text-align:center; width:100%; display:block;">PROCEED TO CHECKOUT</a>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
