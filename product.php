<?php
session_start();

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$products = json_decode(file_get_contents('db/products.json'), true);
$product = null;

foreach ($products as $p) {
    if ($p['id'] === $productId) {
        $product = $p;
        break;
    }
}

if (!$product) {
    header('Location: shop.php');
    exit;
}

$cartCount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - Loome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="container">
            <a href="index.php" class="logo">Loome</a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="orders.php">Orders</a></li>
            </ul>
            <a href="cart.php" class="cart-icon">
                Cart
                <?php if ($cartCount > 0): ?>
                    <span class="cart-count" id="cart-count"><?php echo $cartCount; ?></span>
                <?php endif; ?>
            </a>
        </nav>
    </header>

    <section class="container">
        <div class="product-detail">
            <img src="images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-detail-image">
            <div class="product-detail-info">
                <h1><?php echo $product['name']; ?></h1>
                <p class="product-detail-price">$<?php echo number_format($product['price'], 2); ?></p>
                <p class="product-detail-description"><?php echo $product['description']; ?></p>
                
                <div class="quantity-selector">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                </div>
                
                <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn">Add to Cart</button>
                
                <p style="margin-top: 1rem; color: #666;">
                    <strong>Stock:</strong> <?php echo $product['stock']; ?> available
                </p>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2025 Loome. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
