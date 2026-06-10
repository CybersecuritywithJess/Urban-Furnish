<?php
require_once 'header.php';
$cartItems = getCartItems($pdo);
$total = getCartTotal($pdo);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($cartItems)) {
        $message = 'Your cart is empty.';
    } else {
        $_SESSION['cart'] = [];
        $message = 'Thank you! Your order has been placed successfully.';
    }
}
?>
<section class="section checkout-section">
    <div class="section-header">
        <h1>Checkout</h1>
        <p>Complete your purchase and enjoy your new furniture.</p>
    </div>
    <?php if (!empty($message)): ?>
        <div class="alert success"><?= sanitize($message) ?></div>
    <?php endif; ?>
    <?php if (empty($cartItems)): ?>
        <div class="empty-state">
            <p>Your cart is empty. <a href="shop.php">Go back to shopping</a>.</p>
        </div>
    <?php else: ?>
        <div class="checkout-grid">
            <div class="checkout-form">
                <h2>Payment details</h2>
                <form method="post" action="checkout.php">
                    <label>Full name</label>
                    <input type="text" name="name" placeholder="John Doe" required>
                    <label>Email address</label>
                    <input type="email" name="email" placeholder="john@example.com" required>
                    <label>Shipping address</label>
                    <input type="text" name="address" placeholder="123 Main Street" required>
                    <label>Card number</label>
                    <input type="text" name="cardnumber" placeholder="0000 0000 0000 0000" required>
                    <div class="checkout-row">
                        <div>
                            <label>Expiry</label>
                            <input type="text" name="expiry" placeholder="MM/YY" required>
                        </div>
                        <div>
                            <label>CVC</label>
                            <input type="text" name="cvc" placeholder="123" required>
                        </div>
                    </div>
                    <button class="button" type="submit">Place Order</button>
                </form>
            </div>
            <aside class="checkout-summary">
                <h2>Order summary</h2>
                <?php foreach ($cartItems as $item): ?>
                    <div class="summary-item">
                        <span><?= sanitize($item['name']) ?> × <?= $item['quantity'] ?></span>
                        <strong>$<?= number_format($item['subtotal'], 2) ?></strong>
                    </div>
                <?php endforeach; ?>
                <div class="summary-total">Total: $<?= number_format($total, 2) ?></div>
            </aside>
        </div>
    <?php endif; ?>
</section>
<?php require_once 'footer.php'; ?>