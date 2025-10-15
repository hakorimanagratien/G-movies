<?php include('includes/header.php'); ?>
<?php include('includes/db.php'); ?>

<?php
$id = intval($_GET['id']);

// Increase views by 1 each time this page loads
$conn->query("UPDATE videos SET views = views + 1 WHERE id = $id");

$result = $conn->query("SELECT * FROM videos WHERE id=$id");
$video = $result->fetch_assoc();

if (!$video) {
    echo "<p>Video not found!</p>";
    include('includes/footer.php');
    exit;
}
?>

<div class="row">
  <div class="col-md-8">
    <video width="100%" controls autoplay>
      <source src="uploads/<?php echo $video['filename']; ?>" type="video/mp4">
    </video>
    <h4 class="mt-3"><?php echo htmlspecialchars($video['title']); ?></h4>
    <div class="d-flex align-items-center mb-3">
      <p class="text-muted small me-3 mb-0">
        👁 <?php echo $video['views']; ?> views
      </p>
      <form method="POST" action="" class="m-0">
        <button type="submit" name="like" class="btn btn-sm btn-outline-danger">
          ❤️ Like (<?php echo $video['likes']; ?>)
        </button>
      </form>
    </div>

    <?php
    // Handle like button
   

if (isset($_POST['like'])) {
    if (!isset($_SESSION['liked_videos'])) {
        $_SESSION['liked_videos'] = [];
    }

    if (!in_array($id, $_SESSION['liked_videos'])) {
        $conn->query("UPDATE videos SET likes = likes + 1 WHERE id = $id");
        $_SESSION['liked_videos'][] = $id;
    }

    echo "<meta http-equiv='refresh' content='0'>";
}

    ?>

    <p class="text-muted small">Uploaded on <?php echo date("F d, Y", strtotime($video['uploaded_at'])); ?></p>
  </div>

  <div class="col-md-4">
    <h6>More Videos</h6>
    <hr>
    <?php
    $more = $conn->query("SELECT * FROM videos WHERE id != $id ORDER BY uploaded_at DESC LIMIT 5");
    while ($v = $more->fetch_assoc()): ?>
      <a href="video.php?id=<?php echo $v['id']; ?>" class="text-decoration-none text-dark d-block mb-2">
        <div class="d-flex align-items-center">
          <img src="uploads/<?php echo pathinfo($v['filename'], PATHINFO_FILENAME); ?>.jpg"
               onerror="this.src='uploads/<?php echo $v['filename']; ?>';"
               class="rounded me-2" width="90">
          <span class="text-truncate"><?php echo htmlspecialchars($v['title']); ?></span>
        </div>
      </a>
    <?php endwhile; ?>
  </div>
</div>

<?php include('includes/footer.php'); ?>
