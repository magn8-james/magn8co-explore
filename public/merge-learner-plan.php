<?php
include 'load.php';

$cus = getCustomer();

if(!$cus) die;

$part1 = $scdb->get_var("SELECT docName FROM learner_docs WHERE leadID = $cus[ID] AND displayName = 'Enrolment Form - Part 1' ORDER BY ID DESC");
$part2 = $scdb->get_var("SELECT docName FROM learner_docs WHERE leadID = $cus[ID] AND displayName = 'Enrolment Form - Part 2' ORDER BY ID DESC");
$selfd = $scdb->get_var("SELECT docName FROM learner_docs WHERE leadID = $cus[ID] AND displayName = 'Enrolment Form - Self Declaration' ORDER BY ID DESC");

if($part1 && $part2) {
    $files = [
        "A" => $_SERVER['DOCUMENT_ROOT'] . "\\uploaded_docs\\$part1",
        "B" => $_SERVER['DOCUMENT_ROOT'] . "\\uploaded_docs\\$part2",
    ];

    if($selfd) {
        $files['C'] = $_SERVER['DOCUMENT_ROOT'] . "\\uploaded_docs\\$selfd";
    }

    $pdf = new \mikehaertl\pdftk\Pdf($files, [
        'command' => 'C:\Program Files (x86)\PDFtk\bin\pdftk.exe',
        'useExec' => true
    ]);

    $pdf->cat(1, 'end', 'A');
    $pdf->cat(1, 'end', 'B');

    if($selfd) {
        $pdf->cat(1,'end', 'C');
    }

    $fileName = rand(10001,99999) . "_" . $cus['ID'] . "_Form_Merged_Unsigned.pdf";

    if(!file_exists($_SERVER['DOCUMENT_ROOT'] . "\\uploaded_docs")) {
        mkdir($_SERVER['DOCUMENT_ROOT'] . "\\uploaded_docs", 0777, true);
    }

    $result = $pdf->saveAs($_SERVER['DOCUMENT_ROOT'] . "\\uploaded_docs\\$fileName");

    if ($result === false) {
        die( $pdf->getError() );
    }

    global $scdb, $auid;

    $scdb->insert('learner_docs', [
        'leadID' => $cus['ID'],
        'docName' => $fileName,
        'displayName' => 'Enrolment Form - Merged (Unsigned)',
        'agentID' => $auid,
        'deleteDate' => 'NULL'
    ]);

    $scdb->insert('learner_history', [
        'leadID' => $cus['ID'],
        'action' => "The document - '". $fileName ."' was uploaded",
        'userID' => $auid
    ]);

    header('Location: send-to-esign.php');
}