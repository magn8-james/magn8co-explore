<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

use Dompdf\Dompdf;

$cus = getCustomer();

include('PDFMerger.php');

$pdf = new PDFMerger;

$docs = $scdb->get_results("SELECT * FROM learner_docs WHERE leadID = '" . $cus['ID'] . "';");
foreach ($docs as $doc) {
	if ($_POST['document_' . $doc->ID] == 1) {
		$pdf->addPDF(FILEPATH . $doc->docName, 'all');
	}
}

$now = date("d_m_Y");
$mergedFile = FILEPATH . '/learner_exports/' . $cus['ID'] . '_Learner_Export_' . $now . '.pdf';
$pdf->merge('file', $mergedFile);

$filename_use = '/learner_exports/' . $cus['ID'] . '_Learner_Export_' . $now . '.pdf';

$inserted = $scdb->insert('learner_docs', ['leadID' => $cus['ID'], 'docName' => $filename_use, 'displayName' => 'Learner Export', 'fileType' => 9, 'agentID' => $auid]);

if ((file_exists($mergedFile)) && (mime_content_type($mergedFile) == 'application/pdf')) {
	header('Content-Type: application/pdf');
	header('Content-Disposition: attachment; filename="' . basename($mergedFile) . '"');
	header('Content-Length: ' . filesize($mergedFile));

	readfile($mergedFile);

	// End the script to prevent further output
	ob_end_flush();
	header('Location: view-learner.php');
} else {
	// If the file does not exist, display an error message
	ob_end_clean(); // Clean buffer
	echo 'Error: Failed to generate the PDF file. Make sure the selected files are PDFs.';
}
