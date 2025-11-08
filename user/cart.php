<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// For demo, static user_id until login system is used
$user_id = 1;

// Add to cart
if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];
    $cake = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $cake->execute([$id]);
    if ($c = $cake->fetch()) {
        // Check if already in cart
        $check = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND item_id = ?");
        $check->execute([$user_id, $id]);
        if ($check->rowCount() > 0) {
            // Increase quantity
            $pdo->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND item_id = ?")->execute([$user_id, $id]);
        } else {
            // Add new item
            $pdo->prepare("INSERT INTO cart (user_id, item_id, quantity) VALUES (?, ?, 1)")->execute([$user_id, $id]);
        }
    }
    header("Location: cart.php");
    exit;
}

// Remove from cart
if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    $pdo->prepare("DELETE FROM cart WHERE id = ?")->execute([$id]);
    header("Location: cart.php");
    exit;
}

// Fetch cart items
$stmt = $pdo->prepare("
    SELECT cart.id as cart_id, items.name, items.price, items.image, cart.quantity
    FROM cart 
    JOIN items ON cart.item_id = items.id
    WHERE cart.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart - Ramdev Cake Shop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container py-4">
    <h2 class="text-center mb-4">🛒 My Cart</h2>

    <?php if (count($cart_items) > 0): ?>
    <table class="table table-bordered table-hover text-center">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Item</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $grand_total = 0;
        foreach ($cart_items as $item):
            $subtotal = $item['price'] * $item['quantity'];
            $grand_total += $subtotal;
        ?>
        <tr>
            <td><img src="../uploads/<?= htmlspecialchars($item['image']) ?>" width="80"></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td>₹ <?= number_format($item['price'], 2) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>₹ <?= number_format($subtotal, 2) ?></td>
            <td><a href="?remove=<?= $item['cart_id'] ?>" class="btn btn-sm btn-danger">Remove</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-end"><b>Grand Total:</b></td>
                <td colspan="2"><b>₹ <?= number_format($grand_total, 2) ?></b></td>
            </tr>
        </tfoot>
    </table>
    <div class="text-end">
        <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
        <a href="menu.php" class="btn btn-secondary">Continue Shopping</a>
    </div>
    <?php else: ?>
    <div class="alert alert-info text-center">
        Your cart is empty 😔 <a href="menu.php" class="alert-link">Shop Now</a>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
