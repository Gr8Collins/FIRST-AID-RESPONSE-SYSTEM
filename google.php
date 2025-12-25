

<?php
// save_location.php

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the location and details from the form
    $location = $_POST['location'] ?? '';
    $details = $_POST['details'] ?? '';

    // Validate the input
    if (!empty($location)) {
        // Save the data to a file (or database)
        $data = [
            'location' => $location,
            'details' => $details,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        // Save to a file (e.g., locations.json)
        $file = 'locations.json';
        $currentData = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
        $currentData[] = $data;
        file_put_contents($file, json_encode($currentData, JSON_PRETTY_PRINT));

        // Respond to the user
        echo "Location saved successfully!";
    } else {
        echo "Please enter a valid location.";
    }
} else {
    echo "Invalid request.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Share Your Location</title>
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places"></script>
    <style>
        #map {
            height: 300px;
            width: 100%;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h1>Share Your Location</h1>
    <form id="locationForm" action="save_location.php" method="POST">
        <label for="location">Enter your location:</label>
        <input type="text" id="location" name="location" placeholder="Type your location" required>
        <label for="details">Additional details:</label>
        <textarea id="details" name="details" placeholder="Enter additional details"></textarea>
        <button type="submit">Submit</button>
    </form>
    <div id="map"></div>

    <script>
        // Initialize Google Places Autocomplete
        function initAutocomplete() {
            const input = document.getElementById('location');
            const autocomplete = new google.maps.places.Autocomplete(input);
        }
        google.maps.event.addDomListener(window, 'load', initAutocomplete);
    </script>



</body>
</html>