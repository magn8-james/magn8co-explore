<?php
include '../../load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=Withdrawals - Learner Onboarding Coach Dashboard.csv');

$searchValue = $_POST['searchValue'];

$conditions = $_POST['conditions'];

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT 
        l.ID AS `leadID`,
        CONCAT(l.firstName, ' ', l.lastName) AS `Learner`,
        IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') AS `Status`,
        IF((l.emailAddress IS NOT NULL) AND (l.emailAddress != ''), l.emailAddress, 'N/A') AS `Email`,
        IF((l.tel IS NOT NULL) AND (l.tel != ''), l.tel, 'N/A') AS `Tel`,
        c.ID AS `courseID`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `Course`,
        cc.ID AS `cohortID`,
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `Cohort`,
        IF((car.dateWithdrawn IS NOT NULL) AND (car.dateWithdrawn != '0000-00-00'), DATE_FORMAT(car.dateWithdrawn, '%d/%m/%Y'), 'N/A') AS `WithdrawDate`
    FROM onboarding_coach_cohorts AS occ
    LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID
    LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID
    LEFT JOIN leads AS l ON lc.learnerID = l.ID
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN courses AS c ON cc.courseID = c.ID
    LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID)
    LEFT JOIN (SELECT learnerID, COUNT(DISTINCT regDate) AS `days` FROM cohort_aim_register GROUP BY learnerID) AS d ON lc.learnerID = d.learnerID
    WHERE cc.active = 1 AND lc.learnerID > 0 AND car.compStatus IN (3, 6) AND d.days <= 14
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
        l.tel LIKE '%$searchValueEscaped%' OR 
        c.courseName LIKE '%$searchValueEscaped%' OR 
        cc.cohortNumber LIKE '%$searchValueEscaped%' 
    )";
}

// add conditions
$baseQuery .= $conditions;

//add GROUP BY clause
$baseQuery .= " GROUP BY lc.learnerID";

$learners = $scdb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array(
    'Learner'
    , 'Course Status'
    , 'Email'
    , 'Tel'
    , 'Course'
    , 'Cohort'
    , 'Withdraw Date'
));

foreach ($learners as $learner) {
    fputcsv($output, array(
        stripslashes($learner->Learner)
        , stripslashes($learner->Status)
        , stripslashes($learner->Email)
        , stripslashes($learner->Tel)
        , stripslashes($learner->Course)
        , stripslashes($learner->Cohort)
        , stripslashes($learner->WithdrawDate)
    ));
}

fclose($output);
?>