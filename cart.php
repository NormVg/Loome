<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$products = json_decode(file_get_contents('db/products.json'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $productId = (int)$_POST['product_id'];
    
    if ($action === 'add') {
        $quantity = (int)$_POST['quantity'];
        
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = ['quantity' => $quantity];
        }
        
        header('Location: cart.php');
        exit;
    }
    
    if ($action === 'update') {
        $quantity = (int)$_POST['quantity'];
        
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            $_SESSION['cart'][$productId]['quantity'] = $quantity;
        }
        
        header('Location: cart.php');
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $productId = (int)$_GET['id'];
    unset($_SESSION['cart'][$productId]);
    header('Location: cart.php');
    exit;
}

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
    <title>Shopping Cart - Loome</title>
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
        <h1 class="section-title">Shopping Cart</h1>
        
        <?php if (empty($cartItems)): ?>
            <div class="empty-cart">
                <h2>Your cart is empty</h2>
                <p>Add some items to get started!</p>
                <a href="shop.php" class="btn">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart">
                <?php foreach ($cartItems as $cartItem): ?>
                    <div class="cart-item">
                        <img src="images/<?php echo $cartItem['product']['image']; ?>" alt="<?php echo $cartItem['product']['name']; ?>" class="cart-item-image">
                        <div class="cart-item-info">
                            <h3 class="cart-item-name"><?php echo $cartItem['product']['name']; ?></h3>
                            <p class="cart-item-price">$<?php echo number_format($cartItem['product']['price'], 2); ?></p>
                        </div>
                        <div class="cart-item-quantity">
                            <input type="number" 
                                   class="quantity-input" 
                                   data-product-id="<?php echo $cartItem['product']['id']; ?>"
                                   value="<?php echo $cartItem['quantity']; ?>" 
                                   min="1" 
                                   max="<?php echo $cartItem['product']['stock']; ?>">
                        </div>
                        <div style="text-align: right;">
                            <p style="font-weight: bold; color: #e74c3c;">
                                $<?php echo number_format($cartItem['product']['price'] * $cartItem['quantity'], 2); ?>
                            </p>
                            <a href="cart.php?action=remove&id=<?php echo $cartItem['product']['id']; ?>" 
                               style="color: #e74c3c; text-decoration: none; font-size: 0.9rem;">Remove</a>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="cart-total">
                    <h3>Total: $<?php echo number_format($total, 2); ?></h3>
                    <a href="checkout.php" class="btn">Proceed to Checkout</a>
                </div>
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
