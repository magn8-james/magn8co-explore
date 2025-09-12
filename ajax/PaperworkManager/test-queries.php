<?php
include '../../load.php';

// Custom logging function
function logTestQueries($message, $data = null)
{
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/paperwork_query_testing.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[{$timestamp}] {$message}";
    if ($data !== null) {
        $logMessage .= "\nData: " . print_r($data, true);
    }
    $logMessage .= "\n" . str_repeat('-', 80) . "\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

// Format the output text with proper spacing and symbols
function formatOutput($text, $indent = 0)
{
    return str_repeat("  ", $indent) . $text . "\n";
}

// Start logging
logTestQueries("test-queries.php started");

// Prevent any output before our file content
ob_clean();

try {
    if (!isset($_POST['leadID']) || !isset($_POST['categoryId'])) {
        throw new Exception("Missing required parameters");
    }

    $leadID = (int)$_POST['leadID'];
    $categoryId = (int)$_POST['categoryId'];

    // Initialize counters and arrays for summary
    $totalTests = 0;
    $successfulTests = 0;
    $failedTests = 0;
    $warningTests = 0;
    $allErrors = [];
    $allWarnings = [];

    // Start building output
    $output = "";
    $output .= formatOutput("=================================================");
    $output .= formatOutput("PAPERWORK QUERY TEST RESULTS");
    $output .= formatOutput("=================================================");
    $output .= formatOutput("Test Date: " . date('Y-m-d H:i:s'));
    $output .= formatOutput("Lead ID: " . $leadID);
    $output .= formatOutput("Category ID: " . $categoryId);
    $output .= formatOutput("=================================================\n");

    // Get all fields for this category
    $query = "
        SELECT fieldName, queryFunction 
        FROM paperwork_fields 
        WHERE categoryID = $categoryId
        ORDER BY fieldName
    ";

    global $scdb;
    $fields = $scdb->get_results($query);

    if ($fields === null) {
        throw new Exception("Database query failed: " . $scdb->last_error);
    }

    foreach ($fields as $field) {
        $totalTests++;
        $output .= formatOutput("Testing Field: " . $field->fieldName);
        $output .= formatOutput("-------------------------------------------");

        try {
            // Clean the query function
            $cleanFunction = trim($field->queryFunction);
            $cleanFunction = preg_replace('/<\?php|\?>/', '', $cleanFunction);
            $cleanFunction = trim($cleanFunction);

            // Extract the function name
            if (!preg_match('/function\s+(\w+)\s*\(/', $cleanFunction, $matches)) {
                throw new Exception("Could not identify function name in query");
            }

            $functionName = $matches[1];

            // Make sure the function doesn't already exist
            if (!function_exists($functionName)) {
                // Evaluate the function
                try {
                    eval($cleanFunction);
                } catch (ParseError $e) {
                    throw new Exception("Syntax error: " . $e->getMessage());
                }
            }

            // Call the function and get result
            $result = call_user_func($functionName, $leadID);

            // Check if result is empty or null
            if ($result === null || $result === '') {
                $warningTests++;
                $output .= formatOutput("⚠️ Warning: Empty or null result", 1);
                $allWarnings[] = "{$field->fieldName}: Empty or null result";
            } else {
                $successfulTests++;
                $output .= formatOutput("✅ Success!", 1);
                $output .= formatOutput("Result: " . $result, 1);
            }
        } catch (Exception | Error $e) {
            $failedTests++;
            $output .= formatOutput("❌ Error occurred:", 1);
            $output .= formatOutput($e->getMessage(), 2);
            $allErrors[] = "{$field->fieldName}: " . $e->getMessage();
        }

        $output .= "\n";
    }

    // Add Summary Section
    $output .= formatOutput("=================================================");
    $output .= formatOutput("TEST SUMMARY");
    $output .= formatOutput("=================================================");
    $output .= formatOutput("Total Tests Run: " . $totalTests);
    $output .= formatOutput("Successful: " . $successfulTests . " ✅");
    $output .= formatOutput("Failed: " . $failedTests . " ❌");
    $output .= formatOutput("Warnings: " . $warningTests . " ⚠️");

    // Add Errors Section if any
    if (!empty($allErrors)) {
        $output .= "\n" . formatOutput("ERRORS DETECTED:");
        $output .= formatOutput("-------------------------------------------");
        foreach ($allErrors as $error) {
            $output .= formatOutput("❌ " . $error);
        }
    }

    // Add Warnings Section if any
    if (!empty($allWarnings)) {
        $output .= "\n" . formatOutput("WARNINGS:");
        $output .= formatOutput("-------------------------------------------");
        foreach ($allWarnings as $warning) {
            $output .= formatOutput("⚠️ " . $warning);
        }
    }

    // Set headers for file download
    header('Content-Type: text/plain');
    header('Content-Disposition: attachment; filename="query_results.txt"');
    echo $output;
} catch (Exception $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => "Fatal Error: " . $e->getMessage()
    ]);
}

logTestQueries("test-queries.php completed");
