<?php
header('Content-Type: application/json');
include '../../load.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

$pdfId = isset($_GET['pdfId']) ? (int)$_GET['pdfId'] : 0;
$leadId = isset($_GET['leadId']) ? (int)$_GET['leadId'] : 0;

if (!$pdfId || !$leadId) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing required parameters'
    ]);
    exit;
}

try {
    $pdfInfo = $scdb->get_row("
        SELECT p.id, p.filePath, pw.paperworkName
        FROM pdfs p
        JOIN paperworks pw ON p.id = pw.pdfID
        WHERE p.id = '$pdfId'
    ", ARRAY_A);

    if (!$pdfInfo) {
        throw new Exception("PDF not found");
    }

    $learnerInfo = $scdb->get_row("SELECT * FROM leads WHERE ID = '$leadId'", ARRAY_A);

    if (!$learnerInfo) {
        throw new Exception("Learner not found");
    }

    $annotations = $scdb->get_results("
        SELECT a.*, pf.queryFunction, pf.fieldName
        FROM annotations a
        JOIN paperwork_fields pf ON a.paperworkFieldId = pf.ID
        WHERE a.pdfId = '$pdfId'
        ORDER BY a.pageNumber, a.yCoord
    ", ARRAY_A);

    $result = [];
    foreach ($annotations as $ann) {
        $functionCode = preg_replace('/<\?(php)?|\?>/i', '', $ann['queryFunction']);
        $textValue = "";

        if (!empty($functionCode)) {
            try {
                if (preg_match('/function\s+(\w+)/i', $functionCode, $m)) {
                    if (!function_exists($m[1])) {
                        eval($functionCode);
                    }
                    $fnName = $m[1];
                    $textValue = call_user_func($fnName, $leadId);
                } else {
                    $fn = function ($leadId) use ($functionCode) {
                        $result = "";
                        eval('$result = ' . $functionCode . ';');
                        return $result;
                    };
                    $textValue = $fn($leadId);
                }
            } catch (Exception $e) {
                error_log("Error in field {$ann['fieldName']}: " . $e->getMessage());
            }
        }

        $result[] = [
            'id' => $ann['id'], // lowercased key
            'fieldName' => $ann['fieldName'],
            'pageNumber' => (int)$ann['pageNumber'],
            'xCoord' => (float)$ann['xCoord'],
            'yCoord' => (float)$ann['yCoord'],
            'boxWidth' => (float)$ann['boxWidth'],
            'boxHeight' => (float)$ann['boxHeight'],
            'fieldValue' => $textValue ?: '',
            'isBold' => isset($ann['isBold']) ? (bool)$ann['isBold'] : false
        ];
    }

    $pdfUrl = '/' . ltrim($pdfInfo['filePath'], '/');

    echo json_encode([
        'success' => true,
        'pdfUrl' => $pdfUrl,
        'filePath' => $pdfInfo['filePath'],
        'paperworkName' => $pdfInfo['paperworkName'],
        'annotations' => $result,
        'learnerInfo' => $learnerInfo
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
