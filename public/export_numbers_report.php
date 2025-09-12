<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=numbers_report.csv');

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT
        IF((l.firstName IS NOT NULL) AND (l.firstName != ''), CONCAT(l.firstName, ' ', l.lastName), 'N/A') AS `LearnerName`,
        IF((ocd.ulNumber IS NOT NULL) AND (ocd.ulNumber != 0), ocd.ulNumber, 'N/A') AS `ULN`,
        IF((lc.start_date IS NOT NULL) AND (lc.start_date != '0000-00-00'), lc.start_date, IF((ca.start_date IS NOT NULL) AND (ca.start_date != '0000-00-00'), ca.start_date, 'N/A')) AS `StartDate`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `CourseName`,
        IF((cc.sof IS NOT NULL) AND (cc.sof != 0), isof.be_display, 'N/A') AS `SOF`,
        IF((oia.ID IS NOT NULL) AND (oia.ID != 0), 'On ILR', 'Not On ILR') AS `ILRExportStatus`,
        IF((car.compStatus IS NOT NULL) AND (car.compStatus != 0), ics.be_display, 'N/A') AS `ILRCompletionStatus`,
        IF((car.outcome IS NOT NULL) AND (car.outcome != 0), io.be_display, 'N/A') AS `ILROutcomeStatus`,
        CASE
            WHEN car.dateAcheived >= '2021-01-01' THEN DATE_FORMAT(car.dateAcheived, '%d/%m/%Y')
            WHEN (car.dateWithdrawn IS NOT NULL) AND (car.dateWithdrawn != '0000-00-00') THEN DATE_FORMAT(car.dateWithdrawn, '%d/%m/%Y')
            ELSE 'N/A'
        END AS `ActualEndDate`,
        IF((car.endDate IS NOT NULL) AND (car.endDate != 0), DATE_FORMAT(FROM_UNIXTIME(car.endDate), '%d/%m/%Y'), 'N/A') AS `ExpectedEndDate`
    FROM leads AS l
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN course_cohorts AS cc ON lc.courseID = cc.courseID AND lc.cohortID = cc.ID
    LEFT JOIN funders AS f ON cc.sof = f.ID
    LEFT JOIN ilr_LearnDelFAMType_SOF AS isof ON f.sofCode = isof.code
    LEFT JOIN on_ilr_aims AS oia ON l.ID = oia.learnerID
    LEFT JOIN cohort_aims_results AS car ON ca.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN ilr_CompStatus AS ics ON car.compStatus = ics.code
    LEFT JOIN ilr_Outcome AS io ON car.outcome = io.code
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
    'Learner Name',
    'ULN',
    'Start Date',
    'Course Name',
    'SOF',
    'ILR Export Status',
    'ILR Completion Status',
    'ILR Outcome Status',
    'Actual End Date',
    'Expected End Date'
));

foreach ($learners as $learner) {
    fputcsv($output, 
        array(
            stripslashes($learner->LearnerName),
            stripslashes($learner->ULN),
            $learner->StartDate,
            stripslashes($learner->CourseName),
            stripslashes($learner->SOF),
            stripslashes($learner->ILRExportStatus),
            stripslashes($learner->ILRCompletionStatus),
            stripslashes($learner->ILROutcomeStatus),
            stripslashes($learner->ActualEndDate),
            stripslashes($learner->ExpectedEndDate)
        )
    );
}

fclose($output);
?>