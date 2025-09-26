<?php
session_start();

$orderId = isset($_SESSION['order_id']) ? $_SESSION['order_id'] : null;

if (!$orderId) {
    header('Location: index.php');
    exit;
}

$orders = json_decode(file_get_contents('db/orders.json'), true);
$order = null;

foreach ($orders as $o) {
    if ($o['id'] === $orderId) {
        $order = $o;
        break;
    }
}

if (!$order) {
    header('Location: index.php');
    exit;
}

unset($_SESSION['order_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Loome</title>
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
        </nav>
    </header>

    <section class="container">
        <div class="alert alert-success">
            <h1>Order Confirmed!</h1>
            <p>Thank you for your purchase. Your order has been placed successfully.</p>
        </div>
        
        <div class="orders-list">
            <div class="order-header">
                <span class="order-id">Order ID: <?php echo $order['id']; ?></span>
                <span class="order-date"><?php echo date('M j, Y', strtotime($order['date'])); ?></span>
            </div>
            
            <div class="order-total">
                Total: $<?php echo number_format($order['total'], 2); ?>
            </div>
            
            <h3>Items Ordered:</h3>
            <div class="order-items">
                <?php foreach ($order['items'] as $item): ?>
                    <div class="order-item-detail">
                        <span><?php echo $item['product']['name']; ?> x<?php echo $item['quantity']; ?></span>
                        <span>$<?php echo number_format($item['product']['price'] * $item['quantity'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <h3>Shipping Address:</h3>
            <p>
                <?php echo $order['customer_name']; ?><br>
                <?php echo $order['customer_address']; ?><br>
                <?php echo $order['customer_city']; ?>, <?php echo $order['customer_zip']; ?>
            </p>
        </div>
        
        <div style="text-align: center; margin: 2rem 0;">
            <a href="index.php" class="btn">Continue Shopping</a>
            <a href="orders.php" class="btn btn-secondary">View All Orders</a>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2025 Loome. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
