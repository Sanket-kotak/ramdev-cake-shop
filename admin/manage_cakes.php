<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
if(empty($_SESSION['is_admin'])){ header("Location: login.php"); exit; }

$cakes = $pdo->query("SELECT * FROM cakes ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Cakes</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
  <h3 class="mb-3">Manage Cakes</h3>
  <a href="add_cake.php" class="btn btn-success mb-3">+ Add Cake</a>
  <table class="table table-bordered">
    <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Image</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($cakes as $c): ?>
      <tr>
        <td><?=$c['id']?></td>
        <td><?=h($c['name'])?></td>
        <td>₹ <?=h($c['price'])?></td>
        <td><img src="../uploads/<?=h($c['image'])?>" width="60"></td>
        <td>
          <a href="edit_cake.php?id=<?=$c['id']?>" class="btn btn-sm btn-primary">Edit</a>
          <a href="delete_cake.php?id=<?=$c['id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this cake?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
