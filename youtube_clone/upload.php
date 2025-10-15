<?php include('includes/header.php'); ?>
<?php include('includes/db.php'); ?>

<h4 class="fw-bold mb-3">Upload a New Video</h4>

<form action="" method="POST" enctype="multipart/form-data" class="p-4 border rounded bg-light shadow-sm">
  <div class="mb-3">
    <label class="form-label">Video Title</label>
    <input type="text" name="title" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Select Video</label>
    <input type="file" name="video" accept="video/*" class="form-control" id="videoInput" required>
  </div>

  <div class="mb-3" id="preview" style="display:none;">
    <label class="form-label">Preview:</label><br>
    <video id="videoPreview" width="300" controls></video>
  </div>

  <button type="submit" class="btn btn-danger">Upload</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if (!isset($_SESSION['user_id'])) {
      echo "<div class='alert alert-warning mt-3'>⚠️ You must be logged in to upload videos.</div>";
  } else {
      $user_id = $_SESSION['user_id'];
      $title = $_POST['title'];
      $file = $_FILES['video'];
      $filename = basename($file['name']);
      $target = "uploads/" . $filename;

      if (move_uploaded_file($file['tmp_name'], $target)) {
          $thumbnail = "uploads/" . pathinfo($filename, PATHINFO_FILENAME) . ".jpg";
          $ffmpeg = "ffmpeg -i $target -ss 00:00:01.000 -vframes 1 $thumbnail";
          shell_exec($ffmpeg);

          $stmt = $conn->prepare("INSERT INTO videos (user_id, title, filename) VALUES (?, ?, ?)");
          $stmt->bind_param("iss", $user_id, $title, $filename);
          $stmt->execute();

          echo "<div class='alert alert-success mt-3'>✅ Video uploaded successfully!</div>";
      } else {
          echo "<div class='alert alert-danger mt-3'>❌ Upload failed!</div>";
      }
  }
}

?>

<?php include('includes/footer.php'); ?>
