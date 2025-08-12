<?php
header( 'Acess-Control-Allow-Origin: *' );
header( 'Content-Type: application/json' );
header( 'Acess-Control-Allow-Method: GET' );

// Database connection
include('db.php');


$response = "";
$requestMethod = $_SERVER["REQUEST_METHOD"];

if ( $requestMethod == "GET" ) {
    // Get dealer_id from request (you can use GET or POST)
    $dealer_id = isset($_GET['dealer_id']) ? intval($_GET['dealer_id']) : 0;

    // Validate dealer_id
    if ($dealer_id <= 0) {
        die(json_encode(array("status" => "error", "message" => "Invalid dealer_id")));
    }

    // SQL query to get month-wise data for the current and previous years, filtered by dealer_id
    $sql = "SELECT 
                CONCAT(MONTHNAME(STR_TO_DATE(date, '%d-%m-%Y')), ' ', YEAR(STR_TO_DATE(date, '%d-%m-%Y'))) AS month_year,
                MONTH(STR_TO_DATE(date, '%d-%m-%Y')) AS month,
                YEAR(STR_TO_DATE(date, '%d-%m-%Y')) AS year,
                COUNT(*) AS trip_count
            FROM single_trip
            WHERE date IS NOT NULL
            AND dealer_id = ?
            GROUP BY YEAR(STR_TO_DATE(date, '%d-%m-%Y')), MONTH(STR_TO_DATE(date, '%d-%m-%Y'))
            HAVING year = YEAR(CURDATE()) OR year = YEAR(CURDATE()) - 1
            ORDER BY year DESC, month ASC";

    // Prepare the statement
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $dealer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Prepare arrays for the data
    $currentYear = date('Y'); // Get current year
    $previousYear = $currentYear - 1;
    $currentYearData = array_fill(0, 12, 0); // 12 months, initialized to 0
    $previousYearData = array_fill(0, 12, 0); // 12 months, initialized to 0
    $labels = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $month = (int)$row['month']; // Get the month number (1-12)
            $year = (int)$row['year'];
            $tripCount = (int)$row['trip_count'];

            // Fill data for the current and previous year
            if ($year == $currentYear) {
                $currentYearData[$month - 1] = $tripCount; // Subtract 1 for array index (0-11)
            } elseif ($year == $previousYear) {
                $previousYearData[$month - 1] = $tripCount;
            }
        }
    }

    // Prepare the final JSON response
    $response = [
        "labels" => $labels,
        "datasets" => [
            [
                "label" => "$currentYear",
                "backgroundColor" => '#11375b',
                "borderColor" => '#11375b',
                "data" => $currentYearData
            ],
            [
                "label" => "$previousYear",
                "backgroundColor" => '#ced4da',
                "borderColor" => '#ced4da',
                "data" => $previousYearData
            ]
        ]
    ];

}
else {
    $response = [
        'status'=>"405",
        'message'=>$requestMethod." Not Allowed",
    ];
    
}
echo json_encode($response);

$conn->close();
?>