<?php
session_start();
require __DIR__ . "/db_connection.php";

// Form submission via post method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login_page.html");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = trim($_POST["password"] ?? "");

error_log("Login attempt for username: " . $username);

if ($username === "" || $password === "") {
    error_log("Login failed: Empty username or password");
    header("Location: login_page.html");
    exit;
}

// Look up user account by username
$sql = "SELECT user_id, username, password_hash, role FROM Users WHERE username = ?";
$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    // Indicates a possible issue with the Users table or SQL syntax
    error_log("Database prepare failed: " . $mysqli->error);
    die("Prepare failed: " . $mysqli->error);
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if ($user) {
    error_log("User found in database: " . $username);
} else {
    error_log("User NOT found in database: " . $username);
    header("Location: login_page.html?error=notfound");
    exit;
}

// Verify provided password with stored password 
if ($user && password_verify($password, $user["password_hash"])) {
    error_log("Password verified successfully for: " . $username);

    // Store core identity and role information in the session
    $_SESSION["user_id"]   = $user["user_id"];
    $_SESSION["username"]  = $user["username"];
    $_SESSION["role"]      = $user["role"];

    // Redirect users to the right dashboard based on their role
    if ($user["role"] === "Admin") {
        header("Location: admin_dashboard.php");
        exit;
    } else {
        header("Location: index.php");
        exit;
    }

} else {
    // Redirect back to login page when credentials are incorrect
    error_log("Password verification FAILED for: " . $username);
    header("Location: login_page.html");
    exit;
}
?>
