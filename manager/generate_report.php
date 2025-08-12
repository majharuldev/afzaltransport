<?php
include('include/config.php');

// Securely Store API Key
define('OPENAI_API_KEY', OPENAI_API_KEY); // Use the constant from config.php

// Fetch Fuel Data
function fetchFuelData() {
    $apiUrl = "http://localhost/tramessy/fuel-history-api"; // Replace with your API endpoint

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);

    // Debugging: Log the fuel data API response
    error_log('Fuel Data API Response: ' . $response);

    // Check for errors in the cURL request
    if (curl_errno($ch)) {
        error_log('cURL error: ' . curl_error($ch));
        return [];
    }

    curl_close($ch);

    // Check if the API returned data and handle accordingly
    $data = json_decode($response, true);
    if (!$data || !isset($data['data'])) {
        error_log('Error in API response: ' . $response);
        return [];
    }

    return $data['data'] ?? [];
}

// Send User Command & Data to OpenAI
function askOpenAI($command, $fuelData) {
    $apiUrl = "https://api.openai.com/v1/chat/completions";

    $messages = [
        ["role" => "system", "content" => "You are an AI assistant that generates fuel history reports."],
        ["role" => "user", "content" => "Fuel history data: " . json_encode($fuelData)],
        ["role" => "user", "content" => "Generate a report: $command"]
    ];

    $data = [
        "model" => "gpt-4",
        "messages" => $messages,
        "temperature" => 0.7
    ];

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . OPENAI_API_KEY,
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);

    // Debugging: Log the request and response
    error_log('OpenAI Request: ' . json_encode($data));
    error_log('OpenAI Response: ' . $response);

    // Check for errors in the cURL request
    if (curl_errno($ch)) {
        error_log('cURL error: ' . curl_error($ch));
        return 'Error making request to OpenAI';
    }

    curl_close($ch);

    // Check for valid response from OpenAI API
    $responseData = json_decode($response, true);
    if (isset($responseData['choices'][0]['message']['content'])) {
        return $responseData['choices'][0]['message']['content'];
    } else {
        error_log('Error in OpenAI response: ' . print_r($responseData, true));
        return 'Error: Unable to generate a response from OpenAI.';
    }
}

// Process User Request
$command = filter_input(INPUT_POST, 'command', FILTER_SANITIZE_STRING) ?? 'Summarize fuel usage per driver';
$fuelData = fetchFuelData();
$aiResponse = askOpenAI($command, $fuelData);

// Debugging: Print fuel data
echo "<pre>";
print_r($fuelData);
echo "</pre>";

// Return JSON Response
echo json_encode(["report" => $aiResponse]);
?>