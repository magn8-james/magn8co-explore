<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=all_ilr_learners_report.csv');

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT
        IF((ocd.ID IS NOT NULL) AND (ocd.ID != 0), ocd.ID, 'N/A') AS `LearnRefNumber`,
        IF((ocd.ulNumber IS NOT NULL) AND (ocd.ulNumber != ''), ocd.ulNumber, 'N/A') AS `ULN`,
        IF((l.lastName IS NOT NULL) AND (l.lastName != ''), l.lastName, 'N/A') AS `FamilyName`,
        IF((l.firstName IS NOT NULL) AND (l.firstName != ''), l.firstName, 'N/A') AS `GivenName`,
        IF((l.dob IS NOT NULL) AND (l.dob != '0000-00-00'), l.dob, 'N/A') AS `DateOfBirth`,
        IF((oeo.ethnicity IS NOT NULL) AND (oeo.ethnicity != 0), oeo.ethnicity, 'N/A') AS `Ethnicity`,
        IF((ocd.gender IS NOT NULL) AND (ocd.gender != ''), ocd.gender, 'N/A') AS `Sex`,
        IF((olh.lldd IS NOT NULL) AND (olh.lldd != 0), olh.lldd, 'N/A') AS `LLDDHealthProb`,
        IF((s.status IS NOT NULL) AND (s.status != ''), s.status, 'N/A') AS `LearnerStatus`,
        IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') AS `LearnerCourseStatus`,
        COALESCE(
            (
                SELECT ROUND(SUM(ca.plh), 2)
                FROM learner_courses AS lc
                LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
                JOIN our_aims AS oa ON oa.ID = ca.aimID
                WHERE lc.learnerID = l.ID
            ), 
            60
        ) AS `PlanLearnHours`,
        IF((oad.line1 IS NOT NULL) AND (oad.line1 != ''), oad.line1, 'N/A') AS `AddLine1`,
        IF((oad.line2 IS NOT NULL) AND (oad.line2 != ''), oad.line2, 'N/A') AS `AddLine2`,
        IF((oad.line3 IS NOT NULL) AND (oad.line3 != ''), oad.line3, 'N/A') AS `AddLine3`,
        IF((oad.postcode IS NOT NULL) AND (oad.postcode != ''), oad.postcode, 'N/A') AS `Postcode`,
        IF((oad.postcode IS NOT NULL) AND (oad.postcode != ''), oad.postcode, 'N/A') AS `PostcodePrior`,
        IF((l.tel IS NOT NULL) AND (l.tel != ''), l.tel, 'N/A') AS `Mobile`,
        IF((l.emailAddress IS NOT NULL) AND (l.emailAddress != ''), l.emailAddress, 'N/A') AS `Email`,
        IF((ocd.niNumber IS NOT NULL) AND (ocd.niNumber != ''), ocd.niNumber, 'N/A') AS `NINumber`,
        IF((od.post IS NOT NULL) AND (od.post != 0), 'Allowed', 'Not Allowed') AS `ContactByPost`,
        IF((od.phone IS NOT NULL) AND (od.phone != 0), 'Allowed', 'Not Allowed') AS `ContactByPhone`,
        IF((od.email IS NOT NULL) AND (od.email != 0), 'Allowed', 'Not Allowed') AS `ContactByEmail`,
        IF((od.text IS NOT NULL) AND (od.text != 0), 'Allowed', 'Not Allowed') AS `ContactBySMS`,
        CASE
            WHEN (od.preferredMethod IS NOT NULL) AND (od.preferredMethod != 0) THEN
                CASE
                    WHEN od.preferredMethod = 1 THEN 'Post'
                    WHEN od.preferredMethod = 2 THEN 'Phone'
                    WHEN od.preferredMethod = 3 THEN 'Email'
                    WHEN od.preferredMethod = 4 THEN 'SMS'
                    ELSE 'N/A'
                END
            ELSE 'N/A'
        END AS `PreferredContactMethod`,
        IF((opa.maxLevel IS NOT NULL) AND (opa.maxLevel != 0), opa.maxLevel, 'N/A') AS `PriorLevel`,
        IF((opa.maxLevel IS NOT NULL) AND (opa.maxLevel != 0), DATE_SUB(MIN(ca.start_date), INTERVAL 1 WEEK), 'N/A') AS `DateLevelApp`,
        IF((ohp.healthProblemID IS NOT NULL) AND (ohp.healthProblemID != 0), ohp.healthProblemID, 'N/A') AS `LLDDCat`,
        IF((ohpp.healthProblemID IS NOT NULL) AND (ohpp.healthProblemID != 0), ohpp.healthProblemID, 'N/A') AS `PrimaryLLDD`,
        IF((fam.famType IS NOT NULL) AND (fam.famType != ''), fam.famType, 'N/A') AS `LearnFAMType`,
        IF((fam.famCode IS NOT NULL) AND (fam.famCode != ''), fam.famCode, 'N/A') AS `LearnFAMCode`,
        IF((oe.employmentCode IS NOT NULL) AND (oe.employmentCode != 0), oe.employmentCode, 'N/A') AS `EmpStat`,
        IF((oe.employmentCode IS NOT NULL) AND (oe.employmentCode != 0), DATE_SUB(MIN(ca.start_date), INTERVAL 1 WEEK), 'N/A') AS `DateEmpStatApp`,
        CASE 
            WHEN oe.employmentCode = 10 AND oed.employmentLength >= 1 THEN 
                oed.employmentLength 
            ELSE 'N/A' 
        END AS `LOE`,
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
        CASE 
            WHEN oe.employmentCode IN (11, 12) AND ou.unemploymentLength >= 1 THEN 
                ou.unemploymentLength
            ELSE 'N/A' 
        END AS `LOU`,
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
        IF((oe.selfEmployed IS NOT NULL) AND (oe.selfEmployed = 1), iet.be_display, 'N/A') AS `SEI`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `CourseName`,
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `CohortNumber`,
        IF((oa.aimRef IS NOT NULL) AND (oa.aimRef != ''), oa.aimRef, 'N/A') AS `LearnAimRef`,
        IF((oa.aimType IS NOT NULL) AND (oa.aimType != 0), oa.aimType, 'N/A') AS `AimType`,
        ROW_NUMBER() OVER (PARTITION BY l.ID ORDER BY oa.aimType ASC) AS `AimSeqNumber`,
        IF((lc.start_date IS NOT NULL) AND (lc.start_date != '0000-00-00'), lc.start_date, IF((ca.start_date IS NOT NULL) AND (ca.start_date != '0000-00-00'), ca.start_date, 'N/A')) AS `LearnStartDate`,
        IF((lc.end_date IS NOT NULL) AND (lc.end_date != '0000-00-00'), lc.end_date, IF((ca.end_date IS NOT NULL) AND (ca.end_date != '0000-00-00'), ca.end_date, 'N/A')) AS `LearnPlanEndDate`,
        IF((oa.fundModel IS NOT NULL) AND (oa.fundModel != 0), oa.fundModel, 'N/A') AS `FundModel`,
        IF((oa.fundModel = 37) AND (oa.progType = 32), oa.progType, 'N/A') AS `ProgType`,
        IF((ca.deliveryPostcode IS NOT NULL) AND (ca.deliveryPostcode != 0), IF((ca.deliveryPostcode = 98) OR (ca.deliveryPostcode = 99), ca.postcodeOther, v.postcode), 'N/A') AS `DelLocPostCode`,
        IF(((oa.fundModel IS NOT NULL) AND (oa.fundModel != 0)) AND ((oa.fundModel != 37) AND (oa.progType != 32)), oad.postcode, 'N/A') AS `LSDPostcode`,
        IF((oa.fundModel = 37) AND (oa.progType = 32), c.funderConRef, 'N/A') AS `ConRefNumber`,
        IF((car.compStatus IS NOT NULL) AND (car.compStatus != 0), car.compStatus, 'N/A') AS `CompStatus`,
        CASE
            WHEN car.dateAcheived >= '2021-01-01' THEN car.dateAcheived
            WHEN (car.dateWithdrawn IS NOT NULL) AND (car.dateWithdrawn != '0000-00-00') THEN car.dateWithdrawn
            ELSE 'N/A'
        END AS `LearnActEndDate`,
        IF((car.compStatus = 2) AND (oa.aimType = 1) AND (car.dateAcheived >= '2021-01-01'), car.dateAcheived, 'N/A') AS `AchDate`,
        IF(car.compStatus = 3, car.withdrawalReason, 'N/A') AS `WithdrawReason`,
        IF((car.compStatus = 2) OR (car.compStatus = 3), car.outcome, 'N/A') AS `Outcome`,
        IF((delFam.famType IS NOT NULL) AND (delFam.famType != ''), delFam.famType, 'N/A') AS `LearnDelFAMType`,
        IF((delFam.famCode IS NOT NULL) AND (delFam.famCode != ''), delFam.famCode, 'N/A') AS `LearnDelFAMCode`,
        IF((oia.ffi IS NOT NULL) AND (oia.ffi != 0), oia.ffi, 'N/A') AS `FFI`,
        IF((cc.sof IS NOT NULL) AND (cc.sof != 0), f.sofCode, 'N/A') AS `SOF`,
        CASE
            WHEN (oia.apmA IS NOT NULL) AND (oia.apmA != '') THEN 'A'
            WHEN (oia.apmB IS NOT NULL) AND (oia.apmB!= '') THEN 'B'
            WHEN (oia.apmC IS NOT NULL) AND (oia.apmC != '') THEN 'C'
            WHEN (oia.apmD IS NOT NULL) AND (oia.apmD != '') THEN 'D'
            WHEN 
                ((oia.apmA IS NULL) OR (oia.apmA = ''))
                AND ((oia.apmB IS NULL) OR (oia.apmB = ''))
                AND ((oia.apmC IS NULL) OR (oia.apmC = ''))
                AND ((oia.apmD IS NULL) OR (oia.apmD = ''))
            THEN 'N/A'
        END AS `ProvSpecDelMonOccur`,
        CASE
            WHEN (oia.apmA IS NOT NULL) AND (oia.apmA != '') THEN oia.apmA
            WHEN (oia.apmB IS NOT NULL) AND (oia.apmB!= '') THEN oia.apmB
            WHEN (oia.apmC IS NOT NULL) AND (oia.apmC != '') THEN oia.apmC
            WHEN (oia.apmD IS NOT NULL) AND (oia.apmD != '') THEN oia.apmD
            WHEN 
                ((oia.apmA IS NULL) OR (oia.apmA = ''))
                AND ((oia.apmB IS NULL) OR (oia.apmB = ''))
                AND ((oia.apmC IS NULL) OR (oia.apmC = ''))
                AND ((oia.apmD IS NULL) OR (oia.apmD = ''))
            THEN 'N/A'
        END AS `ProvSpecDelMon`,
        IF((l.dateAdded IS NOT NULL) AND (l.dateAdded != '0000-00-00'), l.dateAdded, 'N/A') AS `CreateDate`
    FROM leads AS l
    LEFT JOIN onboarding_equal_opportunities AS oeo ON l.ID = oeo.leadID
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN onboarding_lldd_health AS olh ON l.ID = olh.leadID
    LEFT JOIN onboarding_address AS oad ON l.ID = oad.leadID
    LEFT JOIN onboarding_prior_attainments AS opa ON l.ID = opa.leadID
    LEFT JOIN onboarding_health_problems AS ohp ON l.ID = ohp.leadID AND ohp.isPrimary != 1
    LEFT JOIN onboarding_health_problems AS ohpp ON l.ID = ohpp.leadID AND ohpp.isPrimary = 1
    LEFT JOIN onboarding_employment AS oe ON l.ID = oe.leadID
    LEFT JOIN onboarding_employed AS oed ON l.ID = oed.leadID
    LEFT JOIN onboarding_unemployed AS ou ON l.ID = ou.leadID
    LEFT JOIN onboarding_declaration AS od ON l.ID = od.leadID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
    LEFT JOIN venues AS v ON ca.deliveryPostcode = v.ID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN cohort_aims_results AS car ON ca.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID AND lc.courseID = cc.courseID
    LEFT JOIN funders AS f ON cc.sof = f.ID
    LEFT JOIN on_ilr_aims AS oia ON l.ID = oia.learnerID AND oia.active = 1
    LEFT JOIN on_ilr_learnerFAM AS fam ON fam.ilrAimID = oia.ID
    LEFT JOIN on_ilr_learningDeliveryFAM AS delFam ON delFam.ilrAimID = oia.ID
    LEFT JOIN status AS s ON l.status = s.ID
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN ilr_ESMType_SEI as iet ON oe.selfEmployed = iet.code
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
$baseQuery .= " GROUP BY l.ID, oa.aimName, LLDDCat, fam.famType, fam.famCode, LearnDelFAMType, LearnDelFAMCode";

