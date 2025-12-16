<?php
require_once 'includes/header.php';
?>

<div class="page-title-section">
    <div class="container">
        <h1>Checkout</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a> / <span>Checkout</span>
        </div>
    </div>
</div>

<div class="container main-container">
    <form action="#" method="POST">
        <div class="checkout-layout" style="display:flex; gap:40px;">
            <div class="billing-details" style="width:60%;">
                <h3 style="text-transform:uppercase; margin-bottom:20px;">Billing Details</h3>
                <div class="form-row" style="display:flex; gap:20px; margin-bottom:15px;">
                    <div style="width:50%;">
                        <label>First Name *</label>
                        <input type="text" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
                    </div>
                    <div style="width:50%;">
                        <label>Last Name *</label>
                        <input type="text" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
                    </div>
                </div>
                <div style="margin-bottom:15px;">
                    <label>Country *</label>
                    <select style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
                        <option>United States (US)</option>
                        <option>United Kingdom (UK)</option>
                    </select>
                </div>
                <div style="margin-bottom:15px;">
                    <label>Street Address *</label>
                    <input type="text" placeholder="House number and street name" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; margin-bottom:10px;">
                    <input type="text" placeholder="Apartment, suite, unit, etc. (optional)" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
                </div>
            </div>

            <div class="order-summary" style="width:40%; background:#f9f9f9; padding:30px; border:2px solid #eee;">
                <h3 style="text-transform:uppercase; margin-bottom:20px;">Your Order</h3>
                <table style="width:100%; border-collapse:collapse; margin-bottom:20px;">
                    <tr style="border-bottom:1px solid #ddd;">
                        <th style="text-align:left; padding:10px 0;">Product</th>
                        <th style="text-align:right; padding:10px 0;">Subtotal</th>
                    </tr>
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:10px 0;">Wooden Chair x 1</td>
                        <td style="text-align:right;">$120.00</td>
                    </tr>
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:10px 0;">Smart Watch x 1</td>
                        <td style="text-align:right;">$250.00</td>
                    </tr>
                    <tr style="font-weight:700; border-top:2px solid #ddd;">
                        <td style="padding:15px 0;">Total</td>
                        <td style="text-align:right; font-size:18px; color:#83b735;">$370.00</td>
                    </tr>
                </table>
                <div class="payment-methods" style="margin-bottom:20px;">
                    <div style="margin-bottom:10px;">
                        <input type="radio" name="payment" id="cod" checked> <label for="cod">Cash on delivery</label>
                    </div>
                    <div>
                        <input type="radio" name="payment" id="check"> <label for="check">Check payments</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; text-align:center;">PLACE ORDER</button>
            </div>
        </div>
    </form>
</div>

<?php
require_once 'includes/footer.php';
?>
