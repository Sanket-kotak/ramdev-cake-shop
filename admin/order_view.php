<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
if(empty($_SESSION['is_admin'])){ header("Location: login.php"); exit; }

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if(!$order) { die("Order not found"); }

$itemsStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id=?");
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();

// Update status if form submitted
$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $status = $_POST['status'] ?? 'Pending';
  $pdo->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$status, $id]);
  $msg = "Order status updated!";
  $stmt->execute([$id]);
  $order = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>View Order #<?=$order['id']?> - Ramdev Cake Shop</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/style.css">

</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Admin Panel</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a href="orders.php" class="nav-link">Back to Orders</a></li>
    </ul>
  </div>
</nav>

<div class="container py-4">
  <h3>Order #<?=$order['id']?></h3>
  <?php if($msg): ?><div class="alert alert-success"><?=$msg?></div><?php endif; ?>

  <form method="post" class="mb-3" style="max-width:300px;">
    <div class="input-group">
      <select name="status" class="form-select">
        <?php foreach(['Pending','Processing','Delivered','Cancelled'] as $s): ?>
          <option value="<?=$s?>" <?=$order['status']===$s?'selected':''?>><?=$s?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-primary">Update</button>
    </div>
  </form>

  <div class="card mb-3">
    <div class="card-body">
      <h5>Customer Details</h5>
      <p>
        <b>Name:</b> <?=h($order['fullname'])?><br>
        <b>Email:</b> <?=h($order['email'])?><br>
        <b>Phone:</b> <?=h($order['phone'])?><br>
        <b>Address:</b> <?=nl2br(h($order['address']))?><br>
        <b>Payment:</b> <?=h($order['payment_method'])?><br>
        <b>Total:</b> ₹ <?=number_format($order['total_amount'],2)?><br>
      </p>
    </div>
  </div>

  <h5>Items</h5>
  <table class="table table-bordered bg-white">
    <thead><tr><th>Cake</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
    <tbody>
      <?php foreach($items as $it): ?>
        <tr>
          <td><?=h($it['name'])?></td>
          <td><?=$it['quantity']?></td>
          <td>₹ <?=number_format($it['price'],2)?></td>
          <td>₹ <?=number_format($it['price'] * $it['quantity'],2)?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
