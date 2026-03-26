<?php
require '../includes/config.php';
if(!isset($_SESSION['is_admin'])){ header('Location: login.php'); exit; }
include '../includes/header.php';
$res = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<h2>Products</h2>
<table class="admin-table"><thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Image</th></tr></thead><tbody>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
  <td><?php echo $r['id']; ?></td>
  <td><?php echo htmlspecialchars($r['name']); ?></td>
  <td>₹ <?php echo number_format($r['price'],2); ?></td>
  <td><?php if($r['image'] && file_exists(__DIR__.'/../assets/uploads/'.$r['image'])): ?><img src="/ecommerce_project/assets/uploads/<?php echo htmlspecialchars($r['image']); ?>" class="thumb"><?php else: ?>-<?php endif; ?></td>
</tr>
<?php endwhile; ?>
</tbody></table>
<?php include '../includes/footer.php'; ?>