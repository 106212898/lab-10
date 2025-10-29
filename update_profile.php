<?php
require_once "settings.php";
$dbconn = @mysqli_connect($host, $user, $pwd, $sql_db);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($dbconn, $_POST['username']);
    $email = mysqli_real_escape_string($dbconn, $_POST['email']);

    $query = "UPDATE user SET email='$email' WHERE username='$username'";

    if (mysqli_query($dbconn, $query)) {
        header("Location: profile.php");
        exit();
    } else {
        echo "<p>Update failed: " . mysqli_error($dbconn) . "</p>";
    }
} else {

    $username = isset($_GET['username']) ? htmlspecialchars($_GET['username']) : '';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head><meta charset="UTF-8"><title>Update Profile</title></head>
    <body>
        <h2>Update Profile</h2>
        <form method="post" action="update_profile.php">
            <input type="hidden" name="username" value="<?php echo $username; ?>">
            <p><label>Email: </label>
                <input type="email" name="email" required>
            </p>
            <p><input type="submit" value="Update"></p>
        </form>
    </body>
    </html>
    <?php
}
mysqli_close($dbconn);
?>




