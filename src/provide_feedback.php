<?php

// helper to make the demo clinician user
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login_page.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="stylesheet" href="styles.css">

    <title>Provide Feedback - HealthMate</title>
</head>
<body>
    <header>
        <div class="logo-container">
            <img src="assets/logo.png" alt="HealthMate Logo" class="logo">
            <h1>HealthMate</h1>
        </div>
        <!--Navigation menu-->
        <nav>
        <a href="index.html">Home</a>
        <a href="new_clinical_case.php">New Case</a> <!-- Link to start a new case -->
        <a href="logout.php">Logout</a>  <!-- Logout -->
        </nav>    
    </header>
    <section>
        <h2>Clinician Feedback</h2>

        <!-- Feedback form -->
        <form action="save_feedback.php" method="post">

        
            <input type="hidden" id="reportId" name="report_id" value="">

            <label>Rating</label>
            <select name="rating" required>
                <option value="">-- Select--</option>
                <option value="5">5 - Very Accurate</option>
                <option value="4">4 - Mostly Accurate</option>
                <option value="3">3 - Moderately Accurate</option>
                <option value="2">2 - Slightly Accurate</option>
                <option value="1">1 - Inaccurate</option>
            </select>

            <label>Comments</label>
            <textarea name="comments" rows="4"
                    placeholder="Describe what was correct or incorrect…"></textarea>
            <div class="button-row">
            <button type="submit">Submit Feedback</button>
            </div>
        </form>

        <script>
            // Fill hidden report_id from ?report_id=... in the URL
            const params = new URLSearchParams(window.location.search);
            const reportId = params.get("report_id") || "";
            document.getElementById("reportId").value = reportId;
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