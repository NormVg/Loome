<?php
session_start();

$products = json_decode(file_get_contents('db/products.json'), true);
$featuredProducts = array_slice($products, 0, 6);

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
    <title>Loome - Fashion Store</title>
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

    <section class="hero">
        <div class="container">
            <h1>Discover Your Style</h1>
            <p>Curated fashion pieces for the modern wardrobe</p>
            <a href="shop.php" class="btn">Shop Now</a>
        </div>
    </section>

    <section class="container">
        <h2 class="section-title">Featured Products</h2>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="product-card">
                    <img src="images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name"><?php echo $product['name']; ?></h3>
                        <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                        <p class="product-description"><?php echo $product['description']; ?></p>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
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
