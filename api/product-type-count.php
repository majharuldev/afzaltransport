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
     // SQL query to get product_type and sum product_qty filtered by dealer_id
    $sql = "SELECT product_type, SUM(product_qty) AS total_qty
            FROM single_trip
            WHERE dealer_id = ?
            GROUP BY product_type";

    // Prepare the statement
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $dealer_id);  // Bind the dealer_id to the SQL query
    $stmt->execute();

    // Get the result
    $result = $stmt->get_result();

    // Check if there are results
    if ($result->num_rows > 0) {
        $data = [];
        // Fetch data
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        // Return the data in JSON format
        echo json_encode($data);
    } else {
        // If no results found
        echo json_encode(["message" => "No data found for the given dealer_id."]);
    }

    // Close statement and connection
    $conn->close();

}
else {
    echo json_encode(["message" => "Invalid dealer_id."]);
}

?>