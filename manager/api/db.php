<?php  


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tramessy";


$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(array("status" => "error", "message" => "Connection failed: " . $conn->connect_error)));
}



?>