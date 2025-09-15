<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=wmca_wraparound_support_claim_template_report.csv');

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT
        CONCAT(l.firstName, ' ', l.lastName) AS `FullName`,
        IF(lc.start_date != '0000-00-00', DATE_FORMAT(lc.start_date, '%d/%m/%Y'), DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y')) AS `StartDate`,
        IF((oia.learnerID IS NOT NULL) AND (oia.learnerID >= 1), 'On ILR', 'Not On ILR') AS `ILRExportStatus`,
        IF((ocd.ulNumber IS NOT NULL) AND (ocd.ulNumber != ''), ocd.ulNumber, 'N/A') AS `ULN`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `CourseName`,
        IF((oa.aimRef IS NOT NULL) AND (oa.aimRef != ''), oa.aimRef, 'N/A') AS `MainQualificationAimRef`,
        IF((car.compStatus IS NOT NULL) AND (car.compStatus != 0), ics.be_display, 'N/A') AS `ILRCompletionStatus`,
    IF((cc.sof IS NOT NULL) AND (cc.sof != 0), isof.be_display, 'N/A') AS `SOF`
    FROM leads AS l
    LEFT JOIN on_ilr_aims AS oia ON l.ID = oia.learnerID
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
    LEFT JOIN cohort_aims_results AS car ON lc.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN course_cohorts AS cc ON ca.cohortID = cc.ID
    LEFT JOIN funders AS f ON cc.sof = f.ID
    LEFT JOIN ilr_LearnDelFAMType_SOF AS isof ON f.sofCode = isof.code
    LEFT JOIN ilr_CompStatus AS ics ON car.compStatus = ics.code
    WHERE l.ID >= 1 AND cc.sof = 32 AND (lc.start_date BETWEEN '2024-08-01' AND '2025-07-31') OR (ca.start_date BETWEEN '2024-08-01' AND '2025-07-31')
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
$baseQuery .= " GROUP BY l.ID";

$learners = $scdb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array(
    'Full Name',
    'Start Date',
    'ILR Export Status',
    'ULN',
    'Course Name',
    'Main Qualification Aim Reference',
    'ILR Completion Status',
    'SOF'
));

foreach ($learners as $learner) {
    fputcsv($output, 
        array(
            stripslashes($learner->FullName),
            $learner->StartDate,
            stripslashes($learner->ILRExportStatus),
            stripslashes($learner->ULN),
            stripslashes($learner->CourseName),
            stripslashes($learner->MainQualificationAimRef),
            stripslashes($learner->ILRCompletionStatus),
            stripslashes($learner->SOF)
        )
    );
}

fclose($output);
?>