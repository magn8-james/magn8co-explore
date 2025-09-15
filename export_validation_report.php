<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=validation_report.csv');

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT
        l.ID AS `SystemIdentifier`,
        CONCAT(l.firstName, ' ', l.lastName) AS `FullName`,
        IF((lc.funderConRef IS NOT NULL) AND (lc.funderConRef != ''), lc.funderConRef, 'N/A') AS `ContractReference`,
        IF((pe.doNotExportTag IS NOT NULL) AND (pe.doNotExportTag != ''), pe.doNotExportTag, 'N/A') AS `DoNotExport`,
        IF((lc.courseName IS NOT NULL) AND (lc.courseName != ''), lc.courseName, 'N/A') AS `CourseName`,
        IF(oa.aimName IS NOT NULL, GROUP_CONCAT(DISTINCT oa.aimName ORDER BY oa.aimName ASC SEPARATOR ', '), 'N/A') AS `learningAims`,
        IF(lc.start_date != '0000-00-00', DATE_FORMAT(lc.start_date, '%d/%m/%Y'), DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y')) AS `StartDate`,
        IF((ca.start_date IS NOT NULL) AND (ca.start_date != '0000-00-00'), DATE_FORMAT(ca.start_date, '%d/%m/%Y'), 'N/A') AS `AimStartDate`,
        IF((ca.end_date IS NOT NULL) AND (ca.end_date != '0000-00-00'), DATE_FORMAT(ca.end_date, '%d/%m/%Y'), 'N/A') AS `AimEndDate`,
        IF((car.dateAcheived IS NOT NULL) AND (car.dateAcheived != '0000-00-00'), DATE_FORMAT(car.dateAcheived, '%d/%m/%Y'), 'N/A') AS `AimAchievementDate`,
        IF((oia.learnerID IS NOT NULL) AND (oia.learnerID >= 1), 'On ILR', 'Not On ILR') AS `ILRExportStatus`,
        IF((oe.employmentCode IS NOT NULL) AND (oe.employmentCode != 0), ies.be_display, 'N/A') AS `ILREmploymentStatus`,
        CASE 
            WHEN oe.employmentCode IN (11, 12) AND ((ou.benefits >= 1) OR (oed.benefits)) THEN
                CASE 
                    WHEN (ou.benefits IN (2, 3)) OR (oed.benefits IN (2, 3)) THEN 4
                    ELSE 
                        CASE 
                            WHEN (ou.benefits IS NOT NULL AND ou.benefits != 0) THEN ou.benefits
                            WHEN (oed.benefits IS NOT NULL AND oed.benefits != 0) THEN oed.benefits
                            ELSE 'N/A'
                        END
                END
            ELSE 'N/A' 
        END AS `BSI`,
        IF((car.compStatus IS NOT NULL) AND (car.compStatus != 0), ics.be_display, 'N/A') AS `ILRCompletionStatus`,
        IF((car.outcome IS NOT NULL) AND (car.outcome != 0), io.be_display, 'N/A') AS `ILROutcomeStatus`,
        IF(car.compStatus IN (3, 4), iwr.be_display, 'N/A') AS `ILRWithdrawReason`,
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `UniqueCohortReference`,
        IF((lc.start_date != '0000-00-00') AND (l.dob != '0000-00-00'), TIMESTAMPDIFF(YEAR, l.dob, lc.start_date), TIMESTAMPDIFF(YEAR, l.dob, FROM_UNIXTIME(car.startDate))) AS `AgeAtStart`,
        IF((opa.maxLevel IS NOT NULL) AND (opa.maxLevel != 0), ipl.be_display, 'N/A') AS `PriorAttainment`,
        IF((h.changeDate IS NOT NULL) OR (h.changeDate != '0000-00-00'), DATE_FORMAT(h.changeDate, '%d/%m/%Y'), 'N/A') AS `pocDate`,
        IF((oa.fundModel = 37) AND (oa.progType = 32), ipt.be_display, 'N/A') AS `ProgressionType`,
        IF((li.interviewOfferedDate IS NOT NULL) AND (li.interviewOfferedDate != '0000-00-00'), DATE_FORMAT(MAX(li.interviewOfferedDate), '%d/%m/%Y'), 'N/A') AS `InterviewOffered`,
        IF((carg.regDate IS NOT NULL) AND (carg.regDate != '0000-00-00'), DATE_FORMAT(MAX(carg.regDate), '%d/%m/%Y'), 'N/A') AS `LastPositiveAttendance`,
        IF((pc.M2ClaimDate IS NOT NULL) AND (pc.M2ClaimDate != '0000-00-00'), DATE_FORMAT(pc.M2ClaimDate, '%d/%m/%Y'), 'N/A') AS `M2ClaimDate`,
        IF((pc.M3ClaimDate IS NOT NULL) AND (pc.M3ClaimDate != '0000-00-00'), DATE_FORMAT(pc.M3ClaimDate, '%d/%m/%Y'), 'N/A') AS `M3ClaimDate`,
        COALESCE(
            (
                SELECT ROUND(SUM(ca.plh), 2)
                FROM learner_courses AS lc
                LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
                WHERE lc.learnerID = l.ID
            ), 
            60
        ) AS `PLH`,
        COALESCE(edu.be_display, emp.be_display, gap.be_display, npe.be_display, oth.be_display, sde.be_display, vol.be_display, 'N/A') AS `DPOutcomeDescription`,
        IF((d.OutStartDate IS NOT NULL) AND (d.OutStartDate != '0000-00-00'), DATE_FORMAT(d.OutStartDate, '%d/%m/%Y'), 'N/A') AS `DPOutcomeStart`,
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
        END AS `EII`,
        IF((ca.deliveryPostcode IS NOT NULL) AND (ca.deliveryPostcode != 0), IF((ca.deliveryPostcode = 98) OR (ca.deliveryPostcode = 99), ca.postcodeOther, v.postcode), 'N/A') AS `AimPostcode`,
        IF((ocd.ulNumber IS NOT NULL) AND (ocd.ulNumber != 0), ocd.ulNumber, 'N/A') AS `ULN`,
        (
            SELECT GROUP_CONCAT(ft.type SEPARATOR ', ')
            FROM file_types AS ft
            WHERE ft.active = 1 AND ft.learnerRequired = 1 AND ft.ID NOT IN (
                                                                                SELECT ld.fileType
                                                                                FROM learner_docs AS ld
                                                                                WHERE ld.leadID = l.ID
                                                                            )
        ) AS `OutstandingPaperwork`,
        (
            SELECT GROUP_CONCAT(ft.type SEPARATOR ', ')
            FROM file_types AS ft
            WHERE ft.active = 1 AND ft.learnerRequired = 1 AND ft.ID IN (
                                                                            SELECT ld.fileType
                                                                            FROM learner_docs AS ld
                                                                            WHERE ld.leadID = l.ID AND ld.checked = '2'
                                                                        )
        ) AS `RejectedPaperwork`,
        IF((carg.regDate IS NOT NULL) AND (carg.regDate != '0000-00-00'), DATE_FORMAT(MIN(carg.regDate), '%d/%m/%Y'), 'N/A') AS `FirstPositiveAttendance`
    FROM leads AS l
    LEFT JOIN on_ilr_aims AS oia ON l.ID = oia.learnerID
    LEFT JOIN (select lec.learnerID, lec.cohortID, lec.start_date, c.courseName, c.funderConRef from learner_courses AS lec left join courses as c on lec.courseID = c.ID) as lc on l.ID = lc.learnerID
    LEFT JOIN pics_export AS pe ON l.ID = pe.leadID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
    LEFT JOIN ilr_ProgType AS ipt ON oa.progType = ipt.code
    LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID)
    LEFT JOIN onboarding_employment AS oe ON l.ID = oe.leadID
    LEFT JOIN ilr_EmpStat AS ies ON oe.employmentCode = ies.code
    LEFT JOIN onboarding_employed AS oed ON l.ID = oed.leadID
    LEFT JOIN onboarding_unemployed AS ou ON l.ID = ou.leadID
    LEFT JOIN ilr_CompStatus AS ics ON car.compStatus = ics.code
    LEFT JOIN ilr_Outcome AS io ON car.outcome = io.code
    LEFT JOIN ilr_WithdrawReason AS iwr ON car.withdrawalReason = iwr.code
    LEFT JOIN course_cohorts AS cc ON ca.cohortID = cc.ID
    LEFT JOIN onboarding_prior_attainments AS opa ON l.ID = opa.leadID
    LEFT JOIN ilr_PriorLevel AS ipl ON opa.maxLevel = ipl.code
    LEFT JOIN (
                SELECT sh.leadID, sh.changeDate
                FROM status_history AS sh
                WHERE status = 90
            ) AS h ON l.ID = h.leadID
    LEFT JOIN learner_interviews AS li ON l.ID = li.leadID
    LEFT JOIN cohort_aim_register AS carg ON (ca.ID = carg.cohortAimID AND carg.attended = 'Present')
    LEFT JOIN pics_claims AS pc ON l.ID = pc.leadID
    LEFT JOIN destination AS d ON l.ID = d.learnerID
    LEFT JOIN ilr_OutType_EDU AS edu ON d.OutType = 'EDU' AND d.OutCode = edu.code
    LEFT JOIN ilr_OutType_EMP AS emp ON d.OutType = 'EMP' AND d.OutCode = emp.code
    LEFT JOIN ilr_OutType_GAP AS gap ON d.OutType = 'GAP' AND d.OutCode = gap.code
    LEFT JOIN ilr_OutType_NPE AS npe ON d.OutType = 'NPE' AND d.OutCode = npe.code
    LEFT JOIN ilr_OutType_OTH AS oth ON d.OutType = 'OTH' AND d.OutCode = oth.code
    LEFT JOIN ilr_OutType_SDE AS sde ON d.OutType = 'SDE' AND d.OutCode = sde.code
    LEFT JOIN ilr_OutType_VOL AS vol ON d.OutType = 'VOL' AND d.OutCode = vol.code
    LEFT JOIN ilr_ESMType_SEI as iet ON oe.selfEmployed = iet.code
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN venues AS v ON ca.deliveryPostcode = v.ID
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
$baseQuery .= " GROUP BY l.ID";

