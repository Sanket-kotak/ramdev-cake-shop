<?php
$session_lifetime = 1800;
session_set_cookie_params($session_lifetime);
session_start();

if (isset($_SESSION['last_activity']) && (time()-$_SESSION['last_activity']>$session_lifetime)) {
    session_unset(); session_destroy(); session_start();
}
$_SESSION['last_activity']=time();

try {
    $pdo=new PDO("mysql:host=localhost;dbname=cake_shop;charset=utf8mb4","root","");
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("DB Error: ".$e->getMessage());
}
?>
