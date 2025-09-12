<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=document_report.csv');

// Ensure the query orders the learners alphabetically by their name
$filter_query = "SELECT ID, firstName, lastName, expectedDocs, checkedDocs FROM leads WHERE docsComplete = '0' ORDER BY firstName, lastName;";

$learners = $scdb->get_results($filter_query);
$requiredDocs = $scdb->get_col("SELECT ID FROM file_types WHERE active = 1 AND learnerRequired = 1;");

$output = fopen('php://output', 'w');
fputcsv($output, array('Learner Name', 'Number Missing', 'Missing Documents'));

foreach ($learners as $learner) {
    $missingDocCount = 0;
    $missingDocs = "";
    $checkedDocs = unserialize($learner->checkedDocs);

    if (strpos($learner->expectedDocs, "a") === 0) {
        $expectedDocs = unserialize($learner->expectedDocs);
        foreach ($expectedDocs as $doc) {
            if (!in_array($doc, $checkedDocs)) {
                $prefix = strlen($missingDocs) == 0 ? "" : ", ";
                $missingDocs .= $prefix . $scdb->get_var("SELECT type FROM file_types WHERE ID = '" . $doc . "';");
                $missingDocCount += 1;
            }
        }
    } else {
        foreach ($requiredDocs as $doc) {
            if (!in_array($doc, $checkedDocs)) {
                $prefix = strlen($missingDocs) == 0 ? "" : ", ";
                $missingDocs .= $prefix . $scdb->get_var("SELECT type FROM file_types WHERE ID = '" . $doc . "';");
                $missingDocCount += 1;
            }
        }
    }

    fputcsv($output, array($learner->firstName . ' ' . $learner->lastName, $missingDocCount, $missingDocs));
}

fclose($output);
?>