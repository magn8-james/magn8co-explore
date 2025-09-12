<?php
include 'load.php';

$id = isset($_GET['cid']) ? $_GET['cid'] : 0;

// Fetch cohort details
$cohort = $scdb->get_row("SELECT *, cc.ID AS `chtID` FROM course_cohorts cc 
    LEFT JOIN courses c ON cc.courseID = c.ID 
    LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID 
    LEFT JOIN accounts a ON a.ID = ca.tutorID 
    LEFT JOIN our_aims oa ON oa.ID = ca.aimID 
    WHERE ca.ID = $id", ARRAY_A);

$loc = $scdb->get_var("SELECT CONCAT(au.firstName, ' ', au.lastName) AS `fullName` FROM admin_users AS au LEFT JOIN onboarding_coach_cohorts AS occ ON au.userID = occ.userID WHERE occ.cohortID = '" . $cohort['chtID'] . "';");

// Fetch learners
$learners = $scdb->get_results("SELECT * FROM learner_courses WHERE cohortID = '" . $cohort['cohortID'] . "'");

// Fetch distinct attendance dates
$attendanceDates = $scdb->get_results("SELECT DISTINCT regDate FROM cohort_aim_register WHERE cohortAimID = '" . $id . "' ORDER BY regDate ASC", ARRAY_A);

// Set CSV file headers
header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="cohort_register.csv"');

// Open output stream
$output = fopen('php://output', 'w');

// Write column headers
$headers = ['cohort Number', 'Learner Onboarding Coach', 'Learner Name', 'Contact Tel', 'Email', 'Planned GLH', 'Actual GLH', 'Remaining GLH'];
foreach ($attendanceDates as $date) {
    $formattedDate = date('d/m/Y', strtotime($date['regDate']));
    $headers[] = "Morning $formattedDate";
    $headers[] = "Afternoon $formattedDate";
    $headers[] = "Evening $formattedDate";
    // Add more sessions if necessary
}
fputcsv($output, $headers);

// Fetch learner details and attendance records, then add to CSV
foreach ($learners as $learner) {
    $ln = $scdb->get_row("SELECT * FROM leads WHERE ID = '" . $learner->learnerID . "'", ARRAY_A);

    $aglh = $scdb->get_var("SELECT SUM(sessionLength) FROM cohort_aim_register WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "'");
    $row = [
        $cohort['cohortNumber'],
        $loc,
        $ln['firstName'] . ' ' . $ln['lastName'],
        $ln['tel'],
        $ln['emailAddress'],
        $cohort['plh'],
        $aglh,
        number_format($cohort['plh'] - $aglh, 2)
    ];

    foreach ($attendanceDates as $date) {
        $regDate = $date['regDate'];
        $morning = $scdb->get_row("SELECT * FROM cohort_aim_register WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND sessionType IN ('Morning', 'Masterclass') AND regDate = '" . $regDate . "'", ARRAY_A);
        $afternoon = $scdb->get_row("SELECT * FROM cohort_aim_register WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND sessionType IN ('Afternoon', 'Masterclass') AND regDate = '" . $regDate . "'", ARRAY_A);
        $evening = $scdb->get_row("SELECT * FROM cohort_aim_register WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND sessionType IN ('Evening', 'Masterclass') AND regDate = '" . $regDate . "'", ARRAY_A);

        $row[] = $morning ? $morning['attended'] : 'N/A';
        $row[] = $afternoon ? $afternoon['attended'] : 'N/A';
        $row[] = $evening ? $evening['attended'] : 'N/A';
    }

    fputcsv($output, $row);
}

// Close the output stream
fclose($output);
exit;
