<?php
include 'load.php';

// Read request parameters
$draw = intval($_POST['draw']);
$start = intval($_POST['start']);
$length = intval($_POST['length']);
$orderColumnIndex = $_POST['order'][0]['column'];
$orderColumn = $_POST['columns'][$orderColumnIndex]['data'];
$orderDir = $_POST['order'][0]['dir'];
$searchValue = $_POST['search']['value'];

$conditions = isset($_POST['conditions']) ? $_POST['conditions'] : "";
$whereStatus = isset($_POST['whereStatus']) ? $_POST['whereStatus'] : "";

$today = date('Y-m-d');
$day2 = date('Y-m-d', strtotime($today . "-1 day"));
$day7 = date('Y-m-d', strtotime($today . "-6 days"));
$day8 = date('Y-m-d', strtotime($today . "-7 days"));
$day14 = date('Y-m-d', strtotime($today . "-13 days"));
$day15 = date('Y-m-d', strtotime($today . "-14 days"));
$day21 = date('Y-m-d', strtotime($today . "-20 days"));
$day22 = date('Y-m-d', strtotime($today . "-21 days"));
$day28 = date('Y-m-d', strtotime($today . "-27 days"));

// Build the base query
$baseQuery = "
    WITH CombinedData AS (
    SELECT
        ID,
        status,
        'Learner' AS `Source`,
        ordering
    FROM status
    WHERE active = 1

    UNION

    SELECT
        ID,
        status,
        'Learner Course' AS `Source`,
        NULL AS ordering 
    FROM learner_course_statuses
    WHERE active = 1

    UNION

    SELECT
        '0' AS ID,
        'Contacted' AS status,
        'Manual' AS `Source`,
        NULL AS ordering 
    )

    SELECT
        cd.ID,
        cd.status,
        cd.Source,
        CASE
        	WHEN (cTotal.count IS NOT NULL) AND (cTotal.count != 0) THEN cTotal.count
            WHEN (lTotal.count IS NOT NULL) AND (lTotal.count != 0) THEN lTotal.count
            WHEN (lcTotal.count IS NOT NULL) AND (lcTotal.count != 0) THEN lcTotal.count
            ELSE '0'
        END AS `cases`,
        CASE
        	WHEN (cd1.count IS NOT NULL) AND (cd1.count != 0) THEN cd1.count
            WHEN (ld1.count IS NOT NULL) AND (ld1.count != 0) THEN ld1.count
            WHEN (lcd1.count IS NOT NULL) AND (lcd1.count != 0) THEN lcd1.count
            ELSE '0'
        END AS `day1`,
        CASE
        	WHEN (cd2.count IS NOT NULL) AND (cd2.count != 0) THEN cd2.count
            WHEN (ld2.count IS NOT NULL) AND (ld2.count != 0) THEN ld2.count
            WHEN (lcd2.count IS NOT NULL) AND (lcd2.count != 0) THEN lcd2.count
            ELSE '0'
        END AS `day2`,
        CASE
        	WHEN (cd8.count IS NOT NULL) AND (cd8.count != 0) THEN cd8.count
            WHEN (ld8.count IS NOT NULL) AND (ld8.count != 0) THEN ld8.count
            WHEN (lcd8.count IS NOT NULL) AND (lcd8.count != 0) THEN lcd8.count
            ELSE '0'
        END AS `day8`,
        CASE
        	WHEN (cd15.count IS NOT NULL) AND (cd15.count != 0) THEN cd15.count
            WHEN (ld15.count IS NOT NULL) AND (ld15.count != 0) THEN ld15.count
            WHEN (lcd15.count IS NOT NULL) AND (lcd15.count != 0) THEN lcd15.count
            ELSE '0'
        END AS `day15`,
        CASE
        	WHEN (cd22.count IS NOT NULL) AND (cd22.count != 0) THEN cd22.count
            WHEN (ld22.count IS NOT NULL) AND (ld22.count != 0) THEN ld22.count
            WHEN (lcd22.count IS NOT NULL) AND (lcd22.count != 0) THEN lcd22.count
            ELSE '0'
        END AS `day22`,
        CASE
        	WHEN (cd29.count IS NOT NULL) AND (cd29.count != 0) THEN cd29.count
            WHEN (ld29.count IS NOT NULL) AND (ld29.count != 0) THEN ld29.count
            WHEN (lcd29.count IS NOT NULL) AND (lcd29.count != 0) THEN lcd29.count
            ELSE '0'
        END AS `day29`
    FROM CombinedData AS cd
    LEFT JOIN (
        SELECT
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        WHERE l.status IN (63, 64, 65, 66, 67) " . $conditions . "
    ) AS cTotal ON cd.Source = 'Manual'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        INNER JOIN CombinedData AS cd ON l.status = cd.ID AND cd.Source = 'Learner'
        WHERE l.ID >= 1 " . $conditions . "
        GROUP BY l.status
    ) AS lTotal ON cd.ID = lTotal.ID AND cd.source = 'Learner'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        INNER JOIN CombinedData AS cd ON lc.lcStatus = cd.ID AND cd.Source = 'Learner Course'
        WHERE l.ID >= 1 " . $conditions . "
        GROUP BY lc.lcStatus
    ) AS lcTotal ON cd.ID = lcTotal.ID AND cd.source = 'Learner Course'
    LEFT JOIN (
        SELECT
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        WHERE l.status IN (63, 64, 65, 66, 67) AND l.statusUpdate = '" . $today . "' " . $conditions . "
    ) AS cd1 ON cd.Source = 'Manual'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        INNER JOIN CombinedData AS cd ON l.status = cd.ID AND cd.Source = 'Learner'
        WHERE l.statusUpdate = '" . $today . "' " . $conditions . "
        GROUP BY l.status
    ) AS ld1 ON cd.ID = ld1.ID AND cd.source = 'Learner'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        INNER JOIN CombinedData AS cd ON lc.lcStatus = cd.ID AND cd.Source = 'Learner Course'
        WHERE DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%Y-%m-%d') = '" . $today . "' " . $conditions . "
        GROUP BY lc.lcStatus
    ) AS lcd1 ON cd.ID = lcd1.ID AND cd.source = 'Learner Course'
    LEFT JOIN (
        SELECT
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        WHERE l.status IN (63, 64, 65, 66, 67) AND ((l.statusUpdate <= '" . $day2 . "') AND (l.statusUpdate >= '" . $day7 . "'))" . $conditions . "
    ) AS cd2 ON cd.Source = 'Manual'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        INNER JOIN CombinedData AS cd ON l.status = cd.ID AND cd.Source = 'Learner'
        WHERE ((l.statusUpdate <= '" . $day2 . "') AND (l.statusUpdate >= '" . $day7 . "'))" . $conditions . "
        GROUP BY l.status
    ) AS ld2 ON cd.ID = ld2.ID AND cd.source = 'Learner'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        INNER JOIN CombinedData AS cd ON lc.lcStatus = cd.ID AND cd.Source = 'Learner Course'
        WHERE ((DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%Y-%m-%d') <= '" . $day2 . "') AND (DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%Y-%m-%d') >= '" . $day7 . "'))" . $conditions . "
        GROUP BY lc.lcStatus
    ) AS lcd2 ON cd.ID = lcd2.ID AND cd.source = 'Learner Course'
    LEFT JOIN (
        SELECT
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        WHERE l.status IN (63, 64, 65, 66, 67) AND ((l.statusUpdate <= '" . $day8 . "') AND (l.statusUpdate >= '" . $day14 . "'))" . $conditions . "
    ) AS cd8 ON cd.Source = 'Manual'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        INNER JOIN CombinedData AS cd ON l.status = cd.ID AND cd.Source = 'Learner'
        WHERE ((l.statusUpdate <= '" . $day8 . "') AND (l.statusUpdate >= '" . $day14 . "'))" . $conditions . "
        GROUP BY l.status
    ) AS ld8 ON cd.ID = ld8.ID AND cd.source = 'Learner'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        INNER JOIN CombinedData AS cd ON lc.lcStatus = cd.ID AND cd.Source = 'Learner Course'
        WHERE ((DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%Y-%m-%d') <= '" . $day8 . "') AND (DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%Y-%m-%d') >= '" . $day14 . "'))" . $conditions . "
        GROUP BY lc.lcStatus
    ) AS lcd8 ON cd.ID = lcd8.ID AND cd.source = 'Learner Course'
    LEFT JOIN (
        SELECT
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        WHERE l.status IN (63, 64, 65, 66, 67) AND ((l.statusUpdate <= '" . $day15 . "') AND (l.statusUpdate >= '" . $day21 . "'))" . $conditions . "
    ) AS cd15 ON cd.Source = 'Manual'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        INNER JOIN CombinedData AS cd ON l.status = cd.ID AND cd.Source = 'Learner'
        WHERE ((l.statusUpdate <= '" . $day15 . "') AND (l.statusUpdate >= '" . $day21 . "'))" . $conditions . "
        GROUP BY l.status
    ) AS ld15 ON cd.ID = ld15.ID AND cd.source = 'Learner'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        INNER JOIN CombinedData AS cd ON lc.lcStatus = cd.ID AND cd.Source = 'Learner Course'
        WHERE ((DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%Y-%m-%d') <= '" . $day15 . "') AND (DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%Y-%m-%d') >= '" . $day21 . "'))" . $conditions . "
        GROUP BY lc.lcStatus
    ) AS lcd15 ON cd.ID = lcd15.ID AND cd.source = 'Learner Course'
    LEFT JOIN (
        SELECT
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        WHERE l.status IN (63, 64, 65, 66, 67) AND ((l.statusUpdate <= '" . $day22 . "') AND (l.statusUpdate >= '" . $day28 . "'))" . $conditions . "
    ) AS cd22 ON cd.Source = 'Manual'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        INNER JOIN CombinedData AS cd ON l.status = cd.ID AND cd.Source = 'Learner'
        WHERE ((l.statusUpdate <= '" . $day22 . "') AND (l.statusUpdate >= '" . $day28 . "'))" . $conditions . "
        GROUP BY l.status
    ) AS ld22 ON cd.ID = ld22.ID AND cd.source = 'Learner'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        INNER JOIN CombinedData AS cd ON lc.lcStatus = cd.ID AND cd.Source = 'Learner Course'
        WHERE ((DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%Y-%m-%d') <= '" . $day22 . "') AND (DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%Y-%m-%d') >= '" . $day28 . "'))" . $conditions . "
        GROUP BY lc.lcStatus
    ) AS lcd22 ON cd.ID = lcd22.ID AND cd.source = 'Learner Course'
    LEFT JOIN (
        SELECT
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        WHERE l.status IN (63, 64, 65, 66, 67) AND ((l.statusUpdate <= '" . $day22 . "') AND (l.statusUpdate >= '" . $day28 . "'))" . $conditions . "
    ) AS cd29 ON cd.Source = 'Manual'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        INNER JOIN CombinedData AS cd ON l.status = cd.ID AND cd.Source = 'Learner'
        WHERE l.statusUpdate < '" . $day28 . "'" . $conditions . "
        GROUP BY l.status
    ) AS ld29 ON cd.ID = ld29.ID AND cd.source = 'Learner'
    LEFT JOIN (
        SELECT
            cd.ID AS ID,
            COUNT(l.ID) AS `count`
        FROM leads AS l
        LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
        INNER JOIN CombinedData AS cd ON lc.lcStatus = cd.ID AND cd.Source = 'Learner Course'
        WHERE DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%Y-%m-%d') < '" . $day28 . "'" . $conditions . "
        GROUP BY lc.lcStatus
    ) AS lcd29 ON cd.ID = lcd29.ID AND cd.source = 'Learner Course'
    " . $whereStatus;

