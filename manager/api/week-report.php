<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Method: GET');

// Set timezone (adjust as needed)
date_default_timezone_set('Asia/Dhaka');

// Database connection

include(db.php);



// Get current date
$currentDate = date('Y-m-d'); // Today's date
$startDate = date('Y-m-d', strtotime('-13 days')); // Date 13 days ago

// SQL query to get day-wise data for the last 14 days
$sql = "SELECT 
            STR_TO_DATE(date, '%d-%m-%Y') AS trip_date,
            COUNT(*) AS trip_count
        FROM single_trip
        WHERE STR_TO_DATE(date, '%d-%m-%Y') BETWEEN '$startDate' AND '$currentDate'
        GROUP BY trip_date
        ORDER BY STR_TO_DATE(date, '%d-%m-%Y') ASC";

$result = $conn->query($sql);

// Initialize arrays for the data
$currentWeekData = array_fill(0, 7, 0); // Current week data (7 days, initialized to 0)
$previousWeekData = array_fill(0, 7, 0); // Previous week data (7 days, initialized to 0)

// Create fixed labels (days of the week starting from today)
$fixedLabels = []; 
for ($i = 0; $i < 7; $i++) {
    $fixedLabels[] = date('D', strtotime("-$i days")); // Generate the last 7 days, including today
}
// No need to reverse, as the current day is already first in the loop
$fixedLabels = array_reverse($fixedLabels); // Reverse to start from today moving forward

// Process the result set
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $tripDate = $row['trip_date'];
        $tripCount = (int) $row['trip_count'];

        // Calculate the day difference between the current date and trip date
        $dayDifference = (strtotime($currentDate) - strtotime($tripDate)) / (60 * 60 * 24);

        // Assign data to the correct week based on the day difference
        if ($dayDifference <= 6) {
            // Reverse index: most recent day should be at index 0
            $currentWeekData[6 - $dayDifference] = $tripCount;
        } elseif ($dayDifference <= 13) {
            // Reverse index: 7-13 days should go from index 0 to 6
            $previousWeekData[6 - ($dayDifference - 7)] = $tripCount;
        }
    }
}


// Prepare the final JSON response
$response = [
    "labels" => $fixedLabels,
    "datasets" => [
        [
            "label" => "This Week",
            "backgroundColor" => '#17a2b8',
            "borderColor" => '#17a2b8',
            "data" => $currentWeekData
        ],
        [
            "label" => "Last Week",
            "backgroundColor" => '#ced4da',
            "borderColor" => '#ced4da',
            "data" => $previousWeekData
        ]
    ]
];

// Output the response in JSON format
echo json_encode($response);

$conn->close();
?>