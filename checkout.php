<?php
require 'includes/config.php';
if(!isset($_SESSION['user_id'])){
    header('Location: login.php?redirect=checkout.php'); exit;
}
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if(empty($cart)){
    header('Location: cart.php'); exit;
}
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $conn->real_escape_string($_POST['name']);
    $address = $conn->real_escape_string($_POST['address']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $payment = 'Cash on Delivery';
    $total = 0;
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $res = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = [];
    while($r = $res->fetch_assoc()) { $products[$r['id']] = $r; $total += $r['price']*$cart[$r['id']]; }
    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (user_id,total,name,address,phone,payment_method,status,created_at) VALUES (?,?,?,?,?,?,?,NOW())");
    $uid = (int)$_SESSION['user_id'];
    $status = 'Pending';
    $stmt->bind_param("idsssss",$uid,$total,$name,$address,$phone,$payment,$status);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    // items
    $itstmt = $conn->prepare("INSERT INTO order_items (order_id,product_id,qty,price) VALUES (?,?,?,?)");
    foreach($cart as $pid => $qty){
        $price = $products[$pid]['price'];
        $itstmt->bind_param("iiid",$order_id,$pid,$qty,$price);
        $itstmt->execute();
    }
    unset($_SESSION['cart']);
    header('Location: order_success.php?id='.$order_id); exit;
}
include 'includes/header.php';
?>
<h2>Checkout</h2>
<form method="post" action="checkout.php">
  <label>Your name<input type="text" name="name" required></label>
  <label>Address<textarea name="address" required></textarea></label>
  <label>Phone<input type="text" name="phone" required></label>
  <p>Payment method: Cash on Delivery</p>
  <button type="submit">Place Order</button>
</form>
<?php include 'includes/footer.php'; ?>