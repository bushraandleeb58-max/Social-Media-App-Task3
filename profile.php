<?php
session_start();
include 'db.php';

// Check karein ke URL mein username hai ya nahi
if (isset($_GET['username'])) {
    $profile_user = mysqli_real_escape_string($conn, $_GET['username']);
    
    // Database se user ka data nikalna
    $res = mysqli_query($conn, "SELECT * FROM users WHERE username = '$profile_user'");
    $user = mysqli_fetch_assoc($res); 

    if (!$user) {
        die("<h2 style='text-align:center; margin-top:50px;'>User not found!</h2>");
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($user['username']); ?> | Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-content">
            <span class="logo">BUSHRA <span style="color:#0095f6;">LUXE</span></span>
            <div class="nav-links">
                <a href="index.php" class="btn-post">Back to Feed</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="web-wrapper">
        <div class="profile-section">
            <div class="profile-avatar">
                <img src="uploads/<?php echo !empty($user['profile_pic']) ? $user['profile_pic'] : 'default_user.png'; ?>" alt="Profile">
            </div>
            <div class="profile-meta">
                <h2><?php echo htmlspecialchars($user['username']); ?></h2>
                
                <p class="user-bio">
                    <?php echo htmlspecialchars($user['bio'] ? $user['bio'] : 'Computer Science Student | Artist'); ?>
                </p>

                <?php if (isset($_SESSION['user_id']) && $user['id'] == $_SESSION['user_id']): ?>
                    <a href="edit_profile.php" class="btn-post" style="background: #efefef; color: #333; margin-top: 10px; display: inline-block; text-decoration: none; padding: 5px 12px; border-radius: 5px; font-size: 14px; border: 1px solid #dbdbdb;">
                        Edit Profile
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <hr style="border:0; border-top: 1px solid #eee; margin: 30px 0;">

        <h3 style="margin-bottom: 20px;">My Creations</h3>
        <div class="web-feed">
            <?php
            $uid = $user['id'];
            $posts = mysqli_query($conn, "SELECT * FROM posts WHERE user_id = $uid ORDER BY id DESC");

            if (mysqli_num_rows($posts) > 0) {
                while ($post = mysqli_fetch_assoc($posts)) {
                    $pid = $post['id'];
                    $img_res = mysqli_query($conn, "SELECT * FROM post_images WHERE post_id = $pid");
                    $img = mysqli_fetch_assoc($img_res);

                    if ($img && file_exists($img['image_path'])) {
                        echo "<article class='web-card'>";
                            echo "<div class='web-card-img'><img src='" . $img['image_path'] . "'></div>";
                            echo "<div class='web-card-content'><p class='web-caption'>" . htmlspecialchars($post['caption']) . "</p></div>";
                        echo "</article>";
                    }
                }
            } else {
                echo "<p style='color:#888;'>No posts shared yet.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>