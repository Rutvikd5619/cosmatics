<?php
function OpenCon() {
    $host = "localhost";
    $user = "root";        // your DB username
    $pass = "";            // your DB password
    $db = "cosmetics_db";     // your DB name

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}
?>
