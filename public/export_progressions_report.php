<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=progressions_report.csv');

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT
        l.ID AS `leadID`, 
        CONCAT(l.firstName, ' ', l.lastName) AS `Learner`,
        IF((l.emailAddress IS NOT NULL) AND (l.emailAddress != ''), l.emailAddress, 'N/A') AS `Email`,
        IF((l.tel IS NOT NULL) AND (l.tel != ''), l.tel, 'N/A') AS `Tel`,
        CONCAT(oad.line1, ', ', oad.line2, ', ', oad.line3, ', ', oad.postcode) AS `Address`,
        IF((oe.employmentCode IS NOT NULL) AND (oe.employmentCode != 0), ies.fe_display, 'N/A') AS `EmploymentStatus`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `Course`,
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `CohortID`,
        IF((cc.sof IS NOT NULL) AND (cc.sof != 0), isof.fe_display, 'N/A') AS `SOF`,
        IF(ics.fe_display IS NOT NULL, ics.fe_display, 'N/A') AS `CompletionStatus`,
        IF((lc.start_date IS NOT NULL) AND (lc.start_date != '0000-00-00'), DATE_FORMAT(lc.start_date, '%d/%m/%Y'), 'N/A') AS `StartDate`,
        IF((lc.start_date IS NOT NULL) AND (lc.start_date != '0000-00-00'), lc.start_date, 'N/A') AS `StartDateSort`,
        IF((lc.end_date IS NOT NULL) AND (lc.end_date != '0000-00-00'), DATE_FORMAT(lc.end_date, '%d/%m/%Y'), 'N/A') AS `EndDate`,
        IF((lc.end_date IS NOT NULL) AND (lc.end_date != '0000-00-00'), lc.end_date, 'N/A') AS `EndDateSort`,
        CASE 
            WHEN FLOOR(DATEDIFF(DATE_ADD(MIN(lc.start_date), INTERVAL 6 MONTH), CURRENT_DATE()) / 30) > 1 
                THEN CONCAT(
                    FLOOR(DATEDIFF(DATE_ADD(MIN(lc.start_date), INTERVAL 6 MONTH), CURRENT_DATE()) / 30), 
                    ' months, ', 
                    DATEDIFF(DATE_ADD(MIN(lc.start_date), INTERVAL 6 MONTH), CURRENT_DATE()) % 30, 
                    ' days'
                )
            ELSE CONCAT(
                DATEDIFF(DATE_ADD(MIN(lc.start_date), INTERVAL 6 MONTH), CURRENT_DATE()) % 30, 
                ' days'
            )
        END AS `FinalPayment`,
        IF((oia.learnerID IS NOT NULL) AND (oia.learnerID != 0), 'On ILR', 'Not On ILR') AS `ExportStatus`,
        IF(li.status IN ('1','4','6') AND li.active = '1', 'Yes', 'No') AS `BookedInterview`,
        IF((pc.M2Claim IS NOT NULL) AND (pc.M2Claim != ''), pc.M2Claim, 'N/A') AS `M2Claimed`,
        IF((pc.M2ClaimDate IS NOT NULL) AND (pc.M2ClaimDate != '0000-00-00') AND (pc.M2ClaimDate != ''), DATE_FORMAT(pc.M2ClaimDate, '%d/%m/%Y'), 'N/A') AS `M2ClaimDate`,
        IF((pc.M2ClaimDate IS NOT NULL) AND (pc.M2ClaimDate != '0000-00-00') AND (pc.M2ClaimDate != ''), pc.M2ClaimDate, 'N/A') AS `M2ClaimDateSort`,
        IF((pc.M3Claim IS NOT NULL) AND (pc.M3Claim != ''), pc.M3Claim, 'N/A') AS `M3Claimed`,
        IF((pc.M3ClaimDate IS NOT NULL) AND (pc.M3ClaimDate != '0000-00-00') AND (pc.M3ClaimDate != ''), DATE_FORMAT(pc.M3ClaimDate, '%d/%m/%Y'), 'N/A') AS `M3ClaimDate`,
        IF((pc.M3ClaimDate IS NOT NULL) AND (pc.M3ClaimDate != '0000-00-00') AND (pc.M3ClaimDate != ''), pc.M3ClaimDate, 'N/A') AS `M3ClaimDateSort`,
        IF((pp.typeProg IS NOT NULL) AND (pp.typeProg != 0), pt.prog, 'N/A') AS `HistoricProgression`,
        IF((ohp.healthProblemID IS NOT NULL) AND (ohp.healthProblemID != ''), GROUP_CONCAT(CONCAT(ilc.fe_display, IF(ohp.isPrimary, ' (Primary)', '')) SEPARATOR '\n'), 'N/A') AS `LLDD`,
        IF((au.firstName IS NOT NULL) AND (au.firstName != ''), CONCAT(au.firstName, ' ', au.lastName), 'N/A') AS `CareersCoach`
    FROM leads AS l
    LEFT JOIN onboarding_address AS oad ON l.ID = oad.leadID
    LEFT JOIN onboarding_employment AS oe ON l.ID = oe.leadID
    LEFT JOIN ilr_EmpStat AS ies ON oe.employmentCode = ies.code
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID AND lc.courseID = cc.courseID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN funders AS f ON cc.sof = f.ID
    LEFT JOIN ilr_LearnDelFAMType_SOF AS isof ON f.sofCode = isof.code
    LEFT JOIN (select learnerID, compStatus from cohort_aims_results group by learnerID) AS car ON l.ID = car.learnerID
    LEFT JOIN ilr_CompStatus AS ics ON car.compStatus = ics.code
    LEFT JOIN (select learnerID from on_ilr_aims group by learnerID) AS oia ON l.ID = oia.learnerID
    LEFT JOIN (
        SELECT li.* FROM learner_interviews as li 
        WHERE li.interviewDate >= CURDATE()
        GROUP BY li.leadID
    ) AS li ON l.ID = li.leadID
    LEFT JOIN pics_claims AS pc ON l.ID = pc.leadID
    LEFT JOIN pics_progressions AS pp ON l.ID = pp.leadID
    LEFT JOIN progTypes AS pt ON pp.typeProg = pt.ID
    LEFT JOIN onboarding_health_problems AS ohp ON l.ID = ohp.leadID
    LEFT JOIN ilr_LDDCat AS ilc ON ohp.healthProblemID = ilc.code
    LEFT JOIN admin_users AS au ON l.careersCoach = au.userID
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
$baseQuery .= " GROUP BY l.ID, lc.ID";

