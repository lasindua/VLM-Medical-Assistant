<?php
// FILE: src/core/database.php

// This line includes your secret, local config.php file.
// Since this script is in the same directory, a simple include is sufficient.
require_once __DIR__ . '/config.php';

/**
 * Establishes and returns a new database connection object.
 * This function is the central point for all database connections.
 * It uses the credentials defined in the (untracked) config.php file.
 *
 * @return mysqli The database connection object on success.
 * @throws Exception On connection failure.
 */
function get_db_connection() {
    // Suppress the default warning with '@' to handle the error manually.
    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Check for a connection error.
    if ($conn->connect_error) {
        // In a real production app, you would log this error to a file.
        // For development, we 'die' to see the error immediately.
        throw new Exception("Database Connection Failed: " . htmlspecialchars($conn->connect_error));
    }

    // Set the character encoding for the connection.
    $conn->set_charset("utf8mb4");

    return $conn;
}