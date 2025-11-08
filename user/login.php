<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';

  $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
  $stmt->execute([$email]);
  $user = $stmt->fetch();

  if ($user && password_verify($pass, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    header("Location: index.php"); exit;
  } else {
    $msg = "Invalid email or password!";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - Ramdev Cake Shop</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/style.css">

</head>
<body class="bg-light">
<div class="container py-5" style="max-width:400px;">
  <div class="card p-4 shadow">
    <h3 class="text-center mb-3">Login</h3>
    <?php if($msg): ?><div class="alert alert-danger"><?=h($msg)?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3"><label>Email</label><input name="email" type="email" class="form-control" required></div>
      <div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control" required></div>
      <button class="btn btn-primary w-100">Login</button>
    </form>
    <p class="text-center mt-3">Don't have an account? <a href="register.php">Register</a></p>
  </div>
</div>
</body>
</html>
