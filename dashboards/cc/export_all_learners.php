<?php
include '../../load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=All Learners - Careers Coach Dashboard.csv');

$searchValue = $_POST['searchValue'];

$conditions = $_POST['conditions'];

$conditions2 = "";
$status = isset($_POST['status']) ? $_POST['status'] : 'All';
$employmentStatus = isset($_POST['employmentStatus']) ? $_POST['employmentStatus'] : 'All';
$m2Claimed = isset($_POST['m2Claimed']) ? $_POST['m2Claimed'] : 'All';
$m3Claimed = isset($_POST['m3Claimed']) ? $_POST['m3Claimed'] : 'All';

if ($status != 'All' && $status != '')
{
    $conditions2 .= " AND lc.lcStatus = '" . $status . "'";
}
if ($employmentStatus != 'All' && $employmentStatus != '')
{
    $conditions2 .= " AND oe.employmentCode = '" . $employmentStatus . "'";
}
if ($m2Claimed == 'Yes')
{
    $conditions2 .= " AND pc.M2Claim = 'Yes'";
}
if ($m2Claimed == 'No')
{
    $conditions2 .= " AND pc.M2Claim != 'Yes'";
}
if ($m3Claimed == 'Yes')
{
    $conditions2 .= " AND pc.M3Claim = 'Yes'";
}
if ($m3Claimed == 'No')
{
    $conditions2 .= " AND pc.M3Claim != 'Yes'";
}

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT 
        l.ID AS `leadID`
        , CONCAT(l.firstName, ' ', l.lastName) AS `Learner`
        , IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') AS `Status`
        , IF((l.emailAddress IS NOT NULL) AND (l.emailAddress != ''), l.emailAddress, 'N/A') AS `Email`
        , IF((l.tel IS NOT NULL) AND (l.tel != ''), l.tel, 'N/A') AS `Tel`
        , cc.ID AS `cohortID`
        , IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `Cohort`
        , c.ID AS `courseID`
        , IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `Course`
        , IF((car.startDate IS NOT NULL) AND (car.startDate != '0'), DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y'), 'N/A') AS `StartDate`
        , IF((car.endDate IS NOT NULL) AND (car.endDate != '0'), DATE_FORMAT(FROM_UNIXTIME(car.endDate), '%d/%m/%Y'), 'N/A') AS `EndDate`
        , IF(ilc.fe_display IS NOT NULL, GROUP_CONCAT(DISTINCT CONCAT(ilc.fe_display, IF(ohp.isPrimary, ' (primary)', '')) SEPARATOR '|'), 'No LLDD') AS `LLDD`
        , IF((ies.be_display IS NOT NULL) AND (ies.be_display != ''), ies.be_display, 'N/A') AS `EmploymentStatus`
        , IF(pc.M2Claim = 'Yes', 'Yes', 'No') AS `M2Claimed`
        , IF(pc.M3Claim = 'Yes', 'Yes', 'No') AS `M3Claimed`
        , CASE
            WHEN 
                COUNT(CASE WHEN lci.type = 'start' THEN 1 ELSE NULL END) >= 1 THEN CASE WHEN lc.startILPStatus = 1 THEN 'Signed' ELSE 'Completed' END
            ELSE 'Outstanding'
        END AS `StartILP`
        , CASE
            WHEN 
                COUNT(CASE WHEN lci.type = 'middle' THEN 1 ELSE NULL END) >= 1 THEN CASE WHEN lc.middleILPStatus = 1 THEN 'Signed' ELSE 'Completed' END
            ELSE 'Outstanding'
        END AS `MiddleILP`
        , CASE
            WHEN 
                COUNT(CASE WHEN lci.type = 'end' THEN 1 ELSE NULL END) >= 1 THEN CASE WHEN lc.endILPStatus = 1 THEN 'Signed' ELSE 'Completed' END
            ELSE 'Outstanding'
        END AS `EndILP`
    FROM careers_coach_cohorts AS ccc
    LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID
    LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID
    LEFT JOIN leads AS l ON lc.learnerID = l.ID
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN courses AS c ON cc.courseID = c.ID
    LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID)
    LEFT JOIN onboarding_health_problems AS ohp ON lc.learnerID = ohp.leadID
    LEFT JOIN ilr_LDDCat AS ilc ON ohp.healthProblemID = ilc.code
    LEFT JOIN onboarding_employment AS oe ON lc.learnerID = oe.leadID
    LEFT JOIN ilr_EmpStat AS ies ON oe.employmentCode = ies.code
    LEFT JOIN pics_claims AS pc ON lc.learnerID = pc.leadID
    LEFT JOIN learner_course_ilp AS lci ON lc.ID = lci.learnerCourseID
    WHERE cc.active = 1 AND lc.learnerID > 0 AND lc.actual != 0 AND car.compStatus NOT IN (3, 6)
";

//apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        l.firstName LIKE '%$searchValueEscaped%' OR 
        l.lastName LIKE '%$searchValueEscaped%' OR 
        CONCAT(l.firstName, ' ', l.lastName) LIKE '%$searchValueEscaped%' OR OR 
        lcs.status LIKE '%$searchValueEscaped%' OR
        l.emailAddress LIKE '%$searchValueEscaped%' OR 
        l.tel LIKE '%$searchValueEscaped%'
    )";
}

// add conditions
$baseQuery .= $conditions . " " . $conditions2;

//add GROUP BY clause
$baseQuery .= " GROUP BY lc.learnerID";

$learners = $scdb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array(
    'Learner'
    , 'Course Status'
    , 'Email'
    , 'Tel'
    , 'Cohort'
    , 'Course'
    , 'Start Date'
    , 'End Date'
    , 'LLDD'
    , 'Employment Status'
    , 'M2 Claimed'
    , 'M3 Claimed'
    , 'Start ILP'
    , 'Middle ILP'
    , 'End ILP'
));

foreach ($learners as $learner) {
    fputcsv($output, array(
        stripslashes($learner->Learner)
        , stripslashes($learner->Status)
        , stripslashes($learner->Email)
        , stripslashes($learner->Tel)
        , stripslashes($learner->Cohort)
        , stripslashes($learner->Course)
        , stripslashes($learner->StartDate)
        , stripslashes($learner->EndDate)
        , stripslashes($learner->LLDD)
        , stripslashes($learner->EmploymentStatus)
        , stripslashes($learner->M2Claimed)
        , stripslashes($learner->M3Claimed)
        , stripslashes($learner->StartILP)
        , stripslashes($learner->MiddleILP)
        , stripslashes($learner->EndILP)
    ));
}

fclose($output);
?>