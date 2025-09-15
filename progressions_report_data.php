<?php
include 'load.php';


//params
$draw = intval($_POST['draw']);
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 25;
$orderColumnIndex = $_POST['order'][0]['column'];
$orderDir = $_POST['order'][0]['dir'];
$searchValue = $_POST['searchValue'];

// Map the order column index to the actual column name
$columns = [
    0 => 'CONCAT(l.firstName, " ", l.lastName)',
    1 => 'l.emailAddress',
    2 => 'l.tel',
    3 => 'CONCAT(oad.line1, ", ", oad.line2, ", ", oad.line3, ", ", oad.postcode)',
    4 => 'ies.fe_display',
    5 => 'c.courseName',
    6 => 'cc.cohortNumber',
    7 => 'isof.fe_display',
    8 => 'ics.fe_display',
    9 => 'DATE_FORMAT(lc.start_date, "%d/%m/%Y")',
    10 => 'DATE_FORMAT(lc.end_date, "%d/%m/%Y")',
    11 => 'CASE 
            WHEN FLOOR(DATEDIFF(DATE_ADD(MIN(ca.start_date), INTERVAL 6 MONTH), CURRENT_DATE()) / 30) > 1 
                THEN CONCAT(
                    FLOOR(DATEDIFF(DATE_ADD(MIN(ca.start_date), INTERVAL 6 MONTH), CURRENT_DATE()) / 30), 
                    " months, ", 
                    DATEDIFF(DATE_ADD(MIN(ca.start_date), INTERVAL 6 MONTH), CURRENT_DATE()) % 30, 
                    " days"
                )
            ELSE CONCAT(
                DATEDIFF(DATE_ADD(MIN(ca.start_date), INTERVAL 6 MONTH), CURRENT_DATE()) % 30, 
                " days"
            )
        END',
    12 => 'IF((oia.learnerID IS NOT NULL) AND (oia.learnerID != 0), "On ILR", "Not On ILR")',
    13 => 'IF(li.status IN ("1", "4", "6") AND li.active = "1", "Yes", "No")',
    14 => 'IF((pc.M2Claim IS NOT NULL) AND (pc.M2Claim != ""), pc.M2Claim, "N/A")',
    15 => 'DATE_FORMAT(pc.M2ClaimDate, "%d/%m/%Y")',
    16 => 'IF((pc.M3Claim IS NOT NULL) AND (pc.M3Claim != ""), pc.M3Claim, "N/A")',
    17 => 'DATE_FORMAT(pc.M3ClaimDate, "%d/%m/%Y")',
    18 => 'IF((pp.typeProg IS NOT NULL) AND (pp.typeProg != 0), pt.prog, "N/A")',
    19 => 'IF((ilc.fe_display IS NOT NULL) AND (ilc.fe_display != ""), GROUP_CONCAT(CONCAT(ilc.fe_display, IF(ohp.isPrimary, " (Primary)", "")) SEPARATOR "<br>"), "N/A")',
    20 => 'IF((au.firstName IS NOT NULL) AND (au.firstName != ""), CONCAT(au.firstName, " ", au.lastName), "N/A")'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT
        l.ID AS `leadID`, 
        CONCAT(l.firstName, ' ', l.lastName) AS `Learner`,
        IF((l.emailAddress IS NOT NULL) AND (l.emailAddress != ''), l.emailAddress, 'N/A') AS `Email`,
        IF((l.tel IS NOT NULL) AND (l.tel != ''), l.tel, 'N/A') AS `Tel`,
        CONCAT(oad.line1, ', ', oad.line2, ', ', oad.line3, ', ', oad.postcode) AS `Address`,
        IF((oe.employmentCode IS NOT NULL) AND (oe.employmentCode != 0), ies.fe_display, 'N/A') AS `EmploymentStatus`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `Course`,
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `CohortID`,
        IF((cc.sof IS NOT NULL) AND (cc.sof != 0), isof.fe_display, 'N/A') AS `SOF`,
        IF(ics.fe_display IS NOT NULL, ics.fe_display, 'N/A') AS `CompletionStatus`,
        IF((lc.start_date IS NOT NULL) AND (lc.start_date != '0000-00-00'), DATE_FORMAT(lc.start_date, '%d/%m/%Y'), 'N/A') AS `StartDate`,
        IF((lc.start_date IS NOT NULL) AND (lc.start_date != '0000-00-00'), lc.start_date, 'N/A') AS `StartDateSort`,
        IF((lc.end_date IS NOT NULL) AND (lc.end_date != '0000-00-00'), DATE_FORMAT(lc.end_date, '%d/%m/%Y'), 'N/A') AS `EndDate`,
        IF((lc.end_date IS NOT NULL) AND (lc.end_date != '0000-00-00'), lc.end_date, 'N/A') AS `EndDateSort`,
        CASE 
            WHEN FLOOR(DATEDIFF(DATE_ADD(MIN(lc.start_date), INTERVAL 6 MONTH), CURRENT_DATE()) / 30) > 1 
                THEN CONCAT(
                    FLOOR(DATEDIFF(DATE_ADD(MIN(lc.start_date), INTERVAL 6 MONTH), CURRENT_DATE()) / 30), 
                    ' months, ', 
                    DATEDIFF(DATE_ADD(MIN(lc.start_date), INTERVAL 6 MONTH), CURRENT_DATE()) % 30, 
                    ' days'
                )
            ELSE CONCAT(
                DATEDIFF(DATE_ADD(MIN(lc.start_date), INTERVAL 6 MONTH), CURRENT_DATE()) % 30, 
                ' days'
            )
        END AS `FinalPayment`,
        IF((oia.learnerID IS NOT NULL) AND (oia.learnerID != 0), 'On ILR', 'Not On ILR') AS `ExportStatus`,
        IF(li.status IN ('1','4','6') AND li.active = '1', 'Yes', 'No') AS `BookedInterview`,
        IF((pc.M2Claim IS NOT NULL) AND (pc.M2Claim != ''), pc.M2Claim, 'N/A') AS `M2Claimed`,
        IF((pc.M2ClaimDate IS NOT NULL) AND (pc.M2ClaimDate != '0000-00-00') AND (pc.M2ClaimDate != ''), DATE_FORMAT(pc.M2ClaimDate, '%d/%m/%Y'), 'N/A') AS `M2ClaimDate`,
        IF((pc.M2ClaimDate IS NOT NULL) AND (pc.M2ClaimDate != '0000-00-00') AND (pc.M2ClaimDate != ''), pc.M2ClaimDate, 'N/A') AS `M2ClaimDateSort`,
        IF((pc.M3Claim IS NOT NULL) AND (pc.M3Claim != ''), pc.M3Claim, 'N/A') AS `M3Claimed`,
        IF((pc.M3ClaimDate IS NOT NULL) AND (pc.M3ClaimDate != '0000-00-00') AND (pc.M3ClaimDate != ''), DATE_FORMAT(pc.M3ClaimDate, '%d/%m/%Y'), 'N/A') AS `M3ClaimDate`,
        IF((pc.M3ClaimDate IS NOT NULL) AND (pc.M3ClaimDate != '0000-00-00') AND (pc.M3ClaimDate != ''), pc.M3ClaimDate, 'N/A') AS `M3ClaimDateSort`,
        IF((pp.typeProg IS NOT NULL) AND (pp.typeProg != 0), pt.prog, 'N/A') AS `HistoricProgression`,
        IF((ohp.healthProblemID IS NOT NULL) AND (ohp.healthProblemID != ''), GROUP_CONCAT(CONCAT(ilc.fe_display, IF(ohp.isPrimary, ' (Primary)', '')) SEPARATOR '<br>'), 'N/A') AS `LLDD`,
        IF((au.firstName IS NOT NULL) AND (au.firstName != ''), CONCAT(au.firstName, ' ', au.lastName), 'N/A') AS `CareersCoach`
    FROM leads AS l
    LEFT JOIN onboarding_address AS oad ON l.ID = oad.leadID
    LEFT JOIN onboarding_employment AS oe ON l.ID = oe.leadID
    LEFT JOIN ilr_EmpStat AS ies ON oe.employmentCode = ies.code
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID AND lc.courseID = cc.courseID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN funders AS f ON cc.sof = f.ID
    LEFT JOIN ilr_LearnDelFAMType_SOF AS isof ON f.sofCode = isof.code
    LEFT JOIN (select learnerID, compStatus from cohort_aims_results group by learnerID) AS car ON l.ID = car.learnerID
    LEFT JOIN ilr_CompStatus AS ics ON car.compStatus = ics.code
    LEFT JOIN (select learnerID from on_ilr_aims group by learnerID) AS oia ON l.ID = oia.learnerID
    LEFT JOIN (
        SELECT li.* FROM learner_interviews as li 
        WHERE li.interviewDate >= CURDATE()
        GROUP BY li.leadID
    ) AS li ON l.ID = li.leadID
    LEFT JOIN pics_claims AS pc ON l.ID = pc.leadID
    LEFT JOIN pics_progressions AS pp ON l.ID = pp.leadID
    LEFT JOIN progTypes AS pt ON pp.typeProg = pt.ID
    LEFT JOIN onboarding_health_problems AS ohp ON l.ID = ohp.leadID
    LEFT JOIN ilr_LDDCat AS ilc ON ohp.healthProblemID = ilc.code
    LEFT JOIN admin_users AS au ON l.careersCoach = au.userID
";

//apply search filter
// if (!empty($searchValue)) {
//     $searchValueEscaped = $scdb->escape($searchValue);
//     $baseQuery .= " AND (
//         l.firstName LIKE '%$searchValueEscaped%' OR 
//         l.lastName LIKE '%$searchValueEscaped%' OR 
//         CONCAT(l.firstName, ' ', l.lastName) LIKE '%$searchValueEscaped%' OR
//         ft.type LIKE '%$searchValueEscaped%'
//     )";
// }

//add GROUP BY clause
$baseQuery .= " GROUP BY l.ID, lc.ID";

//count total records before filtering
$totalRecords = $scdb->get_var("
    SELECT
        COUNT(DISTINCT l.ID) 
    FROM leads AS l
");

//count total records after filtering
$totalFilteredResult = $scdb->get_row("SELECT COUNT(*) as total FROM ($baseQuery) as temp");
$totalFiltered = $totalFilteredResult->total;

//modify the ORDER BY clause based on the selected column
if ($orderColumnIndex == 9)
{
    //special handling for date sorting
    $baseQuery .= " ORDER BY StartDateSort $orderDir LIMIT $start, $length";
}
else if ($orderColumnIndex == 10)
{
    //special handling for date sorting
    $baseQuery .= " ORDER BY EndDateSort $orderDir LIMIT $start, $length";
}
else if ($orderColumnIndex == 15)
{
    //special handling for date sorting
    $baseQuery .= " ORDER BY M2ClaimDateSort $orderDir LIMIT $start, $length";
}
else if ($orderColumnIndex == 17)
{
    //special handling for date sorting
    $baseQuery .= " ORDER BY M3ClaimDateSort $orderDir LIMIT $start, $length";
}
else if ($orderColumnIndex)
{
    $baseQuery .= " ORDER BY $orderColumn $orderDir LIMIT $start, $length";
}
else
{
    $baseQuery .= " ORDER BY 1 ASC LIMIT $start, $length";
}

//fetch data
$dataResult = $scdb->get_results($baseQuery);

//prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {
    $data[] = [
        'Learner' => "<a href=\"get-learner.php?id={$row->leadID}\">" . htmlspecialchars(stripslashes($row->Learner)) . "</a>",
        'Email' => stripslashes($row->Email),
        'Tel' => stripslashes($row->Tel),
        'Address' => stripslashes($row->Address),
        'EmploymentStatus' => stripslashes($row->EmploymentStatus),
        'Course' => stripslashes($row->Course),
        'CohortID' => stripslashes($row->CohortID),
        'SOF' => stripslashes($row->SOF),
        'CompletionStatus' => stripslashes($row->CompletionStatus),
        'StartDate' => $row->StartDate,
        'EndDate' => $row->EndDate,
        'FinalPayment' => stripslashes($row->FinalPayment),
        'ExportStatus' => stripslashes($row->ExportStatus),
        'BookedInterview' => stripslashes($row->BookedInterview),
        'M2Claimed' => stripslashes($row->M2Claimed),
        'M2ClaimDate' => $row->M2ClaimDate,
        'M3Claimed' => stripslashes($row->M3Claimed),
        'M3ClaimDate' => $row->M3ClaimDate,
        'HistoricProgression' => stripslashes($row->HistoricProgression),
        'LLDD' => stripslashes($row->LLDD),
        'CareersCoach' => stripslashes($row->CareersCoach)
    ];
}

//prepare ajax response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
];

// var_dump($baseQuery, $data);

//return thhe JSON response
header('Content-Type: application/json');
echo json_encode($response);
