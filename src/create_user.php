<?php
// helper script to seed both demo users (admin + clinician)
require __DIR__ . "/db_connection.php";

// function for not repeating the same code twice
function create_user_if_missing($mysqli, $username, $plain_password, $role) {
    // check first if user already there so we dont spam errors
    $sql = "SELECT user_id FROM Users WHERE username = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "User $username already exists.<br>";
        $stmt->close();
        return;
    }
    $stmt->close();

    $hash = password_hash($plain_password, PASSWORD_DEFAULT); 

    $sql = "INSERT INTO Users (username, password_hash, role) VALUES (?, ?, ?)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("sss", $username, $hash, $role);

    if ($stmt->execute()) {
        echo "User $username ($role) created.<br>";
    } else {
        echo "Error creating $username: " . $stmt->error . "<br>";
    }
    $stmt->close();
}

// clinician + admin with simple demo creds
create_user_if_missing($mysqli, "clinician@example.com", "test123", "Clinician");
create_user_if_missing($mysqli, "admin@example.com", "admin123", "Admin");

echo "<br>Done seeding demo users.";
?>

