<?php
// get-annotations.php
header('Content-Type: application/json');
include '../../load.php';

// 1) Retrieve incoming GET params
$pdfId = $_GET['pdfId'] ?? null;
$leadId = $_GET['leadId'] ?? null;

if (!$pdfId || !$leadId) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing pdfId or leadId'
    ]);
    exit;
}

// 2) Fetch your PDF record from DB to get its path
$pdfRecord = $scdb->get_row("SELECT * FROM pdfs WHERE id = '$pdfId'");
if (!$pdfRecord) {
    echo json_encode([
        'success' => false,
        'message' => 'PDF not found'
    ]);
    exit;
}

// 3) Build the public URL or path to the PDF
// Adjust this to match your actual file structure:
$pdfUrl = '/' . ltrim($pdfRecord->filePath, '/');

// Add debug info
error_log("PDF ID: $pdfId");
error_log("PDF FilePath from DB: " . $pdfRecord->filePath);
error_log("Constructed PDF URL: $pdfUrl");

// 4) Fetch annotations for this PDF
$query = "SELECT a.*, pf.queryFunction, pf.fieldName
           FROM annotations a
          JOIN paperwork_fields pf ON a.paperworkFieldId = pf.ID
          WHERE a.pdfId = '$pdfId'";
$annotations = $scdb->get_results($query);

if (!$annotations) {
    echo json_encode([
        'success' => true,
        'pdfUrl' => $pdfUrl,
        'annotations' => []
    ]);
    exit;
}

// 5) For each annotation, run your server-side code that returns text
$result = [];
foreach ($annotations as $ann) {
    // If you previously used "eval" to define a function, 
    // you can do that here. Or, store final text in the DB instead.
    $functionCode = preg_replace('/<\?(php)?|\?>/i', '', $ann->queryFunction);
    eval($functionCode);

    // Extract function name if you used the "function something($leadId) { ... }" pattern
    if (preg_match('/function\s+(\w+)/i', $functionCode, $m)) {
        $fnName = $m[1];
        $textValue = call_user_func($fnName, $leadId);
    } else {
        $textValue = ""; // fallback or handle error
    }

    // Build an object with final text + the box coordinates
    $result[] = [
        'pageNumber' => (int)$ann->pageNumber,
        'xCoord'     => (float)$ann->xCoord,
        'yCoord'     => (float)$ann->yCoord,
        'boxWidth'   => (float)$ann->boxWidth,
        'boxHeight'  => (float)$ann->boxHeight,
        'fieldValue' => $textValue ?: '',
        'fieldName'  => $ann->fieldName
    ];
}

// 6) Return JSON with the PDF URL + annotation array:
echo json_encode([
    'success' => true,
    'pdfUrl' => $pdfUrl,
    'filePath' => $pdfRecord->filePath,
    'annotations' => $result
]);
