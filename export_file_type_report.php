<?php


include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=file_type_report.csv');

// Base query modified to include document information
$baseQuery = "
    SELECT 
        l.ID, 
        CONCAT(l.firstName, ' ', l.lastName) AS `fullName`,
        IF((ocd.ulNumber IS NOT NULL) AND (ocd.ulNumber != ''), ocd.ulNumber, 'N/A') AS `ULN`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `CourseName`,
        IF(lc.start_date != '0000-00-00', DATE_FORMAT(lc.start_date, '%d/%m/%Y'), 
           DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y')) AS `StartDate`,
        IF(cc.cohortNumber IS NOT NULL, cc.cohortNumber, 'N/A') AS `cohortNumber`,
        IF((c.funderConRef IS NOT NULL) OR (c.funderConRef = ''), c.funderConRef, 'N/A') AS `contractRef`,
        IF(oia.learnerID IS NOT NULL, 'On ILR', 'Not On ILR') AS `exportStatus`,
        IF(ics.fe_display IS NOT NULL, ics.fe_display, 'N/A') AS `completionStatus`,
        IF(io.fe_display IS NOT NULL, io.fe_display, 'N/A') AS `outcomeStatus`,
        GROUP_CONCAT(DISTINCT f.type ORDER BY f.type ASC) as docTypes
    FROM leads AS l
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID
    LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID
    LEFT JOIN cohort_aims_results AS car ON ca.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN on_ilr AS oi ON l.ID = oi.learnerID
    LEFT JOIN on_ilr_aims as oia ON oi.ID = oia.onIlrID
    LEFT JOIN ilr_CompStatus as ics ON oia.completionStatus = ics.code
    LEFT JOIN ilr_Outcome as io ON oia.outcome = io.code
    LEFT JOIN learner_docs AS ld ON l.ID = ld.leadID
    LEFT JOIN file_types AS f ON ld.fileType = f.ID
    LEFT JOIN status AS s ON l.status = s.ID
    WHERE s.ordering >= 44
";

if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        l.firstName LIKE '%$searchValueEscaped%' OR 
        l.lastName LIKE '%$searchValueEscaped%' OR 
        cc.cohortNumber LIKE '%$searchValueEscaped%' OR 
        c.funderConRef LIKE '%$searchValueEscaped%' OR 
        oi.ID LIKE '%$searchValueEscaped%' OR 
        ics.fe_display LIKE '%$searchValueEscaped%' OR 
        io.fe_display LIKE '%$searchValueEscaped%'
    )";
}

$baseQuery .= " GROUP BY l.ID";

$learners = $scdb->get_results($baseQuery);

// Create headers
$headers = array(
    'Learner Name',
    'ULN',
    'Course Name',
    'Start Date',
    'Cohort ID',
    'Contract Reference',
    'ILR Export Status',
    'ILR Completion Status',
    'ILR Outcome Status',
    'Document Type'
);

// Write CSV
$output = fopen('php://output', 'w');
fputcsv($output, $headers);

foreach ($learners as $learner) {
    // Get array of document types for this learner
    $docTypes = !empty($learner->docTypes) ? explode(',', $learner->docTypes) : array('No Documents');

    // Create a row for each document type
    foreach ($docTypes as $docType) {
        $row = array(
            stripslashes($learner->fullName),
            $learner->ULN,
            $learner->CourseName,
            $learner->StartDate,
            $learner->cohortNumber,
            $learner->contractRef,
            $learner->exportStatus,
            $learner->completionStatus,
            $learner->outcomeStatus,
            trim($docType) // The document type
        );

        fputcsv($output, $row);
    }
}

fclose($output);
// include 'load.php';

// header('Content-Type: text/csv');
// header('Content-Disposition: attachment;filename=file_type_report.csv');

// //get all possible file types
// $fileTypesQuery = "SELECT DISTINCT type FROM file_types ORDER BY type ASC";
// $fileTypes = $scdb->get_results($fileTypesQuery);

