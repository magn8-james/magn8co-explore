<?php
include 'load.php';

// Fetch data
$learners = $scdb->get_results("
    SELECT l.ID, l.firstName, l.lastName, c.courseName, f.flagTime
    FROM leads l
    LEFT JOIN flags f ON f.subjectID = l.ID
    LEFT JOIN learner_courses lc ON lc.learnerID = l.ID
    LEFT JOIN courses c ON c.ID = lc.courseID
    WHERE f.subjectType = 'learner' AND f.flagType = '1' AND lc.active = 1;
");

// Prepare CSV data
header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=absent_report.csv');
$output = fopen('php://output', 'w');
fputcsv($output, ['Learner Name', 'Course', 'Last Absence', 'Absent Streak']);

foreach ($learners as $learner) {
    $absenceStreak = 0;
    $attendance = $scdb->get_col("SELECT attended FROM cohort_aim_register WHERE learnerID = '" . $learner->ID . "' ORDER BY ID DESC;");
    foreach ($attendance as $record) {
        if ($record == "Unauthorised") {
            $absenceStreak += 1;
        } else {
            break;
        }
    }

    fputcsv($output, [
        $learner->firstName . ' ' . $learner->lastName,
        $learner->courseName,
        date("jS F \a\\t H:i", $learner->flagTime),
        $absenceStreak
    ]);
}

fclose($output);
exit;
