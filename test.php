<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "biblioteka_gier";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connection established \n";
}
$_name = "wiedzmin";
$sql = "SELECT * FROM gry WHERE tytul COLLATE utf8mb4_unicode_ci LIKE '%$_name%'";
$result = $conn->query($sql);
echo $result->fetch_assoc()["tytul"];

?>
