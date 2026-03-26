<?php
require '../includes/config.php';
if(!isset($_SESSION['is_admin'])){ header('Location: login.php'); exit; }
include '../includes/header.php';
$res = $conn->query("SELECT o.*, u.name as customer FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC");
?>
<h2>Orders</h2>
<table class="admin-table"><thead><tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead><tbody>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
  <td><?php echo $r['id']; ?></td>
  <td><?php echo htmlspecialchars($r['customer']); ?></td>
  <td>₹ <?php echo number_format($r['total'],2); ?></td>
  <td><?php echo htmlspecialchars($r['status']); ?></td>
  <td><?php echo $r['created_at']; ?></td>
</tr>
<?php endwhile; ?>
</tbody></table>
<?php include '../includes/footer.php'; ?>