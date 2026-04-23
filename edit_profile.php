<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user_data = mysqli_fetch_assoc($user_query);

if (isset($_POST['update_profile'])) {
    $new_bio = mysqli_real_escape_string($conn, $_POST['bio']);
    $profile_pic = $user_data['profile_pic']; // Purani pic default rakhein

    // Image Upload Logic
    if (!empty($_FILES['p_img']['name'])) {
        $target_dir = "uploads/";
        $file_name = time() . "_" . basename($_FILES["p_img"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["p_img"]["tmp_name"], $target_file)) {
            $profile_pic = $file_name;
        }
    }
    
    // Database Update
    $update = mysqli_query($conn, "UPDATE users SET bio = '$new_bio', profile_pic = '$profile_pic' WHERE id = $user_id");
    
    if ($update) {
        header("Location: profile.php?username=" . $_SESSION['username']);
        exit();
    } else {
        echo "Error updating profile.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile | Bushra Luxe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="web-wrapper">
        <div class="web-card" style="padding: 30px; max-width: 500px; margin: 50px auto; background: white; border-radius: 10px; border: 1px solid #ddd;">
            <h2 style="text-align: center;">Edit Profile</h2>
            <br>
            <form method="POST" enctype="multipart/form-data">
                
                <label><b>Change Profile Picture:</b></label><br>
                <input type="file" name="p_img" style="margin: 10px 0;">
                
                <br><br>
                <label><b>About You (Bio):</b></label>
                <textarea name="bio" placeholder="Write something about yourself..." style="width: 100%; height: 100px; margin: 10px 0; padding: 10px; border-radius: 5px; border: 1px solid #ddd;"><?php echo htmlspecialchars($user_data['bio']); ?></textarea>
                
                <button type="submit" name="update_profile" class="btn-post" style="width: 100%; border: none; cursor: pointer; background: #0095f6; color: white; padding: 10px; border-radius: 5px;">Save Changes</button>
                
                <br><br>
                <center><a href="profile.php?username=<?php echo $_SESSION['username']; ?>" style="text-decoration: none; color: #666; font-size: 14px;">Cancel & Go Back</a></center>
            </form>
        </div>
    </div>
</body>
</html>