<?php
// filepath: c:\Users\lasin\BIOM9450_HealthMate\BIOM9450_HealthMate_LLM\src\modal_api.php

require_once 'db_connection.php';

// Modal API Configuration
define('MODAL_API_URL', 'https://abeywardenelasindu--qwen3-vl-medical-analyze-endpoint.modal.run');

/**
 * Call Modal API to analyze medical image
 */
function analyzeImageWithModal($imagePath, $question) {
    error_log("=== Modal API Call Starting ===");
    error_log("Image path: " . $imagePath);
    error_log("Question: " . $question);
    error_log("Endpoint: " . MODAL_API_URL);
    
    if (!file_exists($imagePath)) {
        error_log("ERROR: Image file not found at: " . $imagePath);
        return [
            'success' => false,
            'error' => 'Image file not found: ' . $imagePath
        ];
    }
    
    // Read image file and encode to base64
    $imageData = file_get_contents($imagePath);
    if ($imageData === false) {
        error_log("ERROR: Failed to read image file");
        return [
            'success' => false,
            'error' => 'Failed to read image file'
        ];
    }
    
    error_log("Image file size: " . strlen($imageData) . " bytes");
    
    // Prepare POST data
    $postData = json_encode([
        'image_data' => base64_encode($imageData),
        'question' => $question
    ]);
    
    // Initialize cURL
    $ch = curl_init(MODAL_API_URL);
    
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 120,
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($postData)
        ],
        // SSL FIX: Add these lines
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_CAINFO => __DIR__ . '/cacert.pem',  // Use local CA bundle
        CURLOPT_VERBOSE => true
    ]);
    
    error_log("Sending request to Modal...");
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    error_log("HTTP Response Code: " . $httpCode);
    error_log("Raw Response: " . substr($response, 0, 500));
    
    if ($curlError) {
        error_log("CURL Error: " . $curlError);
        return [
            'success' => false,
            'error' => 'Connection error: ' . $curlError
        ];
    }
    
    if ($httpCode !== 200) {
        error_log("ERROR: Non-200 HTTP code: " . $httpCode);
        return [
            'success' => false,
            'error' => 'API error (HTTP ' . $httpCode . ')',
            'response' => substr($response, 0, 500)
        ];
    }
    
    $result = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("ERROR: JSON decode failed: " . json_last_error_msg());
        return [
            'success' => false,
            'error' => 'Invalid JSON response from API',
            'raw_response' => substr($response, 0, 500)
        ];
    }
    
    error_log("=== Modal API Call Complete ===");
    
    if (!isset($result['success']) || !$result['success']) {
        error_log("API returned success=false");
        return [
            'success' => false,
            'error' => $result['error'] ?? 'Unknown error from API'
        ];
    }
    
    return [
        'success' => true,
        'answer' => $result['answer'] ?? 'No answer provided'
    ];
}

/**
 * Validate uploaded image
 */
function validateMedicalImage($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'error' => 'No file uploaded or upload error'];
    }
    
    if ($file['size'] > 10 * 1024 * 1024) { // 10MB
        return ['valid' => false, 'error' => 'File too large (max 10MB)'];
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return ['valid' => false, 'error' => 'Invalid file type. Allowed: JPG, PNG'];
    }
    
    return ['valid' => true];
}

/**
 * Save uploaded file
 */
function saveMedicalImage($file) {
    $validation = validateMedicalImage($file);
    if (!$validation['valid']) {
        return ['success' => false, 'error' => $validation['error']];
    }
    
    $uploadDir = __DIR__ . '/uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('med_', true) . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => false, 'error' => 'Failed to save file'];
    }
    
    return [
        'success' => true,
        'filename' => $filename,
        'filepath' => $filepath,
        'relative_path' => 'uploads/' . $filename
    ];
}