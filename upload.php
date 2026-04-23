<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'db.php';

if (isset($_POST['submit'])) {
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);
    $u_id = $_SESSION['user_id'];
    
    $sql = "INSERT INTO posts (user_id, caption) VALUES ('$u_id', '$caption')";
    if (mysqli_query($conn, $sql)) {
        $post_id = mysqli_insert_id($conn);
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $target = "uploads/" . time() . "_" . $_FILES['images']['name'][$key];
            if (move_uploaded_file($tmp_name, $target)) {
                mysqli_query($conn, "INSERT INTO post_images (post_id, image_path) VALUES ($post_id, '$target')");
            }
        }
        header("location: index.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="upload-container">
        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <h2>Post Something, <?php echo $_SESSION['username']; ?>!</h2>
            <input type="file" name="images[]" multiple required>
            <textarea name="caption" placeholder="Write a caption..."></textarea>
            <button type="submit" name="submit">Post Now</button>
            <a href="index.php">Back to Feed</a>
        </form>
    </div>
</body>
</html>