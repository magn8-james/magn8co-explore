<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=skills_bootcamps_datasheets_report.csv');

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT
        l.firstName AS `FirstName`,
        l.lastName AS `Surname`,
        IF((ocd.gender IS NOT NULL) AND (ocd.gender != ''), ocd.gender, 'N/A') AS `Sex`,
        IF((oeo.ethnicity IS NOT NULL) AND (oeo.ethnicity != 0), ie.be_display, 'N/A') AS `Ethnicity`,
        IF(lc.start_date != '0000-00-00', DATE_FORMAT(lc.start_date, '%d/%m/%Y'), DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y')) AS `StartDate`,
        IF((l.emailAddress IS NOT NULL) AND (l.emailAddress != ''), l.emailAddress, 'N/A') AS `Email`,
        IF((l.tel IS NOT NULL) AND (l.tel != ''), l.tel, 'N/A') AS `Mobile`,
        IF((oad.postcode IS NOT NULL) AND (oad.postcode != ''), oad.postcode, 'N/A') AS `Postcode`,
        IF((ocd.ID IS NOT NULL) AND (ocd.ID != 0), ocd.ID, 'N/A') AS `LRN`,
        IF((ocd.ulNumber IS NOT NULL) AND (ocd.ulNumber != ''), ocd.ulNumber, 'N/A') AS `ULN`,
        IF((ocd.niNumber IS NOT NULL) AND (ocd.niNumber != ''), ocd.niNumber, 'N/A') AS `NINumber`,
        IF((oe.employmentCode IS NOT NULL) AND (oe.employmentCode != 0), ies.be_display, 'N/A') AS `ILREmploymentStatus`,
        IF((opa.maxLevel IS NOT NULL) AND (opa.maxLevel != 0), ipl.be_display, 'N/A') AS `PriorAttainment`,
        IF((l.dob IS NOT NULL) AND (l.dob != '0000-00-00'), DATE_FORMAT(l.dob, '%d/%m/%Y'), 'N/A') AS `DateOfBirth`,
        IF((oqp.courseID IS NOT NULL) AND (oqp.courseID != 0), qpc.courseName, 'N/A') AS `QualificationPlanName`,
        IF((olh.lldd IS NOT NULL) AND (olh.lldd != 0), olh.lldd, 'N/A') AS `ILRLearnerDisability`,
        IF((ohp.healthProblemID IS NOT NULL) AND (ohp.healthProblemID != 0), ohp.healthProblemID, 'N/A') AS `ILRLearnerPrimaryLLDD`,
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
        CASE 
            WHEN oe.employmentCode IN (11, 12) AND ou.unemploymentLength >= 1 THEN ou.unemploymentLength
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
        IF((oed.employerName IS NOT NULL) AND (oed.employerName != ''), oed.employerName, 'N/A') AS `EmployerName`,
        IF((oed.postcode IS NOT NULL) AND (oed.postcode != ''), oed.postcode, 'N/A') AS `EmployerPostcode`,
        IF((oia.learnerID IS NOT NULL) AND (oia.learnerID >= 1), 'On ILR', 'Not On ILR') AS `ILRExportStatus`,
        IF((oed.jobTitle IS NOT NULL) AND (oed.jobTitle != ''), oed.jobTitle, 'N/A') AS `CurrentJobTitle`,
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `UniqueCohortReference`,
        IF((oeo.caringResponsibilities IS NOT NULL) AND (oeo.caringResponsibilities != ''), oeo.caringResponsibilities, 'N/A') AS `CaringResponsibilities`,
        IF((opa.level6Subject IS NOT NULL) AND (opa.level6Subject != 0), lo.options, 'N/A') AS `Level6Qualification`,
        IF((oe.planToWork IS NOT NULL) AND (oe.planToWork != ''), oe.planToWork, 'N/A') AS `ContinueWorking`,
        IF((oed.industryWorkingIn IS NOT NULL) AND (oed.industryWorkingIn != 0), iem.options, 'N/A') AS `IndustryWorkingIn`,
        IF((oed.estimatedCurrentSalary IS NOT NULL) AND (oed.estimatedCurrentSalary != 0), oed.estimatedCurrentSalary, 'N/A') AS `CurrentSalary`,
        IF((oed.estimatedCurrentSalaryFrequency IS NOT NULL) AND (oed.estimatedCurrentSalaryFrequency != ''), oed.estimatedCurrentSalaryFrequency, 'N/A') AS `SalaryRate`,
        IF((ou.mostRecentJobTitle IS NOT NULL) AND (ou.mostRecentJobTitle != ''), ou.mostRecentJobTitle, 'N/A') AS `UnemployedRecentOccupation`,
        IF((ou.mostRecentIndustryWorkedIn IS NOT NULL) AND (ou.mostRecentIndustryWorkedIn != ''), ou.mostRecentIndustryWorkedIn, 'N/A') AS `UnemployedRecentIndustry`,
        IF((ou.unemployedReason IS NOT NULL) AND (ou.unemployedReason != ''), ou.unemployedReason, 'N/A') AS `UnemploymentReason`,
        IF((od.courseOptionHeard IS NOT NULL) AND (od.courseOptionHeard != 0), haco.options, 'N/A') AS `HeardBy`,
        IF((od.qualitativeInterview IS NOT NULL) AND (od.qualitativeInterview != ''), od.qualitativeInterview, 'N/A') AS `OptOutSurveys`,
        IF((oed.usualHours IS NOT NULL) AND (oed.usualHours != 0), oed.usualHours, 'N/A') AS `HoursPerWeek`,
        IF((pp.progSalary IS NOT NULL) AND (pp.progSalary != 0), pp.progSalary, 'N/A') AS `CurrentlyEmployedSalary`,
        IF((pp.SBM3Rate IS NOT NULL) AND (pp.SBM3Rate != ''), pp.SBM3Rate, 'N/A') AS `EstimatedSalaryRate`
    FROM leads AS l
    LEFT JOIN on_ilr_aims AS oia ON l.ID = oia.learnerID
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN onboarding_equal_opportunities AS oeo ON l.ID = oeo.leadID
    LEFT JOIN ilr_ethnicity AS ie ON oeo.ethnicity = ie.code
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
    LEFT JOIN cohort_aims_results AS car ON lc.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN onboarding_address AS oad ON l.ID = oad.leadID
    LEFT JOIN onboarding_employment AS oe ON l.ID = oe.leadID
    LEFT JOIN ilr_EmpStat AS ies ON oe.employmentCode = ies.code
    LEFT JOIN onboarding_prior_attainments AS opa ON l.ID = opa.leadID
    LEFT JOIN ilr_PriorLevel AS ipl ON opa.maxLevel = ipl.code
    LEFT JOIN onboarding_qualification_plan AS oqp ON l.ID = oqp.leadID
    LEFT JOIN courses AS qpc ON oqp.courseID = qpc.ID
    LEFT JOIN onboarding_lldd_health AS olh ON l.ID = olh.leadID
    LEFT JOIN onboarding_health_problems AS ohp ON l.ID = ohp.leadID
    LEFT JOIN ilr_ESMType_SEI as iet ON oe.selfEmployed = iet.code
    LEFT JOIN onboarding_employed AS oed ON l.ID = oed.leadID
    LEFT JOIN onboarding_unemployed AS ou ON l.ID = ou.leadID
    LEFT JOIN course_cohorts AS cc ON ca.cohortID = cc.ID
    LEFT JOIN level_6_options AS lo ON opa.level6subject = lo.ID
    LEFT JOIN industries_employment AS iem ON oed.industryWorkingIn = iem.ID
    LEFT JOIN onboarding_declaration AS od ON l.ID = od.leadID
    LEFT JOIN heard_about_course_options AS haco ON od.courseOptionHeard = haco.ID
    LEFT JOIN pics_progressions AS pp ON l.ID = pp.leadID
    WHERE l.ID >= 1 AND oa.progType = 32 AND (lc.start_date BETWEEN '2024-08-01' AND '2025-07-31') OR (ca.start_date BETWEEN '2024-08-01' AND '2025-07-31')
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
    'FirstName',
    'Surname',
    'Sex',
    'Ethnicity',
    'StartDate',
    'Email',
    'Mobile',
    'Postcode',
    'LRN',
    'ULN',
    'NINumber',
    'ILREmploymentStatus',
    'PriorAttainment',
    'DateOfBirth',
    'QualificationPlanName',
    'ILRLearnerDisability',
    'ILRLearnerPrimaryLLDD',
    'SEI',
    'EII',
    'LOU',
    'BSI',
    'EmployerName',
    'EmployerPostcode',
    'ILRExportStatus',
    'CurrentJobTitle',
    'UniqueCohortReference',
    'CaringResponsibilities',
    'Level6Qualification',
    'ContinueWorking',
    'IndustryWorkingIn',
    'CurrentSalary',
    'SalaryRate',
    'UnemployedRecentOccupation',
    'UnemployedRecentIndustry',
    'UnemploymentReason',
    'HeardBy',
    'OptOutSurveys',
    'HoursPerWeek',
    'CurrentlyEmployedSalary',
    'EstimatedSalaryRate'    
));

