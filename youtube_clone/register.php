<?php include('includes/header.php'); ?>
<?php include('includes/db.php'); ?>

<h4 class="fw-bold mb-3">Create Account</h4>

<form action="" method="POST" class="p-4 border rounded bg-light shadow-sm col-md-6">
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input type="text" name="username" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required>
  </div>

  <button type="submit" name="register" class="btn btn-danger">Register</button>
</form>

<?php
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success mt-3'>✅ Account created! <a href='login.php'>Login here</a></div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>❌ Username already exists!</div>";
    }
}
?>
<?php include('includes/footer.php'); ?>
