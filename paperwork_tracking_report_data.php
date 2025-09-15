<?php
include 'load.php';


//params
$draw = intval($_POST['draw']);
$start = intval($_POST['start']);
$length = intval($_POST['length']);
$orderColumnIndex = $_POST['order'][0]['column'];
$orderDir = $_POST['order'][0]['dir'];
$searchValue = $_POST['search']['value'];

// Map the order column index to the actual column name
$columns = ['fullName', 'contractRef', 'courseName', 'exportStatus', 'lastPositiveAttendance', 'attendanceFlags', 'absenceCount', 'startILP'];
$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT l.ID, CONCAT(l.firstName, ' ', l.lastName) AS `fullName`,
    IF((c.funderConRef IS NOT NULL) AND (c.funderConRef != ''), c.funderConRef, 'N/A') AS `contractRef`,
    IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `courseName`,
    IF((cc.sof IS NOT NULL) AND (cc.sof != 0), isof.be_display, 'N/A') AS `SOF`,
    IF((car.startDate IS NOT NULL) AND (car.startDate != 0), DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y'), 'N/A') AS `startDate`,
    IF(oia.learnerID IS NOT NULL, 'On ILR', 'Not On ILR') AS `exportStatus`,
    IF((SELECT MAX(regDate) AS regDate FROM cohort_aim_register WHERE learnerID = l.ID AND attended = 'Present') IS NOT NULL,
        DATE_FORMAT((SELECT MAX(regDate) FROM cohort_aim_register WHERE learnerID = l.ID AND attended = 'Present'), '%d/%m/%Y'), 'No Positive Attendance')
        AS `lastPositiveAttendance`,
    GROUP_CONCAT(DISTINCT CONCAT(fl.name, ' (Severity: ', fl.severity, ')')) AS `flagsInfo`,
    (SELECT COUNT(DISTINCT regDate) FROM cohort_aim_register WHERE learnerID = l.ID AND attended NOT IN ('Present', 'Partial Session')) AS `absenceCount`,
    IF(lci.type IS NOT NULL, 'Completed', 'Outstanding') AS `startILP`
    FROM leads AS l
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN cohort_aims_results AS car ON lc.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID AND lc.courseID = cc.courseID
    LEFT JOIN funders AS f ON cc.sof = f.ID
    LEFT JOIN ilr_LearnDelFAMType_SOF AS isof ON f.sofCode = isof.code
    LEFT JOIN on_ilr_aims AS oia ON l.ID = oia.learnerID
    LEFT JOIN (SELECT f.subjectID, f.flagType, ft.name, ft.severity FROM flags AS f LEFT JOIN flag_types AS ft ON f.flagType = ft.ID) AS fl ON l.ID = fl.subjectID
    LEFT JOIN (SELECT i.learnerCourseID, i.type FROM learner_course_ilp AS i WHERE i.type = 'start') AS lci ON lc.ID = lci.learnerCourseID
    LEFT JOIN status AS s ON l.status = s.ID
    WHERE s.ordering >= 49
";

//apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        l.firstName LIKE '%$searchValueEscaped%' OR 
        l.lastName LIKE '%$searchValueEscaped%' OR 
        c.funderConRef LIKE '%$searchValueEscaped%' OR 
        oi.ID LIKE '%$searchValueEscaped%' OR 
        fl.name LIKE '%$searchValueEscaped%' OR 
        lci.type LIKE '%$searchValueEscaped%'
    )";
}

//add GROUP BY clause
$baseQuery .= " GROUP BY l.ID";

//count total records before filtering
$totalRecordsResult = $scdb->get_row("SELECT COUNT(DISTINCT l.ID) as total FROM leads AS l");
$totalRecords = $totalRecordsResult->total;

//count total records after filtering
$totalFilteredResult = $scdb->get_row("SELECT COUNT(*) as total FROM ($baseQuery) as temp");
$totalFiltered = $totalFilteredResult->total;

//apply ordering and limit
$baseQuery .= " ORDER BY $orderColumn $orderDir LIMIT $start, $length";

//fetch data
$dataResult = $scdb->get_results($baseQuery);

//prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {

    $flagsArray = explode(',', $row->flagsInfo);
    $attendanceFlagList = [];
    foreach ($flagsArray as $flag) {
        // Use regex to extract the flag name and severity
        if (preg_match('/^(.*) \(Severity: (\d+)\)$/', $flag, $matches)) {
            $flagName = trim($matches[1]); // Flag name
            $flagSeverity = (int)trim($matches[2]); // Severity as integer

            $colour = '';
            switch ($flagSeverity) {
                case 1:
                    $colour = "#339933";
                    break;
                case 2:
                    $colour = "#FF5000";
                    break;
                case 3:
                    $colour = "#993333";
                    break;
            }
            $attendanceFlagList[] = "<span style='color: $colour;'>{$flagName}</span>";
        }
    }

    $data[] = [
        'fullName' => "<a href=\"get-learner.php?id={$row->ID}\">" . htmlspecialchars(stripslashes($row->fullName)) . "</a>",
        'contractRef' => $row->contractRef,
        'courseName' => $row->courseName,
        'sof' => $row->SOF,
        'startDate' => $row->startDate,
        'exportStatus' => $row->exportStatus,
        'lastPositiveAttendance' => $row->lastPositiveAttendance,
        'attendanceFlags' => implode(PHP_EOL, $attendanceFlagList),
        'absenceCount' => $row->absenceCount,
        'startILP' => $row->startILP
    ];
}

//prepare ajax response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
];

//return thhe JSON response
header('Content-Type: application/json');
echo json_encode($response);
