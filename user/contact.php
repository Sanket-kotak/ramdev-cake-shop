<?php include('../includes/config.php');
include('../includes/functions.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - Ramdev Cake Shop</title>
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
      <li class="nav-item"><a href="about.php" class="nav-link">About</a></li>
      <li class="nav-item"><a href="contact.php" class="nav-link active">Contact</a></li>
    </ul>
  </div>
</nav>

<section class="hero hero-contact text-center py-5 text-white">
  <div class="container">
    <h1 class="fw-bold mb-3">Get In Touch 🍰</h1>
    <p class="lead">We’d love to hear from you! Whether it’s feedback, custom cake requests, or just a hello — drop us a message.</p>
  </div>
</section>

<div class="container py-5">
  <div class="row">
    <div class="col-md-6">
      <h4 class="text-danger fw-bold mb-3">Send Us a Message</h4>
      <form method="post">
        <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
        <div class="mb-3"><label>Message</label><textarea name="message" rows="4" class="form-control" required></textarea></div>
        <button class="btn btn-primary px-4">Send Message</button>
      </form>
    </div>
    <div class="col-md-6">
      <h4 class="text-danger fw-bold mb-3">Visit Us</h4>
      <p><b>Address:</b> Ramdev Cake Shop, Near College Road, Rajkot, Gujarat</p>
      <p><b>Phone:</b> +91 97372 32035</p>
      <p><b>Email:</b> contact@ramdevcakeshop.in</p>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3672.987847617969!2d70.802162174475!3d22.29299854647239!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959ca2fdfb96913%3A0x2f4fcb7c915d58d2!2sRajkot%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1731079000000" 
        width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
  </div>
</div>

<footer class="text-center py-3">
  &copy; <?=date('Y')?> Ramdev Cake Shop • Baked with ❤️
</footer>
</body>
</html>
