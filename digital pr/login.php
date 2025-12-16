<?php
require_once 'includes/header.php';
?>

<div class="page-title-section">
    <div class="container">
        <h1>My Account</h1>
    </div>
</div>

<div class="container main-container">
    <div class="login-register-idx" style="max-width:800px; margin:0 auto; display:flex; gap:50px;">
        <!-- Login -->
        <div class="login-col" style="width:50%;">
            <h2 style="font-size:20px; text-transform:uppercase; margin-bottom:20px;">Login</h2>
            <form action="#" method="POST">
                <div style="margin-bottom:15px;">
                    <label>Username or email address *</label>
                    <input type="text" style="width:100%; padding:10px; border:1px solid #ddd;">
                </div>
                <div style="margin-bottom:15px;">
                    <label>Password *</label>
                    <input type="password" style="width:100%; padding:10px; border:1px solid #ddd;">
                </div>
                <button type="submit" class="btn btn-primary">LOG IN</button>
                <div style="margin-top:10px;">
                    <a href="#" style="font-size:13px; color:#777;">Lost your password?</a>
                </div>
            </form>
        </div>

        <!-- Register -->
        <div class="register-col" style="width:50%;">
            <h2 style="font-size:20px; text-transform:uppercase; margin-bottom:20px;">Register</h2>
            <form action="#" method="POST">
                <div style="margin-bottom:15px;">
                    <label>Email address *</label>
                    <input type="email" style="width:100%; padding:10px; border:1px solid #ddd;">
                </div>
                 <div style="margin-bottom:15px;">
                    <p style="font-size:13px; color:#777;">A password will be sent to your email address.</p>
                </div>
                <button type="submit" class="btn btn-primary">REGISTER</button>
            </form>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
