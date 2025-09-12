<?php
include '../../load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=Overall Attendance - Learner Onboarding Coach Dashboard.csv');

$searchValue = $_POST['searchValue'];

$conditions = $_POST['conditions'];

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT 
        cc.ID AS `cohortID`,
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `Cohort`,
        COUNT(DISTINCT lc.learnerID) AS `TotalLearners`,
        COUNT(DISTINCT CASE WHEN car.compStatus IN (3, 6) THEN car.learnerID END) AS `Withdrawn`,
        COUNT(DISTINCT f1.subjectID) AS `PotentialRisk`,
        COUNT(DISTINCT f2.subjectID) AS `AtRisk`,
        COUNT(DISTINCT f3.subjectID) AS `ActionRequired`,
        COUNT(DISTINCT f4.subjectID) AS `Sporadic`
    FROM onboarding_coach_cohorts AS occ
    LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID
    LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID
    LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID)
    LEFT JOIN flags AS f1 ON (lc.learnerID = f1.subjectID AND f1.flagType = 3 AND car.compStatus NOT IN (3, 6))
    LEFT JOIN flags AS f2 ON (lc.learnerID = f2.subjectID AND f2.flagType = 4 AND car.compStatus NOT IN (3, 6))
    LEFT JOIN flags AS f3 ON (lc.learnerID = f3.subjectID AND f3.flagType = 5 AND car.compStatus NOT IN (3, 6))
    LEFT JOIN flags AS f4 ON (lc.learnerID = f4.subjectID AND f4.flagType = 6 AND car.compStatus NOT IN (3, 6))
    WHERE cc.active = 1
";

//apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        cc.cohortNumber LIKE '%$searchValueEscaped%'
    )";
}

// add conditions
$baseQuery .= $conditions;

//add GROUP BY clause
$baseQuery .= " GROUP BY cc.ID";

$learners = $scdb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array(
    'Cohort'
    , 'Total Learners'
    , 'Withdrawn'
    , 'Potential Risk'
    , 'At Risk'
    , 'Action Required'
    , 'Sporadic'
));

foreach ($learners as $learner) {
    fputcsv($output, array(
        stripslashes($learner->Cohort)
        , stripslashes($learner->TotalLearners)
        , stripslashes($learner->Withdrawn)
        , stripslashes($learner->PotentialRisk)
        , stripslashes($learner->AtRisk)
        , stripslashes($learner->ActionRequired)
        , stripslashes($learner->Sporadic)
    ));
}

fclose($output);
?>