<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$s = isset($_GET['s']) ? $_GET['s'] : 'all';
$st = isset($_GET['st']) ? $_GET['st'] : 'all';
$su = isset($_GET['su']) ? $_GET['su'] : 'all';
$e = isset($_GET['e']) ? $_GET['e'] : 'all';
$m = isset($_GET['m']) ? $_GET['m'] : 'mtd';
$ts = isset($_GET['ts']) ? $_GET['ts'] : '';
//$onc = isset($_GET['onc']) ? $_GET['onc'] : 'all';



function logToLukesLog(...$values)
{
    //define the path to the log file in the root directory
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/lukeTesting.log';

    //open the file for appending. If it doesn't exist, it will be created.
    $fileHandle = fopen($logFile, 'a');

    if ($fileHandle) {
        //loop through each variable and write to the log file
        foreach ($values as $value) {
            //convert the variable to a readable string (for arrays/objects)
            $output = print_r($value, true);
            //write the output to the file, followed by a newline for separation
            fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
        }

        //close the file after writing
        fclose($fileHandle);
    } else {
        //if the file can't be opened, log an error to the default error log
        error_log("Failed to open lukeTesting.log for writing.");
    }
}
// Function to fetch form details


$startmonth = date('Y-m-01');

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

if ($m == 'all') {
    $where_date = " WHERE dateAdded >= '2022-09-26'";
} elseif ($m == 'bespoke') {
    if ((!empty($_POST['date_choice'])) && ($_POST['date_choice'] == 'date_choice')) {
        $from_date = isset($_POST['from_date']) ? $_POST['from_date'] : $fd;
        $to_date = isset($_POST['to_date']) ? $_POST['to_date'] : $td;
    }
    $from_date = isset($from_date) ? $from_date : $fd;
    $to_date = isset($to_date) ? $to_date : $td;

    $where_date = " WHERE (dateAdded >= '" . $from_date . " 00:00:01' AND dateAdded <= '" . $to_date . " 23:59:59')";
} elseif ($m == 'wtd') {
    $title = "Week to Date";
    $day = date('D');
    if ($day == 'Mon') {
        $from_date = date('Y-m-d');
    } else {
        $from_date = date('Y-m-d', strtotime("last monday"));
    }
    $to_date = date('Y-m-d');
    $where_date = " WHERE (dateAdded >= '" . $from_date . " 00:00:01' AND dateAdded <= '" . $to_date . " 23:59:59')";
} elseif ($m == 'mtd') {
    $title = "Month to Date";
    $from_date = date('Y-m-01');
    $where_date = " WHERE (dateAdded >= '" . $from_date . " 00:00:01')";
} elseif ($m == 'ytd') {
    $title = "Year to Date";
    $from_date = date('Y-01-01');
    $where_date = " WHERE (dateAdded >= '" . $from_date . " 00:00:01')";
} else {
    $tm = date('Y-m', strtotime($startmonth . "-$m months"));
    $where_date = " WHERE dateAdded LIKE '%" . $tm . "%'";
}

if ($s == 'all') {
    $and_source = "";
} else {
    $and_source = " AND (ls.source = '" . $s . "' OR lt.utmSource = '" . $s . "')";
}
if ($ts == 'l')
{
    if ($st == 'all') {
        $and_status = "";
    } else {
        $and_status = " AND l.status = '" . $st . "' ";
    }
}
else
{
    if ($st == 'all') {
        $and_status = "";
    } else {
        $and_status = " AND lc.lcStatus = '" . $st . "' ";
    }
}
if ($su == 'all')
{
    $and_sourceUser = '';
}
else
{
    $and_sourceUser = " AND l.sourceUser = '" . $su . "'";
}
if ($e == 'all')
{
    $and_event = '';
}
else if ($e == 'na')
{
    $and_event = " AND ((l.event IS NULL) OR (l.event = ''))";
}
else
{
    $and_event = " AND l.event = '" . $e . "'";
}

