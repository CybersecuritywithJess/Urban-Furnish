<?php
require_once 'header.php';
$featured = getProducts($pdo, '', '', '');
?>
<section class="hero-section hero-light">
    <div class="hero-copy hero-card">
        <span class="eyebrow">New Collection 2026</span>
        <h1>Harmony in Every Detail.</h1>
        <p>Discover furniture designed with intentionality, blending premium natural materials with modern digital precision for your contemporary sanctuary.</p>
        <div class="hero-actions">
            <a class="button" href="shop.php?category=Living Room">Explore Living</a>
            <a class="button button-outline" href="shop.php?category=Bedroom">View Lookbook</a>
        </div>
    </div>
    <div class="hero-image hero-image-large"></div>
</section>

<section class="section collections-section">
    <div class="section-header align-start">
        <div>
            <h2>Curated Collections</h2>
            <p>Carefully assembled for the modern home.</p>
        </div>
    </div>
    <div class="collection-grid">
        <a class="collection-card" href="shop.php?category=Living Room">
            <div class="collection-image" style="background-image:url('https://images.unsplash.com/photo-1540574163026-643ea20ade25?auto=format&fit=crop&w=1200&h=800&q=80');"></div>
            <div class="collection-copy">
                <span>Minimalist Living</span>
                <strong>Streamlined silhouettes for a clutter-free sanctuary.</strong>
                <span class="collection-link">Shop Collection →</span>
            </div>
        </a>
        <a class="collection-card collection-card-dark" href="shop.php?category=Office">
            <div class="collection-image" style="background-image:url('https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=1200&h=800&q=80');"></div>
            <div class="collection-copy">
                <span>Office Essentials</span>
                <strong>Refined productivity tools.</strong>
                <span class="collection-link">Shop Collection →</span>
            </div>
        </a>
        <a class="collection-card" href="shop.php?category=Dining Room">
            <div class="collection-image" style="background-image:url('https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&w=1200&h=800&q=80');"></div>
            <div class="collection-copy">
                <span>Dining Rituals</span>
                <strong>Quiet tables for meaningful meals.</strong>
                <span class="collection-link">Shop Collection →</span>
            </div>
        </a>
        <a class="collection-card" href="shop.php?category=Bedroom">
            <div class="collection-image" style="background-image:url('https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=1200&h=800&q=80');"></div>
            <div class="collection-copy">
                <span>Bedroom Sanctuaries</span>
                <strong>Soft palettes and restful materials.</strong>
                <span class="collection-link">Shop Collection →</span>
            </div>
        </a>
    </div>
</section>

<section class="section featured-section">
    <div class="section-header">
        <div>
            <h2>Featured Pieces</h2>
            <p>Signature items that define a room.</p>
        </div>
        <a class="button button-text" href="shop.php">View All Products →</a>
    </div>
    <div class="product-grid featured-grid">
        <?php foreach (array_slice($featured, 0, 4) as $product): ?>
            <article class="product-card feature-card">
                <div class="product-media" style="background-image:url('<?= sanitize($product['image_url']) ?>');"></div>
                <div class="product-details">
                    <strong class="product-label"><?= sanitize($product['name']) ?></strong>
                    <span class="product-price">$<?= number_format($product['price'], 2) ?></span>
                    <p><?= sanitize($product['category']) ?></p>
                    <a class="button button-small" href="product.php?id=<?= $product['id'] ?>">Add to Cart</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section philosophy-section">
    <div class="philosophy-grid">
        <div class="philosophy-copy">
            <span class="eyebrow">Our Philosophy</span>
            <h2>Crafted with a Quiet Conscience.</h2>
            <p>At Urban Furnish, we believe that luxury shouldn't be loud. It should be felt in the smoothness of hand-polished oak, the durability of double-stitched upholstery, and the peace of mind that comes from sustainable sourcing.</p>
            <ul class="feature-list">
                <li>FSC-certified timber and recycled textiles.</li>
                <li>Artisanal design from small-batch makers.</li>
                <li>Every piece honors material richness and restraint.</li>
            </ul>
            <a class="button button-outline" href="about.php">Read Our Story</a>
        </div>
        <div class="philosophy-image" style="background-image:url('https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1200&h=800&q=80');"></div>
    </div>
</section>

<section class="section newsletter-section">
    <div class="newsletter-card">
        <div>
            <h2>Join the Inner Circle</h2>
            <p>Be the first to discover new collections, designer interviews, and early access to seasonal arrivals.</p>
        </div>
        <form class="newsletter-form" action="#" method="post">
            <input type="email" name="email" placeholder="Your email address" required>
            <button class="button" type="submit">Subscribe</button>
        </form>
    </div>
</section>

<?php require_once 'footer.php'; ?>