// //get learner data with a separate query for file types
// $baseQuery = "
//     SELECT 
//         l.ID, 
//         CONCAT(l.firstName, ' ', l.lastName) AS `fullName`,
//         IF((ocd.ulNumber IS NOT NULL) AND (ocd.ulNumber != ''), ocd.ulNumber, 'N/A') AS `ULN`,
//         IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `CourseName`,
//         IF(lc.start_date != '0000-00-00', DATE_FORMAT(lc.start_date, '%d/%m/%Y'), 
//            DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y')) AS `StartDate`,
//         IF(cc.cohortNumber IS NOT NULL, cc.cohortNumber, 'N/A') AS `cohortNumber`,
//         IF((c.funderConRef IS NOT NULL) OR (c.funderConRef = ''), c.funderConRef, 'N/A') AS `contractRef`,
//         IF(oi.ID IS NOT NULL, oi.ID, 'N/A') AS `exportStatus`,
//         IF(ics.fe_display IS NOT NULL, ics.fe_display, 'N/A') AS `completionStatus`,
//         IF(io.fe_display IS NOT NULL, io.fe_display, 'N/A') AS `outcomeStatus`
//     FROM leads AS l
//     LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
//     LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
//     LEFT JOIN courses AS c ON lc.courseID = c.ID
//     LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID
//     LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID
//     LEFT JOIN cohort_aims_results AS car ON ca.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
//     LEFT JOIN on_ilr AS oi ON l.ID = oi.learnerID
//     LEFT JOIN on_ilr_aims as oia ON oi.ID = oia.onIlrID
//     LEFT JOIN ilr_CompStatus as ics ON oia.completionStatus = ics.code
//     LEFT JOIN ilr_Outcome as io ON oia.outcome = io.code
//     LEFT JOIN status AS s ON l.status = s.ID
//     WHERE s.ordering >= 44
// ";

// if (!empty($searchValue)) {
//     $searchValueEscaped = $scdb->escape($searchValue);
//     $baseQuery .= " AND (
//         l.firstName LIKE '%$searchValueEscaped%' OR 
//         l.lastName LIKE '%$searchValueEscaped%' OR 
//         cc.cohortNumber LIKE '%$searchValueEscaped%' OR 
//         c.funderConRef LIKE '%$searchValueEscaped%' OR 
//         oi.ID LIKE '%$searchValueEscaped%' OR 
//         ics.fe_display LIKE '%$searchValueEscaped%' OR 
//         io.fe_display LIKE '%$searchValueEscaped%'
//     )";
// }

// $baseQuery .= " GROUP BY l.ID";

// //get learner document types in a separate query
// $docTypesQuery = "
//     SELECT 
//         l.ID as learnerID,
//         f.type as docType
//     FROM leads l
//     LEFT JOIN learner_docs ld ON l.ID = ld.leadID
//     LEFT JOIN file_types f ON ld.fileType = f.ID
//     WHERE f.type IS NOT NULL
// ";

// $docTypes = $scdb->get_results($docTypesQuery);

// //create a mapping of learner IDs to their document types
// $learnerDocTypes = array();
// foreach ($docTypes as $doc) {
//     if (!isset($learnerDocTypes[$doc->learnerID])) {
//         $learnerDocTypes[$doc->learnerID] = array();
//     }
//     $learnerDocTypes[$doc->learnerID][] = $doc->docType;
// }

// $learners = $scdb->get_results($baseQuery);

// //create headers
// $headers = array(
//     'Learner Name',
//     'ULN',
//     'Course Name',
//     'Start Date',
//     'Cohort ID',
//     'Contract Reference',
//     'ILR Export Status',
//     'ILR Completion Status',
//     'ILR Outcome Status'
// );

// //add file type headers
// foreach ($fileTypes as $type) {
//     $headers[] = $type->type;
// }

// // Write CSV
// $output = fopen('php://output', 'w');
// fputcsv($output, $headers);

// foreach ($learners as $learner) {
//     $row = array(
//         stripslashes($learner->fullName),
//         $learner->ULN,
//         $learner->CourseName,
//         $learner->StartDate,
//         $learner->cohortNumber,
//         $learner->contractRef,
//         $learner->exportStatus,
//         $learner->completionStatus,
//         $learner->outcomeStatus
//     );

//     //add yes or no for documents
//     foreach ($fileTypes as $type) {
//         $hasDoc = isset($learnerDocTypes[$learner->ID]) &&
//             in_array($type->type, $learnerDocTypes[$learner->ID]);
//         $row[] = $hasDoc ? 'Yes' : ''; //empty string or yes based on the document beeen present
//     }

//     fputcsv($output, $row);
// }

// fclose($output);
