<?php include('../includes/config.php');
include('../includes/functions.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ramdev Cake Shop</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Ramdev Cake Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="index.php" class="nav-link active">Home</a></li>
        <li class="nav-item"><a href="menu.php" class="nav-link">Menu</a></li>
        <li class="nav-item"><a href="about.php" class="nav-link">About</a></li>
        <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
        <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- 🍰 HERO BANNER -->
<section class="hero-banner d-flex align-items-center text-center text-white">
  <div class="container">
    <h1 class="display-4 fw-bold mb-3 animate-text">Sweetness Delivered Fresh Daily!</h1>
    <p class="lead mb-4">From birthday cakes to festive treats – made with love &amp; premium ingredients.</p>
    <a href="menu.php" class="btn btn-lg btn-primary rounded-pill px-4 py-2">Shop Now 🍰</a>
  </div>
</section>

<!-- 🧁 FEATURED CAKES -->
<div class="container py-5">
  <h3 class="text-center mb-4">Our Latest Creations</h3>
  <div class="row">
    <?php
    $stmt = $pdo->query("SELECT * FROM cakes ORDER BY id DESC LIMIT 3");
    while($cake = $stmt->fetch()):
    ?>
      <div class="col-md-4">
        <div class="card mb-4">
          <img src="uploads/<?=h($cake['image'])?>" class="card-img-top" style="height:230px;object-fit:cover;">
          <div class="card-body text-center">
            <h5><?=h($cake['name'])?></h5>
            <p class="text-muted small"><?=substr(h($cake['description']),0,80)?>...</p>
            <p class="fw-bold text-danger fs-5 mb-2">₹ <?=h($cake['price'])?></p>
            <a href="cart.php?add=<?=$cake['id']?>" class="btn btn-sm btn-success">Add to Cart</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<footer class="text-center py-3">
  &copy; <?=date('Y')?> Ramdev Cake Shop • Baked with ❤️
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
