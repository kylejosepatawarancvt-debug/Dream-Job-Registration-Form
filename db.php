<?php
$host = "localhost";
$dbname = "dreamjob_db"; // your database name
$username = "root"; // default XAMPP user
$password = ""; // default is empty

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
