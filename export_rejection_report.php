<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=rejection_report.csv');

// Ensure the query orders the learners alphabetically by their name
$filter_query = "SELECT l.firstName, l.lastName, ld.docName, ld.displayName, rr.name as reason, ld.notes 
                FROM learner_docs ld 
                JOIN leads l ON ld.leadID = l.ID 
                JOIN rejection_reasons rr ON ld.rejectReason = rr.ID 
                WHERE ld.checked = 2 
                ORDER BY l.firstName, l.lastName;";

$docs = $scdb->get_results($filter_query);

$output = fopen('php://output', 'w');
fputcsv($output, array('Learner Name', 'Document', 'Reason', 'Notes'));

foreach ($docs as $doc) {
    fputcsv($output, array($doc->firstName . ' ' . $doc->lastName, $doc->displayName, $doc->reason, $doc->notes));
}

fclose($output);
?>