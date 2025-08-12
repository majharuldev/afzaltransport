<?php
header('Content-Type: application/json'); // Set response type to JSON
header('Access-Control-Allow-Origin: *'); // Allow cross-origin requests
header('Access-Control-Allow-Methods: GET'); // Allow only GET requests

//include 'db_connect.php'; // Include database connection

class FuelHistoryAPI {
    private $connect;

    public function __construct() {
        $this->connect = $this->dbConnection();
    }

    private function dbConnection() {
        $conn = new mysqli("localhost", "root", "", "tramessy");
        if ($conn->connect_error) {
            die(json_encode(["error" => "Database Connection Failed: " . $conn->connect_error]));
        }
        return $conn;
    }

    public function getFuelHistory() {
        $sql = "SELECT * FROM `fuel_histroy`";
        $result = mysqli_query($this->connect, $sql);

        if ($result) {
            $data = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
            echo json_encode(["status" => "success", "data" => $data]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($this->connect)]);
        }
    }
}

// Create API object and call function
$api = new FuelHistoryAPI();
$api->getFuelHistory();
?>
