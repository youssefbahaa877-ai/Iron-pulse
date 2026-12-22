<?php // start of PHP code
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // turn database errors into exceptions

function db_connect() { // returns a database connection
    $conn = new mysqli('localhost', 'root', '', 'ironpulse_db'); // XAMPP defaults: host, user, empty password, database
    $conn->set_charset('utf8mb4'); // handle all languages correctly
    return $conn; // give the connection to the caller
} // end of db_connect

function e($text) { // escape text before printing it in HTML
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); // stops XSS
} // end of e
