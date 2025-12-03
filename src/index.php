<?php
// allow only logged in clinicians
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login_page.html");
    exit;
}

// Redirect admins to their dashboard
if (($_SESSION["role"] ?? "") === "Admin") {
    header("Location: admin_dashboard.php");
    exit;
}

// Load shared DB connection
require __DIR__ . "/db_connection.php";

$user_id = (int) ($_SESSION["user_id"] ?? 0);
$username = $_SESSION["username"] ?? "Clinician";

// Fetch all cases created by  clinician
$sql = "
    SELECT
        cd.clinical_data_id,
        p.full_name               AS patient_name,
        p.date_of_birth           AS dob,
        p.medical_record_number   AS mrn,
        cd.symptoms,
        cd.vitals,
        cd.history,
        cd.query_task,
        lr.model_used,
        lr.generation_timestamp
    FROM Clinical_Data cd
    JOIN Patients     p  ON cd.patient_id = p.patient_id
    LEFT JOIN LLM_Reports  lr ON cd.clinical_data_id = lr.clinical_data_id
    WHERE cd.user_id = ?
    ORDER BY lr.generation_timestamp DESC, cd.clinical_data_id DESC
";

// Prepare and run query 
$stmt = $mysqli->prepare($sql);
if (!$stmt) {
    die("Query for clinician cases failed: " . $mysqli->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="stylesheet" href="styles.css" />

    <title>HealthMate</title>
</head>

<body>
    <header>
        <!-- Display service logo and navigation links -->
        <div class="logo-container">
            <img src="assets/logo.png" alt="HealthMate Logo" class="logo">
            <h1>HealthMate</h1>
        </div>

        <nav>
            <a href="index.php">Home</a>
            <a href="new_clinical_case.php">New Case</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <section class="welcome">
        <!-- Short overview describing platform purpose -->
        <h2>Welcome to HealthMate</h2>
        <p>
            HealthMate is designed to support clinicians in reviewing patient information 
            in a simple and intuitive way. Upload medical images, add key clinical details, 
            and choose the type of query you need, such as a diagnostic impression, severity assessment, 
            or suggested next steps. HealthMate combines image and text data into a clear, interpretable 
            response that can assist your clinical decision-making.
        </p>
        <div class="flow-image">
            <img src="assets/flow_image.png" alt="flow image" class="flow">
        </div>
    </section>

    <section class="cases">
        <!-- Display all clinical cases submitted by the logged in clinician -->
        <h3>Patient Cases Log</h3>

        <?php if ($result && $result->num_rows > 0): ?>
            <div class="table-container">
            <table border="1" cellpadding="6" cellspacing="0">
                <tr>
                    <th>Case ID</th>
                    <th>Patient Name</th>
                    <th>Date of Birth</th>
                    <th>MRN</th>
                    <th>Task</th>
                    <th>Symptoms / History</th>
                    <th>Vital Signs</th>
                    <th>Model Used</th>
                    <th>Generated At</th>
                    <th>Actions</th>
                </tr>

                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row["clinical_data_id"]); ?></td>
                        <td><?php echo htmlspecialchars($row["patient_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["dob"]); ?></td>
                        <td><?php echo htmlspecialchars($row["mrn"]); ?></td>
                        <td><?php echo htmlspecialchars($row["query_task"]); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($row["symptoms"])); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($row["vitals"])); ?></td>
                        <td><?php echo htmlspecialchars($row["model_used"] ?? "—"); ?></td>
                        <td><?php echo htmlspecialchars($row["generation_timestamp"] ?? "Pending"); ?></td>

                        <!-- Action column for viewing LLM report -->
                        <td>
                            <?php if (!empty($row["model_used"])): ?>
                                <a class="view-report" href="llm_results.php?clinical_data_id=<?php echo urlencode($row["clinical_data_id"]); ?>">
                                    View report
                                </a>
                            <?php else: ?>
                                (no report yet)
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>

            </table>
            </div>
        <?php else: ?>
            <!-- Displayed when clinician has no cases submitted -->
            <p>No cases submitted yet. Use “New case” above to create your first one.</p>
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