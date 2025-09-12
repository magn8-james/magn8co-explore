<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=progression_check_report.csv');

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT
        CONCAT(l.firstName, ' ', l.lastName) AS `FullName`,
        IF((s.status IS NOT NULL) AND (s.status != ''), s.status, 'N/A') AS `LearnerStatus`,
        IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') AS `LearnerCourseStatus`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `CourseName`,
        IF(lc.start_date != '0000-00-00', DATE_FORMAT(lc.start_date, '%d/%m/%Y'), DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y')) AS `StartDate`,
        IF((oia.learnerID IS NOT NULL) AND (oia.learnerID >= 1), 'On ILR', 'Not On ILR') AS `ILRExportStatus`,
        IF((car.compStatus IS NOT NULL) AND (car.compStatus != 0), ics.be_display, 'N/A') AS `ILRCompletionStatus`,
        CASE
            WHEN car.outcome IS NOT NULL AND car.outcome != 0 THEN
                CASE
                    WHEN car.outcome IN (1, 2) THEN io.be_display
                    WHEN car.outcome = 3 THEN iwr.be_display
                    ELSE 'N/A'
                END
            ELSE 'N/A'
        END AS `ILROutcomeStatus`,
        IF((oa.fundModel = 37) AND (oa.progType = 32), ipt.be_display, 'N/A') AS `ProgressionType`,
        IF((li.interviewOfferedDate IS NOT NULL) AND (li.interviewOfferedDate != '0000-00-00'), DATE_FORMAT(MAX(li.interviewOfferedDate), '%d/%m/%Y'), 'N/A') AS `InterviewOffered`,
        IF((li.interviewEmployer IS NOT NULL) AND (li.interviewEmployer != 0), e.companyName, 'N/A') AS `Employer`,
        CASE
            WHEN (li.jobTitle IS NOT NULL) AND (li.jobTitle != 0) THEN
                CASE
                    WHEN li.jobTitle != 9999999 THEN j.jobTitle
                    ELSE li.othJobTitle
                END
            ELSE 'N/A'
        END AS `JobTitle`,
        IF((li.interviewDate IS NOT NULL) AND (li.interviewDate != '0000-00-00'), DATE_FORMAT(li.interviewDate, '%d/%m/%Y'), 'N/A') AS `InterviewDate`,
        IF((l.careersCoach IS NOT NULL) AND (l.careersCoach != 0), CONCAT(au.firstName, ' ', au.lastName), 'N/A') AS `CareersCoach`,
        IF((pc.M2ClaimDate IS NOT NULL) AND (pc.M2ClaimDate != '0000-00-00') AND (pc.M2ClaimDate != ''), DATE_FORMAT(pc.M2ClaimDate, '%d/%m/%Y'), 'N/A') AS `M2ClaimDate`,
        CASE
            WHEN (pc.M2Claim IS NOT NULL) AND (pc.M2Claim != 'Yes') THEN
                CASE
                    WHEN (pc.M2NoClaim IS NOT NULL) AND (pc.M2NoClaim != '') THEN pc.M2NoClaim
                    ELSE 'N/A'
                END
            ELSE 'N/A'
        END AS `M2NotClaimed`,
        IF((pc.M3ClaimDate IS NOT NULL) AND (pc.M3ClaimDate != '0000-00-00') AND (pc.M3ClaimDate != ''), DATE_FORMAT(pc.M3ClaimDate, '%d/%m/%Y'), 'N/A') AS `M3ClaimDate`,
        CASE
            WHEN (pc.M3Claim IS NOT NULL) AND (pc.M3Claim != 'Yes') THEN
                CASE
                    WHEN (pc.M3NoClaim IS NOT NULL) AND (pc.M3NoClaim != '') THEN pc.M3NoClaim
                    ELSE 'N/A'
                END
            ELSE 'N/A'
        END AS `M3NotClaimed`,
        IF((pc.GLAGWClaim IS NOT NULL) AND (pc.GLAGWClaim != ''), pc.GLAGWClaim, 'No') AS `GLAGWOClaimed`,
        IF((pc.GLAGWNoClaim IS NOT NULL) AND (pc.GLAGWNoClaim != ''), pc.GLAGWNoClaim, 'N/A') AS `GLAGWONotClaimed`,
        COALESCE(edu.be_display, emp.be_display, gap.be_display, npe.be_display, oth.be_display, sde.be_display, vol.be_display, 'N/A') AS `DPOutcomeDescription`,
        IF((d.OutStartDate IS NOT NULL) AND (d.OutStartDate != '0000-00-00'), DATE_FORMAT(d.OutStartDate, '%d/%m/%Y'), 'N/A') AS `DPOutcomeStart`,
        IF((oe.employmentCode IS NOT NULL) AND (oe.employmentCode != 0), ies.be_display, 'N/A') AS `ILREmploymentStatus`,
        IF((oe.selfEmployed IS NOT NULL) AND (oe.selfEmployed = 1), iet.be_display, 'N/A') AS `SEI`,
        CASE 
            WHEN oe.employmentCode = 10 AND oed.hoursWorked >= 1 THEN 
                CASE
                    WHEN oed.hoursWorked = 1 OR oed.hoursWorked = 3 THEN 6
                    WHEN oed.hoursWorked = 2 THEN 5
                    WHEN oed.hoursWorked = 4 THEN 7
                    ELSE oed.hoursWorked
                END
            ELSE 'N/A' 
        END AS `EII`
    FROM leads AS l
    LEFT JOIN on_ilr_aims AS oia ON l.ID = oia.learnerID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN status AS s ON l.status = s.ID
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN cohort_aims_results AS car ON lc.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN ilr_CompStatus AS ics ON car.compStatus = ics.code
    LEFT JOIN ilr_Outcome AS io ON car.outcome = io.code
    LEFT JOIN ilr_WithdrawReason AS iwr ON car.withdrawalReason
    LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
    LEFT JOIN ilr_ProgType AS ipt ON oa.progType = ipt.code
    LEFT JOIN learner_interviews AS li ON l.ID = li.leadID
    LEFT JOIN employers AS e ON li.interviewEmployer = e.ID
    LEFT JOIN jobs AS j ON li.jobTitle = j.ID
    LEFT JOIN admin_users AS au ON l.careersCoach = au.userID
    LEFT JOIN pics_claims AS pc ON l.ID = pc.leadID
    LEFT JOIN destination AS d ON l.ID = d.learnerID
    LEFT JOIN ilr_OutType_EDU AS edu ON d.OutType = 'EDU' AND d.OutCode = edu.code
    LEFT JOIN ilr_OutType_EMP AS emp ON d.OutType = 'EMP' AND d.OutCode = emp.code
    LEFT JOIN ilr_OutType_GAP AS gap ON d.OutType = 'GAP' AND d.OutCode = gap.code
    LEFT JOIN ilr_OutType_NPE AS npe ON d.OutType = 'NPE' AND d.OutCode = npe.code
    LEFT JOIN ilr_OutType_OTH AS oth ON d.OutType = 'OTH' AND d.OutCode = oth.code
    LEFT JOIN ilr_OutType_SDE AS sde ON d.OutType = 'SDE' AND d.OutCode = sde.code
    LEFT JOIN ilr_OutType_VOL AS vol ON d.OutType = 'VOL' AND d.OutCode = vol.code
    LEFT JOIN onboarding_employment AS oe ON l.ID = oe.leadID
    LEFT JOIN ilr_EmpStat AS ies ON oe.employmentCode = ies.code
    LEFT JOIN ilr_ESMType_SEI as iet ON oe.selfEmployed = iet.code
    LEFT JOIN onboarding_employed AS oed ON l.ID = oed.leadID
    WHERE l.ID >= 1 AND (lc.start_date >= '2024-02-01') OR (ca.start_date >= '2024-02-01')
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
$baseQuery .= " GROUP BY l.ID, c.courseName, DPOutcomeDescription";

$learners = $scdb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array(
    'FullName',
    'LearnerStatus',
    'LearnerCourseStatus',
    'CourseName',
    'StartDate',
    'ILRExportStatus',
    'ILRCompletionStatus',
    'ILROutcomeStatus',
    'ProgressionType',
    'InterviewOffered',
    'Employer',
    'JobTitle',
    'InterviewDate',
    'CareersCoach',
    'M2ClaimDate',
    'M2NotClaimed',
    'M3ClaimDate',
    'M3NotClaimed',
    'GLAGWOClaimed',
    'GLAGWONotClaimed',
    'DPOutcomeDescription',
    'DPOutcomeStart',
    'ILREmploymentStatus',
    'SEI',
    'EII'
));

foreach ($learners as $learner) {
    fputcsv($output, 
        array(
            stripslashes($learner->FullName),
            stripslashes($learner->LearnerStatus),
            stripslashes($learner->LearnerCourseStatus),
            stripslashes($learner->CourseName),
            $learner->StartDate,
            stripslashes($learner->ILRExportStatus),
            stripslashes($learner->ILRCompletionStatus),
            stripslashes($learner->ILROutcomeStatus),
            stripslashes($learner->ProgressionType),
            $learner->InterviewOffered,
            stripslashes($learner->Employer),
            stripslashes($learner->JobTitle),
            $learner->InterviewDate,
            stripslashes($learner->CareersCoach),
            $learner->M2ClaimDate,
            stripslashes($learner->M2NotClaimed),
            $learner->M3ClaimDate,
            stripslashes($learner->M3NotClaimed),
            stripslashes($learner->GLAGWOClaimed),
            stripslashes($learner->GLAGWONotClaimed),
            stripslashes($learner->DPOutcomeDescription),
            $learner->DPOutcomeStart,
            stripslashes($learner->ILREmploymentStatus),
            stripslashes($learner->SEI),
            stripslashes($learner->EII)
        )
    );
}

fclose($output);
?>