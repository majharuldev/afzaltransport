<?php
    include('include/header.php');
?>

<?php
// API URL
$url = "https://track.autonemogps.com/api/api.php?api=user&key=E7984A7D5F2566D56E35AB9D197F0859&cmd=OBJECT_GET_LOCATIONS,353549092235497";

// Initialize cURL session
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL verification

// Execute request and get response
$response = curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    $trackerData = ["error" => curl_error($ch)];
} else {
    $trackerData = json_decode($response, true);
}

// Close cURL session
curl_close($ch);
?>

<style>
    #map { height: 500px; width: 100%; }
</style>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tracking</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Tracking</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card card-solid">
            <div class="row">
                <div id="map"></div>
            </div>
        </div>
    </section>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
   // Get data from PHP
let trackerData = <?php echo json_encode($trackerData); ?>;

// Debugging: Check the response in console
console.log("Tracker Data:", trackerData);

// Get the tracker ID dynamically
let trackerId = Object.keys(trackerData)[0]; // Extract tracker ID
let tracker = trackerData[trackerId]; // Get the actual tracker data

if (!tracker) {
    console.error("Error: Tracker data is missing.");
} else {
    let lat = parseFloat(tracker.lat);
    let lng = parseFloat(tracker.lng);
    let speed = tracker.speed || "0";
    let battery = tracker.params.batv || "N/A"; // Battery voltage
    let gpsSignal = tracker.params.gpslev || "N/A";
    let name = tracker.name || "Tracker";

    // Initialize Map
    let map = L.map('map').setView([lat, lng], 15);

    // Add OpenStreetMap Layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Add Marker
    let marker = L.marker([lat, lng]).addTo(map)
        .bindPopup(`<b>${name}</b><br>Speed: ${speed} km/h<br>Battery: ${battery}V<br>GPS Signal: ${gpsSignal}`)
        .openPopup();
}

</script>




<?php 
    include('include/footer.php');
?>
