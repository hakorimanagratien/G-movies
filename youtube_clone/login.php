<?php include('includes/header.php'); ?>
<?php include('includes/db.php'); ?>

<h4 class="fw-bold mb-3">Login to Your Account</h4>

<form action="" method="POST" class="p-4 border rounded bg-light shadow-sm col-md-6">
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input type="text" name="username" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required>
  </div>

  <button type="submit" name="login" class="btn btn-danger">Login</button>
</form>

<?php
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: upload.php");
            exit;
        } else {
            echo "<div class='alert alert-danger mt-3'>❌ Wrong password!</div>";
        }
    } else {
        echo "<div class='alert alert-danger mt-3'>❌ User not found!</div>";
    }
}
?>

<?php include('includes/footer.php'); ?>
