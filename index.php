<?php
require 'includes/config.php';
include 'includes/header.php';

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<h2>Products</h2>
<div class="products">
<?php while($row = $result->fetch_assoc()): ?>
  <div class="product">
    <?php if(!empty($row['image']) && file_exists(__DIR__.'/assets/uploads/'.$row['image'])): ?>
      <img src="/ecommerce_project/assets/uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="">
    <?php else: ?>
      <div class="no-image">No Image</div>
    <?php endif; ?>
    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
    <p class="price">₹ <?php echo number_format($row['price'],2); ?></p>
    <p><a href="/ecommerce_project/product.php?id=<?php echo $row['id']; ?>">View</a></p>
  </div>
<?php endwhile; ?>
</div>
<?php include 'includes/footer.php'; ?>