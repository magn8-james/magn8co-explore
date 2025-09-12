<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=recruitment_comms_report.csv');

$baseQuery = "
    SELECT
        CONCAT(l.firstName, ' ', l.lastName) AS `fullName`,
        IF(oia.learnerID IS NOT NULL, 'On ILR', 'Not On ILR') AS `exportStatus`,
        IF(lc.start_date != '0000-00-00', DATE_FORMAT(lc.start_date, '%d/%m/%Y'), DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y')) AS `startDate`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `courseName`,
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `cohortNumber`,
        IF((au.firstName IS NOT NULL) AND (au.firstName != ''), CONCAT(au.firstName, ' ', au.lastName), 'N/A') AS `recruiter`
    FROM leads AS l
    LEFT JOIN on_ilr_aims AS oia ON l.ID = oia.learnerID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
    LEFT JOIN cohort_aims_results AS car ON ca.cohortID = car.cohortID AND oa.ID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN admin_users AS au ON l.resourceID = au.userID
    WHERE l.ID >= 1
";

//apply search filter
// if (!empty($searchValue)) {
//     $searchValueEscaped = $scdb->escape($searchValue);
//     $baseQuery .= " AND (
//         l.ID LIKE '%$searchValueEscaped%' OR
//         l.firstName LIKE '%$searchValueEscaped%' OR 
//         l.lastName LIKE '%$searchValueEscaped%' OR 
//         c.funderConRef LIKE '%$searchValueEscaped%' OR 
//         c.courseName LIKE '%$searchValueEscaped%' OR 
//         e.fe_display LIKE '%$searchValueEscaped%' OR 
//         bsi.fe_display LIKE '%$searchValueEscaped%' OR 
//         lc.startDate LIKE '%$searchValueEscaped%' OR 
//         oi.ID LIKE '%$searchValueEscaped%' OR 
//         q.level LIKE '%$searchValueEscaped%' OR 
//         oe.lowWage LIKE '%$searchValueEscaped%'
//     )";
// }

//add GROUP BY clause
$baseQuery .= " GROUP BY l.ID, c.courseName";

$learners = $scdb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array(
    'Full Name',
    'ILR Export Status',
    'Start Date',
    'Course Name',
    'Unique Cohort Reference',
    'Recruiter'
));

foreach ($learners as $learner) {
        fputcsv($output, array(
            stripslashes($learner->fullName),
            $learner->exportStatus,
            $learner->startDate,
            stripslashes($learner->courseName),
            stripslashes($learner->cohortNumber),
            stripslashes($learner->recruiter)
        )
    );
}

fclose($output);
?>