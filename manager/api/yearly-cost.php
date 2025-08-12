<?php
header("Content-Type: application/json");

// Database connection

include('db.php');



// Get the current year and previous year
$current_year = date("Y");
$previous_year = $current_year - 1;

// Initialize arrays for monthly data
$data_current_year = array_fill(0, 12, 0);
$data_previous_year = array_fill(0, 12, 0);

// SQL query to get the month-wise cost report with date conversion
$sql = "SELECT 
            DATE_FORMAT(STR_TO_DATE(`date`, '%d-%m-%Y'), '%Y') AS year,
            MONTH(STR_TO_DATE(`date`, '%d-%m-%Y')) AS month,
            SUM(`rent_amount`) AS total_rent_amount 
        FROM 
            `single_trip` 
        GROUP BY 
            year, month 
        ORDER BY 
            year ASC, month ASC"; // Order by year and month

$result = $conn->query($sql);

// Check if the query returned results
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $year = $row['year'];
        $month = (int)$row['month'];
        $total_rent_amount = $row['total_rent_amount'];

        if ($year == $current_year) {
            $data_current_year[$month - 1] = $total_rent_amount; // Store rent amount for the month (0-based index)
        } elseif ($year == $previous_year) {
            $data_previous_year[$month - 1] = $total_rent_amount; // Store rent amount for the month (0-based index)
        }
    }
}

// Prepare the final output
$output = array(
    "labels" => ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
    "datasets" => [
        [
            "label" => (string)$current_year,
            "data" => $data_current_year
        ],
        [
            "label" => (string)$previous_year,
            "data" => $data_previous_year
        ]
    ]
);

// Output the report as JSON
echo json_encode($output);

// Close the database connection
$conn->close();
?>
