<?php
// save_location.php

// Database configuration
$host = 'localhost';
$dbname = 'your_database';
$username = 'your_username';
$password = 'your_password';

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the location and details from the form
    $location = $_POST['location'] ?? '';
    $details = $_POST['details'] ?? '';

    // Validate the input
    if (!empty($location)) {
        try {
            // Connect to the database
            $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Insert data into the database
            $stmt = $pdo->prepare("INSERT INTO locations (location, details, timestamp) VALUES (:location, :details, NOW())");
            $stmt->execute([
                ':location' => $location,
                ':details' => $details
            ]);

            echo "Location saved successfully!";
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Please enter a valid location.";
    }
} else {
    echo "Invalid request.";
}
?>