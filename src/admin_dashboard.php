<?php
// start session so we know who's logged in
session_start();

// blocking non admins, just in case
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "Admin") {
    header("Location: login_page.html");
    exit;
}

// db connect 
require __DIR__ . "/db_connection.php";
?>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="logo-container">
            <img src="assets/logo.png" alt="HealthMate Logo" class="logo">
            <h1>HealthMate</h1>
        </div>
        <!-- simple nav just for admin -->
        <nav>
            <a href="admin_dashboard.php">Home</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <section>
        <h2>Admin Dashboard</h2>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>. You are logged in as <strong>Admin</strong>.</p>
    </section>
    <section>
        <h2>Patient Cases Log</h2>

        <?php
        // admin sees general patient + case info only (no detailed clinical stuff)
        $sql = "
            SELECT 
                cd.clinical_data_id,
                p.full_name               AS patient_name,
                p.date_of_birth           AS dob,
                p.medical_record_number   AS mrn,
                u.username                AS clinician_username,
                cd.query_task,
                lr.model_used,
                lr.generation_timestamp
            FROM Clinical_Data cd
            JOIN Patients     p  ON cd.patient_id = p.patient_id
            JOIN Users        u  ON cd.user_id    = u.user_id
            JOIN LLM_Reports  lr ON cd.clinical_data_id = lr.clinical_data_id
            ORDER BY lr.generation_timestamp DESC
        ";

        $result = $mysqli->query($sql); // run the query

        if ($result && $result->num_rows > 0): ?>
            <div class="table-container">
            <table border="1" cellpadding="6" cellspacing="0">
                <tr>
                    <th>Case ID</th>
                    <th>Patient Name</th>
                    <th>Date of Birth</th>
                    <th>MRN</th>
                    <th>Clinician</th>
                    <th>Task</th>
                    <th>Model Used</th>
                    <th>Generated At</th>
                </tr>

                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row["clinical_data_id"]); ?></td>
                        <td><?php echo htmlspecialchars($row["patient_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["dob"]); ?></td>
                        <td><?php echo htmlspecialchars($row["mrn"]); ?></td>
                        <td><?php echo htmlspecialchars($row["clinician_username"]); ?></td>
                        <td><?php echo htmlspecialchars($row["query_task"]); ?></td>
                        <td><?php echo htmlspecialchars($row["model_used"]); ?></td>
                        <td><?php echo htmlspecialchars($row["generation_timestamp"]); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
            </div>

        <?php else: ?>

            <p>No cases submitted yet.</p>

        <?php endif; ?>
    </section>
    <footer id="interpretability">
        <h2>Interpretability</h2>
        <p>
            This system generates clinical insights using <br> 
            the Qwen3-VL-2B vision-language model from Alibaba, <br>
            trained on the Microsoft LLaVA-Med dataset.
        </p>
    </footer>
</body>
</html>
