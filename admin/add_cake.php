<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
if(empty($_SESSION['is_admin'])){ header("Location: login.php"); exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=$_POST['name'];
  $desc=$_POST['description'];
  $price=$_POST['price'];
  $img='';
  if(!empty($_FILES['image']['name'])){
    @mkdir('../uploads',0777,true);
    $img=time().'_'.basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'],'../uploads/'.$img);
  }
  $pdo->prepare("INSERT INTO cakes (name,description,price,image) VALUES (?,?,?,?)")
      ->execute([$name,$desc,$price,$img]);
  header("Location: manage_cakes.php"); exit;
}
?>
<!DOCTYPE html><html><head>
<title>Add Cake</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/style.css">

</head><body><div class="container py-4">
<h3>Add New Cake</h3>
<form method="post" enctype="multipart/form-data">
  <div class="mb-3"><label>Name</label><input name="name" class="form-control" required></div>
  <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
  <div class="mb-3"><label>Price</label><input name="price" class="form-control" required></div>
  <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
  <button class="btn btn-success">Add Cake</button>
</form>
</div></body></html>