$learners = $scdb->get_results("
                                SELECT l.*
                                FROM leads AS l
                                LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
                                LEFT JOIN lead_sources AS ls ON l.sourceID = ls.ID
                                LEFT JOIN lead_tracking AS lt ON l.ID = lt.leadID
                                $where_date $and_source $and_status $and_sourceUser $and_event
                                GROUP BY l.ID
                                ORDER BY ID ASC
                            ");
$learnCnt = count($learners);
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

$lead_label = '';
$lead_cnt = '';
$lead_per = '';
$lead_col = '';

$startCount = $scdb->get_var("SELECT COUNT(*) FROM leads $where_date AND sourceID >= '1'");

$deps = $scdb->get_results("SELECT * FROM lead_sources WHERE active = '1' ORDER BY source ASC");
foreach ($deps as $dep) {
    $leadCnt = $scdb->get_var("SELECT COUNT(*) FROM leads $where_date AND sourceID = '" . $dep->ID . "'");

    $learnersNS = $scdb->get_results("SELECT * FROM leads $where_date AND sourceID = '" . $dep->ID . "'");
    $learnerNS_array = array();
    foreach ($learnersNS as $learnerNS) {
        $learnerNS_array[] = $learnerNS->ID;
    }
    $learnerNS_array = "'" . implode("','", $learnerNS_array) . "'";
    $courseCnt = $scdb->get_var("SELECT COUNT(*) FROM learner_courses WHERE learnerID IN (" . $learnerNS_array . ")");

    if ($leadCnt) {
        if ($courseCnt) {
            $per = ($courseCnt / $leadCnt) * 100;
            $lead_per = $lead_per . ', "' . number_format($per, 2) . '"';
        } else {
            $per = 0;
            $lead_per = $lead_per . ', "' . number_format($per, 2) . '"';
        }
        $lsc = '#48beec';
        $lead_col = $lead_col . ', "' . $lsc . '"';
        $lead_label = $lead_label . ', "' . $dep->source . '"';
        $lead_cnt = $lead_cnt . ', "' . $leadCnt . '"';
    }
}

$lead_label = substr($lead_label, 2);
$lead_cnt = substr($lead_cnt, 2);
$lead_per = substr($lead_per, 2);
$lead_col = substr($lead_col, 2);

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Lead Source Report</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <!--- BREADCRUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b>Lead Source Performance</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="all-source-report.php">Home</a></li>
                                <li class="breadcrumb-item active">Lead Source Performance</li>
                            </ol>

                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->

                <div class="row">
                    <div class="col-12 col-md-12">

                        <div class="row" style="align-items:flex-end;">
                            <div class="col-12 col-md-3">
                                <h4 class="mt-3">Choose Status</h4>
                                <select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
                                    <option value="all-source-report.php?st=all&onc=<?php echo $onc; ?>&s=<?php echo $s; ?>&m=<?php echo $m; ?>&su=<?php echo $su; ?>&e=<?php echo $e; ?>" <?php if ($s == 'all') { ?>selected <?php } ?>>All Status
                                    </option>
                                    <optgroup label="Learner Statuses">
                                        <?php
                                            $statuses = $scdb->get_results("SELECT * FROM status WHERE active = 1 ORDER BY status ASC;");
                                            foreach ($statuses as $status) 
                                            {
                                        ?>
                                                <option value="all-source-report.php?st=<?php echo $status->ID; ?>&onc=<?php echo $onc; ?>&s=<?php echo $s; ?>&m=<?php echo $m; ?>&su=<?php echo $su; ?>&e=<?php echo $e; ?>&ts=l" <?php echo ($ts == 'l') && ($st == $status->ID) ? "selected" : null; ?>> <?php echo $status->status; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </optgroup>
                                    <optgroup label="Course Statuses">
                                        <?php
                                            $statuses = $scdb->get_results("SELECT * FROM learner_course_statuses WHERE active = 1 ORDER BY status ASC;");
                                            foreach ($statuses as $status) 
                                            {
                                        ?>
                                                <option value="all-source-report.php?st=<?php echo $status->ID; ?>&onc=<?php echo $onc; ?>&s=<?php echo $s; ?>&m=<?php echo $m; ?>&su=<?php echo $su; ?>&e=<?php echo $e; ?>&ts=lc" <?php echo ($ts == 'lc') && ($st == $status->ID) ? "selected" : null; ?>> <?php echo $status->status; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </optgroup>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <h4 class="mt-3">Choose Source</h4>
                                <select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
                                    <option value="all-source-report.php?s=all&onc=<?php echo $onc; ?>&st=<?php echo $st; ?>&m=<?php echo $m; ?>&su=<?php echo $su; ?>&e=<?php echo $e; ?>&ts=<?php echo $ts; ?>" <?php if ($s == 'all') { ?>selected <?php } ?>>All Sources
                                    </option>
                                    <?php

                                    $sources = $scdb->get_results($sourceQuery . "
                                                                                SELECT
                                                                                    ROW_NUMBER() OVER (ORDER BY COALESCE(source, utmSource)) AS ID,
                                                                                    COALESCE(source, 'No Source') AS source,
                                                                                    COALESCE(utmSource, 'No utmSource') AS utmSource,
                                                                                    sourceTable
                                                                                FROM CombinedData
                                                                ");

                                    foreach ($sources as $source) {
                                    ?>
                                            <option value="all-source-report.php?s=<?php echo $source->source == "No Source" ? $source->utmSource : $source->source; ?>&onc=<?php echo $onc; ?>&st=<?php echo $st; ?>&m=<?php echo $m; ?>&su=<?php echo $su; ?>&e=<?php echo $e; ?>&ts=<?php echo $ts; ?>" <?php if ($s == $source->source || $s == $source->utmSource) { ?>selected <?php } ?>>
                                                <?php
                                                echo $source->source == "No Source" ? $source->utmSource : $source->source;
                                                ?>
                                            </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <h4 class="mt-3">Choose Source User</h4>
                                <select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
                                    <option value="all-source-report.php?su=all&onc=<?php echo $onc; ?>&st=<?php echo $st; ?>&m=<?php echo $m; ?>&s=<?php echo $s; ?>&e=<?php echo $e; ?>&ts=<?php echo $ts; ?>" <?php if ($su == 'all') { ?>selected <?php } ?>>All Source Users
                                    </option>
                                    <?php

                                    $sourceUsers = $scdb->get_results("SELECT au.userID, CONCAT(au.firstName, ' ', au.lastName) AS `fullName` FROM admin_users AS au LEFT JOIN leads AS l ON l.sourceUser = au.userID WHERE l.sourceUser IS NOT NULL AND l.sourceUser != 0 GROUP BY au.userID ORDER BY au.firstName ASC;");

                                    foreach ($sourceUsers as $sourceUser) {
                                    ?>
                                            <option value="all-source-report.php?su=<?php echo $sourceUser->userID; ?>&onc=<?php echo $onc; ?>&st=<?php echo $st; ?>&m=<?php echo $m; ?>&s=<?php echo $s; ?>&e=<?php echo $e; ?>&ts=<?php echo $ts; ?>" <?php if ($su == $sourceUser->userID) { ?>selected <?php } ?>>
                                                <?php
                                                echo stripslashes($sourceUser->fullName);
                                                ?>
                                            </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <h4 class="mt-3">Choose Event</h4>
                                <select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
                                    <option value="all-source-report.php?e=all&su=<?php echo $su; ?>&onc=<?php echo $onc; ?>&st=<?php echo $st; ?>&m=<?php echo $m; ?>&s=<?php echo $s; ?>&ts=<?php echo $ts; ?>" <?php if ($e == 'all') { ?>selected <?php } ?>>All Events</option>
                                    <option value="all-source-report.php?e=na&su=<?php echo $su; ?>&onc=<?php echo $onc; ?>&st=<?php echo $st; ?>&m=<?php echo $m; ?>&s=<?php echo $s; ?>&ts=<?php echo $ts; ?>" <?php if ($e == 'na') { ?>selected <?php } ?>>Not Provided</option>
                                    <?php

                                    $events = $scdb->get_results("SELECT DISTINCT event FROM leads WHERE event IS NOT NULL AND event != '' ORDER BY event ASC;");

                                    foreach ($events as $event) {
                                    ?>
                                            <option value="all-source-report.php?e=<?php echo $event->event; ?>&su=<?php echo $su; ?>&onc=<?php echo $onc; ?>&st=<?php echo $st; ?>&m=<?php echo $m; ?>&s=<?php echo $s; ?>&ts=<?php echo $ts; ?>" <?php if ($e == $event->event) { ?>selected <?php } ?>>
                                                <?php echo stripslashes($event->event); ?>
                                            </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-3">
                                <h4 class="mt-3">Choose Period</h4>
                                <select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
                                    <optgroup label="Predefined Search Dates">
                                        <option value="all-source-report.php?m=wtd&onc=<?php echo $onc; ?>&st=<?php echo $st; ?>&s=<?php echo $s; ?>&pt=<?php echo $pt; ?>&su=<?php echo $su; ?>&e=<?php echo $e; ?>&ts=<?php echo $ts; ?>" <?php if ($m == 'wtd') { ?>selected <?php } ?>>Week to Date
                                        </option>
                                        <option value="all-source-report.php?m=mtd&onc=<?php echo $onc; ?>&st=<?php echo $st; ?>&s=<?php echo $s; ?>&pt=<?php echo $pt; ?>&su=<?php echo $su; ?>&e=<?php echo $e; ?>&ts=<?php echo $ts; ?>" <?php if ($m == 'mtd') { ?>selected <?php } ?>>Month to Date
                                        </option>
                                        <option value="all-source-report.php?m=ytd&onc=<?php echo $onc; ?>&st=<?php echo $st; ?>&s=<?php echo $s; ?>&pt=<?php echo $pt; ?>&su=<?php echo $su; ?>&e=<?php echo $e; ?>&ts=<?php echo $ts; ?>" <?php if ($m == 'ytd') { ?>selected <?php } ?>>Year to Date
                                        </option>
                                    </optgroup>
                                    <optgroup label="Month by Month">
                                        <?php
                                        $j = 0;
                                        $jm = date('Y-m', strtotime($startmonth));
                                        while ($j <= 3) {
                                            $jumpmonth = date('M Y', strtotime($jm)); ?>
                                            <option value="all-source-report.php?m=<?php echo $j; ?>&st=<?php echo $st; ?>&s=<?php echo $s; ?>&su=<?php echo $su; ?>&e=<?php echo $e; ?>&ts=<?php echo $ts; ?>" <?php if ($m == $j && $m != 'all' && $m != 'bespoke' && $m != 'today' && $m != 'wtd' && $m != 'mtd' && $m != 'ytd' && $m != 'cablw') { ?>selected <?php } ?>>
                                                <?php echo $jumpmonth; ?>
                                            </option>
                                        <?php
                                            $j++;
                                            $jm = date('Y-m', strtotime($startmonth . "-$j months"));
                                        }
                                        ?>
                                    </optgroup>
                                    <optgroup label="Date Picker">
                                        <option value="all-source-report.php?m=bespoke&onc=<?php echo $onc; ?>&s=<?php echo $s; ?>&pt=<?php echo $pt; ?>&su=<?php echo $su; ?>&e=<?php echo $e; ?>&ts=<?php echo $ts; ?>" <?php if ($m == 'bespoke') { ?>selected <?php } ?>>Bespoke Dates
                                        </option>
                                    </optgroup>
                                </select>
                            </div>
                            <form class="col-6" method="post">
                                <div id="bespoke_dates" <?php if ($m != 'bespoke') { ?>class="hidden" <?php } ?>>
                                    <h4 class="mt-3">Choose your dates</h4>
                                    <div class="row">
                                        <div class="col-md-3" style="text-align:right;margin-bottom:20px">
                                            <input type="date" class="form-control" name="from_date" value="<?php echo $from_date; ?>">
                                        </div>
                                        <div class="col-md-3" style="text-align:right;margin-bottom:20px">
                                            <input type="date" class="form-control" name="to_date" value="<?php echo $to_date; ?>">
                                        </div>
                                        <div class="col-md-3" style="text-align:right;margin-bottom:20px">
                                            <button type="submit" class="btn btn-block btn-info" name="date_choice" value="date_choice">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="row mt-4">
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title text-center">Total Leads:</h4>
                                        <h2 class="dashval text-center" style="margin:0;">
                                            <?php echo $learnCnt; ?>
                                        </h2>
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title text-center">Booked on a Course:</h4>
                                        <h2 class="dashval text-center" style="margin:0;">
                                            <?php echo $lc; ?>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title text-center">Added to ILR:</h4>
                                        <h2 class="dashval text-center" style="margin:0;">
                                            <?php echo $ilrc; ?>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="card">
                            <div class="card-body">
                                <button id="exportBtn" class="btn btn-info btn-md">Export Data</button>
                                <div class="table-responsive">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Learner Status</th>
                                                <th>Learner Course Status</th>
                                                <th>Source</th>
                                                <th>Source User</th>
                                                <th>Event</th>
                                                <th>Date Added</th>
                                                <th></th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            if ($onc == 'yes') {
                                                $users = $scdb->get_results(
                                                    $sourceQuery . "
                                                    SELECT l.ID, CONCAT(TRIM(l.firstName), ' ', TRIM(l.lastName)) AS `fullName`, l.emailAddress, l.tel, l.sourceID, IF((s.status IS NOT NULL) AND (s.status != ''), s.status, 'New Application') AS `lStatus`, IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') AS `lStatus`, lt.utmSource, IF((l.event IS NOT NULL) AND (l.event != ''), l.event, 'Not Provided') AS `event`, l.dateAdded, l.sourceUser
                                                    FROM leads AS l
                                                    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
                                                    LEFT JOIN lead_tracking AS lt ON l.ID = lt.leadID 
                                                    LEFT JOIN CombinedData AS cd ON l.sourceID = cd.source OR lt.utmSource = cd.utmSource
                                                    LEFT JOIN lead_sources AS ls ON l.sourceID = ls.ID
                                                    LEFT JOIN status AS s ON l.status = s.ID
                                                    $where_date $and_source $and_status $and_sourceUser $and_event AND l.ID IN (" . $oc_array . ")
                                                    GROUP BY l.ID
                                                    ORDER BY l.ID ASC
                                                ");
                                            } elseif ($onc == 'no') {
                                                $users = $scdb->get_results(
                                                    $sourceQuery . "
                                                    SELECT l.ID, CONCAT(l.firstName, ' ', l.lastName) AS `fullName`, l.emailAddress, l.tel, l.sourceID, IF((s.status IS NOT NULL) AND (s.status != ''), s.status, 'New Application') AS `lStatus`, IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') AS `lcStatus`, lt.utmSource, IF((l.event IS NOT NULL) AND (l.event != ''), l.event, 'Not Provided') AS `event`, l.dateAdded, l.sourceUser
                                                    FROM leads AS l
                                                    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
                                                    LEFT JOIN lead_tracking AS lt ON l.ID = lt.leadID
                                                    LEFT JOIN CombinedData AS cd ON l.sourceID = cd.source OR lt.utmSource = cd.utmSource
                                                    LEFT JOIN lead_sources AS ls ON l.sourceID = ls.ID
                                                    LEFT JOIN status AS s ON l.status = s.ID
                                                    $where_date $and_source $and_status $and_sourceUser $and_event AND l.ID NOT IN (" . $oc_array . ")
                                                    GROUP BY l.ID
                                                    ORDER BY ID ASC
                                                ");
                                            } else {
                                                $users = $scdb->get_results(
                                                    $sourceQuery . "
                                                    SELECT l.ID, CONCAT(l.firstName, ' ', l.lastName) AS `fullName`, l.emailAddress, l.tel, l.sourceID, IF((s.status IS NOT NULL) AND (s.status != ''), s.status, 'New Application') AS `lStatus`, IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') AS `lcStatus`, lt.utmSource, IF((l.event IS NOT NULL) AND (l.event != ''), l.event, 'Not Provided') AS `event`, l.dateAdded, l.sourceUser
                                                    FROM leads AS l
                                                    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
                                                    LEFT JOIN lead_tracking AS lt ON l.ID = lt.leadID
                                                    LEFT JOIN CombinedData AS cd ON l.sourceID = cd.source OR lt.utmSource = cd.utmSource
                                                    LEFT JOIN lead_sources AS ls ON l.sourceID = ls.ID
                                                    LEFT JOIN status AS s ON l.status = s.ID
                                                    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
                                                    $where_date $and_source $and_status $and_sourceUser $and_event
                                                    GROUP BY l.ID
                                                    ORDER BY l.ID ASC
                                                ");
                                            }

                                            // var_dump($sourceQuery . "
                                            // SELECT l.ID, CONCAT(l.firstName, ' ', l.lastName) AS `fullName`, l.emailAddress, l.tel, l.sourceID, l.status, lt.utmSource, l.dateAdded
                                            // FROM leads AS l
                                            // LEFT JOIN lead_tracking AS lt ON l.ID = lt.leadID
                                            // LEFT JOIN CombinedData AS cd ON l.sourceID = cd.source OR lt.utmSource = cd.utmSource
                                            // LEFT JOIN lead_sources AS ls ON l.sourceID = ls.ID
                                            // $where_date $and_source $and_status ORDER BY ID ASC");

                                            foreach ($users as $user) {
                                                if ($user->sourceID != NULL && $user->sourceID != "" && $user->sourceID != 0) {
                                                    $path = "ls";
                                                    $source = $scdb->get_var("SELECT source FROM lead_sources WHERE ID = '" . $user->sourceID . "'");
                                                } else {
                                                    $path = "lt";
                                                    $source = $scdb->get_var("SELECT utmSource FROM lead_tracking WHERE leadID = '" . $user->ID . "';");
                                                }
                                                if (!$source) {
                                                    $source = 'Not Provided';
                                                }

                                                $sourceUser = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $user->sourceUser . "';");
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $user->fullName; ?>
                                                    </td>
                                                    <td><a href="mailto:<?php echo $user->emailAddress; ?>" target="_blank">
                                                            <?php echo $user->emailAddress; ?>
                                                        </a></td>
                                                    <td>
                                                        <?php echo $user->tel != NULL || $user->tel != '' ? $user->tel : 'Not Provided'; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $user->lStatus; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $user->lcStatus; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $source; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $sourceUser ? $sourceUser->firstName . " " . $sourceUser->lastName : "Not Provided"; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo stripslashes($user->event); ?>
                                                    </td>
                                                    <td data-order="<?php echo $user->dateAdded; ?>">
                                                        <?php
                                                        echo date('d/m/Y', strtotime($user->dateAdded));
                                                        ?>
                                                    </td>
                                                    <td><a href="get-learner.php?id=<?php echo $user->ID; ?>&s=<?php echo $s; ?>"><i class="fas fa-search fa-lg"></i></a></td>
                                                </tr>
                                            <?php } ?>

                                        </tbody>
                                    </table>
                                    <form id="exportForm" action="export_filtered_report.php" method="post" style="display: none;">
                                        <input type="hidden" name="where_date" value="<?php echo htmlspecialchars($where_date); ?>">
                                        <input type="hidden" name="and_source" value="<?php echo htmlspecialchars($and_source); ?>">
                                        <input type="hidden" name="and_status" value="<?php echo htmlspecialchars($and_status); ?>">
                                        <input type="hidden" name="and_sourceUser" value="<?php echo htmlspecialchars($and_sourceUser); ?>">
                                        <input type="hidden" name="and_event" value="<?php echo htmlspecialchars($and_event); ?>">
                                        <input type="hidden" name="onc" value="<?php echo htmlspecialchars($onc); ?>">
                                        <input type="hidden" name="oc_array" value="<?php echo htmlspecialchars($oc_array); ?>">
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <footer class="footer">
                <?php include("inc/footer-text.php"); ?>
            </footer>
        </div>

        <!-- ============================================================== -->
        <!-- All Jquery -->
        <!-- ============================================================== -->
        <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
        <!-- Bootstrap popper Core JavaScript -->
        <script src="assets/node_modules/popper/popper.min.js"></script>
        <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
        <!-- slimscrollbar scrollbar JavaScript -->
        <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
        <!--Wave Effects -->
        <script src="dist/js/waves.js"></script>
        <!--Menu sidebar -->
        <script src="dist/js/sidebarmenu.js"></script>
        <!--Custom JavaScript -->
        <script src="dist/js/custom.min.js"></script>
        <!-- ============================================================== -->
        <!-- This page plugins -->
        <!-- ============================================================== -->
        <!--morris JavaScript -->
        <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
        <script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
        <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
        <script src="assets/node_modules/sparkline/jquery.sparkline.min.js"></script>
        <script src="assets/node_modules/gauge/gauge.min.js"></script>
        <script>
            $(function() {
                $('#example').DataTable({
                    "order": [
                        [0, 'asc']
                    ],
                    "displayLength": 25,
                });
            });

            document.getElementById('exportBtn').addEventListener('click', function() {
                document.getElementById('exportForm').submit();
            });
        </script>
        <script>
            new Chart(document.getElementById("dateSources"), {
                "type": "bar",
                "data": {
                    "labels": [<?php echo $lead_label; ?>],
                    "datasets": [{
                        "label": "Leads per Source",
                        "data": [<?php echo $lead_cnt; ?>],
                        "fill": false,
                        "backgroundColor": [<?php echo $lead_col; ?>],
                        "borderColor": [<?php echo $lead_col; ?>],
                        "borderWidth": 1
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: {
                        display: false
                    },
                    scales: {
                        yAxes: [{
                            gridLines: {
                                display: true
                            },
                            stacked: false,
                            ticks: {
                                stepSize: 20,
                                beginAtZero: true
                            }
                        }],
                        xAxes: [{
                            stacked: false,
                            ticks: {
                                autoSkip: false
                            },
                            gridLines: {
                                color: "transparent"
                            }
                        }]
                    }
                }
            });
            new Chart(document.getElementById("datePer"), {
                "type": "bar",
                "data": {
                    "labels": [<?php echo $lead_label; ?>],
                    "datasets": [{
                        "label": "Percentage Conversion",
                        "data": [<?php echo $lead_per; ?>],
                        "fill": false,
                        "backgroundColor": [<?php echo $lead_col; ?>],
                        "borderColor": [<?php echo $lead_col; ?>],
                        "borderWidth": 1
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: {
                        display: false
                    },
                    scales: {
                        yAxes: [{
                            gridLines: {
                                display: true
                            },
                            stacked: false,
                            ticks: {
                                stepSize: 10,
                                beginAtZero: true
                            }
                        }],
                        xAxes: [{
                            stacked: false,
                            ticks: {
                                autoSkip: false
                            },
                            gridLines: {
                                color: "transparent"
                            }
                        }]
                    }
                }
            });
        </script>
</body>

</html>