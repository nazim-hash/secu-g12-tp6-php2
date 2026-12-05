<?php
    session_start(); // start/resume the session to access stored data

    if ($_SERVER["REQUEST_METHOD"] !== "GET") { // if the request is not a GET
        header("Location: index.php"); // redirect to the main page
        exit(); // stop the script after redirecting
    }

    header("Content-Type: application/json"); // tell the browser the response is JSON
    echo json_encode($_SESSION['personnes'] ?? [], JSON_PRETTY_PRINT); // output the people list as formatted JSON (empty array if none)
    exit(); // stop the script
?>