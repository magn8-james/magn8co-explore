<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=coding_check_report.csv');

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT
        l.ID AS `leadID`,
        CONCAT(l.firstName, ' ', l.lastName) AS `fullName`,
        IF((c.funderConRef IS NOT NULL) AND (c.funderConRef != ''), c.funderConRef, 'N/A') AS `contractRef`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `courseName`,
        IF((cc.sof IS NOT NULL) AND (cc.sof != 0), isof.be_display, 'N/A') AS `SOF`,
        IF((s.status IS NOT NULL) AND (s.status != ''), s.status, 'N/A') AS `LearnerStatus`,
        IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') AS `LearnerCourseStatus`,
        IF(oa.aimName IS NOT NULL, GROUP_CONCAT(DISTINCT oa.aimName ORDER BY oa.aimName ASC SEPARATOR ', '), 'N/A') AS `learningAims`,
        IF((lldf.famType IS NOT NULL) AND (lldf.famType != ''), lldf.famType, 'N/A') AS `famType`,
        CASE
            WHEN lldf.famType = 'DAM' THEN dam.be_display
            WHEN lldf.famType = 'LDM' THEN CONCAT(ldm.code, ' - ', ldm.be_display)
            WHEN lldf.famType = 'RES' THEN '1 - Learning aim restarted'
        END AS `famValue`,
        IF(e.fe_display IS NOT NULL, e.fe_display, 'N/A') AS `employmentStatus`,
        IF(bsi.fe_display IS NOT NULL, bsi.fe_display, 'N/A') AS `bsi`,
        IF(lc.start_date != '0000-00-00', DATE_FORMAT(lc.start_date, '%d/%m/%Y'), DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y')) AS `startDate`,
        IF(oia.learnerID IS NOT NULL, 'On ILR', 'Not On ILR') AS `exportStatus`,
        IF(q.fe_display IS NOT NULL, q.fe_display, 'No Prior Qualifications') AS `priorAttainment`,
        IF((lc.start_date != '0000-00-00') AND (l.dob != '0000-00-00'), TIMESTAMPDIFF(YEAR, l.dob, lc.start_date), TIMESTAMPDIFF(YEAR, l.dob, FROM_UNIXTIME(car.startDate))) AS `startAge`,
        IF(cs.fe_display IS NOT NULL, GROUP_CONCAT(distinct(cs.fe_display) SEPARATOR ', '), 'N/A') AS `completionStatus`,
        IF(oed.lowWage = '2', 'Yes', 'No') AS `lowWage`,
        IF((h.changeDate IS NOT NULL) OR (h.changeDate != '0000-00-00'), DATE_FORMAT(h.changeDate, '%d/%m/%Y'), 'N/A') AS `pocDate`
    FROM leads AS l
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID AND lc.courseID = cc.courseID
    LEFT JOIN funders AS f ON cc.sof = f.ID
    LEFT JOIN ilr_LearnDelFAMType_SOF AS isof ON f.sofCode = isof.code
    LEFT JOIN status AS s ON l.status = s.ID
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
    LEFT JOIN on_ilr_aims AS oia ON l.ID = oia.learnerID AND oia.active = 1
    LEFT JOIN learner_learningDeliveryFAM AS lldf ON oa.ID = lldf.aimID AND ((l.ID = lldf.learnerID) OR (lldf.learnerID = 0))
    LEFT JOIN ilr_LearnDelFAMType_DAM AS dam ON lldf.famCode = dam.code AND lldf.famType = 'DAM'
    LEFT JOIN ilr_LearnDelFAMType_LDM AS ldm ON lldf.famCode = ldm.code AND lldf.famType = 'LDM'
    LEFT JOIN onboarding_prior_attainments AS opa ON l.ID = opa.leadID
    LEFT JOIN ilr_PriorLevel AS q ON opa.maxLevel = q.code
    LEFT JOIN onboarding_employment AS oe ON l.ID = oe.leadID
    LEFT JOIN ilr_EmpStat AS e ON oe.employmentCode = e.code
    LEFT JOIN onboarding_unemployed AS ou ON l.ID = ou.leadID
    LEFT JOIN ilr_ESMType_BSI AS bsi ON ou.benefits = bsi.code
    LEFT JOIN cohort_aims_results AS car ON ca.cohortID = car.cohortID AND oa.ID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN ilr_CompStatus AS cs ON car.compStatus = cs.code
    LEFT JOIN onboarding_employed AS oed ON l.ID = oed.leadId
    LEFT JOIN (
                SELECT sh.leadID, sh.changeDate
                FROM status_history AS sh
                WHERE status = 90
            ) AS h ON l.ID = h.leadID
    WHERE l.ID >= 1
";

// LEFT JOIN on_ilr_learningDeliveryFAM AS delFam ON delFam.ilrAimID = oia.ID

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
$baseQuery .= " GROUP BY l.ID, oa.aimName, famType, famValue";

$learners = $scdb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array(
    'System Identifier',
    'Full Name',
    'Contract Reference',
    'Course Name',
    'SOF',
    'Learner Status',
    'Learner Course Status',
    'Learning Aims',
    'FAM Type',
    'FAM Value',
    'ILR Employment Status',
    'Benefit Status Indicator',
    'Start Date',
    'ILR Export Status',
    'Prior Attainment',
    'Age At Start',
    'ILR Completion Status',
    'Low Wage Learner',
    'Processed Onto Course'
));

foreach ($learners as $learner) {
        fputcsv($output, array(
            $learner->leadID,
            stripslashes($learner->fullName),
            stripslashes($learner->contractRef),
            stripslashes($learner->courseName),
            stripslashes($learner->SOF),
            stripslashes($learner->LearnerStatus),
            stripslashes($learner->LearnerCourseStatus),
            stripslashes($learner->learningAims),
            stripslashes($learner->famType),
            stripslashes($learner->famValue),
            stripslashes($learner->employmentStatus),
            stripslashes($learner->bsi),
            $learner->startDate,
            $learner->exportStatus,
            stripslashes($learner->priorAttainment),
            $learner->startAge,
            stripslashes($learner->completionStatus),
            stripslashes($learner->lowWage),
            $learner->pocDate    
        )
    );
}

fclose($output);
?>