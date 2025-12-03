<?php
// FILE: src/core/bootstrap.php
// This is the master initialization file for the application.

// 1. Start the PHP Session
// This must be called before any output is sent to the browser.
// It's used to track user login status.
session_start();

// 2. Define a Global Base Path Constant
// This provides a 100% reliable way to include files from anywhere in the project.
// `dirname(__DIR__, 2)` navigates up two levels (from 'core' to 'src' to the project root).
define('PROJECT_BASE_PATH', dirname(__DIR__, 2));

// 3. Include the Database Connection Logic
// This makes the get_db_connection() function available to our application.
require_once PROJECT_BASE_PATH . '/src/core/database.php';

// 4. Establish a Global Database Connection (Optional but convenient)
// By creating a global $conn variable, we don't have to call get_db_connection()
// inside every single function that needs database access.
// We use a try-catch block to handle the potential Exception from our function.
try {
    $conn = get_db_connection();
} catch (Exception $e) {
    // If the database connection fails, stop everything and show a user-friendly error.
    // In a production environment, you would show a generic error page.
    die("<h1>Application Error</h1><p>Could not connect to the database. Please try again later.</p><p><sub>Debug Info: " . $e->getMessage() . "</sub></p>");
}
?>```