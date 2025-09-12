<?php
include '../../load.php';

//params
$draw = intval($_POST['draw']);
$start = intval($_POST['start']);
$length = intval($_POST['length']);
$orderColumnIndex = $_POST['order'][0]['column'];
$orderDir = $_POST['order'][0]['dir'];
$searchValue = $_POST['searchValue'];

$conditions = $_POST['conditions'];

// Map the order column index to the actual column name
$columns = [
    0 => 'cc.cohortNumber',
    1 => 'c.courseName',
    2 => 'MAX(ca.end_date)',
    3 => 'TIMESTAMPDIFF(DAY, NOW(), MAX(ca.end_date))'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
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

//count total records before filtering
$totalRecords = count($scdb->get_results("SELECT DISTINCT cc.ID FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID WHERE cc.active = 1 " . $conditions . " GROUP BY cc.ID HAVING MAX(ca.end_date) >= DATE_FORMAT(NOW(), '%Y-%m-01');"));

$baseQuery .= " ORDER BY $orderColumn $orderDir LIMIT $start, $length";

//fetch data
$dataResult = $scdb->get_results($baseQuery);

//prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {
    $data[] = [
        'Cohort' => "<a href=\"view-cohort.php?cid={$row->cohortID}\" target=\"_blank\">" . htmlspecialchars(stripslashes($row->Cohort)) . "</a>",
        'Course' => "<a href=\"view-course.php?tcid={$row->courseID}\" target=\"_blank\">" . htmlspecialchars(stripslashes($row->Course)) . "</a>",
        'EndDate' => stripslashes($row->EndDate),
        'TimeRemaining' => stripslashes($row->TimeRemaining)
    ];
}

//prepare ajax response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalRecords,
    "data" => $data
];

//return thhe JSON response
header('Content-Type: application/json');
echo json_encode($response);
