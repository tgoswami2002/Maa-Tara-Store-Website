<?php
// PHP 8+
require_once 'config.php';

/**
 * Establishes a connection to the database.
 * 
 * @return mysqli A mysqli connection object.
 * @throws Exception If the connection fails.
 */
function get_db_connection(): mysqli {
    // Create a new mysqli connection
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    // Check for connection errors
    if ($conn->connect_error) {
        // Log the error to a file or a logging service in a real application
        // For now, we'll just throw an exception.
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Set the character set to utf8mb4 for full Unicode support
    if (!$conn->set_charset("utf8mb4")) {
        // Log or handle the error if charset change fails
        // For now, we close the connection and throw an exception.
        $conn->close();
        throw new Exception("Error loading character set utf8mb4: " . $conn->error);
    }

    return $conn;
}


