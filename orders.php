<?php
session_start();

$orders = json_decode(file_get_contents('db/orders.json'), true);
$orders = array_reverse($orders);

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
    <title>Orders - Loome</title>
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
        <h1 class="section-title">Order History</h1>
        
        <?php if (empty($orders)): ?>
            <div class="empty-cart">
                <h2>No orders found</h2>
                <p>You haven't placed any orders yet.</p>
                <a href="shop.php" class="btn">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <div class="order-item">
                        <div class="order-header">
                            <span class="order-id"><?php echo $order['id']; ?></span>
                            <span class="order-date"><?php echo date('M j, Y g:i A', strtotime($order['date'])); ?></span>
                        </div>
                        
                        <div class="order-total">
                            Total: $<?php echo number_format($order['total'], 2); ?>
                        </div>
                        
                        <div class="order-items">
                            <?php foreach ($order['items'] as $item): ?>
                                <div class="order-item-detail">
                                    <span><?php echo $item['product']['name']; ?> x<?php echo $item['quantity']; ?></span>
                                    <span>$<?php echo number_format($item['product']['price'] * $item['quantity'], 2); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #e8e8e8;">
                            <strong>Status:</strong> <span style="color: #e74c3c;"><?php echo ucfirst($order['status']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2025 Loome. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
