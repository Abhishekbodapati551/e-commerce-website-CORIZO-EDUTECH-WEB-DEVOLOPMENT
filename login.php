<?php
require '../includes/config.php';
$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->bind_param("s",$username); $stmt->execute(); $res = $stmt->get_result();
    if($res->num_rows==1){
        $a = $res->fetch_assoc();
        // admin password stored as SHA2 in SQL seed; compare with SHA256
        if(hash('sha256', $password) === $a['password']){
            $_SESSION['is_admin'] = true;
            header('Location: dashboard.php'); exit;
        } else $err = 'Invalid credentials';
    } else $err = 'Invalid credentials';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Login</title><link rel="stylesheet" href="/ecommerce_project/css/style.css"></head><body>
<div class="container"><h2>Admin Login</h2>
<?php if($err) echo '<p class="error>'.htmlspecialchars($err).'</p>'; ?>
<form method="post" action="login.php">
  <label>Username<input type="text" name="username" required></label>
  <label>Password<input type="password" name="password" required></label>
  <button type="submit">Login</button>
</form>
</div>
</body></html>