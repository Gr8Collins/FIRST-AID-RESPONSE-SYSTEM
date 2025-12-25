<?php
require 'db_connection.php';

if (!$con) {
    die("Server connection failed: " . mysqli_connect_error());
}

// SQL to create table
$sql = "CREATE TABLE IF NOT EXISTS ailment_tab (
    ailment_id INT PRIMARY KEY AUTO_INCREMENT,
    ailment_name VARCHAR(100) NOT NULL,
    symptoms TEXT NOT NULL,
    treatment TEXT NOT NULL,
    severity ENUM('mild', 'moderate', 'severe') NOT NULL
)";

if (mysqli_query($con, $sql)) {
    echo "Table ailment_tab created successfully<br>";
} else {
    echo "Error creating table: " . mysqli_error($con) . "<br>";
}

mysqli_close($con);
?>
