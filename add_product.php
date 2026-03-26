<?php
require '../includes/config.php';
if(!isset($_SESSION['is_admin'])){ header('Location: login.php'); exit; }
$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $price = (float)$_POST['price'];
    $image = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $fn = time()."_".preg_replace('/[^a-zA-Z0-9._-]/','',$_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../assets/uploads/' . $fn);
        $image = $fn;
    }
    $stmt = $conn->prepare("INSERT INTO products (name,description,price,image,created_at) VALUES (?,?,?,?,NOW())");
    $stmt->bind_param("ssds",$name,$desc,$price,$image);
    if($stmt->execute()) $msg = 'Product added';
    else $msg = 'Error adding product';
}
include '../includes/header.php';
?>
<h2>Add Product</h2>
<?php if($msg) echo '<p>'.htmlspecialchars($msg).'</p>'; ?>
<form method="post" action="add_product.php" enctype="multipart/form-data">
  <label>Name<input type="text" name="name" required></label>
  <label>Description<textarea name="description" required></textarea></label>
  <label>Price<input type="text" name="price" required></label>
  <label>Image<input type="file" name="image"></label>
  <button type="submit">Add</button>
</form>
<?php include '../includes/footer.php'; ?>