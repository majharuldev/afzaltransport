<?php  


$servername = "localhost";
$username = "tramessy_client";
$password = "F]oS6oHzPPc?";
$dbname = "tramessy_afzal";


$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(array("status" => "error", "message" => "Connection failed: " . $conn->connect_error)));
}



?>