$learners = $scdb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array(
    'LearnRefNumber',
    'ULN',
    'FamilyName',
    'GivenName',
    'DateOfBirth',
    'Ethnicity',
    'Sex',
    'LLDDHealthProb',
    'LearnerStatus',
    'LearnerCourseStatus',
    'PlanLearnHours',
    'AddLine1',
    'AddLine2',
    'AddLine3',
    'Postcode',
    'PostcodePrior',
    'Mobile',
    'Email',
    'NINumber',
    'ContactByPost',
    'ContactByPhone',
    'ContactByEmail',
    'ContactBySMS',
    'PreferredContactMethod',
    'PriorLevel',
    'DateLevelApp',
    'LLDDCat',
    'PrimaryLLDD',
    'LearnFAMType',
    'LearnFAMCode',
    'EmpStat',
    'DateEmpStatApp',
    'LOE',
    'EII',
    'LOU',
    'BSI',
    'SEI',
    'CourseName',
    'CohortNumber',
    'LearnAimRef',
    'AimType',
    'AimSeqNumber',
    'LearnStartDate',
    'LearnPlanEndDate',
    'FundModel',
    'ProgType',
    'DelLocPostCode',
    'LSDPostcode',
    'ConRefNumber',
    'CompStatus',
    'LearnActEndDate',
    'AchDate',
    'WithdrawReason',
    'Outcome',
    'LearnDelFAMType',
    'LearnDelFAMCode',
    'FFI',
    'SOF',
    'ProvSpecDelMonOccur',
    'ProvSpecDelMon',
    'CreateDate'
));

