<?php
// establishing database connection 

$DB_HOST = "localhost";
$DB_USER = "root";          // XAMPP default
$DB_PASS = "";              // XAMPP default password
$DB_NAME = "healthmate_llm_db";  // SQL DB name

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_error) {
    die("Database connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>