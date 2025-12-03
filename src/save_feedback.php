<?php

// stores the clinicians rating for the llm report
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login_page.html");
    exit;
}
require __DIR__ . "/db_connection.php";

$report_id = $_POST["report_id"] ?? "";
$rating = $_POST["rating"] ?? "";
$comments = $_POST["comments"] ?? "";

if ($report_id === "" || $rating === "") {
    die("Missing required fields.");
}

$user_id = $_SESSION["user_id"] ?? null;

// Insert into Feedback
$sql = "INSERT INTO Feedback (report_id, user_id, rating, comments)
        VALUES (?, ?, ?, ?)";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("iiis", $report_id, $_SESSION["user_id"], $rating, $comments);
if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Error saving feedback: " . $stmt->error;
}
?>

