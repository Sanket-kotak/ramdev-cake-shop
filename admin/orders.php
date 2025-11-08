<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
if(empty($_SESSION['is_admin'])){ header("Location: login.php"); exit; }

$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Orders - Ramdev Cake Shop</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/style.css">

</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Admin Panel</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a href="manage_cakes.php" class="nav-link">Cakes</a></li>
      <li class="nav-item"><a href="orders.php" class="nav-link active">Orders</a></li>
      <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
    </ul>
  </div>
</nav>

<div class="container py-4">
  <h3 class="mb-3">Customer Orders</h3>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Date</th>
        <th>Customer</th>
        <th>Total (₹)</th>
        <th>Status</th>
        <th>Payment</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach($orders as $o): ?>
      <tr>
        <td>#<?=$o['id']?></td>
        <td><?=$o['created_at']?></td>
        <td><?=h($o['fullname'])?><br><small><?=h($o['email'])?></small></td>
        <td>₹ <?=number_format($o['total_amount'],2)?></td>
        <td>
          <span class="badge bg-<?=
            ['Pending'=>'warning','Processing'=>'info','Delivered'=>'success','Cancelled'=>'secondary'][$o['status']]
            ?? 'light' ?>">
            <?=$o['status']?>
          </span>
        </td>
        <td><?=$o['payment_method']?></td>
        <td>
          <a href="order_view.php?id=<?=$o['id']?>" class="btn btn-sm btn-primary">View</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
