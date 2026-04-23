<?php
session_start();
include 'db.php';

if (isset($_GET['post_id']) && isset($_SESSION['user_id'])) {
    $post_id = $_GET['post_id'];
    $user_id = $_SESSION['user_id'];

    // Check if already liked
    $check = mysqli_query($conn, "SELECT * FROM likes WHERE user_id = $user_id AND post_id = $post_id");
    
    if (mysqli_num_rows($check) == 0) {
        // Like (Insert)
        mysqli_query($conn, "ASINSERT INTO likes (user_id, post_id) VALUES ($user_id, $post_id)");
    } else {
        // Unlike (Delete)
        mysqli_query($conn, "DELETE FROM likes WHERE user_id = $user_id AND post_id = $post_id");
    }
}
header("Location: " . $_SERVER['HTTP_REFERER']); // Wapis usi page par bhej dega
?>