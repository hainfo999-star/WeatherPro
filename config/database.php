<?php

// Database configuration

$host = "localhost";
$username = "root";
$password = "";
$database = "weatherpro";

// Create database connection

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

// Check connection

if ($conn->connect_error) {

    error_log("Database connection failed: " . $conn->connect_error);

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'Database connection failed.'
    ]);

    exit;
}

// Set character encoding

$conn->set_charset("utf8mb4");

?>