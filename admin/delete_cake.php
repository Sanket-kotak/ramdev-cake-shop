<?php
require_once '../includes/config.php';
if(empty($_SESSION['is_admin'])){ header("Location: login.php"); exit; }
$id=$_GET['id']??0;
$pdo->prepare("DELETE FROM cakes WHERE id=?")->execute([$id]);
header("Location: manage_cakes.php");
exit;
?>
