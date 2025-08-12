<?php
// API URL
$url = "https://track.autonemogps.com/api/api.php?api=user&key=E7984A7D5F2566D56E35AB9D197F0859&cmd=OBJECT_GET_LOCATIONS,353549092235497";

// Initialize cURL session
$ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL verification (optional)
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // Set timeout
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

// Execute cURL request
$response = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
    curl_close($ch);
    exit;
}

// Close cURL session
curl_close($ch);

// Decode JSON response
$data = json_decode($response, true);

// Check if decoding was successful
if (json_last_error() !== JSON_ERROR_NONE) {
    die("Error decoding JSON response: " . json_last_error_msg());
}

// Display the response

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracker Map</title>
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
        #map { height: 500px; width: 100%; }
    </style>
</head>
<body>

    <h2>Tracker Location</h2>
    <div id="map"></div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Tracker Data
        let trackerData = {
            name: "Personal Tracker",
            lat: 23.78348,
            lng: 90.564569,
            speed: 0,
            battery: 3.73,
            gpsSignal: 7
        };

        // Initialize Map
        let map = L.map('map').setView([trackerData.lat, trackerData.lng], 15);

        // Add OpenStreetMap Layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Add Marker with Popup
        let marker = L.marker([trackerData.lat, trackerData.lng]).addTo(map)
            .bindPopup(`<b>${trackerData.name}</b><br>Speed: ${trackerData.speed} km/h<br>Battery: ${trackerData.battery}V<br>GPS Signal: ${trackerData.gpsSignal}`)
            .openPopup();
    </script>

</body>
    </html>

    
     
    
    
    
