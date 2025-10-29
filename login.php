<?php
session_start();
require_once("settings.php");

$dbconn = @mysqli_connect($host,$user,$pwd,$sql_db);

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$query = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($dbconn, $query);
$user = mysqli_fetch_assoc($result);

if ($user) {
  $_SESSION['username'] = $user['username'];
  header("Location: profile.php");
  exit();
} else {
  echo "❌ Incorrect username or password.";
}
?>