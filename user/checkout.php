<?php include('../includes/config.php');
include('../includes/functions.php');
?>
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
if(empty($_SESSION['cart'])){ header("Location: menu.php"); exit; }

$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $fullname=$_POST['fullname'];
  $email=$_POST['email'];
  $phone=$_POST['phone'];
  $address=$_POST['address'];
  $payment=$_POST['payment'];

  $subtotal=0;
  foreach($_SESSION['cart'] as $c){ $subtotal += $c['price']*$c['qty']; }

  $pdo->prepare("INSERT INTO orders (user_id,fullname,email,phone,address,payment_method,subtotal,total_amount)
  VALUES (?,?,?,?,?,?,?,?)")->execute([$_SESSION['user_id'],$fullname,$email,$phone,$address,$payment,$subtotal,$subtotal]);
  $oid=$pdo->lastInsertId();

  $item=$pdo->prepare("INSERT INTO order_items (order_id,cake_id,name,price,quantity) VALUES (?,?,?,?,?)");
  foreach($_SESSION['cart'] as $cid=>$c){
    $item->execute([$oid,$cid,$c['name'],$c['price'],$c['qty']]);
  }
  unset($_SESSION['cart']);
  $msg="Order placed successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Checkout - Ramdev Cake Shop</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/style.css">

</head>
<body>
<div class="container py-4">
  <h3>Checkout</h3>
  <?php if($msg): ?><div class="alert alert-success"><?=$msg?></div><?php endif; ?>
  <form method="post" style="max-width:500px;">
    <div class="mb-3"><label>Full Name</label><input name="fullname" class="form-control" required></div>
    <div class="mb-3"><label>Email</label><input name="email" type="email" class="form-control" required></div>
    <div class="mb-3"><label>Phone</label><input name="phone" class="form-control" required></div>
    <div class="mb-3"><label>Address</label><textarea name="address" class="form-control" required></textarea></div>
    <div class="mb-3"><label>Payment Method</label>
      <select name="payment" class="form-select"><option>COD</option><option>Online</option></select></div>
    <button class="btn btn-primary">Place Order</button>
  </form>
</div>
</body>
</html>
