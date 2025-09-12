<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=ncfe_registration_report.csv');

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT
        IF((l.firstName IS NOT NULL) AND (l.firstName != ''), l.firstName, 'N/A') AS `FirstName`,
        IF((l.lastName IS NOT NULL) AND (l.lastName != ''), l.lastName, 'N/A') AS `Surname`,
        IF((ocd.gender IS NOT NULL) AND (ocd.gender != ''), ocd.gender, 'N/A') AS `Sex`,
        IF((oeo.ethnicity IS NOT NULL) AND (oeo.ethnicity != 0), ie.be_display, 'N/A') AS `Ethnicity`,
        IF((s.status IS NOT NULL) AND (s.status != ''), s.status, 'N/A') AS `LearnerStatus`,
        IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') AS `LearnerCourseStatus`,
        IF((lc.start_date IS NOT NULL) AND (lc.start_date != '0000-00-00'), DATE_FORMAT(lc.start_date, '%d/%m/%Y'), IF((ca.start_date IS NOT NULL) AND (ca.start_date != '0000-00-00'), DATE_FORMAT(ca.start_date, '%d/%m/%Y'), 'N/A')) AS `StartDate`,
        IF((oi.ID IS NOT NULL) AND (oi.ID != 0), 'On ILR', 'Not on ILR') AS `ILRExportStatus`,
        IF((oi.uln IS NOT NULL) AND (oi.uln != ''), oi.uln, IF((ocd.ulNumber IS NOT NULL) AND (ocd.ulNumber != 0), ocd.ulNumber, 'N/A')) AS `ULN`,
        IF((l.dob IS NOT NULL) AND (l.dob != '0000-00-00'), DATE_FORMAT(l.dob, '%d/%m/%Y'), 'N/A') AS `DateOfBirth`,
        IF((cc.sof IS NOT NULL) AND (cc.sof != 0), f.sofCode, 'N/A') AS `SOF`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `CourseName`,
        IF((car.compStatus IS NOT NULL) AND (car.compStatus != 0), ics.be_display, 'N/A') AS `ILRCompletionStatus`,
        IF((car.outcome IS NOT NULL) AND (car.outcome != 0), io.be_display, 'N/A') AS `ILROutcomeStatus`,
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `CohortNumber`
    FROM leads AS l
    LEFT JOIN on_ilr AS oi ON l.ID = oi.learnerID
    LEFT JOIN onboarding_equal_opportunities AS oeo ON l.ID = oeo.leadID
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN status AS s ON l.status = s.ID
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN cohort_aims_results AS car ON ca.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID AND lc.courseID = cc.courseID
    LEFT JOIN funders AS f ON cc.sof = f.ID
    LEFT JOIN ilr_CompStatus AS ics ON car.compStatus = ics.code
    LEFT JOIN ilr_Outcome AS io ON car.outcome = io.code
    LEFT JOIN ilr_ethnicity AS ie ON oeo.ethnicity = ie.code
    WHERE l.ID >= 1 AND (lc.start_date BETWEEN '2024-08-01' AND '2025-07-31') OR (ca.start_date BETWEEN '2024-08-01' AND '2025-07-31')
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
    'First Name',
    'Surname',
    'Sex',
    'Ethnicity',
    'Learner Status',
    'Learner Course Status',
    'Start Date',
    'ILR Export Status',
    'ULN',
    'Date Of Birth',
    'SOF',
    'Course Name',
    'ILR Completion Status',
    'ILR Outcome Status',
    'Cohort Number'
));

foreach ($learners as $learner) {
    fputcsv($output, 
        array(
            stripslashes($learner->FirstName),
            stripslashes($learner->Surname),
            stripslashes($learner->Sex),
            stripslashes($learner->Ethnicity),
            stripslashes($learner->LearnerStatus),
            stripslashes($learner->LearnerCourseStatus),
            $learner->StartDate,
            stripslashes($learner->ILRExportStatus),
            stripslashes($learner->ULN),
            $learner->DateOfBirth,
            stripslashes($learner->SOF),
            stripslashes($learner->CourseName),
            stripslashes($learner->ILRCompletionStatus),
            stripslashes($learner->ILROutcomeStatus),
            stripslashes($learner->CohortNumber)
        )
    );
}

fclose($output);
?>