<?php
require 'includes/config.php';
include 'includes/header.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order = null;
if($id){
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->bind_param("i",$id); $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
}
?>
<?php if($order): ?>
  <h2>Order Placed</h2>
  <p>Thank you! Your order #<?php echo $order['id']; ?> is placed.</p>
  <p><a href="orders.php">View your orders</a></p>
<?php else: ?>
  <p>Order not found.</p>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>