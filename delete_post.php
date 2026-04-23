<?php
session_start();
include 'db.php';

if (isset($_GET['id'])) {
    $post_id = $_GET['id'];
    
    
    mysqli_query($conn, "DELETE FROM likes WHERE post_id = $post_id");
    

    mysqli_query($conn, "DELETE FROM post_images WHERE post_id = $post_id");
    
    
    mysqli_query($conn, "DELETE FROM posts WHERE id = $post_id");
}

header("Location: admin.php"); 
exit();
?>