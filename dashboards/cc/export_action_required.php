<?php
include '../../load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=Action Required - Careers Coach Dashboard.csv');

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
        IF((ics.be_display IS NOT NULL AND ics.be_display != ''), ics.be_display, 'N/A') AS `CompletionStatus`,
        CASE
            WHEN es.sendDate IS NOT NULL AND cn.dateAdded IS NOT NULL THEN
                CASE
                    WHEN es.sendDate > cn.dateAdded THEN DATE_FORMAT(es.sendDate, '%d/%m/%Y \at\ %H:%i')
                    WHEN cn.dateAdded > es.sendDate THEN DATE_FORMAT(cn.dateAdded, '%d/%m/%Y \at\ %H:%i')
                END
            ELSE 'N/A'
        END AS `LastContact`,
        CASE
            WHEN es.sendDate IS NOT NULL AND cn.dateAdded IS NOT NULL THEN
                CASE
                    WHEN es.sendDate > cn.dateAdded THEN 'Email/SMS'
                    WHEN cn.dateAdded > es.sendDate THEN 'Note'
                END
            ELSE 'N/A'
        END AS `ContactType`,
        CASE
            WHEN es.sendDate IS NOT NULL AND cn.dateAdded IS NOT NULL THEN
                CASE
                    WHEN es.sendDate > cn.dateAdded THEN CONCAT(au.firstName, ' ', au.lastName)
                    WHEN cn.dateAdded > es.sendDate THEN CONCAT(au.firstName, ' ', au.lastName)
                END
            ELSE 'N/A'
        END AS `ContactedBy`
    FROM careers_coach_cohorts AS ccc
    LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID
    LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID
    LEFT JOIN leads AS l ON lc.learnerID = l.ID
    LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID)
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN email_send AS es ON lc.learnerID = es.leadID
    LEFT JOIN customer_notes AS cn ON lc.learnerID = cn.leadID
    LEFT JOIN admin_users AS au ON (es.sendDate > cn.dateAdded AND es.agentID = au.userID) OR (cn.dateAdded > es.sendDate AND cn.userID = au.userID)
    LEFT JOIN flags AS f ON (lc.learnerID = f.subjectID AND f.flagType = 5)
    LEFT JOIN ilr_CompStatus AS ics ON car.compStatus = ics.code
    WHERE cc.active = 1 AND f.flagType = 5 AND car.compStatus = 1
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
    , 'Completion Status'
    , 'Last Contact'
    , 'Contact Type'
    , 'Contacted By'
));

foreach ($learners as $learner) {
    fputcsv($output, array(
        stripslashes($learner->Learner)
        , stripslashes($learner->Status)
        , stripslashes($learner->Email)
        , stripslashes($learner->Tel)
        , stripslashes($learner->CompletionStatus)
        , stripslashes($learner->LastContact)
        , stripslashes($learner->ContactType)
        , stripslashes($learner->ContactedBy)
    ));
}

fclose($output);
?>