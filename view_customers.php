<?php
require '../includes/config.php';
if(!isset($_SESSION['is_admin'])){ header('Location: login.php'); exit; }
include '../includes/header.php';
$res = $conn->query("SELECT id,name,email,created_at FROM users ORDER BY id DESC");
?>
<h2>Customers</h2>
<table class="admin-table"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Joined</th></tr></thead><tbody>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
  <td><?php echo $r['id']; ?></td>
  <td><?php echo htmlspecialchars($r['name']); ?></td>
  <td><?php echo htmlspecialchars($r['email']); ?></td>
  <td><?php echo $r['created_at']; ?></td>
</tr>
<?php endwhile; ?>
</tbody></table>
<?php include '../includes/footer.php'; ?>