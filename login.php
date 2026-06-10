<?php
require_once 'header.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $message = 'Please fill in both fields.';
    } elseif (loginUser($pdo, $email, $password)) {
        header('Location: index.php');
        exit;
    } else {
        $message = 'Invalid email or password.';
    }
}
?>
<section class="section auth-section">
    <div class="auth-card">
        <h2>Welcome Back</h2>
        <p>Login to your account</p>
        <?php if ($message): ?>
            <div class="alert error"><?= sanitize($message) ?></div>
        <?php endif; ?>
        <form method="post" action="login.php">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
            <button class="button" type="submit">Login</button>
        </form>
        <div class="auth-footer">
            <a href="register.php">Don't have an account? Create Account</a>
        </div>
    </div>
</section>
<?php require_once 'footer.php'; ?>