<?php
require 'includes/config.php';
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
include 'includes/header.php';
$uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i",$uid); $stmt->execute(); $res = $stmt->get_result();
?>
<h2>My Orders</h2>
<?php if($res->num_rows==0): ?>
  <p>No orders yet.</p>
<?php else: ?>
  <table class="orders">
    <thead><tr><th>Order #</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
    <?php while($o = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $o['id']; ?></td>
        <td>₹ <?php echo number_format($o['total'],2); ?></td>
        <td><?php echo htmlspecialchars($o['status']); ?></td>
        <td><?php echo $o['created_at']; ?></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>