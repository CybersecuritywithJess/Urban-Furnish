<?php
require_once 'header.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '' || $confirm === '') {
        $message = 'Please complete all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Enter a valid email address.';
    } elseif ($password !== $confirm) {
        $message = 'Passwords do not match.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $message = 'This email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $insert->execute([$name, $email, $hash]);
            $_SESSION['user'] = ['id' => $pdo->lastInsertId(), 'name' => $name, 'email' => $email];
            header('Location: index.php');
            exit;
        }
    }
}
?>
<section class="section auth-section">
    <div class="auth-card">
        <h2>Create Account</h2>
        <p>Join us and start shopping</p>
        <?php if ($message): ?>
            <div class="alert error"><?= sanitize($message) ?></div>
        <?php endif; ?>
        <form method="post" action="register.php">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your full name" required>
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Create a password" required>
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" placeholder="Confirm your password" required>
            <label class="checkbox-label small">
                <input type="checkbox" required>
                I agree to the <a href="#">Terms and Conditions</a> and <a href="#">Privacy Policy</a>
            </label>
            <button class="button" type="submit">Create Account</button>
        </form>
    </div>
</section>
<?php require_once 'footer.php'; ?>