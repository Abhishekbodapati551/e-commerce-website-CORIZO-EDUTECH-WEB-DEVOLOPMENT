<?php
require 'includes/config.php';
include 'includes/header.php';
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$products = [];
$total = 0.00;
if(!empty($cart)){
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $res = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    while($row = $res->fetch_assoc()) $products[$row['id']] = $row;
}
?>
<h2>Your Cart</h2>
<?php if(empty($cart)): ?>
  <p>Your cart is empty.</p>
<?php else: ?>
  <form method="post" action="update_cart.php">
  <table class="cart-table">
    <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach($cart as $pid => $qty):
        $p = $products[$pid];
        $sub = $p['price'] * $qty;
        $total += $sub;
    ?>
      <tr>
        <td><?php echo htmlspecialchars($p['name']); ?></td>
        <td>₹ <?php echo number_format($p['price'],2); ?></td>
        <td><input type="number" name="qty[<?php echo $pid; ?>]" value="<?php echo $qty; ?>" min="1"></td>
        <td>₹ <?php echo number_format($sub,2); ?></td>
        <td><a href="remove_from_cart.php?id=<?php echo $pid; ?>">Remove</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <p class="total">Total: ₹ <?php echo number_format($total,2); ?></p>
  <p>
    <button type="submit">Update Cart</button>
    <a class="btn" href="checkout.php">Proceed to Checkout</a>
  </p>
  </form>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>