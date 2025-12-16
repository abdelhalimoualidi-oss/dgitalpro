<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Woodmart Marketplace Clone</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome (for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="main-header">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container top-bar-inner">
            <div class="top-bar-left">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-pinterest"></i></a>
            </div>
            <div class="top-bar-right">
                <span class="top-text">FREE SHIPPING FOR ALL ORDERS OF $150</span>
                <div class="top-links">
                    <a href="#">My Account</a>
                    <a href="#">Order Tracking</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header Content -->
    <div class="header-main">
        <div class="container header-inner">
            <div class="logo">
                <a href="index.php">
                    <!-- Placeholder Logo -->
                    <span style="font-weight: 800; font-size: 24px; color: #2d2a2a;">WOODMART</span>
                </a>
            </div>

            <div class="search-area">
                <form action="shop.php" method="GET" class="search-form">
                    <input type="text" name="q" placeholder="Search for products...">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <div class="header-icons">
                <a href="#" title="Compare"><i class="fas fa-random"></i></a>
                <a href="#" title="Wishlist"><i class="far fa-heart"></i></a>
                <a href="cart.php" title="Cart" class="cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="badge">0</span>
                    <span class="cart-price">$0.00</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Navigation Bar -->
    <div class="header-nav">
        <div class="container nav-inner">
            <div class="browse-categories">
                <button class="cat-btn"><i class="fas fa-bars"></i> BROWSE CATEGORIES</button>
                <!-- Mega Menu Dropdown (Hidden by default) -->
                <div class="mega-menu-placeholder" style="display:none;">
                    <ul>
                        <li><a href="#">Furniture</a></li>
                        <li><a href="#">Cooking & Dining</a></li>
                        <li><a href="#">Decor</a></li>
                    </ul>
                </div>
            </div>

            <nav class="main-menu">
                <ul>
                    <li><a href="index.php" class="active">HOME</a></li>
                    <li><a href="shop.php">SHOP</a></li>
                    <li><a href="#">BLOG</a></li>
                    <li><a href="#">PAGES</a></li>
                    <li><a href="#">ELEMENTS</a></li>
                    <li><a href="#">BUY</a></li>
                </ul>
            </nav>

            <div class="header-contact">
                <i class="fas fa-phone-alt"></i> 1 900 888 8888
            </div>
        </div>
    </div>
</header>
