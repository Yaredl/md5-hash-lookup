<?php
// Copy this file to config.php and fill in your own database credentials.
// config.php is gitignored so your real credentials never get committed.

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "hash_cracker";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
