<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';

$currentPage = basename($_SERVER['PHP_SELF']);
$categories = ['Living', 'Bedroom', 'Dining', 'Office', 'About'];
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urban Furnish</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script defer src="assets/js/script.js"></script>
</head>
<body>
<header class="site-header">
    <div class="nav-container">
        <a class="brand" href="index.php">Urban Furnish</a>
        <button class="menu-toggle" aria-label="Open navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <nav class="main-nav">
            <?php $selectedCategory = $_GET['category'] ?? ''; ?>
            <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="shop.php?category=Living Room" class="<?= $currentPage === 'shop.php' && $selectedCategory === 'Living Room' ? 'active' : '' ?>">Living</a>
            <a href="shop.php?category=Bedroom" class="<?= $currentPage === 'shop.php' && $selectedCategory === 'Bedroom' ? 'active' : '' ?>">Bedroom</a>
            <a href="shop.php?category=Dining Room" class="<?= $currentPage === 'shop.php' && $selectedCategory === 'Dining Room' ? 'active' : '' ?>">Dining</a>
            <a href="shop.php?category=Office" class="<?= $currentPage === 'shop.php' && $selectedCategory === 'Office' ? 'active' : '' ?>">Office</a>
            <a href="about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About</a>
        </nav>
        <div class="nav-actions">
            <a class="icon-button" href="cart.php"><span class="cart-icon">🛍</span><span class="badge"><?= $cartCount ?: 0 ?></span></a>
            <?php if (getUserName()): ?>
                <span class="nav-welcome">Hi, <?= sanitize(getUserName()) ?></span>
                <a class="button button-outline" href="logout.php">Logout</a>
            <?php else: ?>
                <a class="button button-outline" href="login.php">Login</a>
                <a class="button" href="register.php">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main class="page-content">
