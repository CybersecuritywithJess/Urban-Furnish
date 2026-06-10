<?php
require_once 'header.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_cart'], $_POST['product_id'])) {
        addToCart($_POST['product_id']);
        header('Location: cart.php');
        exit;
    }
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantity'] as $productId => $quantity) {
            updateCartItem($productId, $quantity);
        }
        $message = 'Cart updated successfully.';
    }
    if (isset($_POST['remove_item'])) {
        updateCartItem($_POST['remove_item'], 0);
        $message = 'Item removed from cart.';
    }
}
$cartItems = getCartItems($pdo);
$total = getCartTotal($pdo);
?>
<section class="section cart-section">
    <div class="section-header">
        <h1>Shopping Cart</h1>
        <p>Review your selected furniture and checkout when ready.</p>
    </div>
    <?php if ($message): ?>
        <div class="alert success"><?= sanitize($message) ?></div>
    <?php endif; ?>
    <?php if (empty($cartItems)): ?>
        <div class="empty-state">
            <p>Your cart is empty. <a href="shop.php">Continue shopping</a>.</p>
        </div>
    <?php else: ?>
        <form method="post" action="cart.php" class="cart-form">
            <div class="cart-grid">
                <?php foreach ($cartItems as $item): ?>
                    <div class="cart-item">
                        <div class="cart-image" style="background-image:url('<?= sanitize($item['image_url']) ?>');"></div>
                        <div class="cart-details">
                            <h3><?= sanitize($item['name']) ?></h3>
                            <p><?= sanitize($item['category']) ?></p>
                            <div class="cart-actions">
                                <label>Qty</label>
                                <input type="number" name="quantity[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" min="1">
                                <button class="button button-outline" type="submit" name="remove_item" value="<?= $item['id'] ?>">Remove</button>
                            </div>
                        </div>
                        <div class="cart-price">
                            <span>$<?= number_format($item['subtotal'], 2) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="cart-summary">
                <div>
                    <h3>Order summary</h3>
                    <p>Subtotal: <strong>$<?= number_format($total, 2) ?></strong></p>
                </div>
                <div class="cart-buttons">
                    <button class="button button-outline" type="submit" name="update_cart">Update Cart</button>
                    <a class="button" href="checkout.php">Proceed to Checkout</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</section>
<?php require_once 'footer.php'; ?>