<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

function sanitize($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function getProducts($pdo, $search = '', $category = '', $sort = '') {
    $query = 'SELECT * FROM products WHERE 1=1';
    $params = [];

    if ($search !== '') {
        $query .= ' AND (name LIKE :search OR category LIKE :search OR description LIKE :search)';
        $params[':search'] = "%$search%";
    }
    if ($category !== '') {
        $query .= ' AND category = :category';
        $params[':category'] = $category;
    }
    if ($sort === 'price_asc') {
        $query .= ' ORDER BY price ASC';
    } elseif ($sort === 'price_desc') {
        $query .= ' ORDER BY price DESC';
    } else {
        $query .= ' ORDER BY id ASC';
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductById($pdo, $id) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function loginUser($pdo, $email, $password) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']];
        return true;
    }
    return false;
}

function getCartItems($pdo) {
    $items = [];
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $productId => $quantity) {
            $product = getProductById($pdo, $productId);
            if ($product) {
                $product['quantity'] = $quantity;
                $product['subtotal'] = $product['price'] * $quantity;
                $items[] = $product;
            }
        }
    }
    return $items;
}

function getCartTotal($pdo) {
    $items = getCartItems($pdo);
    return array_reduce($items, fn($sum, $item) => $sum + $item['subtotal'], 0);
}

function addToCart($productId, $quantity = 1) {
    $productId = (int)$productId;
    if ($productId <= 0) return;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $quantity;
}

function updateCartItem($productId, $quantity) {
    $productId = (int)$productId;
    $quantity = max(0, (int)$quantity);
    if (!isset($_SESSION['cart'][$productId])) {
        return;
    }
    if ($quantity === 0) {
        unset($_SESSION['cart'][$productId]);
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

function getUserName() {
    return $_SESSION['user']['name'] ?? null;
}
?>