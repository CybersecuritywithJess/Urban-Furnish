<?php
require_once 'header.php';
$search = sanitize($_GET['q'] ?? '');
$category = sanitize($_GET['category'] ?? '');
$sort = sanitize($_GET['sort'] ?? '');
$products = getProducts($pdo, $search, $category, $sort);
$sectionTitle = $category ? "$category Collection" : 'Shop Furniture';
?>
<section class="section shop-hero">
    <div class="shop-hero-copy">
        <h1><?= sanitize($sectionTitle) ?></h1>
        <p>Thoughtfully designed pieces that blend sculptural forms with organic materials. Elevate your sanctuary with quiet luxury.</p>
    </div>
    <form class="shop-search" method="get" action="shop.php">
        <input type="search" name="q" placeholder="Search curated pieces..." value="<?= $search ?>">
        <button class="button button-search" type="submit">Search</button>
    </form>
</section>

<div class="shop-layout">
    <aside class="shop-sidebar">
        <div class="filter-panel">
            <h3>Categories</h3>
            <form method="get" action="shop.php" id="filters-form">
                <label class="radio-label">
                    <input type="radio" name="category" value="" <?= $category === '' ? 'checked' : '' ?>>
                    All Types
                </label>
                <label class="radio-label">
                    <input type="radio" name="category" value="Living Room" <?= $category === 'Living Room' ? 'checked' : '' ?>>
                    Living Room
                </label>
                <label class="radio-label">
                    <input type="radio" name="category" value="Bedroom" <?= $category === 'Bedroom' ? 'checked' : '' ?>>
                    Bedroom
                </label>
                <label class="radio-label">
                    <input type="radio" name="category" value="Dining Room" <?= $category === 'Dining Room' ? 'checked' : '' ?>>
                    Dining Room
                </label>
                <label class="radio-label">
                    <input type="radio" name="category" value="Office" <?= $category === 'Office' ? 'checked' : '' ?>>
                    Office
                </label>
                <label class="radio-label">
                    <input type="radio" name="category" value="Outdoor" <?= $category === 'Outdoor' ? 'checked' : '' ?>>
                    Outdoor
                </label>
                <h4>Sort by</h4>
                <select name="sort" onchange="document.getElementById('filters-form').submit()">
                    <option value="" <?= $sort === '' ? 'selected' : '' ?>>Featured</option>
                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                </select>
            </form>
        </div>
    </aside>

    <section class="shop-grid">
        <div class="shop-results-header">
            <p>Showing <?= count($products) ?> products</p>
            <span>Sorted by <?= $sort === 'price_asc' ? 'Low to High' : ($sort === 'price_desc' ? 'High to Low' : 'Featured') ?></span>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty-state">No products matched your search.</div>
        <?php endif; ?>

        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <article class="product-card shop-card">
                    <a class="product-link" href="product.php?id=<?= $product['id'] ?>">
                        <div class="product-media" style="background-image:url('<?= sanitize($product['image_url']) ?>');"></div>
                    </a>
                    <div class="product-details">
                        <span class="product-category"><?= sanitize($product['category']) ?></span>
                        <h3><a href="product.php?id=<?= $product['id'] ?>"><?= sanitize($product['name']) ?></a></h3>
                        <p class="product-description"><?= sanitize($product['description']) ?></p>
                        <div class="product-meta">
                            <span class="rating">★ <?= sanitize($product['rating']) ?></span>
                            <span class="reviews">(<?= sanitize($product['reviews']) ?>)</span>
                        </div>
                        <div class="product-footer">
                            <span class="price">$<?= number_format($product['price'], 2) ?></span>
                            <form method="post" action="cart.php">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <button class="button button-small" type="submit" name="add_to_cart">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?php require_once 'footer.php'; ?>
