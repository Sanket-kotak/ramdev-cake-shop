<?php include('../includes/config.php');
include('../includes/functions.php');
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us - Ramdev Cake Shop</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php">Ramdev Cake Shop</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
      <li class="nav-item"><a href="menu.php" class="nav-link">Menu</a></li>
      <li class="nav-item"><a href="about.php" class="nav-link active">About</a></li>
      <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
    </ul>
  </div>
</nav>

<section class="hero hero-about text-center py-5">
  <div class="container">
    <h1 class="fw-bold text-danger mb-3">About Ramdev Cake Shop</h1>
    <p class="lead text-muted mb-4">Baking happiness since 2010 – where every slice tells a story.</p>
  </div>
</section>

<div class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-6">
      <img src="https://images.unsplash.com/photo-1608198093002-ad4e005484d9?auto=format&fit=crop&w=1200&q=80" class="img-fluid rounded-3 shadow-sm" alt="Cakes">
    </div>
    <div class="col-md-6">
      <h3 class="fw-bold text-danger mb-3">Our Story 🍰</h3>
      <p>At <b>Ramdev Cake Shop</b>, we believe in spreading joy through the art of baking. What began as a small family bakery in 2010 has now become one of the most loved cake destinations in town. We specialize in custom cakes, pastries, and desserts crafted with love and the finest ingredients.</p>
      <p>Our chefs blend creativity and passion to make every cake not just a dessert, but a celebration in itself. Whether it’s a birthday, wedding, or a random Tuesday craving — we’ve got something sweet for you!</p>
      <h5 class="text-danger mt-4">🥇 Why Choose Us</h5>
      <ul>
        <li>Freshly baked every day</li>
        <li>Custom designs & flavors</li>
        <li>Affordable pricing</li>
        <li>Delivered with love ❤️</li>
      </ul>
    </div>
  </div>
</div>

<footer class="text-center py-3">
  &copy; <?=date('Y')?> Ramdev Cake Shop • Crafted with ❤️
</footer>
</body>
</html>
