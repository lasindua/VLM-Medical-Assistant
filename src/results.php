<?php
session_start();
require __DIR__ . "/db_connection.php";

// Read the clinical_data_id sent in the URL
$clinical_data_id = isset($_GET["clinical_data_id"]) ? (int)$_GET["clinical_data_id"] : 0;

// If no valid ID is provided, return a simple JSON error
if ($clinical_data_id <= 0) {
    http_response_code(400);
    header("Content-Type: application/json");
    echo json_encode(["error" => "Invalid clinical_data_id."]);
    exit;
}

//  clinical data + patient info + LLM report for this case
$sql = "SELECT 
            cd.clinical_data_id,
            p.full_name,
            cd.query_task,
            cd.symptoms,
            cd.vitals,
            lr.model_used,
            lr.generation_timestamp,
            lr.generated_output,
            lr.report_id,
            lr.image_path,
            lr.status
        FROM Clinical_Data cd
        JOIN Patients p ON cd.patient_id = p.patient_id
        JOIN LLM_Reports lr ON cd.clinical_data_id = lr.clinical_data_id
        WHERE cd.clinical_data_id = ?";
$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    header("Content-Type: application/json");
    echo json_encode(["error" => "Database query failed: " . $mysqli->error]);
    exit;
}

$stmt->bind_param("i", $clinical_data_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

// If nothing found, return a 404message
if (!$data) {
    http_response_code(404);
    header("Content-Type: application/json");
    echo json_encode(["error" => "No report found for this case."]);
    exit;
}

if(empty($data['generated_output'])) {
    $data['generated_output'] = 'LLM report is being generated or not available';
    $data['status'] = 'pending';
}

error_log("Results.php - Retrieved data for clinical_data_id " . $clinical_data_id);
error_log("Generated Output length: " . strlen($data['generated_output']));
error_log("Status: " . ($data['status'] ?? 'unknown'));

// On success, return the full row as JSON
header("Content-Type: application/json");
echo json_encode($data);
exit;
?>
