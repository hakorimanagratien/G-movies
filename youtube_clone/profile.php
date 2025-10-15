<?php
include('includes/db.php');
include('includes/header.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$stmt = $conn->prepare("SELECT * FROM videos WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="fw-bold text-danger">👤 <?php echo htmlspecialchars($username); ?>’s Videos</h3>
  <a href="upload.php" class="btn btn-danger">Upload New Video</a>
</div>

<?php if ($result->num_rows > 0): ?>
  <div class="row">
    <?php while ($video = $result->fetch_assoc()): ?>
      <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0">
          <video class="card-img-top" controls>
            <source src="uploads/<?php echo htmlspecialchars($video['filename']); ?>" type="video/mp4">
          </video>
          <div class="card-body">
            <h6 class="card-title fw-bold"><?php echo htmlspecialchars($video['title']); ?></h6>
            <small class="text-muted">
              Views: <?php echo $video['views']; ?> | Likes: <?php echo $video['likes']; ?>
            </small>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
<?php else: ?>
  <div class="alert alert-info">📭 You haven’t uploaded any videos yet.</div>
<?php endif; ?>

<?php include('includes/footer.php'); ?>
