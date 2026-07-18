<?php
require_once 'header.php';
$productId = (int)($_GET['id'] ?? 0);
$product = getProductById($pdo, $productId);
if (!$product) {
    header('Location: shop.php');
    exit;
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    addToCart($productId, 1);
    $message = 'Added to cart successfully.';
}
$related = getProducts($pdo, '', $product['category'], '');
?>
<section class="section product-page">
    <div class="product-grid-detail">
        <div class="product-gallery">
            <div class="product-main-image" style="background-image:url('<?= sanitize($product['image_url']) ?>');"></div>
            <div class="product-thumbs">
                <div class="thumb" style="background-image:url('<?= sanitize($product['image_url']) ?>');"></div>
                <div class="thumb" style="background-image:url('https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=800&h=600&q=80');"></div>
                <div class="thumb" style="background-image:url('https://images.unsplash.com/photo-1540574163026-643ea20ade25?auto=format&fit=crop&w=800&h=600&q=80');"></div>
                <div class="thumb" style="background-image:url('https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&w=800&h=600&q=80');"></div>
            </div>
        </div>
        <div class="product-info">
            <?php if ($message): ?>
                <div class="alert success"><?= sanitize($message) ?></div>
            <?php endif; ?>
            <div class="product-labels">
                <span class="tag">Solid Oak</span>
                <span class="tag">Sustainably sourced</span>
            </div>
            <h1><?= sanitize($product['name']) ?></h1>
            <p class="product-price-large">$<?= number_format($product['price'], 2) ?></p>
            <p class="product-description-large"><?= sanitize($product['description']) ?></p>
            <div class="product-options">
                <div>
                    <p class="option-title">Frame Finish</p>
                    <div class="swatches">
                        <button class="swatch selected"></button>
                        <button class="swatch"></button>
                        <button class="swatch"></button>
                    </div>
                </div>
                <div>
                    <p class="option-title">Upholstery</p>
                    <div class="variant-buttons">
                        <button class="variant selected">Oatmeal</button>
                        <button class="variant">Slate</button>
                        <button class="variant">Moss</button>
                    </div>
                </div>
            </div>
            <form method="post" action="product.php?id=<?= $product['id'] ?>">
                <button class="button button-large" type="submit" name="add_to_cart">Add to Cart</button>
            </form>
            <a class="button button-outline" href="#">Book a Virtual Studio Tour</a>
            <div class="product-highlights">
                <div><strong>White Glove delivery</strong> in 4-6 weeks</div>
                <div><strong>10-year structural warranty</strong> included</div>
            </div>
        </div>
    </div>

    <section class="section product-story">
        <div class="story-copy">
            <h2>Crafted with Intention</h2>
            <p>Every piece is individually crafted by our master artisans. We source timber from certified forests and use non-toxic, water-based finishes to preserve the health of your home and the planet.</p>
            <ul class="feature-list">
                <li>Solid FSC-certified White Oak</li>
                <li>Kiln-dried for durability</li>
                <li>Reinforced mortise and tenon joints</li>
            </ul>
        </div>
        <aside class="story-aside">
            <h3>Product details</h3>
            <div class="story-item">
                <strong>Dimensions</strong>
                <p>32" W × 34" D × 29" H</p>
            </div>
            <div class="story-item">
                <strong>Care instructions</strong>
                <p>Wipe with a damp cloth and avoid harsh chemicals.</p>
            </div>
            <div class="story-item">
                <strong>Sustainability</strong>
                <p>Recycled material accents and responsibly sourced wood.</p>
            </div>
        </aside>
    </section>

    <section class="section related-section">
        <div class="section-header">
            <div>
                <h2>Pairs Beautifully With</h2>
            </div>
            <a class="button button-text" href="shop.php?category=<?= urlencode($product['category']) ?>">View Collection</a>
        </div>
        <div class="product-grid related-grid">
            <?php foreach (array_slice($related, 0, 4) as $item): ?>
                <?php if ($item['id'] === $product['id']) continue; ?>
                <article class="product-card feature-card">
                    <div class="product-media" style="background-image:url('<?= sanitize($item['image_url']) ?>');"></div>
                    <div class="product-details">
                        <h3><?= sanitize($item['name']) ?></h3>
                        <span class="product-price">$<?= number_format($item['price'], 2) ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</section>

<?php require_once 'footer.php'; ?>