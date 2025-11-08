<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
if(empty($_SESSION['is_admin'])){ header("Location: login.php"); exit; }

$id = $_GET['id'] ?? 0;
$st=$pdo->prepare("SELECT * FROM cakes WHERE id=?");
$st->execute([$id]);
$cake=$st->fetch();

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=$_POST['name'];
  $desc=$_POST['description'];
  $price=$_POST['price'];
  $newimg=$cake['image'];
  if(!empty($_FILES['image']['name'])){
    $newimg=time().'_'.basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'],'../uploads/'.$newimg);
  }
  $pdo->prepare("UPDATE cakes SET name=?,description=?,price=?,image=? WHERE id=?")
      ->execute([$name,$desc,$price,$newimg,$id]);
  header("Location: manage_cakes.php"); exit;
}
?>
<!DOCTYPE html><html><head><title>Edit Cake</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/style.css">

</head><body><div class="container py-4">
<h3>Edit Cake</h3>
<form method="post" enctype="multipart/form-data">
  <div class="mb-3"><label>Name</label><input name="name" class="form-control" value="<?=h($cake['name'])?>" required></div>
  <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"><?=h($cake['description'])?></textarea></div>
  <div class="mb-3"><label>Price</label><input name="price" class="form-control" value="<?=h($cake['price'])?>" required></div>
  <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"><br>
    <img src="../uploads/<?=h($cake['image'])?>" width="100"></div>
  <button class="btn btn-primary">Save Changes</button>
</form>
</div></body></html>
