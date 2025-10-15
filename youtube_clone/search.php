<?php
include('includes/header.php');
include('includes/db.php');

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

echo "<h3>Search Results for: <span class='text-danger'>" . htmlspecialchars($q) . "</span></h3><hr>";

if ($q == '') {
    echo "<p>Please enter a search term.</p>";
} else {
    $stmt = $conn->prepare("SELECT * FROM videos WHERE title LIKE ? OR description LIKE ?");
    $searchTerm = "%$q%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<div class='row'>";
        while ($row = $result->fetch_assoc()) {
            echo "
            <div class='col-md-3 mb-4'>
              <div class='card'>
                <video width='100%' controls>
                    <source src='uploads/{$row['filename']}' type='video/mp4'>
                </video>
                <div class='card-body'>
                    <h6 class='card-title'>" . htmlspecialchars($row['title']) . "</h6>
                    <p class='card-text small text-muted'>" . htmlspecialchars($row['views']) . " views</p>
                </div>
              </div>
            </div>";
        }
        echo "</div>";
    } else {
        echo "<p>No videos found matching your search.</p>";
    }
}

include('includes/footer.php');
?>