foreach ($learners as $learner) {
    fputcsv($output, 
        array(
            stripslashes($learner->LearnRefNumber),
            stripslashes($learner->ULN),
            stripslashes($learner->FamilyName),
            stripslashes($learner->GivenName),
            $learner->DateOfBirth,
            stripslashes($learner->Ethnicity),
            stripslashes($learner->Sex),
            stripslashes($learner->LLDDHealthProb),
            stripslashes($learner->LearnerStatus),
            stripslashes($learner->LearnerCourseStatus),
            stripslashes($learner->PlanLearnHours),
            stripslashes($learner->AddLine1),
            stripslashes($learner->AddLine2),
            stripslashes($learner->AddLine3),
            stripslashes($learner->Postcode),
            stripslashes($learner->PostcodePrior),
            stripslashes($learner->Mobile),
            stripslashes($learner->Email),
            stripslashes($learner->NINumber),
            stripslashes($learner->ContactByPost),
            stripslashes($learner->ContactByPhone),
            stripslashes($learner->ContactByEmail),
            stripslashes($learner->ContactBySMS),
            stripslashes($learner->PreferredContactMethod),
            stripslashes($learner->PriorLevel),
            $learner->DateLevelApp,
            stripslashes($learner->LLDDCat),
            stripslashes($learner->PrimaryLLDD),
            stripslashes($learner->LearnFAMType),
            stripslashes($learner->LearnFAMCode),
            stripslashes($learner->EmpStat),
            $learner->DateEmpStatApp,
            stripslashes($learner->LOE),
            stripslashes($learner->EII),
            stripslashes($learner->LOU),
            stripslashes($learner->BSI),
            stripslashes($learner->SEI),
            stripslashes($learner->CourseName),
            stripslashes($learner->CohortNumber),
            stripslashes($learner->LearnAimRef),
            stripslashes($learner->AimType),
            stripslashes($learner->AimSeqNumber),
            $learner->LearnStartDate,
            $learner->LearnPlanEndDate,
            stripslashes($learner->FundModel),
            stripslashes($learner->ProgType),
            stripslashes($learner->DelLocPostCode),
            stripslashes($learner->LSDPostcode),
            stripslashes($learner->ConRefNumber),
            stripslashes($learner->CompStatus),
            $learner->LearnActEndDate,
            $learner->AchDate,
            stripslashes($learner->WithdrawReason),
            stripslashes($learner->Outcome),
            stripslashes($learner->LearnDelFAMType),
            stripslashes($learner->LearnDelFAMCode),
            stripslashes($learner->FFI),
            stripslashes($learner->SOF),
            stripslashes($learner->ProvSpecDelMonOccur),
            stripslashes($learner->ProvSpecDelMon),
            $learner->CreateDate
        )
    );
}

fclose($output);
?>