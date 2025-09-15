<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=filtered_all-source-report.csv');

$where_date = $_POST['where_date'];
$and_source = $_POST['and_source'];
$and_status = $_POST['and_status'];
$and_sourceUser = $_POST['and_sourceUser'];
$and_event = $_POST['and_event'];
$onc = $_POST['onc'];
$oc_array = $_POST['oc_array'];

$hiddenSourceList = [
    '0',
    '1.77E+15',
    'Зарабатывай>>> http://safronov.byethost12.com/',
    'продажа тугоплавких металлов',
    '1.78E+15',
    '1.55E+11',
    '14472960201'.
    '6.32E+12',
    'deleted',
    '6.78E+11',
    '6.86E+11',
    '18626391609',
    '+17186464342',
    '6.32E+12',
    '14472960201'
];

$sourceQuery = "
    WITH CombinedData AS (
        SELECT
            ls.source AS source,
            lt.utmSource AS utmSource,
            'Match' AS sourceTable
        FROM lead_sources AS ls
        JOIN (
            SELECT DISTINCT utmSource
            FROM lead_tracking
            WHERE utmSource IS NOT NULL AND utmSource != '' AND utmSource NOT IN ('" . implode( "', '" , $hiddenSourceList ) . "')
        ) AS lt ON ls.source = lt.utmSource

        UNION

        SELECT
            ls.source AS source,
            NULL AS utmSource,
            'lead_sources_only' AS sourceTable
        FROM lead_sources AS ls
        WHERE NOT EXISTS (
            SELECT 1
            FROM lead_tracking lt
            WHERE lt.utmSource = ls.source AND lt.utmSource NOT IN ('" . implode( "', '" , $hiddenSourceList ) . "')
        )

        UNION

        SELECT
            NULL AS source,
            lt.utmSource AS utmSource,
            'lead_tracking_only' AS sourceTable
        FROM lead_tracking lt
        WHERE lt.utmSource IS NOT NULL AND lt.utmSource != '' AND lt.utmSource NOT IN ('" . implode( "', '" , $hiddenSourceList ) . "')
        AND NOT EXISTS (
            SELECT 1
            FROM lead_sources ls
            WHERE ls.source = lt.utmSource
        )
    )
";

$learners = $scdb->get_results("
    SELECT l.*
    FROM leads AS l
    LEFT JOIN lead_sources AS ls ON l.sourceID = ls.ID
    LEFT JOIN lead_tracking AS lt ON l.ID = lt.leadID
    $where_date $and_source $and_status $and_sourceUser $and_event
    GROUP BY l.ID
    ORDER BY ID ASC
");
$learner_array = array();
$lc = 0;
$ilrc = 0;
foreach ($learners as $learner) {
    $onCourseCount = $scdb->get_var("SELECT COUNT(*) FROM learner_courses WHERE learnerID = '" . $learner->ID . "'");
    $onILRCount = $scdb->get_var("SELECT COUNT(*) FROM on_ilr WHERE learnerID = '" . $learner->ID . "'");
    if ($onCourseCount) {
        $lc++;
    }
    if ($onILRCount) {
        $ilrc++;
    }
    $learner_array[] = $learner->ID;
}
$learner_array = "'" . implode("','", $learner_array) . "'";

$onCourses = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID IN (" . $learner_array . ") GROUP BY learnerID");
$oc_array = array();
foreach ($onCourses as $oc) {
    $oc_array[] = $oc->ID;
}
$oc_array = "'" . implode("','", $oc_array) . "'";

if ($onc == 'yes') {
    $users = $scdb->get_results(
        $sourceQuery . "
        SELECT l.ID, CONCAT(l.firstName, ' ', l.lastName) AS `fullName`, l.emailAddress, l.tel, l.sourceID, l.status, lt.utmSource, IF((l.event IS NOT NULL) AND (l.event != ''), l.event, 'Not Provided') AS `event`, l.dateAdded, l.sourceUser
        FROM leads AS l
        LEFT JOIN lead_tracking AS lt ON l.ID = lt.leadID 
        LEFT JOIN CombinedData AS cd ON l.sourceID = cd.source OR lt.utmSource = cd.utmSource
        LEFT JOIN lead_sources AS ls ON l.sourceID = ls.ID
        $where_date $and_source $and_status $and_sourceUser $and_event AND l.ID IN (" . $oc_array . ")
        GROUP BY l.ID
        ORDER BY l.ID ASC
    ");
} elseif ($onc == 'no') {
    $users = $scdb->get_results(
        $sourceQuery . "
        SELECT l.ID, CONCAT(l.firstName, ' ', l.lastName) AS `fullName`, l.emailAddress, l.tel, l.sourceID, l.status, lt.utmSource, IF((l.event IS NOT NULL) AND (l.event != ''), l.event, 'Not Provided') AS `event`, l.dateAdded, l.sourceUser
        FROM leads AS l
        LEFT JOIN lead_tracking AS lt ON l.ID = lt.leadID
        LEFT JOIN CombinedData AS cd ON l.sourceID = cd.source OR lt.utmSource = cd.utmSource
        LEFT JOIN lead_sources AS ls ON l.sourceID = ls.ID
        $where_date $and_source $and_status $and_sourceUser $and_event AND l.ID NOT IN (" . $oc_array . ")
        GROUP BY l.ID
        ORDER BY ID ASC
    ");
} else {
    $users = $scdb->get_results(
        $sourceQuery . "
        SELECT l.ID, CONCAT(l.firstName, ' ', l.lastName) AS `fullName`, l.emailAddress, l.tel, l.sourceID, l.status, lt.utmSource, IF((l.event IS NOT NULL) AND (l.event != ''), l.event, 'Not Provided') AS `event`, l.dateAdded, l.sourceUser
        FROM leads AS l
        LEFT JOIN lead_tracking AS lt ON l.ID = lt.leadID
        LEFT JOIN CombinedData AS cd ON l.sourceID = cd.source OR lt.utmSource = cd.utmSource
        LEFT JOIN lead_sources AS ls ON l.sourceID = ls.ID
        $where_date $and_source $and_status $and_sourceUser $and_event
        GROUP BY l.ID
        ORDER BY l.ID ASC
    ");
}

$output = fopen('php://output', 'w');
fputcsv($output, array('Name', 'Email', 'Tel', 'Status', 'Source', 'Source User', 'Event', 'Date Added'));

foreach ($users as $user) {
    $source = $scdb->get_results("SELECT * FROM lead_sources WHERE ID = '" . $user->sourceID . "'", ARRAY_A)[0];
    if(!$source['source'] || $source['source'] == '')
    {
        $source['source'] = 'Not Provided';
    }
    $status = $scdb->get_results("SELECT * FROM status WHERE ID = '" . $user->status . "'", ARRAY_A)[0];
    $sourceUser = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS `fullName` FROM admin_users WHERE userID = '" . $user->sourceUser . "';");
    fputcsv($output, array($user->fullName, $user->emailAddress, $user->tel, $status['status'], $source['source'], $sourceUser, $user->event, date('d-m-Y', strtotime($user->dateAdded))));
}

fclose($output);
