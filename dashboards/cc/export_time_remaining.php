<?php
include '../../load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=Time Remaining - Careers Coach Dashboard.csv');

$searchValue = $_POST['searchValue'];

$conditions = $_POST['conditions'];

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT 
        cc.ID AS `cohortID`,
        c.ID AS `courseID`,
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `Cohort`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `Course`,
        IF((MAX(ca.end_date) IS NOT NULL) AND (MAX(ca.end_date) != '0000-00-00 00:00:00'), DATE_FORMAT(MAX(ca.end_date), '%d/%m/%Y'), 'N/A') AS `EndDate`,
        IF((MAX(ca.end_date) IS NOT NULL) AND (MAX(ca.end_date) != '0000-00-00 00:00:00'), 
            CONCAT(
                CASE
                    WHEN TIMESTAMPDIFF(MONTH, NOW(), MAX(ca.end_date)) > 0 THEN
                        CONCAT(
                            TIMESTAMPDIFF(MONTH, NOW(), MAX(ca.end_date)),
                            ' month',
                            CASE
                                WHEN TIMESTAMPDIFF(MONTH, NOW(), MAX(ca.end_date)) > 1 THEN 's, '
                                ELSE ', '
                            END
                        )
                    ELSE ''
                END,
                CASE
                    WHEN FLOOR((TIMESTAMPDIFF(DAY, NOW(), MAX(ca.end_date)) - (TIMESTAMPDIFF(MONTH, NOW(), MAX(ca.end_date)) * 30.436875)) / 7) > 0 THEN
                        CONCAT(
                            FLOOR((TIMESTAMPDIFF(DAY, NOW(), MAX(ca.end_date)) - (TIMESTAMPDIFF(MONTH, NOW(), MAX(ca.end_date)) * 30.436875)) / 7),
                            ' week',
                            CASE
                                WHEN FLOOR((TIMESTAMPDIFF(DAY, NOW(), MAX(ca.end_date)) - (TIMESTAMPDIFF(MONTH, NOW(), MAX(ca.end_date)) * 30.436875)) / 7) > 1 THEN 's, '
                                ELSE ', '
                            END
                        )
                    ELSE ''
                END,
                CASE
                    WHEN MOD(TIMESTAMPDIFF(DAY, NOW(), MAX(ca.end_date)), 7) > 0 THEN
                        CONCAT(
                            MOD(TIMESTAMPDIFF(DAY, NOW(), MAX(ca.end_date)), 7),
                            ' day',
                            CASE
                                WHEN MOD(TIMESTAMPDIFF(DAY, NOW(), MAX(ca.end_date)), 7) > 1 THEN 's'
                                ELSE ''
                            END
                        )
                    ELSE ''
                END
            ),
        'N/A') AS `TimeRemaining`
    FROM careers_coach_cohorts AS ccc
    LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID
    LEFT JOIN courses AS c ON cc.courseID = c.ID
    LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID
    WHERE cc.active = 1
";

// add conditions
$baseQuery .= $conditions;

//add GROUP BY clause
$baseQuery .= " GROUP BY cc.ID HAVING MAX(ca.end_date) >= DATE_FORMAT(NOW(), '%Y-%m-01')";

$learners = $scdb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array(
    'Cohort'
    , 'Course'
    , 'End Date'
    , 'Time Remaining'
));

foreach ($learners as $learner) {
    fputcsv($output, array(
        stripslashes($learner->Cohort)
        , stripslashes($learner->Course)
        , stripslashes($learner->EndDate)
        , stripslashes($learner->TimeRemaining)
    ));
}

fclose($output);
?>