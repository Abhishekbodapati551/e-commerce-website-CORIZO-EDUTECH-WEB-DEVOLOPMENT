<?php
require '../includes/config.php';
if(!isset($_SESSION['is_admin'])){ header('Location: login.php'); exit; }
include '../includes/header.php';
?>
<h2>Admin Dashboard</h2>
<p><a href="add_product.php">Add Product</a> | <a href="view_products.php">View Products</a> | <a href="view_customers.php">View Customers</a> | <a href="view_orders.php">View Orders</a> | <a href="logout.php">Logout</a></p>
<?php include '../includes/footer.php'; ?>