$learners = $scdb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array(
    'SystemIdentifier',
    'FullName',
    'ContractReference',
    'DoNotExport',
    'CourseName',
    'learningAims',
    'StartDate',
    'AimStartDate',
    'AimEndDate',
    'AimAchievementDate',
    'ILRExportStatus',
    'ILREmploymentStatus',
    'BSI',
    'ILRCompletionStatus',
    'ILROutcomeStatus',
    'ILRWithdrawReason',
    'UniqueCohortReference',
    'AgeAtStart',
    'PriorAttainment',
    'pocDate',
    'ProgressionType',
    'InterviewOffered',
    'LastPositiveAttendance',
    'M2ClaimDate',
    'M3ClaimDate',
    'PLH',
    'DPOutcomeDescription',
    'DPOutcomeStart',
    'SEI',
    'EII',
    'AimPostcode',
    'ULN',
    'OutstandingPaperwork',
    'RejectedPaperwork',
    'FirstPositiveAttendance'
));

foreach ($learners as $learner) {
    fputcsv($output, 
        array(
            stripslashes($learner->SystemIdentifier),
            stripslashes($learner->FullName),
            stripslashes($learner->ContractReference),
            stripslashes($learner->DoNotExport),
            stripslashes($learner->CourseName),
            stripslashes($learner->learningAims),
            stripslashes($learner->StartDate),
            stripslashes($learner->AimStartDate),
            stripslashes($learner->AimEndDate),
            stripslashes($learner->AimAchievementDate),
            stripslashes($learner->ILRExportStatus),
            stripslashes($learner->ILREmploymentStatus),
            stripslashes($learner->BSI),
            stripslashes($learner->ILRCompletionStatus),
            stripslashes($learner->ILROutcomeStatus),
            stripslashes($learner->ILRWithdrawReason),
            stripslashes($learner->UniqueCohortReference),
            stripslashes($learner->AgeAtStart),
            stripslashes($learner->PriorAttainment),
            stripslashes($learner->pocDate),
            stripslashes($learner->ProgressionType),
            stripslashes($learner->InterviewOffered),
            stripslashes($learner->LastPositiveAttendance),
            stripslashes($learner->M2ClaimDate),
            stripslashes($learner->M3ClaimDate),
            stripslashes($learner->PLH),
            stripslashes($learner->DPOutcomeDescription),
            stripslashes($learner->DPOutcomeStart),
            stripslashes($learner->SEI),
            stripslashes($learner->EII),
            stripslashes($learner->AimPostcode),
            stripslashes($learner->ULN),
            stripslashes($learner->OutstandingPaperwork),
            stripslashes($learner->RejectedPaperwork),
            stripslashes($learner->FirstPositiveAttendance),
        )
    );
}

fclose($output);
?>