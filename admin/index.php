<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
if(empty($_SESSION['is_admin'])){ header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard - Ramdev Cake Shop</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/style.css">

</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Admin Panel</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a href="manage_cakes.php" class="nav-link">Cakes</a></li>
      <li class="nav-item"><a href="orders.php" class="nav-link">Orders</a></li>
      <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
    </ul>
  </div>
</nav>
<div class="container py-4">
  <h3>Welcome, Admin!</h3>
  <p>Use the menu to manage cakes and view orders.</p>
</div>
</body>
</html>
