<?php

// basic gate keeper so only logged in people see dashboard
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

    <title>New Clinical Case - HealthMate</title>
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
    <h2>Start New Case</h2>

    <h3>Patient Details</h3>
    <form id="case_form", action="submit_case.php" method="post" enctype="multipart/form-data">
        <label>Patient Name</label>
        <input id="patient_name" type="text" name="patient_name" placeholder="e.g. John Smith" required>
        <span id="name_error" class="error"></span>
        <script>
            // Validate name to allow only letters, spaces, apostrophes, hyphens
            function validateName(input) {
                const name = input.value.trim();
                const errorField = document.getElementById("name_error");

                // Regex letters, spaces, apostrophes, or hyphens
                const namePattern = /^[a-zA-ZæøåÆØÅ\s'-]+$/;

                if (!namePattern.test(name) && name != "") {
                    errorField.textContent = "Name can only contain letters, spaces, apostrophes, or hyphens";
                    return false;
                } else {
                    errorField.textContent = "";
                    return true;
                }
            }
            // Validate date of birth in dd/mm/yyyy format
            function validateDate(input) {
                const val = input.value.trim();
                const err = document.getElementById('dobError');
                const errorMsg = "Invalid date";

                err.textContent = ""; // reset errormsg

                // (dd/mm/yyyy)
                const pattern = /^(\d{2})\/(\d{2})\/(\d{4})$/;
                const match = val.match(pattern);
                if (!match) {
                    err.textContent = errorMsg;
                    return false;
                }
                // text into int
                const day = parseInt(match[1], 10);
                const month = parseInt(match[2], 10);
                const year = parseInt(match[3], 10);

                // limit of years, days in month, month in year
                if (year < 1900 || month < 1 || month > 12 || day < 1 || day > 31) {
                    err.textContent = errorMsg;
                    return false;
                }

                // date exist
                const date = new Date(year, month - 1, day);
                if (
                    date.getFullYear() !== year ||
                    date.getMonth() !== month - 1 ||
                    date.getDate() !== day
                ) {
                    err.textContent = errorMsg;
                    return false;
                }

                // not future
                const today = new Date();
                if (date > today) {
                    err.textContent = errorMsg;
                    return false;
                }

                // ok
                err.textContent = "";
                return true;
            }

            document.addEventListener("DOMContentLoaded", () => {
                const form = document.getElementById("case_form")
                const name = document.getElementById("patient_name")
                const dob = document.getElementById("dob");


                name.addEventListener("input", () => validateName(name));
                dob.addEventListener("change", () => validateDate(dob));

                // stop if errors
                form.addEventListener("submit", (e) => {
                    if (!validateName(name) || !validateDate(dob)) {
                    e.preventDefault();
                    alert("Please fix the errors in the form before submitting.");
                    }
                });
                // Reset errormsg
                form.addEventListener("reset", () => {
                    document.querySelectorAll(".error").forEach(el => el.textContent = "");
                });
            });
        </script>

        <label for="dob">Date of Birth</label>
        <input type="text" id="dob" name="age" maxlength="10" placeholder="dd/mm/yyyy" required>
        <span id="dobError" class="error"></span>

        <label>Sex</label>
        <select name="sex" required>
            <option value="">-- Select --</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <h3>Clinical Information</h3>
        <label>Symptoms &amp; History</label>
        <textarea name="symptoms" rows="4" required></textarea>

        <label>Vital Signs</label>
        <textarea name="vitals" rows="3" placeholder="BP, HR, Temp, RR, SpO2"></textarea>

        <h3>Upload Medical Image</h3>

        <!-- Image file -->
        <input type="file" name="image_file" accept="image/*">

        <h3>Choose Task</h3>
        <select name="query_task" required>
            <option value="">-- Select task --</option>
            <option value="diagnosis">Suggest possible diagnosis</option>
            <option value="severity">Assess severity</option>
            <option value="next_steps">Suggest next test</option>
            <option value="summary">Summarise findings</option>
        </select>

        <div class="button-row">
        <button type="submit">Submit Case</button>
        </div>
    </form>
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
