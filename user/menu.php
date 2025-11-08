<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu - Ramdev Cake Shop</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-warning" href="index.php">Ramdev Cake Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Menu Section -->
<div class="container py-5">
  <h2 class="text-center mb-4 text-primary">🍰 Our Cakes Menu</h2>
  <div class="row g-4">
    <?php
    // Fetch all items
    $stmt = $pdo->query("SELECT * FROM items ORDER BY id DESC");
    foreach ($stmt as $cake) {
    ?>
      <div class="col-md-4">
        <div class="card shadow-lg border-0 h-100">
          <img src="../uploads/<?= htmlspecialchars($cake['image']) ?>" 
               alt="<?= htmlspecialchars($cake['name']) ?>" 
               class="card-img-top" 
               style="height:230px; object-fit:cover;">
          <div class="card-body text-center">
            <h5 class="card-title text-dark"><?= htmlspecialchars($cake['name']) ?></h5>
            <p class="text-muted small"><?= htmlspecialchars($cake['description']) ?></p>
            <p class="fw-bold text-success mb-2">₹ <?= number_format($cake['price'], 2) ?></p>
            <!-- ✅ Fixed Add to Cart button -->
            <a href="cart.php?add=<?= $cake['id'] ?>" class="btn btn-success w-100">
              🛒 Add to Cart
            </a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
  &copy; <?= date('Y') ?> <span class="text-warning">Ramdev Cake Shop</span> | All Rights Reserved
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
