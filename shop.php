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
.site-header { position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,0.96); backdrop-filter: blur(16px); border-bottom: 1px solid #ece8e0; }
.nav-container { display: flex; align-items: center; justify-content: space-between; gap: 1rem; max-width: 1180px; margin: 0 auto; padding: 1rem 1.5rem; }
.brand { font-weight: 700; letter-spacing: -0.03em; font-size: 1.15rem; }
.main-nav { display: flex; align-items: center; gap: 1.5rem; }
.main-nav a { color: #5f5a52; font-size: 0.95rem; padding: 0.5rem 0; position: relative; }
.main-nav a.active, .main-nav a:hover { color: #111111; }
.main-nav a.active::after { content: ''; position: absolute; left: 0; bottom: -0.35rem; width: 100%; height: 2px; background: #111111; }
.nav-actions { display: flex; align-items: center; gap: 0.75rem; }
.icon-button { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 50%; border: 1px solid #ded5c8; background: #fff; color: #111111; position: relative; }
.cart-icon { font-size: 1.05rem; }
.badge { position: absolute; top: -0.35rem; right: -0.35rem; background: #111111; color: #fff; border-radius: 999px; padding: 0.15rem 0.5rem; font-size: 0.72rem; }
.nav-welcome { color: #645d55; font-size: 0.95rem; }
.button { display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; border: none; padding: 0.95rem 1.5rem; font-weight: 600; background: #111111; color: #fff; transition: transform 0.2s ease, box-shadow 0.2s ease; }
.button:hover { transform: translateY(-1px); }
.button-outline { background: #fff; color: #111111; border: 1px solid #111111; }
.button-text { background: transparent; color: #111111; padding: 0; }
.button-small { background: #111111; color: #fff; padding: 0.75rem 1rem; border-radius: 999px; }
.page-content { max-width: 1180px; margin: 0 auto; padding: 2rem 1.5rem 4rem; }
.eyebrow { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.55rem 0.9rem; border-radius: 999px; background: #eae0d7; color: #5f5a52; font-size: 0.8rem; letter-spacing: 0.12em; text-transform: uppercase; }

.hero-section { display: grid; grid-template-columns: 1.1fr 1fr; align-items: center; gap: 2rem; min-height: 72vh; margin-bottom: 3rem; }
.hero-light { background: #fff; border-radius: 32px; padding: 3rem; box-shadow: 0 18px 60px rgba(97, 84, 68, 0.08); }
.hero-card { max-width: 520px; }
.hero-card h1 { font-size: clamp(3rem, 4vw, 4.5rem); line-height: 0.95; margin: 1rem 0; letter-spacing: -0.05em; }
.hero-card p { max-width: 43rem; color: #5f5a52; font-size: 1rem; margin-bottom: 2rem; }
.hero-actions { display: flex; flex-wrap: wrap; gap: 1rem; }
.hero-image-large { min-height: 500px; border-radius: 28px; background: url('https://images.unsplash.com/photo-1495433324511-bf8e92934d90?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat; }

.collections-section { margin-top: 4rem; }
.collections-section .section-header { display: flex; flex-direction: column; align-items: flex-start; gap: 0.75rem; }
.collections-section .section-header h2 { margin: 0; font-size: 2rem; }
.collections-section .section-header p { margin: 0; color: #5f5a52; }
.collection-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.5rem; margin-top: 2rem; }
.collection-card { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; align-items: end; padding: 1.75rem; border-radius: 28px; background: #fff; box-shadow: 0 18px 60px rgba(97, 84, 68, 0.05); overflow: hidden; position: relative; }
.collection-card-dark { background: #111111; color: #fff; }
.collection-image { min-height: 220px; border-radius: 24px; background-size: cover; background-position: center; }
.collection-copy span { display: block; color: #8c8378; margin-bottom: 0.75rem; font-size: 0.85rem; letter-spacing: 0.12em; text-transform: uppercase; }
.collection-copy strong { display: block; font-size: 1.2rem; line-height: 1.4; margin-bottom: 1rem; }
.collection-link { display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600; color: inherit; }

.featured-section { margin-top: 4rem; }
.featured-section .section-header { justify-content: space-between; align-items: baseline; }
.featured-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
.feature-card { gap: 0; }
.feature-card .product-details { padding: 1.25rem; }
.product-label { display: block; font-size: 1.05rem; margin-bottom: 0.75rem; }
.product-price { display: block; margin-bottom: 1rem; color: #5f5a52; }

.philosophy-section { margin-top: 4rem; }
.philosophy-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: center; }
.philosophy-copy { background: #fff; border-radius: 28px; padding: 2.5rem; box-shadow: 0 18px 60px rgba(97, 84, 68, 0.05); }
.philosophy-copy h2 { margin-top: 1rem; font-size: 2.5rem; line-height: 1.05; }
.philosophy-copy p { color: #5f5a52; margin: 1.5rem 0; max-width: 42rem; }
.feature-list { list-style: none; padding: 0; margin: 0 0 2rem; display: grid; gap: 0.75rem; }
.feature-list li { position: relative; padding-left: 1.6rem; color: #5f5a52; }
.feature-list li::before { content: '✓'; position: absolute; left: 0; top: 0; color: #111111; }
.philosophy-image { min-height: 520px; border-radius: 28px; background: url('https://images.unsplash.com/photo-1450326582735-1c8d042d5885?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat; }

.newsletter-section { margin-top: 4rem; }
.newsletter-card { display: grid; grid-template-columns: 1.8fr 1.2fr; gap: 2rem; padding: 2rem; border-radius: 28px; background: #111111; color: #fff; align-items: center; }
.newsletter-card h2 { margin: 0; font-size: 2rem; }
.newsletter-card p { color: #d1d5db; margin: 0.75rem 0 0; }
.newsletter-form { display: grid; grid-template-columns: 1fr auto; gap: 1rem; margin-top: 1.5rem; }
.newsletter-form input { width: 100%; border: none; border-radius: 999px; background: rgba(255,255,255,0.1); color: #fff; padding: 1rem 1.25rem; }
.newsletter-form input::placeholder { color: rgba(255,255,255,0.7); }
.newsletter-form button { min-width: 160px; }

.section { margin-top: 2rem; }
.section-header { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1rem; }
.section-header h2, .section-header h1 { margin: 0; font-size: 2rem; }
.section-header p { margin: 0; color: #5f5a52; }

.shop-hero { display: grid; gap: 1.5rem; margin-bottom: 2rem; }
.shop-hero-copy h1 { font-size: clamp(2.5rem, 3vw, 3.6rem); margin: 0; }
.shop-hero-copy p { max-width: 44rem; color: #5f5a52; margin: 1rem 0 0; }
.shop-search { display: flex; gap: 0.75rem; }
.shop-search input { flex: 1; border: 1px solid #ded5c8; background: #fff; border-radius: 999px; padding: 1rem 1.25rem; }
.shop-search button { min-width: 140px; }

.shop-layout { display: grid; grid-template-columns: 280px 1fr; gap: 1.5rem; }
.shop-sidebar { background: #fff; border-radius: 28px; padding: 1.75rem; box-shadow: 0 18px 60px rgba(97, 84, 68, 0.05); }
.filter-panel h3 { margin: 0 0 1rem; font-size: 1.1rem; }
.radio-label { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; color: #5f5a52; }
.radio-label input { accent-color: #111111; }
.filter-panel select { width: 100%; border: 1px solid #ded5c8; border-radius: 16px; padding: 0.95rem 1rem; }
.shop-results-header { display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; color: #5f5a52; }
.shop-grid { display: grid; gap: 1.5rem; grid-template-columns: repeat(3, minmax(0, 1fr)); }
.shop-card { display: grid; gap: 1rem; }
.product-link { display: block; }
.product-category { font-size: 0.82rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: #8c8378; }
.product-details h3 { margin: 0.5rem 0 0.5rem; font-size: 1.25rem; }
.product-description { color: #5f5a52; margin: 0; font-size: 0.95rem; }
.product-footer { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
.product-card { background: #fff; border-radius: 28px; overflow: hidden; box-shadow: 0 18px 60px rgba(97, 84, 68, 0.05); }
.product-media { min-height: 320px; background-size: cover; background-position: center; }
.product-badge { position: absolute; top: 1rem; left: 1rem; background: #111111; color: #fff; padding: 0.55rem 0.9rem; border-radius: 999px; font-size: 0.78rem; }
.price { font-size: 1.15rem; font-weight: 700; }

.empty-state { grid-column: 1 / -1; background: #fff; padding: 2rem; border-radius: 24px; text-align: center; box-shadow: 0 18px 60px rgba(97, 84, 68, 0.04); }

.auth-section { display: grid; place-items: center; min-height: 80vh; }
.auth-card { width: min(520px, 100%); background: #fff; border-radius: 32px; padding: 2.5rem; box-shadow: 0 18px 60px rgba(97, 84, 68, 0.08); }
.auth-card h2 { margin: 0 0 0.75rem; }
.auth-card p { margin: 0 0 1.75rem; color: #5f5a52; }
.auth-card label { display: block; margin: 1rem 0 0.5rem; font-weight: 600; }
.auth-card input { width: 100%; border: 1px solid #ded5c8; border-radius: 16px; padding: 0.95rem 1rem; }
.checkbox-label.small { align-items: flex-start; padding-top: 0.4rem; }
.alert { padding: 1rem 1.2rem; border-radius: 18px; margin-bottom: 1rem; }
.alert.error { background: #fee8e5; color: #9b1d1a; }
.alert.success { background: #e4f6ed; color: #166534; }
.auth-footer { margin-top: 1.5rem; color: #5f5a52; }
.auth-footer a { color: #111111; font-weight: 600; }

.cart-section, .checkout-section { padding-bottom: 2rem; }
.cart-form { display: grid; gap: 1.5rem; }
.cart-grid { display: grid; gap: 1rem; }
.cart-item { display: grid; grid-template-columns: 140px 1fr auto; gap: 1rem; align-items: center; background: #fff; border-radius: 24px; padding: 1rem; box-shadow: 0 18px 60px rgba(97, 84, 68, 0.05); }
.cart-image { min-height: 120px; background-size: cover; background-position: center; border-radius: 20px; }
.cart-details h3 { margin: 0 0 0.35rem; }
.cart-actions { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; margin-top: 0.85rem; }
.cart-actions label { margin: 0; color: #5f5a52; }
.cart-actions input { width: 72px; border: 1px solid #ded5c8; border-radius: 14px; padding: 0.75rem 0.8rem; }
.cart-price { font-weight: 700; font-size: 1rem; }
.cart-summary { background: #fff; border-radius: 28px; padding: 1.5rem; box-shadow: 0 18px 60px rgba(97, 84, 68, 0.05); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
.cart-buttons { display: flex; gap: 1rem; flex-wrap: wrap; }

.checkout-grid { display: grid; grid-template-columns: 1.4fr 0.9fr; gap: 1.5rem; }
.checkout-form, .checkout-summary { background: #fff; border-radius: 28px; padding: 1.75rem; box-shadow: 0 18px 60px rgba(97, 84, 68, 0.05); }
.checkout-form h2, .checkout-summary h2 { margin-top: 0; }
.checkout-form label { display: block; margin: 1rem 0 0.5rem; font-weight: 600; }
.checkout-form input { width: 100%; border: 1px solid #ded5c8; border-radius: 16px; padding: 0.95rem 1rem; }
.checkout-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.summary-item { display: flex; justify-content: space-between; margin-bottom: 1rem; color: #5f5a52; }
.summary-total { margin-top: 1.5rem; font-size: 1.2rem; font-weight: 700; }

.site-footer { background: #111111; color: #e7e4df; padding: 2.5rem 1.5rem 3rem; }
.footer-inner { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.5rem; max-width: 1180px; margin: 0 auto; }
.footer-inner h3, .footer-inner h4 { margin: 0 0 1rem; }
.footer-inner a { display: block; color: #b7b2ad; margin-bottom: 0.75rem; }
.footer-bottom { text-align: center; margin-top: 1.5rem; color: #7b746f; font-size: 0.95rem; }

@media (max-width: 1050px) {
    .hero-section, .philosophy-grid, .collections-section .collection-grid, .featured-grid, .shop-layout, .checkout-grid { grid-template-columns: 1fr; }
    .hero-image-large { min-height: 380px; }
    .newsletter-card { grid-template-columns: 1fr; }
}

@media (max-width: 720px) {
    .nav-container { flex-wrap: wrap; justify-content: center; }
    .main-nav { overflow-x: auto; white-space: nowrap; }
    .section-header { flex-direction: column; align-items: flex-start; }
    .shop-grid { grid-template-columns: 1fr; }
    .shop-sidebar { width: 100%; }
    .product-media { min-height: 240px; }
}
