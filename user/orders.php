<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$st=$pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$st->execute([$_SESSION['user_id']]);
$orders=$st->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>My Orders - Ramdev Cake Shop</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/style.css">

</head>
<body>
<div class="container py-4">
  <h3>My Orders</h3>
  <table class="table table-bordered">
    <thead><tr><th>ID</th><th>Date</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach($orders as $o): ?>
      <tr>
        <td>#<?=$o['id']?></td>
        <td><?=$o['created_at']?></td>
        <td>₹ <?=$o['total_amount']?></td>
        <td><?=$o['status']?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
        