$learners = $scdb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array(
    'Learner',
    'Email',
    'Tel',
    'Address',
    'EmploymentStatus',
    'Course',
    'CohortID',
    'SOF',
    'CompletionStatus',
    'StartDate',
    'EndDate',
    'FinalPayment',
    'ExportStatus',
    'BookedInterview',
    'M2Claimed',
    'M2ClaimDate',
    'M3Claimed',
    'M3ClaimDate',
    'HistoricProgression',
    'LLDD',
    'CareersCoach'
));

foreach ($learners as $learner) {
    fputcsv($output, 
        array(
            stripslashes($learner->Learner),
            stripslashes($learner->Email),
            stripslashes($learner->Tel),
            stripslashes($learner->Address),
            stripslashes($learner->EmploymentStatus),
            stripslashes($learner->Course),
            stripslashes($learner->CohortID),
            stripslashes($learner->SOF),
            stripslashes($learner->CompletionStatus),
            $learner->StartDate,
            $learner->EndDate,
            stripslashes($learner->FinalPayment),
            stripslashes($learner->ExportStatus),
            stripslashes($learner->BookedInterview),
            stripslashes($learner->M2Claimed),
            $learner->M2ClaimDate,
            stripslashes($learner->M3Claimed),
            $learner->M3ClaimDate,
            stripslashes($learner->HistoricProgression),
            stripslashes($learner->LLDD),
            stripslashes($learner->CareersCoach)
        )
    );
}

fclose($output);
?>