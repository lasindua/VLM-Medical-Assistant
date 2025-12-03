<?php
// only authenticated users to access this page
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login_page.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="stylesheet" href="styles.css" />

    <title>LLM Results - HealthMate</title>
</head>

<body>
    <header>
        <!-- Display logo and navigation -->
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

    <section>
        <h2>LLM Report</h2>

    <div id="loadingIndicator" class="loading">
            <p>Loading report...</p>
        </div>

    <div id="reportContent" style="display:none;">
        <p><strong>Patient:</strong> <span id="patientName"></span></p>
        <p><strong>Task:</strong> <span id="task"></span></p>
        <p><strong>Model:</strong> <span id="model"></span></p>
        <p><strong>Status:</strong> <span id="status" class="status-badge"></span></p>
        <p><strong>Generated at:</strong> <span id="timestamp"></span></p>

        <div id="imageContainer" class="image-container" style="display:none;">
            <h3>Medical Image</h3>
            <img id="clinicalImage" class="clinical-image" src="" alt="Clinical Image">
        </div>

        <h3>AI Analysis</h3>
        <pre id="output"></pre>

        <a id="feedbackLink" class="button" href="#">Provide Feedback</a>
        </div>
        
    <script>
        const taskLabels = {
            'diagnosis': 'Suggest possible diagnosis',
            'severity': 'Assess severity',
            'next_steps': 'Suggest next test',
            'summary': 'Summarise findings'
        };
            // Retrieve clinical data id from the URL query 
            const urlParams = new URLSearchParams(window.location.search);
            const id = urlParams.get("clinical_data_id");

        if (id) {
            console.log("Fetching results for clinical_data_id:", id);

            fetch("results.php?clinical_data_id=" + encodeURIComponent(id))
                .then(res => {
                    console.log("Response status:", res.status);
                    return res.json();
                })
                .then(data => {
                    console.log("Received data:", data);
                    
                    // Hide loading indicator
                    document.getElementById("loadingIndicator").style.display = "none";
                    document.getElementById("reportContent").style.display = "block";
                    
                    if (data.error) {
                        document.getElementById("output").innerText = "Error: " + data.error;
                        return;
                    }
                    document.getElementById("patientName").innerText = data.full_name;
                    document.getElementById("task").innerText = data.query_task;
                    document.getElementById("model").innerText = data.model_used;
                    document.getElementById("timestamp").innerText = data.generation_timestamp;
                    document.getElementById("output").innerText = data.generated_output;
                    
                    // Set status badge
                    const statusEl = document.getElementById("status");
                    const status = data.status || "unknown";
                    statusEl.innerText = status.toUpperCase();
                    statusEl.className = "status-badge status-" + status;
                    
                    // Show image if available
                    if (data.image_path) {
                        console.log("Image path:", data.image_path);
                        document.getElementById("clinicalImage").src = data.image_path;
                        document.getElementById("imageContainer").style.display = "block";
                    }
                    
                    // Set feedback link
                    if (data.report_id) {
                        document.getElementById("feedbackLink").href = 
                            "provide_feedback.php?report_id=" + encodeURIComponent(data.report_id);
                    }
                })
                .catch(err => {
                    console.error("Error loading report:", err);
                    document.getElementById("loadingIndicator").style.display = "none";
                    document.getElementById("reportContent").style.display = "block";
                    document.getElementById("output").innerText = 
                        "Error loading report: " + err.message;
                });
        } else {
            document.getElementById("loadingIndicator").style.display = "none";
            document.getElementById("reportContent").style.display = "block";
            document.getElementById("output").innerText = 
                "No clinical_data_id provided in URL.";
        }
    </script>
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
