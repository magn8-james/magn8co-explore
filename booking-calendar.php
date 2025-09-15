<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$avl = $scdb->get_row("SELECT * FROM tutor_availability WHERE userID = '" . $auid . "';");
$monTimes = $scdb->get_results("SELECT * FROM tutor_availability_times WHERE userID = '" . $auid . "' AND day = 'mon';");
$tueTimes = $scdb->get_results("SELECT * FROM tutor_availability_times WHERE userID = '" . $auid . "' AND day = 'tue';");
$wedTimes = $scdb->get_results("SELECT * FROM tutor_availability_times WHERE userID = '" . $auid . "' AND day = 'wed';");
$thuTimes = $scdb->get_results("SELECT * FROM tutor_availability_times WHERE userID = '" . $auid . "' AND day = 'thu';");
$friTimes = $scdb->get_results("SELECT * FROM tutor_availability_times WHERE userID = '" . $auid . "' AND day = 'fri';");

$bid = isset($_GET['bid']) ? addslashes($_GET['bid']) : 0;
$sid = isset($_GET['sid']) ? addslashes($_GET['sid']) : 0;
$msid = isset($_GET['msid']) ? addslashes($_GET['msid']) : 0;
if ($sid & !$msid) {
    $bookings = $scdb->get_results("SELECT * FROM bookings WHERE scheduleID = '" . $sid . "';");
} else {
    $bookings = $scdb->get_results("SELECT * FROM bookings WHERE scheduleID = '" . $msid . "';");
}
$t = isset($_GET['t']) ? addslashes($_GET['t']) : 'td';

$type = isset($_GET['type']) ? $_GET['type'] : null;

$scheduleDetails = $scdb->get_row("SELECT * FROM bookings WHERE scheduleID = '" . $sid . "' ORDER BY ID DESC;");
$hours = floor($scheduleDetails->sessionLength / 60);
$mins = $scheduleDetails->sessionLength % 60;
$comments = stripslashes($scheduleDetails->comments);

$manualDetails = $scdb->get_row("SELECT * FROM bookings WHERE scheduleID = '" . $msid . "' ORDER BY ID DESC;");
$manualHours = floor($manualDetails->sessionLength / 60);
$manualMins = $manualDetails->sessionLength % 60;

$amessage = isset($_GET['amessage']) ? $_GET['amessage'] : null; // Availability Updated message
$bmessage = isset($_GET['bmessage']) ? $_GET['bmessage'] : null; // Added Learner To Booking message
$rmessage = isset($_GET['rmessage']) ? $_GET['rmessage'] : null; // Removed Learner From Booking message
$smessage = isset($_GET['smessage']) ? $_GET['smessage'] : null; // Sent Booking message
$cmessage = isset($_GET['cmessage']) ? $_GET['cmessage'] : null; // Cancelled Booking message
$mbmessage = isset($_GET['mbmessage']) ? $_GET['mbmessage'] : null; // Added Learner To Manual Booking message
$mmessage = isset($_GET['mmessage']) ? $_GET['mmessage'] : null; // Sent Manual Booking message
$udmessage = isset($_GET['udmessage']) ? $_GET['udmessage'] : null; // Unsent Booking Deleted message

$today = date('Y-m-d');
$currentDate = date('Y-m-d');
$currentTime = date('H:i:s');

if ($t == 'td')
{
    $datesBetween = "date = '" . $currentDate . "'";
}
else if ($t == 'tmr')
{
    $tomorrowDate = date('Y-m-d', strtotime('+1 day', strtotime($currentDate)));
    $datesBetween = "date = '" . $tomorrowDate . "'";
}
else if ($t == 'nw')
{
    $weekStartDate = date('Y-m-d', strtotime('next Monday', strtotime($currentDate)));
    $weekEndDate = date('Y-m-d', strtotime('+6 days', strtotime($weekStartDate)));
    $datesBetween = "(date BETWEEN '" . $weekStartDate . "' AND '" . $weekEndDate . "')";
}
else if ($t == 'tm')
{
    if (date('Y-m-d', strtotime('last day of this month', strtotime($currentDate))) === $currentDate)
    {
        $lastDay = date('Y-m-d', strtotime('last day of next month', strtotime($currentDate)));
    }
    else
    {
        $lastDay = date('Y-m-d', strtotime('last day of this month', strtotime($currentDate)));
    }

    $datesBetween = "(date BETWEEN '" . $currentDate . "' AND '" . $lastDay . "')";
}
else
{
    $datesBetween = "date >= '" . $currentDate . "'";
}

$tutor = $auid;
$where = "WHERE userID = " . $tutor;
$whereMultiple = "AND";

$manual = isset($_GET['book']) ? 1 : 0;

$manualBooking = isset($_GET['bk']) ? $_GET['bk'] : null;
if ($manualBooking == "manual") {
    $bid = isset($_GET['bid']) ? $_GET['bid'] : 0;
    $type = isset($_GET['type']) ? $_GET['type'] : null;

    $lastSID = $scdb->get_var("SELECT scheduleID FROM bookings ORDER BY scheduleID DESC;");

    if (!$lastSID) {
        $msidNew = 1;
    } else {
        $msidNew = $lastSID + 1;
    }

    $booking = $scdb->get_row("SELECT * FROM bookings WHERE ID = '" . $bid . "';");

    $inserted = $scdb->insert(
        'bookings',
        [
            'userID' => $auid,
            'scheduleID' => $msidNew,
            'learnerID' => $booking->learnerID,
            'sessionLength' => $booking->sessionLength,
            'status' => 1
        ]
    );

    header('Location: booking-calendar.php?bid=' . $bid . '&msid=' . $msidNew . '&type=' . $type);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['viewAs'] == 'viewAs') {
    $tutor = isset($_POST['tutor']) ? $_POST['tutor'] : $auid;

    if ($tutor != "all") {
        $where = "WHERE userID = " . $tutor;
        $whereMultiple = "AND";
    } else {
        $where = "";
        $whereMultiple = "WHERE";
    }
}

