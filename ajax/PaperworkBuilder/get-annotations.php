<?php
include '../../load.php';
header('Content-Type: application/json');

try {
    $pdfId = isset($_GET['pdfId']) ? (int)$_GET['pdfId'] : null;
    $pageNumber = isset($_GET['pageNumber']) ? (int)$_GET['pageNumber'] : null;

    if (!$pdfId || !$pageNumber) {
        throw new Exception('PDF ID and page number are required');
    }

    $query = "SELECT * FROM annotations WHERE pdfId = $pdfId AND pageNumber = $pageNumber";
    $annotations = $scdb->get_results($query);

    echo json_encode([
        'success' => true,
        'data' => $annotations
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
