<?php
require 'includes/config.php';
include 'includes/header.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
if($res->num_rows==0){
  echo "<p>Product not found.</p>";
  include 'includes/footer.php';
  exit;
}
$product = $res->fetch_assoc();
?>
<div class="product-detail">
  <?php if(!empty($product['image']) && file_exists(__DIR__.'/assets/uploads/'.$product['image'])): ?>
    <img src="/ecommerce_project/assets/uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="">
  <?php else: ?>
    <div class="no-image">No Image</div>
  <?php endif; ?>
  <h2><?php echo htmlspecialchars($product['name']); ?></h2>
  <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
  <p class="price">₹ <?php echo number_format($product['price'],2); ?></p>
  <form method="post" action="/ecommerce_project/add_to_cart.php">
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
    <label>Qty: <input type="number" name="qty" value="1" min="1"></label>
    <button type="submit">Add to cart</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>