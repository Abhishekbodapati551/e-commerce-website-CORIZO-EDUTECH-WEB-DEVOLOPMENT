<?php
require 'includes/config.php';
$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email';
    if(strlen($password) < 6) $errors[] = 'Password must be >= 6 chars';
    if(empty($errors)){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name,email,password,created_at) VALUES (?,?,?,NOW())");
        $stmt->bind_param("sss",$name,$email,$hash);
        if($stmt->execute()){
            header('Location: login.php'); exit;
        } else {
            $errors[] = 'Could not register — email might exist.';
        }
    }
}
include 'includes/header.php';
?>
<h2>Register</h2>
<?php if($errors) foreach($errors as $e) echo '<p class="error>'.htmlspecialchars($e).'</p>'; ?>
<form method="post" action="register.php">
  <label>Name<input type="text" name="name" required></label>
  <label>Email<input type="email" name="email" required></label>
  <label>Password<input type="password" name="password" required></label>
  <button type="submit">Register</button>
</form>
<?php include 'includes/footer.php'; ?>