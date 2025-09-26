<?php
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

$products = json_decode(file_get_contents('db/products.json'), true);
$cartItems = [];
$total = 0;

foreach ($_SESSION['cart'] as $productId => $item) {
    foreach ($products as $product) {
        if ($product['id'] === $productId) {
            $cartItems[] = [
                'product' => $product,
                'quantity' => $item['quantity']
            ];
            $total += $product['price'] * $item['quantity'];
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $zip = trim($_POST['zip']);
    
    if ($name && $email && $address && $city && $zip) {
        $orderId = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
        
        $order = [
            'id' => $orderId,
            'customer_name' => $name,
            'customer_email' => $email,
            'customer_address' => $address,
            'customer_city' => $city,
            'customer_zip' => $zip,
            'items' => $cartItems,
            'total' => $total,
            'date' => date('Y-m-d H:i:s'),
            'status' => 'pending'
        ];
        
        $orders = json_decode(file_get_contents('db/orders.json'), true);
        $orders[] = $order;
        file_put_contents('db/orders.json', json_encode($orders, JSON_PRETTY_PRINT));
        
        $_SESSION['cart'] = [];
        $_SESSION['order_id'] = $orderId;
        
        header('Location: order_confirmation.php');
        exit;
    }
}

$cartCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $cartCount += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Loome</title>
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
        <h1 class="section-title">Checkout</h1>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
            <div class="checkout-form">
                <h2>Shipping Information</h2>
                <form id="checkout-form" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address *</label>
                        <textarea id="address" name="address" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="zip">ZIP Code *</label>
                        <input type="text" id="zip" name="zip" required>
                    </div>
                    
                    <button type="submit" class="btn">Place Order</button>
                </form>
            </div>
            
            <div class="cart">
                <h2>Order Summary</h2>
                <?php foreach ($cartItems as $cartItem): ?>
                    <div class="cart-item">
                        <img src="images/<?php echo $cartItem['product']['image']; ?>" alt="<?php echo $cartItem['product']['name']; ?>" class="cart-item-image">
                        <div class="cart-item-info">
                            <h3 class="cart-item-name"><?php echo $cartItem['product']['name']; ?></h3>
                            <p class="cart-item-price">$<?php echo number_format($cartItem['product']['price'], 2); ?></p>
                            <p>Quantity: <?php echo $cartItem['quantity']; ?></p>
                        </div>
                        <div style="text-align: right;">
                            <p style="font-weight: bold; color: #e74c3c;">
                                $<?php echo number_format($cartItem['product']['price'] * $cartItem['quantity'], 2); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="cart-total">
                    <h3>Total: $<?php echo number_format($total, 2); ?></h3>
                </div>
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
