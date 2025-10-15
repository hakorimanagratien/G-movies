<?php include('includes/header.php'); ?>

<h4 class="mb-4 fw-bold">Latest Videos</h4>

<div class="row">
  <?php
  include('includes/db.php');
  $result = $conn->query("SELECT * FROM videos ORDER BY uploaded_at DESC");
  if ($result->num_rows == 0) {
      echo "<p>No videos uploaded yet.</p>";
  } else {
      while ($video = $result->fetch_assoc()):
          $thumb = "uploads/" . pathinfo($video['filename'], PATHINFO_FILENAME) . ".jpg";
          $thumbnail_exists = file_exists($thumb);
  ?>
    <div class="col-md-4 mb-4">
      <a href="video.php?id=<?php echo $video['id']; ?>" class="text-decoration-none text-dark">
        <div class="card video-card shadow-sm">
          <?php if ($thumbnail_exists): ?>
            <img src="<?php echo $thumb; ?>" class="card-img-top" alt="thumbnail">
          <?php else: ?>
            <video class="card-img-top" muted>
              <source src="uploads/<?php echo $video['filename']; ?>" type="video/mp4">
            </video>
          <?php endif; ?>
        <div class="card-body">
  <h6 class="card-title text-truncate"><?php echo htmlspecialchars($video['title']); ?></h6>
  <p class="text-muted small mb-1">
    👁 <?php echo $video['views']; ?> views • ❤️ <?php echo $video['likes']; ?> likes
  </p>
  <p class="text-muted small mb-0"><?php echo date("M d, Y", strtotime($video['uploaded_at'])); ?></p>

 
        </div>
        </div>
      </a>
    </div>
  <?php endwhile; } ?>
</div>

<?php include('includes/footer.php'); ?>
