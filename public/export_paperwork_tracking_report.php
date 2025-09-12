<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=paperwork_tracking_report.csv');

// Ensure the query orders the learners alphabetically by their name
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
        oia.learnerID LIKE '%$searchValueEscaped%' OR 
        fl.name LIKE '%$searchValueEscaped%' OR 
        lci.type LIKE '%$searchValueEscaped%'
    )";
}

//add GROUP BY clause
$baseQuery .= " GROUP BY l.ID";

$learners = $scdb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array('Learner Name', 'Contract Reference', 'Course', 'SOF', 'Start Date', 'ILR Export Status', 'Last Positive Attendance', 'Attendance Flags', 'Absence Count', 'Start ILP Status'));

foreach ($learners as $learner) {
    fputcsv($output, array(stripslashes($learner->fullName), $learner->contractRef, $learner->courseName, $learner->SOF, $learner->startDate, $learner->exportStatus, $learner->lastPositiveAttendance, $learner->flagsInfo, $learner->absenceCount, $learner->startILP));
}

fclose($output);
?>