// Count total records before filtering
$totalRecordsResult = $scdb->get_row("SELECT COUNT(*) as total FROM ($baseQuery) as temp");
$totalRecords = $totalRecordsResult->total;

// Apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        l.firstName LIKE '%$searchValueEscaped%' OR 
        l.lastName LIKE '%$searchValueEscaped%' OR 
        status.status LIKE '%$searchValueEscaped%' OR 
        c.courseName LIKE '%$searchValueEscaped%'
    )";
}

// Count total records after filtering
$totalFilteredResult = $scdb->get_row("SELECT COUNT(*) as total FROM ($baseQuery) as temp");
$totalFiltered = $totalFilteredResult->total;

// Apply order and limit
if (!empty($whereStatus)) {
    $orderClause = " ORDER BY $orderColumn $orderDir";
} else {
$orderClause = " ORDER BY CASE WHEN ordering IS NULL THEN 1 ELSE 0 END, ordering ASC";}
$baseQuery .= $orderClause . " LIMIT $start, $length";

// Fetch data
$dataResult = $scdb->get_results($baseQuery);

// Prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {
    $data[] = [
        'ID' => $row->ID,
        'status' => $row->status,
        'source' => $row->Source,
        'cases' => $row->cases,
        'day1' => $row->day1,
        'day2' => $row->day2,
        'day8' => $row->day8,
        'day15' => $row->day15,
        'day22' => $row->day22,
        'day29' => $row->day29
    ];
}

// Prepare response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
];

// Return JSON response
echo json_encode($response);
