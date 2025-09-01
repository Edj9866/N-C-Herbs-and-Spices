<?php
$host = "localhost";
$user = "root"; // Change if your database has a different user
$password = "";
$dbname = "nc_herbsandspices"; // Change to your database name

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
