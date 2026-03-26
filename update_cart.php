<?php
require 'includes/config.php';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['qty'])){
    foreach($_POST['qty'] as $pid => $q){
        $pid = (int)$pid;
        $q = max(1,(int)$q);
        if(isset($_SESSION['cart'][$pid])) $_SESSION['cart'][$pid] = $q;
    }
}
header('Location: cart.php'); exit;
?>