foreach ($learners as $learner) {
    fputcsv($output, 
        array(
            stripslashes($learner->FirstName),
            stripslashes($learner->Surname),
            stripslashes($learner->Sex),
            stripslashes($learner->Ethnicity),
            $learner->StartDate,
            stripslashes($learner->Email),
            stripslashes($learner->Mobile),
            stripslashes($learner->Postcode),
            stripslashes($learner->LRN),
            stripslashes($learner->ULN),
            stripslashes($learner->NINumber),
            stripslashes($learner->ILREmploymentStatus),
            stripslashes($learner->PriorAttainment),
            $learner->DateOfBirth,
            stripslashes($learner->QualificationPlanName),
            stripslashes($learner->ILRLearnerDisability),
            stripslashes($learner->ILRLearnerPrimaryLLDD),
            stripslashes($learner->SEI),
            stripslashes($learner->EII),
            stripslashes($learner->LOU),
            stripslashes($learner->BSI),
            stripslashes($learner->EmployerName),
            stripslashes($learner->EmployerPostcode),
            stripslashes($learner->ILRExportStatus),
            stripslashes($learner->CurrentJobTitle),
            stripslashes($learner->UniqueCohortReference),
            stripslashes($learner->CaringResponsibilities),
            stripslashes($learner->Level6Qualification),
            stripslashes($learner->ContinueWorking),
            stripslashes($learner->IndustryWorkingIn),
            stripslashes($learner->CurrentSalary),
            stripslashes($learner->SalaryRate),
            stripslashes($learner->UnemployedRecentOccupation),
            stripslashes($learner->UnemployedRecentIndustry),
            stripslashes($learner->UnemploymentReason),
            stripslashes($learner->HeardBy),
            stripslashes($learner->OptOutSurveys),
            stripslashes($learner->HoursPerWeek),
            stripslashes($learner->CurrentlyEmployedSalary),
            stripslashes($learner->EstimatedSalaryRate)
        )
    );
}

fclose($output);
?>