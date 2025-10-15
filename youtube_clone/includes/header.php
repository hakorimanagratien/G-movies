<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyTube</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; }
    .navbar-brand { font-weight: bold; color: #dc3545 !important; }
    video { border-radius: 10px; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">gratien web</a>

    <form class="d-flex" action="search.php" method="get">
      <input class="form-control me-2" type="search" name="q" placeholder="Search videos..." aria-label="Search">
      <button class="btn btn-outline-light" type="submit">Search</button>
    </form>

    <div class="d-flex">
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="profile.php" class="btn btn-outline-light btn-sm me-2">My Videos</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-outline-light btn-sm me-2">Login</a>
        <a href="register.php" class="btn btn-danger btn-sm">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container mt-4">
