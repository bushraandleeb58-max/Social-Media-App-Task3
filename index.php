<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// --- SEARCH LOGIC ---
$search_query = "";
if (isset($_GET['search'])) {
    $search_query = mysqli_real_escape_string($conn, $_GET['search']);
    $sql = "SELECT posts.*, users.username FROM posts 
            JOIN users ON posts.user_id = users.id 
            WHERE posts.caption LIKE '%$search_query%' OR users.username LIKE '%$search_query%'
            ORDER BY posts.id DESC";
} else {
    $sql = "SELECT posts.*, users.username FROM posts 
            JOIN users ON posts.user_id = users.id 
            ORDER BY posts.id DESC";
}
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BUSHRA LUXE | Feed</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-content">
            <span class="logo">BUSHRA <span style="color:#0095f6;">LUXE</span></span>
            <div class="nav-links">
                <a href="profile.php?username=<?php echo $username; ?>" class="btn-profile">My Profile</a>
                <a href="upload.php" class="btn-post">Post Art</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="web-wrapper">
        
        <div class="search-container" style="margin: 30px 0; text-align: center;">
            <form action="index.php" method="GET">
                <input type="text" name="search" placeholder="Search art or artists..." 
                       value="<?php echo htmlspecialchars($search_query); ?>" 
                       style="padding: 12px 20px; width: 60%; border-radius: 25px; border: 1px solid #dbdbdb; outline: none;">
                <button type="submit" class="btn-profile" style="border:none; cursor:pointer; padding: 10px 20px;">Search</button>
            </form>
            <?php if($search_query != ""): ?>
                <p style="margin-top:10px;">Showing results for: <b><?php echo htmlspecialchars($search_query); ?></b> | <a href="index.php" style="color:#0095f6;">Clear</a></p>
            <?php endif; ?>
        </div>

        <div class="web-feed">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $post_id = $row['id'];
                    
                    // Get image path from post_images table
                    $img_query = mysqli_query($conn, "SELECT * FROM post_images WHERE post_id = $post_id");
                    $img = mysqli_fetch_assoc($img_query);

                    if ($img && file_exists($img['image_path'])) {
                        echo "<div class='web-card' style='background:white; border:1px solid #dbdbdb; border-radius:8px; margin-bottom:25px; overflow:hidden;'>";
                            
                            // Post Header (Username)
                            echo "<div style='padding:12px; font-weight:bold; border-bottom:1px solid #fafafa;'>";
                                echo "<a href='profile.php?username=".$row['username']."' style='text-decoration:none; color:#262626;'>@" . $row['username'] . "</a>";
                            echo "</div>";
                            
                            // Post Image
                            echo "<img src='" . $img['image_path'] . "' style='width:100%; display:block;'>";
                            
                            // Post Body (Caption & Likes & Delete)
                            echo "<div style='padding:15px;'>";
                                echo "<p style='margin-bottom:10px;'><b>" . $row['username'] . "</b> " . htmlspecialchars($row['caption']) . "</p>";

                                // --- LIKES & DELETE SECTION ---
                                $likes_res = mysqli_query($conn, "SELECT * FROM likes WHERE post_id = $post_id");
                                $likes_count = mysqli_num_rows($likes_res);

                                echo "<div style='display:flex; justify-content:space-between; align-items:center; margin: 15px 0;'>";
                                    echo "<div>";
                                        echo "<a href='like.php?post_id=$post_id' style='text-decoration:none; font-size:20px;'>❤️</a> ";
                                        echo "<span style='font-weight:bold;'>$likes_count Likes</span>";
                                    echo "</div>";

                                
                                    if ($row['user_id'] == $current_user_id) {
                                        echo "<a href='delete_post.php?id=$post_id' 
                                                 style='color:#ed4956; text-decoration:none; font-size:13px; font-weight:bold;' 
                                                 onclick='return confirm(\"Waqai delete karna chahti hain?\")'>
                                                 Delete Post
                                              </a>";
                                    }
                                echo "</div>";

                                // Post Date
                                echo "<div style='color:#8e8e8e; font-size:12px;'>Posted on: " . date('M d, Y', strtotime($row['created_at'])) . "</div>";
                            echo "</div>"; 
                        echo "</div>"; 
                    }
                }
            } else {
                echo "<div style='text-align:center; padding:50px;'>";
                echo "<h3>No posts found matching your search.</h3>";
                echo "<a href='index.php' style='color:#0095f6;'>Back to Home</a>";
                echo "</div>";
            }
            ?>
        </div>
    </div>

</body>
</html>