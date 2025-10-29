<?php 
require_once "settings.php";
$dbconn = @mysqli_connect($host,$user,$pwd,$sql_db);
if($dbconn) {

    $query = "SELECT username, email FROM user";
    $result = mysqli_query($dbconn,$query);
    If($result) {

        while ($row = mysqli_fetch_assoc($result)) {
        echo "<p>";
        echo "Username: " . $row['username'] . "<br>";
        echo "Email: " . $row['email'];
        echo "</p>";
        echo "<p>";
        echo "<a href='update_profile.php?username=" . urlencode($row['username']) . "'><button>Edit email</button></a>";
        echo "</p>";
        }   

} else {
        echo "<p> No information </p>";
}

    mysqli_close($dbconn);

} else {
    echo "<p> Unable to connect to the db. </p>";
}

?>