if (isset($_GET['viewAs'])) {
    $tutor = $_GET['viewAs'];

    if ($tutor != "all") {
        $where = "WHERE userID = " . $tutor;
        $whereMultiple = "AND";
    } else {
        $where = "";
        $whereMultiple = "WHERE";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['saveAvailability'] == 'saveAvailability') {
    $mon = isset($_POST['monAvailable']) ? $_POST['monAvailable'] : '';
    $tue = isset($_POST['tueAvailable']) ? $_POST['tueAvailable'] : '';
    $wed = isset($_POST['wedAvailable']) ? $_POST['wedAvailable'] : '';
    $thu = isset($_POST['thuAvailable']) ? $_POST['thuAvailable'] : '';
    $fri = isset($_POST['friAvailable']) ? $_POST['friAvailable'] : '';

    $exists = $scdb->get_row("SELECT * FROM tutor_availability " . $where . ";");
    if (!$exists) {
        $inserted = $scdb->insert(
            'tutor_availability',
            [
                'userID' => $auid
            ]
        );
    }

    if ($mon == 1) {
        for ($i = 0; $i < count($_POST['monTime1']); $i++) {
            $fromTime = isset($_POST['monTime1'][$i]) ? $_POST['monTime1'][$i] : "";
            $tillTime = isset($_POST['monTime2'][$i]) ? $_POST['monTime2'][$i] : "";
            $aID = isset($_POST['aIDmon'][$i]) ? addslashes($_POST['aIDmon'][$i]) : "";

            if ($aID) {
                $idCheck = null;
                $idCheck = $scdb->query("SELECT ID FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'mon';");
                if ($idCheck) {
                    if ($fromTime != "" && $tillTime != "") {
                        $updated = $scdb->query("UPDATE tutor_availability_times SET
                                fromTime = '" . $fromTime . "',
                                tillTime = '" . $tillTime . "'
                                WHERE ID = '" . $aID . "' AND day = 'mon';
                            ");
                    } else {
                        $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'mon';");
                    }
                }
                if (!$idCheck) {
                    $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'mon';");
                }
            }
            if (!$aID) {
                $inserted = $scdb->insert('tutor_availability_times', [
                    'userID' => $auid,
                    'fromTime' => $fromTime,
                    'tillTime' => $tillTime,
                    'day' => 'mon'
                ]);
            }
        }
        if (count($_POST['monTime1']) == 0) {
            $updated = $scdb->query("UPDATE tutor_availability SET mon = '' " . $where . ";");
        } else {
            $updated = $scdb->query("UPDATE tutor_availability SET mon = '1' " . $where . ";");
        }
    } else {
        $records = $scdb->get_results("SELECT * FROM tutor_availability_times " . $where . " " . $whereMultiple . " day = 'mon';");
        if ($records) {
            foreach ($records as $rec) {
                $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $rec->ID . "' AND day = 'mon';");
            }

        }
        $updated = $scdb->query("UPDATE tutor_availability SET mon = '" . $mon . "' " . $where . ";");
    }

    if ($tue == 1) {
        for ($i = 0; $i < count($_POST['tueTime1']); $i++) {
            $fromTime = isset($_POST['tueTime1'][$i]) ? $_POST['tueTime1'][$i] : "";
            $tillTime = isset($_POST['tueTime2'][$i]) ? $_POST['tueTime2'][$i] : "";
            $aID = isset($_POST['aIDtue'][$i]) ? addslashes($_POST['aIDtue'][$i]) : "";

            if ($aID) {
                $idCheck = null;
                $idCheck = $scdb->query("SELECT ID FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'tue';");
                if ($idCheck) {
                    if ($fromTime != "" && $tillTime != "") {
                        $updated = $scdb->query("UPDATE tutor_availability_times SET
                                fromTime = '" . $fromTime . "',
                                tillTime = '" . $tillTime . "'
                                WHERE ID = '" . $aID . "' AND day = 'tue';
                            ");
                    } else {
                        $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'tue';");
                    }
                }
                if (!$idCheck) {
                    $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'tue';");
                }
            }
            if (!$aID) {
                $inserted = $scdb->insert('tutor_availability_times', [
                    'userID' => $auid,
                    'fromTime' => $fromTime,
                    'tillTime' => $tillTime,
                    'day' => 'tue'
                ]);
            }
        }
        if (count($_POST['tueTime1']) == 0) {
            $updated = $scdb->query("UPDATE tutor_availability SET tue = '' " . $where . ";");
        } else {
            $updated = $scdb->query("UPDATE tutor_availability SET tue = '1' " . $where . ";");
        }
    } else {
        $records = $scdb->get_results("SELECT * FROM tutor_availability_times " . $where . " " . $whereMultiple . " day = 'tue';");
        if ($records) {
            foreach ($records as $rec) {
                $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $rec->ID . "' AND day = 'tue';");
            }

        }
        $updated = $scdb->query("UPDATE tutor_availability SET tue = '" . $tue . "' " . $where . ";");
    }

    if ($wed == 1) {
        for ($i = 0; $i < count($_POST['wedTime1']); $i++) {
            $fromTime = isset($_POST['wedTime1'][$i]) ? $_POST['wedTime1'][$i] : "";
            $tillTime = isset($_POST['wedTime2'][$i]) ? $_POST['wedTime2'][$i] : "";
            $aID = isset($_POST['aIDwed'][$i]) ? addslashes($_POST['aIDwed'][$i]) : "";

            if ($aID) {
                $idCheck = null;
                $idCheck = $scdb->query("SELECT ID FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'wed';");
                if ($idCheck) {
                    if ($fromTime != "" && $tillTime != "") {
                        $updated = $scdb->query("UPDATE tutor_availability_times SET
                                fromTime = '" . $fromTime . "',
                                tillTime = '" . $tillTime . "'
                                WHERE ID = '" . $aID . "' AND day = 'wed';
                            ");
                    } else {
                        $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'wed';");
                    }
                }
                if (!$idCheck) {
                    $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'wed';");
                }
            }
            if (!$aID) {
                $inserted = $scdb->insert('tutor_availability_times', [
                    'userID' => $auid,
                    'fromTime' => $fromTime,
                    'tillTime' => $tillTime,
                    'day' => 'wed'
                ]);
            }
        }
        if (count($_POST['wedTime1']) == 0) {
            $updated = $scdb->query("UPDATE tutor_availability SET wed = '' " . $where . ";");
        } else {
            $updated = $scdb->query("UPDATE tutor_availability SET wed = '1' " . $where . ";");
        }
    } else {
        $records = $scdb->get_results("SELECT * FROM tutor_availability_times " . $where . " " . $whereMultiple . " day = 'wed';");
        if ($records) {
            foreach ($records as $rec) {
                $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $rec->ID . "' AND day = 'wed';");
            }

        }
        $updated = $scdb->query("UPDATE tutor_availability SET wed = '" . $wed . "' " . $where . ";");
    }

    if ($thu == 1) {
        for ($i = 0; $i < count($_POST['thuTime1']); $i++) {
            $fromTime = isset($_POST['thuTime1'][$i]) ? $_POST['thuTime1'][$i] : "";
            $tillTime = isset($_POST['thuTime2'][$i]) ? $_POST['thuTime2'][$i] : "";
            $aID = isset($_POST['aIDthu'][$i]) ? addslashes($_POST['aIDthu'][$i]) : "";

            if ($aID) {
                $idCheck = null;
                $idCheck = $scdb->query("SELECT ID FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'thu';");
                if ($idCheck) {
                    if ($fromTime != "" && $tillTime != "") {
                        $updated = $scdb->query("UPDATE tutor_availability_times SET
                                fromTime = '" . $fromTime . "',
                                tillTime = '" . $tillTime . "'
                                WHERE ID = '" . $aID . "' AND day = 'thu';
                            ");
                    } else {
                        $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'thu';");
                    }
                }
                if (!$idCheck) {
                    $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'thu';");
                }
            }
            if (!$aID) {
                $inserted = $scdb->insert('tutor_availability_times', [
                    'userID' => $auid,
                    'fromTime' => $fromTime,
                    'tillTime' => $tillTime,
                    'day' => 'thu'
                ]);
            }
        }
        if (count($_POST['thuTime1']) == 0) {
            $updated = $scdb->query("UPDATE tutor_availability SET thu = '' " . $where . ";");
        } else {
            $updated = $scdb->query("UPDATE tutor_availability SET thu = '1' " . $where . ";");
        }
    } else {
        $records = $scdb->get_results("SELECT * FROM tutor_availability_times " . $where . " " . $whereMultiple . " day = 'thu';");
        if ($records) {
            foreach ($records as $rec) {
                $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $rec->ID . "' AND day = 'thu';");
            }

        }
        $updated = $scdb->query("UPDATE tutor_availability SET thu = '" . $thu . "' " . $where . ";");
    }

    if ($fri == 1) {
        for ($i = 0; $i < count($_POST['friTime1']); $i++) {
            $fromTime = isset($_POST['friTime1'][$i]) ? $_POST['friTime1'][$i] : "";
            $tillTime = isset($_POST['friTime2'][$i]) ? $_POST['friTime2'][$i] : "";
            $aID = isset($_POST['aIDfri'][$i]) ? addslashes($_POST['aIDfri'][$i]) : "";

            if ($aID) {
                $idCheck = null;
                $idCheck = $scdb->query("SELECT ID FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'fri';");
                if ($idCheck) {
                    if ($fromTime != "" && $tillTime != "") {
                        $updated = $scdb->query("UPDATE tutor_availability_times SET
                                fromTime = '" . $fromTime . "',
                                tillTime = '" . $tillTime . "'
                                WHERE ID = '" . $aID . "' AND day = 'fri';
                            ");
                    } else {
                        $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'fri';");
                    }
                }
                if (!$idCheck) {
                    $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $aID . "' AND day = 'fri';");
                }
            }
            if (!$aID) {
                $inserted = $scdb->insert('tutor_availability_times', [
                    'userID' => $auid,
                    'fromTime' => $fromTime,
                    'tillTime' => $tillTime,
                    'day' => 'fri'
                ]);
            }
        }
        if (count($_POST['friTime1']) == 0) {
            $updated = $scdb->query("UPDATE tutor_availability SET fri = '' " . $where . ";");
        } else {
            $updated = $scdb->query("UPDATE tutor_availability SET fri = '1' " . $where . ";");
        }
    } else {
        $records = $scdb->get_results("SELECT * FROM tutor_availability_times " . $where . " " . $whereMultiple . " day = 'fri';");
        if ($records) {
            foreach ($records as $rec) {
                $deleted = $scdb->query("DELETE FROM tutor_availability_times WHERE ID = '" . $rec->ID . "' AND day = 'fri';");
            }

        }
        $updated = $scdb->query("UPDATE tutor_availability SET fri = '" . $fri . "' " . $where . ";");
    }

    $message = "Availability has been updated!";

    header('Location: booking-calendar.php?amessage=' . $message);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['sendBooking'] == 'sendBooking') {
    $hours = isset($_POST['hours']) ? addslashes($_POST['hours']) : 0;
    $mins = isset($_POST['mins']) ? addslashes($_POST['mins']) : 0;
    $bookingComments = isset($_POST['bookingComments']) ? addslashes($_POST['bookingComments']) : '';

    $hourMins = $hours * 60;
    $sessionLength = $hourMins + $mins;

    $updated = $scdb->query("UPDATE bookings SET 
            sessionLength = '" . $sessionLength . "', 
            comments = '" . $bookingComments . "', 
            status = 2
            WHERE scheduleID = '" . $sid . "';
        ");

    header('Location: send-booking.php?sid=' . $sid);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['sendManualBooking'] == 'sendManualBooking') {
    $bid = isset($_GET['bid']) ? $_GET['bid'] : null;
    $type = isset($_GET['type']) ? $_GET['type'] : null;
    $manualHours = isset($_POST['manualHours']) ? addslashes($_POST['manualHours']) : 0;
    $manualMins = isset($_POST['manualMins']) ? addslashes($_POST['manualMins']) : 0;

    $manualHourMins = $manualHours * 60;
    $manualSessionLength = $manualHourMins + $manualMins;

    $updated = $scdb->query("UPDATE bookings SET
            sessionLength = '" . $manualSessionLength . "',
            status = 2
            WHERE scheduleID = '" . $msid . "';
        ");

    header('Location: booking-calendar.php?bid=' . $bid . '&msid=' . $msid . '&type=' . $type . '&book=manual');
}

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <!-- END OF PAGE HEAD FILES -->
    <?php
    get_header_end();
    ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Bookings</p>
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
                    <!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600">View Bookings</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">View Bookings</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-sm-8">
                        <?php
                            if ($cmessage) 
                            {
                        ?>
                            <div class="fail_bg mb-2">
                                <?php
                                    echo $cmessage;
                                ?>
                            </div>
                        <?php
                            }
                        ?>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title row mx-0 justify-content-between">
                                    <div>
                                        <i class="fas fa-calendar mr-3"></i>Confirmed Bookings
                                    </div>
                                    <i class="fas fa-level-down-alt align-items-right px-2" id="confirmedBookings" style="cursor: pointer;"></i>
                                </h4>
                                <div id="confirmedContainer" class="hidden">
                                    <div class="col-3">
                                        <h4 class="mt-3">Choose Time Frame</h4>
                                        <select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
                                            <option value="booking-calendar.php?viewAs=<?php echo $tutor; ?>&t=td" <?php if ($t == 'td') { ?>selected <?php } ?>>Today</option>
                                            <option value="booking-calendar.php?viewAs=<?php echo $tutor; ?>&t=tmr" <?php if ($t == 'tmr') { ?>selected <?php } ?>>Tomorrow</option>
                                            <option value="booking-calendar.php?viewAs=<?php echo $tutor; ?>&t=nw" <?php if ($t == 'nw') { ?>selected <?php } ?>>Next Week</option>
                                            <option value="booking-calendar.php?viewAs=<?php echo $tutor; ?>&t=tm" <?php if ($t == 'tm') { ?>selected <?php } ?>>This Month</option>
                                            <option value="booking-calendar.php?viewAs=<?php echo $tutor; ?>&t=all" <?php if ($t == 'all') { ?>selected <?php } ?>>All</option>
                                        </select>
                                    </div>
                                    <table class="table display table-bordered table-striped mt-2" id="viewConfirmed">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Duration</th>
                                                <th>Date</th>
                                                <th>Start</th>
                                                <th>End</th>
                                                <th>Booking Comments</th>
                                                <th>Status</th>
                                                <?php
                                                    if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid) 
                                                    {
                                                ?>
                                                        <th>Agent</th>
                                                <?php
                                                    }
                                                ?>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                // Modify the SQL query to exclude past bookings
                                                
                                                $bookingIDs = $scdb->get_col("SELECT ID FROM bookings " . $where . " " . $whereMultiple . " (status = 4 OR (manual = 1 AND status = 3));");
                                                foreach ($bookingIDs as $bookingID)
                                                {
                                                    $cf = $scdb->get_row("SELECT * FROM confirmed_bookings " . $where . " " . $whereMultiple . " " . $datesBetween . " AND attended != 1 AND bid = '" . $bookingID . "' ORDER BY date ASC, startTime ASC;");
                                                    $mn = $scdb->get_row("SELECT * FROM manual_bookings " . $where . " " . $whereMultiple . " " . $datesBetween . " AND bid = '" . $bookingID . "' ORDER BY date ASC, startTime ASC;");
                                                    if ($cf)
                                                    {
                                                        $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $cf->learnerID . "';");
                                                        $booking = $scdb->get_row("SELECT userID, sessionLength, comments, status FROM bookings WHERE ID = '" . $cf->bid . "';");
    
                                                        // Format the date and time
                                                        $date = new DateTime($cf->date);
                                                        $date = $date->format('l, F j Y');
                                                        $hours = floor($booking->sessionLength / 60);
                                                        $mins = $booking->sessionLength % 60;
                                                        $duration = ($hours > 0) ? $hours . " hour(s), " . $mins . " minutes" : $mins . " minutes";
                                                        $startTime = date('H:i', strtotime($cf->startTime));
                                                        $endTime = date('H:i', strtotime($cf->endTime));
    
                                                        // Calculate the timestamp with the date and time
                                                        $dateUnixTimestamp = strtotime($cf->date);
                                                        $time = $cf->startTime;
                                                        $orderDate = new DateTime();
                                                        $orderDate->setTimestamp($dateUnixTimestamp);
                                                        list($hour, $minute) = explode(':', $time);
                                                        $orderDate->setTime($hour, $minute);
                                                        $timestampWithTime = $orderDate->getTimestamp();

                                                        $status = $scdb->get_var("SELECT status FROM booking_status WHERE ID = '" . $booking->status . "';");
                                            ?>
                                                        <tr>
                                                            <td><a href="get-learner.php?id=<?php echo $cf->learnerID; ?>"><?php echo stripslashes($learner->firstName) . " " . stripslashes($learner->lastName); ?></a></td>
                                                            <td><?php echo stripslashes($learner->emailAddress); ?></td>
                                                            <td><?php echo $learner->tel; ?></td>
                                                            <td><?php echo $duration; ?></td>
                                                            <td data-order="<?php echo $timestampWithTime; ?>"><?php echo $date; ?></td>
                                                            <td><?php echo $startTime; ?></td>
                                                            <td><?php echo $endTime; ?></td>
                                                            <td><?php echo stripslashes($booking->comments); ?></td>
                                                            <td><?php echo $status; ?></td>
                                                            <?php
                                                                if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid) 
                                                                {
                                                                    $agent = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $booking->userID . "';");
                                                                    $agent = stripslashes($agent->firstName) . " " . stripslashes($agent->lastName);
                                                            ?>
                                                                    <td><?php echo $agent; ?></td>
                                                            <?php
                                                                }
                                                            ?>
                                                            <td align=center style="vertical-align: middle;">
                                                                <a href="#" data-bid="<?php echo $cf->bid; ?>" data-lid="<?php echo $cf->learnerID; ?>" data-type="confirmed" data-view="<?php echo $tutor; ?>"><i class="fas fa-search fa-lg view"></i></a>
                                                                &nbsp;
                                                                <a href="#" data-bid="<?php echo $cf->bid; ?>" data-lid="<?php echo $cf->learnerID; ?>" data-type="confirmed" data-view="<?php echo $tutor; ?>"><i class="fas fa-ban fa-lg cancel" style="color: red;"></i></a>
                                                            </td>
                                                        </tr>
                                            <?php
                                                    }
                                                    else if ($mn)
                                                    {
                                                        $booking = $scdb->get_row("SELECT * FROM bookings WHERE ID = '" . $mn->bid . "';");
                                                        $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $booking->learnerID . "';");
    
                                                        // Format the date and time
                                                        $date = new DateTime($mn->date);
                                                        $date = $date->format('l, F j Y');
                                                        $hours = floor($booking->sessionLength / 60);
                                                        $mins = $booking->sessionLength % 60;
                                                        $duration = ($hours > 0) ? $hours . " hour(s), " . $mins . " minutes" : $mins . " minutes";
                                                        $startTime = date('H:i', strtotime($mn->startTime));
                                                        $endTime = date('H:i', strtotime($mn->endTime));
    
                                                        // Calculate the timestamp with the date and time
                                                        $dateUnixTimestamp = strtotime($mn->date);
                                                        $time = $mn->startTime;
                                                        $orderDate = new DateTime();
                                                        $orderDate->setTimestamp($dateUnixTimestamp);
                                                        list($hour, $minute) = explode(':', $time);
                                                        $orderDate->setTime($hour, $minute);
                                                        $timestampWithTime = $orderDate->getTimestamp();

                                                        $status = $scdb->get_var("SELECT status FROM booking_status WHERE ID = '" . $booking->status . "';");
                                            ?>
                                                        <tr>
                                                            <td><a href="get-learner.php?id=<?php echo $booking->learnerID; ?>"><?php echo stripslashes($learner->firstName) . " " . stripslashes($learner->lastName); ?></a></td>
                                                            <td><?php echo stripslashes($learner->emailAddress); ?></td>
                                                            <td><?php echo $learner->tel; ?></td>
                                                            <td><?php echo $duration; ?></td>
                                                            <td data-order="<?php echo $timestampWithTime; ?>"><?php echo $date; ?></td>
                                                            <td><?php echo $startTime; ?></td>
                                                            <td><?php echo $endTime; ?></td>
                                                            <td><?php echo stripslashes($booking->comments); ?></td>
                                                            <td><?php echo $status; ?></td>
                                                            <?php
                                                                if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid) 
                                                                {
                                                                    $agent = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $booking->userID . "';");
                                                                    $agent = stripslashes($agent->firstName) . " " . stripslashes($agent->lastName);
                                                            ?>
                                                                    <td><?php echo $agent; ?></td>
                                                            <?php
                                                                }
                                                            ?>
                                                            <td align=center style="vertical-align: middle;">
                                                                <a href="#" data-bid="<?php echo $mn->bid; ?>" data-lid="<?php echo $booking->learnerID; ?>" data-type="confirmed" data-view="<?php echo $tutor; ?>"><i class="fas fa-search fa-lg view"></i></a>
                                                                &nbsp;
                                                                <a href="#" data-bid="<?php echo $mn->bid; ?>" data-lid="<?php echo $booking->learnerID; ?>" data-type="confirmed" data-view="<?php echo $tutor; ?>"><i class="fas fa-ban fa-lg cancel" style="color: red;"></i></a>
                                                            </td>
                                                        </tr>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <script>
                                $('#confirmedBookings').on('click', function () 
                                {
                                    $('#confirmedContainer').toggleClass('hidden');
                                });
                            </script>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title row mx-0 justify-content-between">
                                    <div>
                                        <i class="fas fa-calendar mr-3"></i>Reschedule Bookings
                                    </div>
                                    <i class="fas fa-level-down-alt align-items-right px-2" id="rescheduledBookings"
                                        style="cursor: pointer;"></i>
                                </h4>
                                <table class="table display table-bordered table-striped mt-2 hidden"
                                    id="viewRescheduled">
                                    <thead>
                                        <tr>
                                            <th>Learner Name</th>
                                            <th>Email</th>
                                            <th>Tel</th>
                                            <th>Duration</th>
                                            <th>Booking Comments</th>
                                            <th>Reschedule Comments</th>
                                            <?php
                                            if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid) {
                                                ?>
                                                <th>Agent</th>
                                                <?php
                                            }
                                            ?>
                                            <th style="min-width: 70px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $rescheduled = $scdb->get_results("SELECT * FROM rescheduled_bookings " . $where . " " . $whereMultiple . " rescheduled != 1 ORDER BY ID ASC;");
                                        foreach ($rescheduled as $rs) {
                                            $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $rs->learnerID . "';");
                                            $booking = $scdb->get_row("SELECT userID, sessionLength, comments FROM bookings WHERE ID = '" . $rs->bid . "';");
                                            $hours = floor($booking->sessionLength / 60);
                                            $mins = $booking->sessionLength % 60;
                                            if ($hours > 0) {
                                                $duration = $hours . " hour(s), " . $mins . " minutes";
                                            } else {
                                                $duration = $mins . " minutes";
                                            }
                                            ?>
                                            <tr>
                                                <td><a
                                                        href="get-learner.php?id=<?php echo $rs->learnerID; ?>"><?php echo stripslashes($learner->firstName) . " " . stripslashes($learner->lastName); ?></a>
                                                </td>
                                                <td><?php echo stripslashes($learner->emailAddress); ?></td>
                                                <td><?php echo $learner->tel; ?></td>
                                                <td><?php echo $duration; ?></td>
                                                <td><?php echo stripslashes($booking->comments); ?></td>
                                                <td><?php echo stripslashes($rs->comments); ?></td>
                                                <?php
                                                if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid) {
                                                    $agent = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $booking->userID . "';");
                                                    $agent = stripslashes($agent->firstName) . " " . stripslashes($agent->lastName);
                                                    ?>
                                                    <td><?php echo $agent; ?></td>
                                                    <?php
                                                }
                                                ?>
                                                <td align=center style="vertical-align: middle;">
                                                    <a href="#" data-bid="<?php echo $rs->bid; ?>"
                                                        data-lid="<?php echo $rs->learnerID; ?>" data-type="rescheduled"
                                                        data-view="<?php echo $tutor; ?>">
                                                        <i class="fas fa-search fa-lg view"></i>
                                                    </a>
                                                    &nbsp;
                                                    <a href="#" data-bid="<?php echo $rs->bid; ?>"
                                                        data-lid="<?php echo $rs->learnerID; ?>" data-type="rescheduled"
                                                        data-view="<?php echo $tutor; ?>">
                                                        <i class="fas fa-calendar fa-lg reschedule"
                                                            style="color: green;"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <script>
                                $('#rescheduledBookings').on('click', function () {
                                    if ($('#viewRescheduled').hasClass('hidden')) {
                                        $('#viewRescheduled').removeClass('hidden');
                                    }
                                    else {
                                        $('#viewRescheduled').addClass('hidden');
                                    }
                                });
                            </script>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title row mx-0 justify-content-between">
                                    <div>
                                        <i class="fas fa-calendar mr-3"></i>Pending Bookings
                                    </div>
                                    <i class="fas fa-level-down-alt align-items-right px-2" id="pendingBookings"
                                        style="cursor: pointer;"></i>
                                </h4>
                                <table class="table display table-bordered table-striped mt-2 hidden" id="viewPending">
                                    <thead>
                                        <tr>
                                            <th>Learner Name</th>
                                            <th>Email</th>
                                            <th>Tel</th>
                                            <th>Duration</th>
                                            <th>Booking Comments</th>
                                            <?php
                                                if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid) 
                                                {
                                            ?>
                                                    <th>Agent</th>
                                            <?php
                                                }
                                            ?>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $pending = $scdb->get_results("SELECT * FROM bookings " . $where . " " . $whereMultiple . " status NOT IN (1, 2, 4, 5, 6, 7);");
                                            foreach ($pending as $pn) 
                                            {
                                                $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $pn->learnerID . "';");
                                                $date = new DateTime($pn->date);
                                                $date = $date->format('d/m/Y');
                                                $hours = floor($pn->sessionLength / 60);
                                                $mins = $pn->sessionLength % 60;
                                                if ($hours > 0) 
                                                {
                                                    $duration = $hours . " hour(s), " . $mins . " minutes";
                                                } 
                                                else 
                                                {
                                                    $duration = $mins . " minutes";
                                                }
                                                $isManual = $scdb->get_row("SELECT * FROM manual_bookings WHERE bid = '" . $pn->ID . "';");
                                                if (!$isManual) {
                                        ?>
                                                    <tr>
                                                        <td>
                                                            <a href="get-learner.php?id=<?php echo $pn->learnerID; ?>"><?php echo stripslashes($learner->firstName) . " " . stripslashes($learner->lastName); ?></a>
                                                        </td>
                                                        <td><?php echo stripslashes($learner->emailAddress); ?></td>
                                                        <td><?php echo $learner->tel; ?></td>
                                                        <td><?php echo $duration; ?></td>
                                                        <td><?php echo stripslashes($pn->comments); ?></td>
                                                        <?php
                                                            if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid) {
                                                                $agent = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $pn->userID . "';");
                                                                $agent = stripslashes($agent->firstName) . " " . stripslashes($agent->lastName);
                                                        ?>
                                                                <td><?php echo $agent; ?></td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <td align=center style="vertical-align: middle;">
                                                            <a href="#" data-bid="<?php echo $pn->ID; ?>" data-lid="<?php echo $pn->learnerID; ?>" data-type="pending"data-view="<?php echo $tutor; ?>"><i class="fas fa-search fa-lg view"></i></a>
                                                            &nbsp;
                                                            <a href="#" data-bid="<?php echo $pn->ID; ?>" data-lid="<?php echo $pn->learnerID; ?>" data-type="pending" data-view="<?php echo $tutor; ?>"> <i class="fas fa-ban fa-lg cancel" style="color: red;"></i></a>
                                                        </td>
                                                    </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <script>
                                $('#pendingBookings').on('click', function () {
                                    if ($('#viewPending').hasClass('hidden')) {
                                        $('#viewPending').removeClass('hidden');
                                    }
                                    else {
                                        $('#viewPending').addClass('hidden');
                                    }
                                });
                            </script>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <?php
                                    if ($udmessage) 
                                    {
                                ?>
                                    <div class="fail_bg mb-2">
                                        <?php
                                            echo $udmessage;
                                        ?>
                                    </div>
                                <?php
                                    }
                                ?>
                                <h4 class="card-title section_title row mx-0 justify-content-between">
                                    <div>
                                        <i class="fas fa-calendar mr-3"></i>Unsent Bookings
                                    </div>
                                    <i class="fas fa-level-down-alt align-items-right px-2" id="unsentBookings"
                                        style="cursor: pointer;"></i>
                                </h4>
                                <table class="table display table-bordered table-striped mt-2 hidden" id="viewUnsent">
                                    <thead>
                                        <tr>
                                            <th>Attached Learners</th>
                                            <th>Session Length</th>
                                            <th>Comments</th>
                                            <?php
                                            if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid) {
                                                ?>
                                                <th>Agent</th>
                                                <?php
                                            }
                                            ?>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $unsents = $scdb->get_results("SELECT * FROM bookings " . $where . " " . $whereMultiple . " status IN (1, 2) GROUP BY scheduleID;");
                                        foreach ($unsents as $us) {
                                            $hours = floor($us->sessionLength / 60);
                                            $mins = $us->sessionLength % 60;
                                            if ($hours > 0) {
                                                $duration = $hours . " hour(s), " . $mins . " minutes";
                                            } else {
                                                $duration = $mins . " minutes";
                                            }
                                            if ($duration == "0 minutes") {
                                                $duration = "No Session Length Attached";
                                            }
                                            ?>
                                            <tr>
                                                <td>
                                                    <?php
                                                    $IDs = $scdb->get_results("SELECT learnerID FROM bookings " . $where . " " . $whereMultiple . " status IN (1, 2) AND scheduleID = '" . $us->scheduleID . "';");
                                                    foreach ($IDs as $ID) {
                                                        $learner = $scdb->get_Row("SELECT firstName, lastName FROM leads WHERE ID = '" . $ID->learnerID . "';");
                                                        ?>
                                                        <a
                                                            href="get-learner.php?id=<?php echo $ID->learnerID; ?>"><?php echo stripslashes($learner->firstName) . " " . stripslashes($learner->lastName); ?></a>
                                                        <br>
                                                        <?php
                                                    }
                                                    ?>
                                                </td>
                                                <td><?php echo $duration; ?></td>
                                                <td>
                                                    <?php
                                                    if ($us->comments != null || $us->comments != '') {
                                                        echo stripslashes($us->comments);
                                                    } else {
                                                        echo "No Comments Attached";
                                                    }
                                                    ?>
                                                </td>
                                                <?php
                                                if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid) {
                                                    $agent = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $us->userID . "';");
                                                    $agent = stripslashes($agent->firstName) . " " . stripslashes($agent->lastName);
                                                    ?>
                                                    <td><?php echo $agent; ?></td>
                                                    <?php
                                                }
                                                ?>
                                                <td align=center style="vertical-align: middle;">
                                                    <a href="#" data-bid="<?php echo $us->ID; ?>" data-lid="<?php echo $us->learnerID; ?>" data-type="unsent" data-view="<?php echo $tutor; ?>"><i class="fas fa-search fa-lg view"></i></a>
                                                    &nbsp;
                                                    <a href="booking-calendar.php?sid=<?php echo $us->scheduleID; ?>&viewAs=<?php echo $tutor; ?>"><i class="fas fa-calendar fa-lg unsent" style="color: green;"></i></a>
                                                    &nbsp;
                                                    <a href="del-unsent-booking.php?sid=<?php echo $us->scheduleID; ?>&viewAs=<?php echo $tutor; ?>"><i class="fas fa-trash-alt fa-lg" style="color: red;"></i></a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <script>
                                $('#unsentBookings').on('click', function () {
                                    if ($('#viewUnsent').hasClass('hidden')) {
                                        $('#viewUnsent').removeClass('hidden');
                                    }
                                    else {
                                        $('#viewUnsent').addClass('hidden');
                                    }
                                });
                            </script>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <?php
                        if ($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) {
                            ?>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title row mx-0 justify-content-between">
                                        <div>
                                            <i class="fas fa-calendar mr-3"></i>View Bookings
                                        </div>
                                        <i class="fas fa-level-down-alt align-items-right px-2" id="viewing"
                                            style="cursor: pointer;"></i>
                                    </h4>
                                    <div class="form-group row mt-4 hidden" id="changeViewing">
                                        <div class="col-sm-12">
                                            <form method="POST">
                                                <label for="tutor" class="control-label mb-0"><strong>View Bookings For:</strong></label>
                                                <select name="tutor" class="form-control">
                                                    <option value="all" <?php echo $tutor == "all" ? 'selected' : null; ?>>View All Bookings</option>
                                                    <?php
                                                        $tutors = $scdb->get_results("SELECT * FROM admin_users");
                                                        foreach ($tutors as $t) {
                                                    ?>
                                                            <option value="<?php echo $t->userID; ?>" <?php echo $t->userID == $tutor ? 'selected' : null; ?>><?php echo $t->firstName . " " . $t->lastName; ?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                                <button type="submit" name="viewAs" value="viewAs" class="btn btn-md btn-success mt-3">View Bookings</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                        <div class="card">
                            <div class="card-body">
                                <?php
                                    if ($amessage) {
                                ?>
                                        <div class="more_bg">
                                            <?php
                                                echo $amessage;
                                            ?>
                                        </div>
                                <?php
                                    }
                                ?>
                                <h4 class="card-title section_title row mx-0 justify-content-between <?php echo $amessage ? 'mt-2' : null; ?>">
                                    <div>
                                        <i class="fas fa-calendar mr-3"></i>My Availability
                                    </div>
                                    <i class="fas fa-level-down-alt align-items-right px-2" id="availability"
                                        style="cursor: pointer;"></i>
                                </h4>
                                <div class="form-group row mt-4 hidden" id="changeAvailability">
                                    <div class="col-sm-12">
                                        <form method="POST">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <label for="mon"
                                                        class="control-label mb-0"><strong>Monday</strong></label>
                                                    <div class="input-group">
                                                        <select name="monAvailable" id="monAvailable"
                                                            class="form-control" required>
                                                            <option value="" selected>-- Please Select --</option>
                                                            <option value="1" <?php echo $avl->mon == "1" ? 'selected' : null; ?>>Available</option>
                                                            <option value="2" <?php echo $avl->mon == "2" ? 'selected' : null; ?>>Not Available</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 <?php echo $avl->mon != '1' ? 'hidden' : null; ?>"
                                                    id="monTimes">
                                                    <?php
                                                    foreach ($monTimes as $mon) {
                                                        ?>
                                                        <div class="mon-time">
                                                            <div class="input-group">
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="mon">From:</label>
                                                                    <input type="time" name="monTime1[]"
                                                                        class="form-control"
                                                                        value="<?php echo $mon->fromTime; ?>"></input>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="mon">Till:</label>
                                                                    <input type="time" name="monTime2[]"
                                                                        class="form-control"
                                                                        value="<?php echo $mon->tillTime; ?>"></input>
                                                                </div>
                                                            </div>
                                                            <div class="hidden">
                                                                <input type="text" name="aIDmon[]"
                                                                    value="<?php echo $mon->ID; ?>"></input>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    if ($monTimes == 0) {
                                                        ?>
                                                        <div class="mon-time">
                                                            <div class="input-group">
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="mon">From:</label>
                                                                    <input type="time" name="monTime1[]"
                                                                        class="form-control"></input>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="mon">Till:</label>
                                                                    <input type="time" name="monTime2[]"
                                                                        class="form-control"></input>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                    <button type="button" name="addMondayTime" id="addMondayTime"
                                                        class="btn btn-md btn-info mt-2 ml-2"><i
                                                            class="fas fa-plus"></i> Add Another Time Slot</button>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-sm-6">
                                                    <label for="tue"
                                                        class="control-label mb-0"><strong>Tuesday</strong></label>
                                                    <div class="input-group">
                                                        <select name="tueAvailable" id="tueAvailable"
                                                            class="form-control" required>
                                                            <option value="" selected>-- Please Select --</option>
                                                            <option value="1" <?php echo $avl->tue == "1" ? 'selected' : null; ?>>Available</option>
                                                            <option value="2" <?php echo $avl->tue == "2" ? 'selected' : null; ?>>Not Available</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 <?php echo $avl->tue != '1' ? 'hidden' : null; ?>"
                                                    id="tueTimes">
                                                    <?php
                                                    foreach ($tueTimes as $tue) {
                                                        ?>
                                                        <div class="tue-time">
                                                            <div class="input-group">
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="tue">From:</label>
                                                                    <input type="time" name="tueTime1[]"
                                                                        class="form-control"
                                                                        value="<?php echo $tue->fromTime; ?>"></input>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="tue">Till:</label>
                                                                    <input type="time" name="tueTime2[]"
                                                                        class="form-control"
                                                                        value="<?php echo $tue->tillTime; ?>"></input>
                                                                </div>
                                                            </div>
                                                            <div class="hidden">
                                                                <input type="text" name="aIDtue[]"
                                                                    value="<?php echo $tue->ID; ?>"></input>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    if ($tueTimes == 0) {
                                                        ?>
                                                        <div class="tue-time">
                                                            <div class="input-group">
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="tue">From:</label>
                                                                    <input type="time" name="tueTime1[]"
                                                                        class="form-control"></input>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="tue">Till:</label>
                                                                    <input type="time" name="tueTime2[]"
                                                                        class="form-control"></input>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                    <button type="button" name="addTuesdayTime" id="addTuesdayTime"
                                                        class="btn btn-md btn-info mt-2 ml-2"><i
                                                            class="fas fa-plus"></i> Add Another Time Slot</button>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-sm-6">
                                                    <label for="wed"
                                                        class="control-label mb-0"><strong>Wednesday</strong></label>
                                                    <div class="input-group">
                                                        <select name="wedAvailable" id="wedAvailable"
                                                            class="form-control" required>
                                                            <option value="" selected>-- Please Select --</option>
                                                            <option value="1" <?php echo $avl->wed == "1" ? 'selected' : null; ?>>Available</option>
                                                            <option value="2" <?php echo $avl->wed == "2" ? 'selected' : null; ?>>Not Available</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 <?php echo $avl->wed != '1' ? 'hidden' : null; ?>"
                                                    id="wedTimes">
                                                    <?php
                                                    foreach ($wedTimes as $wed) {
                                                        ?>
                                                        <div class="wed-time">
                                                            <div class="input-group">
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="wed">From:</label>
                                                                    <input type="time" name="wedTime1[]"
                                                                        class="form-control"
                                                                        value="<?php echo $wed->fromTime; ?>"></input>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="wed">Till:</label>
                                                                    <input type="time" name="wedTime2[]"
                                                                        class="form-control"
                                                                        value="<?php echo $wed->tillTime; ?>"></input>
                                                                </div>
                                                            </div>
                                                            <div class="hidden">
                                                                <input type="text" name="aIDwed[]"
                                                                    value="<?php echo $wed->ID; ?>"></input>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    if ($wedTimes == 0) {
                                                        ?>
                                                        <div class="wed-time">
                                                            <div class="input-group">
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="wed">From:</label>
                                                                    <input type="time" name="wedTime1[]"
                                                                        class="form-control"></input>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="wed">Till:</label>
                                                                    <input type="time" name="wedTime2[]"
                                                                        class="form-control"></input>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                    <button type="button" name="addWednesdayTime" id="addWednesdayTime"
                                                        class="btn btn-md btn-info mt-2 ml-2"><i
                                                            class="fas fa-plus"></i> Add Another Time Slot</button>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-sm-6">
                                                    <label for="thu"
                                                        class="control-label mb-0"><strong>Thursday</strong></label>
                                                    <div class="input-group">
                                                        <select name="thuAvailable" id="thuAvailable"
                                                            class="form-control" required>
                                                            <option value="" selected>-- Please Select --</option>
                                                            <option value="1" <?php echo $avl->thu == "1" ? 'selected' : null; ?>>Available</option>
                                                            <option value="2" <?php echo $avl->thu == "2" ? 'selected' : null; ?>>Not Available</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 <?php echo $avl->thu != '1' ? 'hidden' : null; ?>"
                                                    id="thuTimes">
                                                    <?php
                                                    foreach ($thuTimes as $thu) {
                                                        ?>
                                                        <div class="thu-time">
                                                            <div class="input-group">
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="thu">From:</label>
                                                                    <input type="time" name="thuTime1[]"
                                                                        class="form-control"
                                                                        value="<?php echo $thu->fromTime; ?>"></input>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="thu">Till:</label>
                                                                    <input type="time" name="thuTime2[]"
                                                                        class="form-control"
                                                                        value="<?php echo $thu->tillTime; ?>"></input>
                                                                </div>
                                                            </div>
                                                            <div class="hidden">
                                                                <input type="text" name="aIDthu[]"
                                                                    value="<?php echo $thu->ID; ?>"></input>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    if ($thuTimes == 0) {
                                                        ?>
                                                        <div class="thu-time">
                                                            <div class="input-group">
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="thu">From:</label>
                                                                    <input type="time" name="thuTime1[]"
                                                                        class="form-control"></input>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="thu">Till:</label>
                                                                    <input type="time" name="thuTime2[]"
                                                                        class="form-control"></input>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                    <button type="button" name="addThursdayTime" id="addThursdayTime"
                                                        class="btn btn-md btn-info mt-2 ml-2"><i
                                                            class="fas fa-plus"></i> Add Another Time Slot</button>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-sm-6">
                                                    <label for="fri"
                                                        class="control-label mb-0"><strong>Friday</strong></label>
                                                    <div class="input-group">
                                                        <select name="friAvailable" id="friAvailable"
                                                            class="form-control" required>
                                                            <option value="" selected>-- Please Select --</option>
                                                            <option value="1" <?php echo $avl->fri == "1" ? 'selected' : null; ?>>Available</option>
                                                            <option value="2" <?php echo $avl->fri == "2" ? 'selected' : null; ?>>Not Available</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 <?php echo $avl->fri != '1' ? 'hidden' : null; ?>"
                                                    id="friTimes">
                                                    <?php
                                                    foreach ($friTimes as $fri) {
                                                        ?>
                                                        <div class="fri-time">
                                                            <div class="input-group">
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="fri">From:</label>
                                                                    <input type="time" name="friTime1[]"
                                                                        class="form-control"
                                                                        value="<?php echo $fri->fromTime; ?>"></input>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="fri">Till:</label>
                                                                    <input type="time" name="friTime2[]"
                                                                        class="form-control"
                                                                        value="<?php echo $fri->tillTime; ?>"></input>
                                                                </div>
                                                            </div>
                                                            <div class="hidden">
                                                                <input type="text" name="aIDfri[]"
                                                                    value="<?php echo $fri->ID; ?>"></input>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    if ($friTimes == 0) {
                                                        ?>
                                                        <div class="fri-time">
                                                            <div class="input-group">
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="fri">From:</label>
                                                                    <input type="time" name="friTime1[]"
                                                                        class="form-control"></input>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label class="mb-1" for="fri">Till:</label>
                                                                    <input type="time" name="friTime2[]"
                                                                        class="form-control"></input>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                    <button type="button" name="addFridayTime" id="addFridayTime"
                                                        class="btn btn-md btn-info mt-2 ml-2"><i
                                                            class="fas fa-plus"></i> Add Another Time Slot</button>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-sm-6">
                                                    <button type="submit" name="saveAvailability"
                                                        value="saveAvailability"
                                                        class="btn btn-md btn-success mt-2">Save Availability</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <?php
                                if ($smessage) {
                                    ?>
                                    <div class="more_bg">
                                        <?php
                                        echo $smessage;
                                        ?>
                                    </div>
                                    <?php
                                }
                                ?>
                                <h4
                                    class="card-title section_title row mx-0 justify-content-between <?php echo $smessage ? 'mt-2' : null; ?>">
                                    <div>
                                        <i class="fas fa-calendar mr-3"></i>Schedule Booking
                                    </div>
                                    <i class="fas fa-level-down-alt align-items-right px-2" id="schedule"
                                        style="cursor: pointer;"></i>
                                </h4>
                                <div class="form-group row mt-4 <?php echo ($bmessage == '' || $bmessage == null) && ($rmessage == '' || $rmessage == null) && ($sid == 0) ? 'hidden' : null; ?>"
                                    id="scheduleBooking">
                                    <div class="col-sm-12">
                                        <form method="POST">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <?php
                                                    if ($bmessage) {
                                                        ?>
                                                        <div class="more_bg">
                                                            <?php
                                                            echo $bmessage;
                                                            ?>
                                                        </div>
                                                        <?php
                                                    }
                                                    if ($rmessage) {
                                                        ?>
                                                        <div class="fail_bg">
                                                            <?php
                                                            echo $rmessage;
                                                            ?>
                                                        </div>
                                                        <?php
                                                    }

                                                    if ($sid == 0 || $sid == null) {
                                                        ?>
                                                        <a href="#" class="btn btn-md btn-info mt-2 select"
                                                            data-type='schedule'>Add Learner</a>
                                                        <?php
                                                    } else {
                                                        ?>
                                                        <table id="example"
                                                            class="table display table-bordered table-striped mt-2">
                                                            <thead>
                                                                <tr>
                                                                    <th><strong>Learner Name</strong></th>
                                                                    <th><strong>Email</strong></th>
                                                                    <th><strong>Tel</strong></th>
                                                                    <th></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                foreach ($bookings as $bk) {
                                                                    $learner = $scdb->get_row("SELECT ID, firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $bk->learnerID . "';");
                                                                    ?>

                                                                    <tr>
                                                                        <td><strong><?php echo stripslashes($learner->firstName) . " " . stripslashes($learner->lastName); ?></strong>
                                                                        </td>
                                                                        <td><?php echo stripslashes($learner->emailAddress); ?>
                                                                        </td>
                                                                        <td><?php echo $learner->tel; ?></td>
                                                                        <td><a
                                                                                href="remove-booking-learner.php?lid=<?php echo $learner->ID; ?>&bid=<?php echo $bk->ID; ?>"><i
                                                                                    class="fas fa-trash-alt"
                                                                                    style="color: red;"></i></a></td>
                                                                    </tr>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                        <a href="#" class="btn btn-md btn-info mt-2 select"
                                                            data-type='schedule'>Add Learner</a>
                                                        <?php
                                                    }
                                                    ?>
                                                </div>
                                            </div>

                                            <?php
                                            if ($sid != 0 && $sid != null) {
                                                ?>
                                                <div class="row mt-2">
                                                    <div class="col-sm-3">
                                                        <label for="slot" class="control-label mb-0"><strong>Session
                                                                Length</strong></label>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="input-group">
                                                            <div class="col-sm-6">
                                                                <label class="mb-1" for="hours">Hours:</label>
                                                                <input type="number" name="hours" class="form-control"
                                                                    placeholder="1" min="0" max="24"
                                                                    value="<?php echo isset($hours) ? $hours : ''; ?>"
                                                                    required></input>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <label class="mb-1" for="mins">Minutes:</label>
                                                                <input type="number" name="mins" class="form-control"
                                                                    placeholder="30" min="0" max="59"
                                                                    value="<?php echo isset($mins) ? $mins : ''; ?>"
                                                                    required></input>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row mt-2">
                                                    <div class="col-12">
                                                        <label for="bookingComments" class="ticketSelect"><strong>Addtional
                                                                Comments:</strong></label>
                                                        <textarea name="bookingComments" class="form-control" rows="3"
                                                            placeholder="Comments for booking..."
                                                            required><?php echo isset($comments) ? $comments : ''; ?></textarea>
                                                    </div>
                                                </div>

                                                <button type="submit" name="sendBooking" value="sendBooking"
                                                    class="btn btn-md btn-success mt-2"><strong>Send
                                                        Booking</strong></button>
                                                <?php
                                            } else {
                                                ?>
                                                <div class="fail_bg mt-2">
                                                    You must first assign a Learner to schedule a booking!
                                                </div>
                                                <?php
                                            }
                                            ?>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <?php
                                if ($mmessage) {
                                    ?>
                                    <div class="more_bg">
                                        <?php
                                        echo $mmessage;
                                        ?>
                                    </div>
                                    <?php
                                }
                                ?>
                                <h4
                                    class="card-title section_title row mx-0 justify-content-between <?php echo $mmessage ? 'mt-2' : null; ?>">
                                    <div>
                                        <i class="fas fa-calendar mr-3"></i>Manual Booking
                                    </div>
                                    <i class="fas fa-level-down-alt align-items-right px-2" id="manual"
                                        style="cursor: pointer;"></i>
                                </h4>
                                <div class="form-group row mt-4 <?php echo ($mbmessage == '' || $mbmessage == null) && ($msid == 0) ? 'hidden' : null; ?>"
                                    id="manualBooking">
                                    <div class="col-sm-12">
                                        <form method="POST">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <?php
                                                    if ($mbmessage) {
                                                        ?>
                                                        <div class="more_bg">
                                                            <?php
                                                            echo $mbmessage;
                                                            ?>
                                                        </div>
                                                        <?php
                                                    }
                                                    if ($mrmessage) {
                                                        ?>
                                                        <div class="fail_bg">
                                                            <?php
                                                            echo $mrmessage;
                                                            ?>
                                                        </div>
                                                        <?php
                                                    }

                                                    if ($msid == 0 || $msid == null) {
                                                        ?>
                                                        <a href="#" class="btn btn-md btn-info mt-2 select"
                                                            data-type='manual'>Add Learner</a>
                                                        <?php
                                                    } else {
                                                        ?>
                                                        <table id="example"
                                                            class="table display table-bordered table-striped mt-2">
                                                            <thead>
                                                                <tr>
                                                                    <th><strong>Learner Name</strong></th>
                                                                    <th><strong>Email</strong></th>
                                                                    <th><strong>Tel</strong></th>
                                                                    <th></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                foreach ($bookings as $bk) {
                                                                    $learner = $scdb->get_row("SELECT ID, firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $bk->learnerID . "';");
                                                                    ?>

                                                                    <tr>
                                                                        <td><strong><?php echo $learner->firstName . " " . $learner->lastName; ?></strong>
                                                                        </td>
                                                                        <td><?php echo $learner->emailAddress; ?></td>
                                                                        <td><?php echo $learner->tel; ?></td>
                                                                        <td><a
                                                                                href="remove-booking-learner.php?lid=<?php echo $learner->ID; ?>&bid=<?php echo $bk->ID; ?>&type=manual"><i
                                                                                    class="fas fa-trash-alt"
                                                                                    style="color: red;"></i></a></td>
                                                                    </tr>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                        <?php
                                                    }
                                                    ?>
                                                </div>
                                            </div>

                                            <?php
                                            if ($msid != 0 && $msid != null) {
                                                ?>
                                                <div class="row mt-2">
                                                    <div class="col-sm-3">
                                                        <label for="manualSessionLength"
                                                            class="control-label mb-0"><strong>Session
                                                                Length</strong></label>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="input-group">
                                                            <div class="col-sm-6">
                                                                <label class="mb-1" for="manualHours">Hours:</label>
                                                                <input type="number" name="manualHours" class="form-control"
                                                                    placeholder="1" min="0" max="24"
                                                                    value="<?php echo isset($manualHours) ? $manualHours : ''; ?>"
                                                                    required></input>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <label class="mb-1" for="manualMins">Minutes:</label>
                                                                <input type="number" name="manualMins" class="form-control"
                                                                    placeholder="30" min="0" max="59"
                                                                    value="<?php echo isset($manualMins) ? $manualMins : ''; ?>"
                                                                    required></input>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <button type="submit" name="sendManualBooking" value="sendManualBooking"
                                                    class="btn btn-md btn-success mt-2"><strong>Send
                                                        Booking</strong></button>
                                                <?php
                                            } else {
                                                ?>
                                                <div class="fail_bg mt-2">
                                                    You must first assign a Learner to manually book!
                                                </div>
                                                <?php
                                            }
                                            ?>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script>
                            $('#viewing').on('click', function () {
                                if ($('#changeViewing').hasClass('hidden')) {
                                    $('#changeViewing').removeClass('hidden');
                                }
                                else {
                                    $('#changeViewing').addClass('hidden');
                                }
                            });
                            $('#availability').on('click', function () {
                                if ($('#changeAvailability').hasClass('hidden')) {
                                    $('#changeAvailability').removeClass('hidden');
                                }
                                else {
                                    $('#changeAvailability').addClass('hidden');
                                }
                            });
                            $('#schedule').on('click', function () {
                                if ($('#scheduleBooking').hasClass('hidden')) {
                                    $('#scheduleBooking').removeClass('hidden');
                                }
                                else {
                                    $('#scheduleBooking').addClass('hidden');
                                }
                            });
                            $('#manual').on('click', function () {
                                if ($('#manualBooking').hasClass('hidden')) {
                                    $('#manualBooking').removeClass('hidden');
                                }
                                else {
                                    $('#manualBooking').addClass('hidden');
                                }
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>



        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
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
    <script src="dist/js/pca.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
</body>

</html>

<script>
    $(document).ready(function () 
    {
        $('#viewConfirmed').DataTable(
        {
            "order": 
            [
                [4, 'asc']
            ],
            "displayLength": 25,
        });
    });

    $('#monAvailable').on('change', function () {
        if ($(this).val() == "1") {
            $('#monTimes').removeClass('hidden');
        }
        else {
            $('#monTimes').addClass('hidden');
        }
    });

    $('#tueAvailable').on('change', function () {
        if ($(this).val() == "1") {
            $('#tueTimes').removeClass('hidden');
        }
        else {
            $('#tueTimes').addClass('hidden');
        }
    });

    $('#wedAvailable').on('change', function () {
        if ($(this).val() == "1") {
            $('#wedTimes').removeClass('hidden');
        }
        else {
            $('#wedTimes').addClass('hidden');
        }
    });

    $('#thuAvailable').on('change', function () {
        if ($(this).val() == "1") {
            $('#thuTimes').removeClass('hidden');
        }
        else {
            $('#thuTimes').addClass('hidden');
        }
    });

    $('#friAvailable').on('change', function () {
        if ($(this).val() == "1") {
            $('#friTimes').removeClass('hidden');
        }
        else {
            $('#friTimes').addClass('hidden');
        }
    });

    $(document).ready(function () {
        $('#addMondayTime').click(function (e) {
            e.preventDefault();
            //clone the form section
            var newSection = $('.mon-time:last').clone();

            //increment name attributes by appending the count of current sections
            var index = $('.mon-time').length; //this will get the number of current form-sections
            console.log(index);
            newSection.find('input').each(function () {

                $(this).val(''); //clear input values in the clone
            });

            //append the new section before the button
            newSection.insertBefore(this);
        });
    });

    $(document).ready(function () {
        $('#addTuesdayTime').click(function (e) {
            e.preventDefault();
            //clone the form section
            var newSection = $('.tue-time:last').clone();

            //increment name attributes by appending the count of current sections
            var index = $('.tue-time').length; //this will get the number of current form-sections
            console.log(index);
            newSection.find('input').each(function () {

                $(this).val(''); //clear input values in the clone
            });

            //append the new section before the button
            newSection.insertBefore(this);
        });
    });

    $(document).ready(function () {
        $('#addWednesdayTime').click(function (e) {
            e.preventDefault();
            //clone the form section
            var newSection = $('.wed-time:last').clone();

            //increment name attributes by appending the count of current sections
            var index = $('.wed-time').length; //this will get the number of current form-sections
            console.log(index);
            newSection.find('input').each(function () {

                $(this).val(''); //clear input values in the clone
            });

            //append the new section before the button
            newSection.insertBefore(this);
        });
    });

    $(document).ready(function () {
        $('#addThursdayTime').click(function (e) {
            e.preventDefault();
            //clone the form section
            var newSection = $('.thu-time:last').clone();

            //increment name attributes by appending the count of current sections
            var index = $('.thu-time').length; //this will get the number of current form-sections
            console.log(index);
            newSection.find('input').each(function () {

                $(this).val(''); //clear input values in the clone
            });

            //append the new section before the button
            newSection.insertBefore(this);
        });
    });

    $(document).ready(function () {
        $('#addFridayTime').click(function (e) {
            e.preventDefault();
            //clone the form section
            var newSection = $('.fri-time:last').clone();

            //increment name attributes by appending the count of current sections
            var index = $('.fri-time').length; //this will get the number of current form-sections
            console.log(index);
            newSection.find('input').each(function () {

                $(this).val(''); //clear input values in the clone
            });

            //append the new section before the button
            newSection.insertBefore(this);
        });
    });
</script>

<!-- Select Learners Modal -->
<div class="modal fade" id="learnerModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Select Learners For Booking</h4>
                <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

            </div>
            <div class="modal-body2 modal-back learnerModal">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('.select').on('click', function () {
        var type = $(this).data('type');

        $('.learnerModal').load('booking-learner-search.php?sid=<?php echo $sid; ?>&type=' + type, function () {
            $('#learnerModal').modal({
                show: true
            });
        });
    });
</script>

<!-- Cancel Booking Modal -->
<div class="modal fade" id="cancelModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Cancel Booking</h4>
                <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

            </div>
            <div class="modal-body2 modal-back cancelModal">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('.cancel').on('click', function () {
        var bid = $(this).parent().data('bid');
        var lid = $(this).parent().data('lid');
        var type = $(this).parent().data('type');
        var view = $(this).parent().data('view');
        var manual = $(this).parent().data('manual');

        // Dynamically load content into the modal
        $('.cancelModal').load('cancel-booking-confirm.php?bid=' + bid + '&lid=' + lid + '&type=' + type + '&view=' + view + '&manual=' + manual, function () {
            $('#cancelModal').modal({
                show: true
            });
        });
    });
</script>

<!-- Reschedule Booking Modal -->
<div class="modal fade" id="rescheduleModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Reschedule Booking</h4>
                <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

            </div>
            <div class="modal-body2 modal-back rescheduleModal">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('.reschedule').on('click', function () {
        var bid = $(this).parent().data('bid');
        var lid = $(this).parent().data('lid');
        var type = $(this).parent().data('type');
        var view = $(this).parent().data('view');

        // Dynamically load content into the modal
        $('.rescheduleModal').load('reschedule-booking-confirm.php?bid=' + bid + '&lid=' + lid + '&type=' + type + '&view=' + view, function () {
            $('#rescheduleModal').modal({
                show: true
            });
        });
    });
</script>

<!-- Manual Booking Modal -->
<div class="modal fade" id="manualModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Manual Booking</h4>
                <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

            </div>
            <div class="modal-body2 modal-back manualModal">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    var manual = <?php echo json_encode($manual); ?>;
    var type = <?php echo json_encode($type); ?>;
    var view = <?php echo json_encode($tutor); ?>;
    var bid = <?php echo json_encode($bid); ?>;
    var msid = <?php echo json_encode($msid); ?>;

    console.log(bid);

    if (manual == 1) {
        manualBooking();
    }

    function manualBooking() {
        // Dynamically load content into the modal
        $('.manualModal').load('manual-booking.php?bid=' + bid + '&msid=' + msid + '&type=' + type + '&viewAs=' + view, function () {
            $('#manualModal').modal({
                show: true
            });
        });
    }
</script>

<!-- View Booking Modal -->
<div class="modal fade" id="viewModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">View Booking</h4>
                <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

            </div>
            <div class="modal-body2 modal-back">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('.view').on('click', function () {
        // Extract the data attributes from the clicked element
        var bid = $(this).parent().data('bid');
        var lid = $(this).parent().data('lid');
        var type = $(this).parent().data('type');
        var view = $(this).parent().data('view');
        var manual = $(this).parent().data('manual');
        var page = 'booking-calendar';

        // Dynamically load content into the modal
        $('.modal-body2').load('view-booking.php?bid=' + bid + '&lid=' + lid + '&type=' + type + '&viewAs=' + view + '&manual=' + manual + '&page=' + page, function () {
            $('#viewModal').modal({
                show: true
            });
        });
    });
</script>

<script>
    $(document).on('change', '#day', function () {
        var selectedDay = $(this).val();
        var msid = <?php echo json_encode($msid); ?>;
        var $slotDropdown = $('#manualSlot');

        console.log(selectedDay, msid);

        $slotDropdown.empty();
        $slotDropdown.append('<option value="" selected>-- Please Select --</option>');

        if (selectedDay) {
            console.log('Sending AJAX request...');
            $.ajax({
                url: 'get_session_times.php',
                method: 'GET',
                data: { day: selectedDay, msid: msid },
                dataType: 'json',
                beforeSend: function () {
                    console.log('Before sending request');
                },
                success: function (data) {
                    console.log('Request succeeded');
                    console.log(data);
                    $.each(data, function (index, time) {
                        console.log(time);
                        $slotDropdown.append('<option value="' + time + '">' + time + '</option>');
                    });
                },
                error: function () {
                    console.log('Request failed');
                    alert('Failed to fetch data');
                },
                complete: function () {
                    console.log('Request completed');
                }
            });
        }
    });
</script>

<style>
    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border: none;
    }
</style>