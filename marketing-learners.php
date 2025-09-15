<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';



function logToLukesLog(...$values)
{
    //define the path to the log file in the root directory
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/marketing-learners.log';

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



// At the start of your PHP file after include 'load.php';
logToLukesLog("Incoming POST request", $_POST);
//check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['learnerIDs'])) {

    logToLukesLog("Processing POST request with learnerIDs");
    logToLukesLog("Learner IDs", $_POST['learnerIDs']);
    logToLukesLog("Campaign ID", $_POST['campaign']);


    //retrieve the filter values from the $_POST array and concatenate names before values
    $filters = array(
        'Gender: ' . (isset($_POST['filterGender']) ? $_POST['filterGender'] : 'All'),
        'Ethnicity: ' . (isset($_POST['filterEthnicity']) ? $_POST['filterEthnicity'] : 'All'),
        'DOB: ' . (isset($_POST['filterDOB']) ? $_POST['filterDOB'] : 'All'),
        'DOBDate: ' . (isset($_POST['filterDOBDate']) ? $_POST['filterDOBDate'] : ''),
        'CourseType' => (isset($_POST['courseType']) ? $_POST['courseType'] : 'All'),
        'Employment: ' . (isset($_POST['filterEmployment']) ? $_POST['filterEmployment'] : 'All'),
        'Disability: ' . (isset($_POST['filterDisability']) ? $_POST['filterDisability'] : 'All'),
        'Status: ' . (isset($_POST['filterStatus']) ? $_POST['filterStatus'] : 'All'),
        'Course Type: ' . (isset($_POST['courseType']) ? $_POST['courseType'] : 'All'),
        'Area: ' . (isset($_POST['area']) ? $_POST['area'] : 'All')
    );


    //concatenate the values with commas
    $filtersConcatenated = implode(',', $filters);
    //retrieve the learner IDs and the selected email template
    $learnerIDs = isset($_POST['learnerIDs']) ? $_POST['learnerIDs'] : '';
    $campaignID = isset($_POST['campaign']) ? $_POST['campaign'] : '';
    //convert learner IDs string into an array
    $learnerIDsArray = explode(',', $learnerIDs);
    //convert learner IDs array back to a string
    $learnerIDsString = implode(',', $learnerIDsArray);



    //get schedule type and time
    $scheduleType = isset($_POST['scheduleType']) ? $_POST['scheduleType'] : 'immediate';
    $scheduleTimestamp = null;

    if ($scheduleType === 'scheduled') {
        $scheduleDate = $_POST['scheduleDate'];
        $scheduleTime = $_POST['scheduleTime'];

        if ($scheduleDate && $scheduleTime) {
            //combine date and time into timestamp
            $dateTime = new DateTime($scheduleDate . ' ' . $scheduleTime);
            $scheduleTimestamp = $dateTime->getTimestamp();
        }
    } else {
        //if immediate, use current timestamp
        $scheduleTimestamp = time();
    }



    try {
        logToLukesLog("Attempting to insert into marketing_email_groups");

        $emailGroupInsert = $scdb->insert("marketing_email_groups", [
            'filtersApplied' => $filtersConcatenated,
            'campaignID' => $campaignID,
            'leadIDs' => $learnerIDsString,
            'userID' => $auid
        ]);

        //check if insert was successful
        if ($emailGroupInsert === false) {
            logToLukesLog("Failed to insert into marketing_email_groups", $scdb->last_error);
            die("Failed to create email group");
        }

        $emailGroupID = $scdb->getInsert_Id();
        logToLukesLog("Successfully created email group with ID:", $emailGroupID);

        // Insert into queue with error checking
        $batchSize = 500;
        $batchValues = [];
        $successCount = 0;
        $successCountSMS = 0;
        $invalidCount = 0;
        $blockCount = 0;
        $optoutCount = 0;
        $inactiveCount = 0;

        $campaign = $scdb->get_row("SELECT * FROM marketing_email_groups WHERE ID = '" . $emailGroupID . "';");
        $template = $scdb->get_row("SELECT * FROM marketing_emails WHERE ID = '" . $campaign->campaignID . "';");
        logToLukesLog("Campaign:", $campaign);

        if ($template->format == "E&S" || $template->format == "S") {
            logToLukesLog("Correct Format");
            $smsInserted = $scdb->insert(
                "sms_campaign_content",
                [
                    "title" => $template->subject,
                    "content" => $template->smsContent,
                    "sender" => "NETCOM",
                    "userID" => $auid,
                    "scheduled" => $scheduleTimestamp,
                    "totalNumbers" => count($learnerIDsArray),
                    "emailCampaignID" => $emailGroupID
                ]
            );

            $smsCampaignID = $scdb->getInsert_Id();
            logToLukesLog($smsCampaignID);
        }

        foreach ($learnerIDsArray as $index => $learner) {
            if ($template->format == "E&S" || $template->format == "S") {
                logToLukesLog("Correct Format in learner");
                $learnerNumber = $scdb->get_var("SELECT tel FROM leads WHERE ID = '" . $learner . "';");
                $learnerNumber = formatNumber($learnerNumber);

                $isBlocked = $scdb->get_var("SELECT COUNT(ID) FROM sms_blocked_numbers WHERE number = '" . $learnerNumber . "';");
                $isOptout = $scdb->get_var("SELECT COUNT(ID) FROM sms_optout_list WHERE number = '" . $learnerNumber . "';");
                if (strlen($learnerNumber) != 13 || substr($learnerNumber, 0, 4) != "+447") {
                    $invalidCount += 1;
                } else {
                    if ($isBlocked == 0) {
                        if ($isOptout == 0) {
                            $inserted = $scdb->insert(
                                "sms_campaign_queue",
                                [
                                    "campaignID" => $smsCampaignID,
                                    "number" => $learnerNumber
                                ]
                            );
                            $successCountSMS += 1;
                        } else {
                            $optoutCount += 1;
                        }
                    } else {
                        $blockCount += 1;
                    }
                }
            }

            if ($template->format == "E&S" || $template->format == "E") {
                //get the selected sender email
                $senderEmail = isset($_POST['senderEmail']) ? $scdb->escape($_POST['senderEmail']) : 'info@netcomtraining.co.uk';

                //batch values
                $batchValues[] = "($learner, $emailGroupID, $campaignID, 'In Queue', $scheduleTimestamp, '$senderEmail')";

                if (($index + 1) % $batchSize === 0 || $index + 1 === count($learnerIDsArray)) {
                    $valuesString = implode(',', $batchValues);
                    $sql = "INSERT INTO marketing_emails_queue (leadID, emailGroupID, campaignID, emailStatus, scheduleTime, emailAddress) VALUES $valuesString";

                    logToLukesLog("Executing batch insert query:", $sql);

                    $result = $scdb->query($sql);
                    if ($result === false) {
                        logToLukesLog("Batch insert failed:", $scdb->last_error);
                    } else {
                        $successCount += count($batchValues);
                        logToLukesLog("Successfully inserted batch of", count($batchValues), "records");
                    }

                    $batchValues = [];
                }
            }
        }

        if ($template->format == "E&S" || $template->format == "S") {
            logToLukesLog("Correct Format at end", $successCountSMS);
            $cost = "£" . (min(ceil(strlen($content) / 160), 5) * 0.03 * $successCountSMS);
            if ($successCountSMS >= 1) {
                $updated = $scdb->query("UPDATE sms_campaign_content SET 
                    cost = '" . $cost . "',
                    totalNumbers = '" . count($learnerIDsArray) . "',
                    blockedNumbers = '" . $blockCount . "',
                    optoutNumbers = '" . $optoutCount . "',
                    deadNumbers = '" . $inactiveCount . "',
                    invalidNumbers = '" . $invalidCount . "'
                    WHERE ID = '" . $smsCampaignID . "'
                ;");
            } else {
                $deleted = $scdb->query("DELETE FROM sms_campaign_content WHERE ID = '" . $smsCampaignID . "';");
            }
        }

        logToLukesLog("Total successful inserts:", $successCount);

        // Redirect only if everything was successful
        if ($successCount > 0) {
            header('Location: marketing-message-centre-dashboard.php');
            exit;
        }
    } catch (Exception $e) {
        logToLukesLog("Exception occurred:", $e->getMessage());
        die("An error occurred while processing your request");
    }
}

get_header_top();

?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Marketing Learners</p>
        </div>
    </div>

    <style>
        .custom-card {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: none;
            margin-bottom: 20px;
        }

        .custom-card .card-title {
            font-size: 1.5em;
            font-weight: bold;
            color: #444;
        }

        .custom-card .card-body {
            padding: 20px;
            background-color: #fff;
        }

        .custom-card .section_title {
            color: #333;
            margin-bottom: 15px;
        }

        .custom-card .btn {
            padding: 10px 20px;
            font-size: 1rem;
        }

        #bulkEmailForm .d-flex {
            padding-top: 15px;
            padding-bottom: 10px;
        }

        #bulkEmailForm .input-group-text {
            background-color: #211047;
            color: white;
        }
    </style>

    <div id="main-wrapper" class="mb-4">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                $crumbs = array("Home=index.php", "View Learners");
                if ($aul != 17) {
                    $buttons = array("Add a Learner=fa-user-plus=init-assessment.php");
                    echo get_breadcrumbs("View Learners", $crumbs, $buttons);
                } else {
                    echo get_breadcrumbs("View Learners", $crumbs);
                }
                ?>
                <!--- PAGE CONTENT --->
                <div class="row mt-1">
                    <div class="col-8">
                        <div class="card custom-card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="learnersTable" class="table display table-bordered table-striped" style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th></th> <!-- Hidden ID column -->
                                                <th>Name</th>
                                                <th>Postcode</th>
                                                <th>Area</th>
                                                <th>Course Interest</th>
                                                <th>Current Course</th>
                                                <th>Learner Status</th>
                                                <th>Learner Course Status</th>
                                                <th>Last Update</th>
                                                <th>Creation</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <style>
                        #learnersTable th:nth-child(0) {
                            display: none;
                        }
                    </style>

                    <div class="col-4">
                        <div class="card custom-card">
                            <div class="card-body">
                                <h4 class="card-title section_title text-white">Filter Learners</h4>
                                <form method="POST" id="filter-form">
                                    <div class="form-group row mb-2">
                                        <div class="col-sm-6">
                                            <label for="filterStatus" class="control-label mb-0">Status</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <select name="filterStatus" id="filterStatus" class="form-control">
                                                    <option value="All" selected>All</option>
                                                    <optgroup label="Learner Statuses">
                                                        <?php
                                                        $statuses = $scdb->get_results("SELECT * FROM status WHERE active = 1 ORDER BY ordering ASC;");
                                                        foreach ($statuses as $status) {
                                                        ?>
                                                            <option value="learner_<?php echo $status->ID; ?>" <?php echo $filters['Status'] == $status->ID ? "selected" : null; ?>> <?php echo $status->status; ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </optgroup>
                                                    <optgroup label="Course Statuses">
                                                        <?php
                                                        $statuses = $scdb->get_results("SELECT * FROM learner_course_statuses WHERE active = 1 ORDER BY ordering ASC;");
                                                        foreach ($statuses as $status) {
                                                        ?>
                                                            <option value="course_<?php echo $status->ID; ?>" <?php echo $filters['Status'] == $status->ID ? "selected" : null; ?>> <?php echo $status->status; ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </optgroup>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <label for="courseType" class="control-label mb-0">Course Interest</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <select name="courseType" class="form-control">
                                                    <option value="All" selected>All</option>
                                                    <option value="Not Provided">Not Provided</option>
                                                    <?php
                                                    $types = $scdb->get_results("SELECT * FROM course_interests WHERE active = 1;");
                                                    foreach ($types as $type) {
                                                    ?>
                                                        <option value="<?php echo $type->ID; ?>" <?php echo $filters['CourseType'] == $type->ID ? "selected" : null; ?>>
                                                            <?php echo $type->name; ?>
                                                        </option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="form-group row mb-2">
                                        <div class="col-sm-6">
                                            <label for="filterGender" class="control-label mb-0">Gender</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-user"></i></span></div>
                                                <select name="filterGender" class="form-control">
                                                    <option value="All" selected>All</option>
                                                    <option value="M" <?php echo $filters['Gender'] == "M" ? "selected" : null; ?>>Male</option>
                                                    <option value="F" <?php echo $filters['Gender'] == "F" ? "selected" : null; ?>>Female</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="filterEthnicity"
                                                class="control-label mb-0">Ethnicity</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-user"></i></span></div>
                                                <select name="filterEthnicity" class="form-control">
                                                    <option value="All" selected>All</option>
                                                    <?php
                                                    $ethnicities = $scdb->get_results("SELECT * FROM ilr_ethnicity;");
                                                    foreach ($ethnicities as $ethnicity) {
                                                    ?>
                                                        <option value="<?php echo $ethnicity->code; ?>" <?php echo $filters['Ethnicity'] == $ethnicity->code ? "selected" : null; ?>><?php echo $ethnicity->fe_display; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-2">
                                        <div class="col-sm-6">
                                            <label for="filterDOB" class="control-label mb-0">DOB</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-user"></i></span></div>
                                                <select name="filterDOB" id="filterDOB" class="form-control">
                                                    <option value="All" selected>All</option>
                                                    <option value="Before" <?php echo $filters['DOB'] == "Before" ? "selected" : null; ?>>Before</option>
                                                    <option value="After" <?php echo $filters['DOB'] == "After" ? "selected" : null; ?>>After</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 <?php echo $filters['DOB'] == "All" || $filters['DOB'] == "" ? "hidden" : null; ?>"
                                            id="filterDOBDate">
                                            <label for="filterDOBDate" class="control-label mb-0">&nbsp;</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-user"></i></span></div>
                                                <input type="date" class="form-control" name="filterDOBDate"
                                                    value="<?php echo $filters['DOBDate'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-2">
                                        <div class="col-sm-6">
                                            <label for="filterEmployment"
                                                class="control-label mb-0">Employment</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-user"></i></span></div>
                                                <select name="filterEmployment" class="form-control">
                                                    <option value="All" selected>All</option>
                                                    <?php
                                                    $outcomes = $scdb->get_results("SELECT * FROM ilr_OutType");
                                                    foreach ($outcomes as $outcome) {
                                                    ?>
                                                        <option value="<?php echo $outcome->code; ?>" <?php echo $filters['Employment'] == $outcome->code ? "selected" : null; ?>><?php echo $outcome->be_display; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="filterDisability"
                                                class="control-label mb-0">Disabilities</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-user"></i></span></div>
                                                <select name="filterDisability" class="form-control">
                                                    <option value="All" selected>All</option>
                                                    <?php
                                                    $disabilities = $scdb->get_results("SELECT * FROM ilr_LDDCat;");
                                                    foreach ($disabilities as $disability) {
                                                    ?>
                                                        <option value="<?php echo $disability->code; ?>" <?php echo $filters['Disability'] == $disability->code ? "selected" : null; ?>><?php echo $disability->fe_display; ?></option>
                                                    <?php

                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <div class="col-sm-6">
                                            <label for="area" class="control-label mb-0">Area</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-user"></i></span></div>
                                                <select name="area" class="form-control">
                                                    <option value="All" selected>All</option>
                                                    <?php
                                                    $areas = $scdb->get_col("SELECT DISTINCT(learnerLocation) FROM leads WHERE gravityFormLead = 1");
                                                    foreach ($areas as $area) {
                                                        if ($area) {
                                                    ?>
                                                            <option value="<?php echo $area; ?>" <?php echo $filters['Area'] == $area ? "selected" : null; ?>>
                                                                <?php echo $area; ?>
                                                            </option>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>





                                    </div>

                                    <div class="form-group row mt-2">
                                        <div class="col-sm-12">
                                            <label for="filterCourse" class="control-label mb-2">Course</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-graduation-cap"></i></span></div>
                                                <select name="filterCourse[]" class="form-control select2-multiple" multiple="multiple" data-placeholder="Select courses">
                                                    <optgroup label="Current Courses">
                                                        <?php
                                                        $courses = $scdb->get_results("SELECT ID, courseName FROM courses WHERE active = 1 ORDER BY courseName ASC;");
                                                        foreach ($courses as $course) {
                                                        ?>
                                                            <option value="course_<?php echo $course->ID; ?>" <?php echo (is_array($filters['Course']) && in_array('course_' . $course->ID, $filters['Course'])) ? "selected" : null; ?>>
                                                                <?php echo $course->courseName; ?>
                                                            </option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </optgroup>
                                                    <optgroup label="PICS Historical Courses">
                                                        <?php
                                                        // Get distinct AimTitles from PICSFull20241008 with AimCompletionStatus = 2
                                                        $picsAimTitles = $scdb->get_results("
                                                                SELECT DISTINCT AimTitle 
                                                                FROM PICSFull20241008 
                                                                WHERE AimCompletionStatus = '2' 
                                                                AND AimTitle IS NOT NULL 
                                                                AND AimTitle != '' 
                                                                ORDER BY AimTitle ASC;
                                                            ");

                                                        foreach ($picsAimTitles as $aimTitle) {
                                                            // Prepare the value with proper escaping
                                                            $escapedValue = htmlspecialchars($aimTitle->AimTitle);
                                                            $displayText = htmlspecialchars($aimTitle->AimTitle);
                                                            $isSelected = is_array($filters['Course']) && in_array('pics_' . htmlspecialchars($aimTitle->AimTitle), $filters['Course']);
                                                        ?>
                                                            <option value="pics_<?php echo $escapedValue; ?>" <?php echo $isSelected ? "selected" : null; ?>>
                                                                <?php echo $displayText; ?>
                                                            </option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </optgroup>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <div class="col-sm-12 d-flex justify-content-between">
                                            <button type="button" id="clearFilters"
                                                class="btn btn-md btn-danger">Clear Filters</button>
                                            <button type="submit" name="updateFilters" value="updateFilters"
                                                class="btn btn-md btn-info">Filter Learners</button>
                                        </div>
                                    </div>


                            </div>

                            </form>
                        </div>



                        <?php if ($auid == 1355 || $auid = 1001) { ?>

                            <!-- Bulk Email Form -->
                            <form method="POST" id="bulkEmailForm">
                                <div class="card custom-card mt-4 MB-4">
                                    <div class="card-body ">
                                        <h4 class="card-title section_title text-white">Bulk Campaign Send</h4>
                                        <div class="col-sm-12">
                                            <label for="campaign" class="control-label">Campaign To Send</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                </div>
                                                <select name="campaign" class="form-control" required>
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <?php
                                                    $emails = $scdb->get_results("SELECT * FROM marketing_emails WHERE active = 1;");
                                                    foreach ($emails as $email) {
                                                    ?>
                                                        <option value="<?php echo $email->ID; ?>">
                                                            <?php echo htmlspecialchars($email->name); ?>
                                                        </option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>


                                        <!-- Add this right before the button styling div -->
                                        <div class="col-sm-12 mt-3">
                                            <label for="scheduleType" class="control-label">Schedule Campaign</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                                </div>
                                                <select name="scheduleType" id="scheduleType" class="form-control">
                                                    <option value="immediate" selected>Send Immediately</option>
                                                    <option value="scheduled">Schedule for Later</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div id="schedulingOptions" class="col-sm-12" style="display: none;">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <label for="scheduleDate" class="control-label">Date</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                                        </div>
                                                        <input type="date" name="scheduleDate" id="scheduleDate" class="form-control" min="<?php echo date('Y-m-d'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label for="scheduleTime" class="control-label">Time</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                                        </div>
                                                        <input type="time" name="scheduleTime" id="scheduleTime" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-sm-12 mt-3">
                                            <label for="senderEmail" class="control-label">Sender Email</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-at"></i></span>
                                                </div>
                                                <select name="senderEmail" class="form-control" required>
                                                    <option value="info@netcomtraining.co.uk">Netcom Training (info@netcomtraining.co.uk)</option>
                                                    <?php
                                                    $userEmail = $scdb->get_var("SELECT emailAddress FROM admin_users WHERE userID = '" . $auid . "'");
                                                    if ($userEmail) {
                                                        echo '<option value="' . htmlspecialchars($userEmail) . '">My Email (' . htmlspecialchars($userEmail) . ')</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>





                                        <input type="hidden" name="scheduledDateTime" id="scheduledDateTime">
                                        <!-- Hidden input to store learner IDs -->
                                        <input type="hidden" name="learnerIDs" id="learnerIDs">

                                        <!-- Add hidden fields for filters -->
                                        <input type="hidden" name="filterGender" value="<?php echo $filters['Gender']; ?>">
                                        <input type="hidden" name="filterEthnicity" value="<?php echo $filters['Ethnicity']; ?>">
                                        <input type="hidden" name="filterDOB" value="<?php echo $filters['DOB']; ?>">
                                        <input type="hidden" name="filterDOBDate" value="<?php echo $filters['DOBDate']; ?>">
                                        <input type="hidden" name="filterEmployment" value="<?php echo $filters['Employment']; ?>">
                                        <input type="hidden" name="filterDisability" value="<?php echo $filters['Disability']; ?>">
                                        <input type="hidden" name="filterStatus" value="<?php echo $filters['Status']; ?>">
                                        <input type="hidden" name="courseType" value="<?php echo $filters['CourseType']; ?>">
                                        <input type="hidden" name="area" value="<?php echo $filters['Area']; ?>">
                                        <input type="hidden" name="filterCourse" value="<?php echo $filters['Course']; ?>">



                                        <div class="d-flex justify-content-between mt-3">

                                            <button id="validateButton"
                                                class="btn btn-md btn-danger text-white">
                                                Validate Emails
                                            </button>


                                            <button type="submit" id="bulkEmailBtn"
                                                class="btn btn-md text-white"
                                                style="background-color: #211047;">
                                                Send Bulk Email
                                            </button>
                                        </div>



                                    </div>
                                </div>
                            </form>

                        <?php  } ?>








                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>

    </style>

    <div class="mt-4" style="height: 100px;"></div>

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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>



    <!-- Core CSS for Sweetalert Modal -->
    <style>
        /* Core Modal Styling */
        .swal2-popup {
            padding: 0 !important;
            width: 800px !important;
            border-radius: 8px !important;
        }

        .swal2-title {
            padding: 24px !important;
            margin: 0 !important;
            font-size: 20px !important;
            border-bottom: 1px solid #e5e7eb !important;
        }

        .swal2-html-container {
            margin: 0 !important;
            padding: 24px !important;
            font-size: 14px !important;
        }

        /* Main Campaign Container */
        .campaign-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }

        /* Validation Status Cards */
        .validation-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 20px;
        }

        .validation-item {
            padding: 16px;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.2s;
        }

        .validation-item:hover {
            transform: translateY(-2px);
        }

        .validation-invalid {
            background: #fef2f2;
            border: 1px solid #fee2e2;
        }

        .validation-risky {
            background: #fffbeb;
            border: 1px solid #fef3c7;
        }

        .validation-valid {
            background: #f0fdf4;
            border: 1px solid #dcfce7;
        }

        .validation-pending {
            background: #f9fafb;
            border: 1px solid #f3f4f6;
        }

        .validation-label {
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #374151;
        }

        .validation-count {
            font-size: 20px;
            font-weight: 600;
            color: #211047;
        }

        /* Campaign Info Section */
        .campaign-info {
            background: #f8fafc;
            border-radius: 8px;
            padding: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #6b7280;
            font-size: 14px;
        }

        .info-value {
            color: #211047;
            font-weight: 500;
        }

        /* Alert Messages */
        .status-alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .alert-warning {
            background: #fffbeb;
            border: 1px solid #fef3c7;
            color: #92400e;
        }

        .alert-info {
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #1e40af;
        }

        /* Action Buttons */
        .swal2-actions {
            padding: 16px 24px !important;
            border-top: 1px solid #e5e7eb !important;
            margin-top: 0 !important;
        }

        .swal2-confirm {
            background: #211047 !important;
        }

        .swal2-deny {
            background: #059669 !important;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .swal2-popup {
                width: 95% !important;
                margin: 8px !important;
            }

            .campaign-container {
                grid-template-columns: 1fr;
            }

            .validation-grid {
                grid-template-columns: 1fr;
            }
        }

        .filters-section .campaign-info {
            background: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            word-break: break-word;

        }

        .filters-section .info-row .info-value {
            max-width: 60%;
            text-align: right;
        }
    </style>

    <style>
        .select2-container--default .select2-selection--multiple {
            border-radius: 4px;
            border: 1px solid #ced4da;
            min-height: 38px;
            width: 100%;
        }

        /* Selection "pills" styling */
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #211047;
            color: white;
            border: none;
            border-radius: 3px;
            padding: 5px 10px;
            margin-top: 5px;
            margin-right: 5px;
            position: relative;
            display: flex;
            align-items: center;
            font-size: 13px;
        }

        /* Remove button (X) styling */
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: rgba(255, 255, 255, 0.8);
            margin-right: 6px;
            position: relative;
            top: -0.5px;
            font-size: 14px;
            font-weight: bold;
            order: -1;
            /* Places X at the beginning */
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            padding-right: 6px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Input field styling */
        .select2-container .select2-search--inline .select2-search__field {
            margin-top: 8px;
            margin-left: 5px;
            font-size: 14px;
        }

        /* Input group spacing */
        .input-group .select2-container {
            flex: 1 1 auto;
            width: 1% !important;
        }

        /* Dropdown styling */
        .select2-container--default .select2-dropdown {
            border-color: #ced4da;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #211047;
        }

        /* Focus state */
        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #211047;
            box-shadow: 0 0 0 0.2rem rgba(33, 16, 71, 0.25);
        }

        /* When inside input group */
        .input-group-prepend+.select2-container .select2-selection--multiple {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        /* Placeholder */
        .select2-container--default .select2-selection--multiple .select2-selection__placeholder {
            color: #6c757d;
        }
    </style>

    <!-- JavaScript Implementation -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <script src="dist/js/waves.js"></script>
    <script src="dist/js/sidebarmenu.js"></script>
    <script src="dist/js/custom.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        // Campaign Modal Handler
        const CampaignModal = {
            // Modal Configuration
            config: {
                width: '800px',
                confirmButtonColor: '#211047',
                denyButtonColor: '#28a745',
                cancelButtonColor: '#6c757d'
            },

            // Utility Functions
            utils: {
                formatNumber(num) {
                    return num.toLocaleString();
                },

                getScheduleInfo(response) {
                    return response.schedule && response.schedule.trim() !== '' ? `
                <div class="info-row">
                    <span class="info-label">Schedule</span>
                    <span class="info-value">${response.schedule}</span>
                </div>` : '';
                },

                createCSV(emails) {
                    let csvContent = "data:text/csv;charset=utf-8,\ufeff";
                    emails.forEach(email => csvContent += email + "\n");
                    return csvContent;
                }
            },

            // Generate Modal Content
            generateContent(campaignName, response, filterResponse) {
                return `
        <div class="campaign-container">
            <div class="main-content">
                <div class="campaign-info">
                    <div class="info-row">
                        <span class="info-label">Campaign Name</span>
                        <span class="info-value">${campaignName}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Final Recipients</span>
                        <span class="info-value">${this.utils.formatNumber(response.stats.total_filtered)}</span>
                    </div>
                    ${this.utils.getScheduleInfo(response)}
                </div>

                ${response.stats.no_email > 0 ? `
                <div class="status-alert alert-warning">
                    <i class="fas fa-exclamation-circle"></i>
                    ${this.utils.formatNumber(response.stats.no_email)} 
                    ${response.stats.no_email === 1 ? 'learner was' : 'learners were'} 
                    excluded due to missing or invalid email addresses.
                </div>` : ''}

                ${response.stats.duplicate_emails > 0 ? `
                <div class="status-alert alert-info">
                    <i class="fas fa-copy"></i>
                    ${this.utils.formatNumber(response.stats.duplicate_emails)} 
                    duplicate email${response.stats.duplicate_emails === 1 ? ' was' : 's were'} found and consolidated.
                </div>` : ''}

                <div class="campaign-info" style="margin-top: 20px;">
                    <div class="info-row">
                        <span class="info-label">Total Learners Found</span>
                        <span class="info-value">${this.utils.formatNumber(response.stats.total_leads)}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Learners with Email</span>
                        <span class="info-value">${this.utils.formatNumber(response.stats.has_email)}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Missing Email</span>
                        <span class="info-value">${this.utils.formatNumber(response.stats.no_email)}</span>
                    </div>
                </div>

                <div class="validation-grid">
                    <div class="validation-item validation-invalid">
                        <div class="validation-label">
                            <i class="fas fa-times-circle"></i>
                            Invalid Emails
                        </div>
                        <span class="validation-count">${this.utils.formatNumber(response.stats.invalid_emails)}</span>
                    </div>
                    <div class="validation-item validation-risky">
                        <div class="validation-label">
                            <i class="fas fa-exclamation-circle"></i>
                            Risky Emails
                        </div>
                        <span class="validation-count">${this.utils.formatNumber(response.stats.risky_emails)}</span>
                    </div>
                    <div class="validation-item validation-valid">
                        <div class="validation-label">
                            <i class="fas fa-check-circle"></i>
                            Validated Emails
                        </div>
                        <span class="validation-count">${this.utils.formatNumber(response.stats.valid_emails)}</span>
                    </div>
                    <div class="validation-item validation-pending">
                        <div class="validation-label">
                            <i class="fas fa-clock"></i>
                            Not Yet Validated
                        </div>
                        <span class="validation-count">${this.utils.formatNumber(response.stats.not_validated)}</span>
                    </div>
                </div>
            </div>

            ${filterResponse.filters.length > 0 ? `
            <div class="filters-section">
                <div class="campaign-info">
                    <h6 style="margin: 0 0 12px 0; color: #211047; font-size: 14px; font-weight: 600;">Applied Filters</h6>
                    ${filterResponse.filters.map(filter => `
                        <div class="info-row">
                            <span class="info-label">${filter.key}</span>
                            <span class="info-value">${filter.value}</span>
                        </div>
                    `).join('')}
                </div>
            </div>` : ''}
        </div>`;
            },

            // Show Modal
            show(campaignName, response, filterResponse, emailResponse) {
                Swal.fire({
                    title: 'Campaign Send Summary',
                    html: this.generateContent(campaignName, response, filterResponse),
                    icon: 'info',
                    width: this.config.width,
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: 'Send Campaign',
                    denyButtonText: 'Export Emails',
                    cancelButtonText: 'Back',
                    confirmButtonColor: this.config.confirmButtonColor,
                    denyButtonColor: this.config.denyButtonColor,
                    cancelButtonColor: this.config.cancelButtonColor,
                    reverseButtons: true,
                    preConfirm: () => this.handleSend(),
                    preDeny: () => {
                        console.log('preDeny fired!');
                        return this.handleExport(campaignName, response, filterResponse, emailResponse)
                    }
                });
            },

            // Handle Send Action
            handleSend() {
                $('#bulkEmailBtn').prop('disabled', true);
                $('#bulkEmailForm')[0].submit();
                return false;
            },

            // Handle Export Action
            async handleExport(campaignName, response, filterResponse, emailResponse) {
                // 1) Show a spinner modal, but do NOT await it.
                Swal.fire({
                    title: 'Preparing Export',
                    html: 'Gathering email addresses...',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => Swal.showLoading()
                });

                try {
                    // 2) Perform your AJAX call while the spinner is showing
                    const result = await $.ajax({
                        url: 'get-emails-for-ids.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            // Send both IDs and filters as they might be needed by the backend
                            ids: response.ids,
                            filters: {
                                Gender: $('select[name="filterGender"]').val(),
                                Ethnicity: $('select[name="filterEthnicity"]').val(),
                                DOB: $('select[name="filterDOB"]').val(),
                                DOBDate: $('input[name="filterDOBDate"]').val(),
                                Employment: $('select[name="filterEmployment"]').val(),
                                Disability: $('select[name="filterDisability"]').val(),
                                Status: $('select[name="filterStatus"]').val(),
                                CourseType: $('select[name="courseType"]').val(),
                                Area: $('select[name="area"]').val()
                            }
                        }
                    });

                    //Close the spinner as soon as Ajax returns
                    Swal.close();

                    //If we found emails let them export
                    if (result && result.emails && result.emails.length > 0) {
                        const confirmed = await this.showExportConfirmation(result.emails.length);
                        if (confirmed) {
                            const cleanEmails = result.emails.filter(email => email); //remove any null/empty values
                            this.downloadCSV(cleanEmails, 'campaign');
                            await this.showExportSuccess(cleanEmails.length);
                        }
                    } else {
                        //no emails found -> show a warning
                        await Swal.fire({
                            title: 'No Data',
                            text: 'No email addresses found for the selected filters.',
                            icon: 'warning'
                        });
                    }
                } catch (error) {
                    // if the Ajax fails, close spinner and show error
                    console.error('Export error:', error);
                    Swal.close();
                    await Swal.fire({
                        title: 'Error',
                        text: 'Failed to export emails. Please try again.',
                        icon: 'error'
                    });
                }

                //finally, reopen your main summary modal 
                this.show(campaignName, response, filterResponse, emailResponse);

                return false;
            },

            //helper Methods for Export
            async showExportConfirmation(count) {
                const result = await Swal.fire({
                    title: 'Export Ready',
                    html: `
                <div class="email-count-info" style="margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 6px;">
                    <p style="margin: 0; color: #2c3e50; font-size: 1.1rem;">
                        <strong>${count.toLocaleString()}</strong> email${count !== 1 ? 's' : ''} found and ready for export
                    </p>
                </div>
                <p>Click Continue to download the CSV file.</p>
            `,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonText: 'Continue',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#28a745',
                    reverseButtons: true
                });
                return result.isConfirmed;
            },

            downloadCSV(emails, campaignName) {
                const csvContent = this.utils.createCSV(emails);
                const encodedUri = encodeURI(csvContent);
                const link = document.createElement("a");
                link.setAttribute("href", encodedUri);
                link.setAttribute("download", `campaign_${campaignName}_emails_${emails.length}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            },

            async showExportSuccess(count) {
                return Swal.fire({
                    title: 'Export Complete',
                    html: `Successfully exported ${count.toLocaleString()} email${count !== 1 ? 's' : ''}.`,
                    icon: 'success',
                    confirmButtonColor: '#28a745'
                });
            }
        };


        $(document).ready(function() {
            // Initialize Select2 first
            $('.select2-multiple').select2({
                placeholder: "Select courses",
                allowClear: true,
                width: '100%'
            });

            // Handle 'Select All' option
            $('.select2-multiple').on('change', function() {
                const selected = $(this).val() || [];
                if (selected.includes('All')) {
                    $(this).val(null).trigger('change');
                }
            });

            // Validate Button Handler
            $('#validateButton').on('click', function(e) {
                e.preventDefault();
                window.open('bulk-email-validation.php', '_blank');
            });

            // Schedule Type Change Handler
            $('#scheduleType').change(function() {
                if ($(this).val() === 'scheduled') {
                    $('#schedulingOptions').slideDown();

                    // Set default time to current time + 1 hour
                    const now = new Date();
                    now.setHours(now.getHours() + 1);

                    // Set min date to today
                    $('#scheduleDate').val(now.toISOString().split('T')[0]);

                    // Format time for input
                    const hours = String(now.getHours()).padStart(2, '0');
                    const minutes = String(now.getMinutes()).padStart(2, '0');
                    $('#scheduleTime').val(`${hours}:${minutes}`);
                } else {
                    $('#schedulingOptions').slideUp();
                }
            });

            // Filter Form Change Handler
            $('#filter-form select').change(function() {
                const formElements = {
                    'filterGender': 'filterGender',
                    'filterEthnicity': 'filterEthnicity',
                    'filterDOB': 'filterDOB',
                    'filterDOBDate': 'filterDOBDate',
                    'filterEmployment': 'filterEmployment',
                    'filterDisability': 'filterDisability',
                    'filterStatus': 'filterStatus',
                    'courseType': 'courseType',
                    'area': 'area',
                    'filterCourse': 'filterCourse'
                };

                Object.entries(formElements).forEach(([key, value]) => {
                    $(`input[name="${key}"]`).val($(`select[name="${value}"]`).val());
                });
            });

            // DOB Filter Change Handler
            $("#filterDOB").change(function() {
                const showDateField = ["Before", "After"].includes($(this).val());
                $("#filterDOBDate")[showDateField ? "removeClass" : "addClass"]("hidden");
            });

            // Update hidden input for form submission
            $('#filter-form').on('submit', function(e) {
                e.preventDefault();

                // Get selected course values
                const selectedCourses = $('select[name="filterCourse[]"]').val() || [];

                // Set hidden field value as JSON string
                $('input[name="filterCourse"]').val(JSON.stringify(selectedCourses));

                // Reload the DataTable with new filters
                learnersTable.ajax.reload();
            });

            // Add hidden field to bulk email form
            $('#bulkEmailForm').append('<input type="hidden" name="filterCourse" value="">');

            // Initialize DataTable with modified AJAX data function
            const learnersTable = $('#learnersTable').DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    url: "learners_server_processing.php",
                    type: "POST",
                    data: function(d) {
                        // Get course values directly from the Select2 multiple select
                        const selectedCourses = $('select[name="filterCourse[]"]').val() || [];

                        d.filters = {
                            Gender: $('select[name="filterGender"]').val(),
                            Ethnicity: $('select[name="filterEthnicity"]').val(),
                            DOB: $('select[name="filterDOB"]').val(),
                            DOBDate: $('input[name="filterDOBDate"]').val(),
                            Employment: $('select[name="filterEmployment"]').val(),
                            Disability: $('select[name="filterDisability"]').val(),
                            Status: $('select[name="filterStatus"]').val(),
                            CourseType: $('select[name="courseType"]').val(),
                            Area: $('select[name="area"]').val(),
                            Course: selectedCourses // Pass as array directly
                        };
                    },
                    error: function(xhr, error, code) {
                        console.error("DataTables error:", error, xhr.responseText);
                    }
                },
                columns: [{
                        data: "id",
                        visible: false
                    },
                    {
                        data: "name"
                    },
                    {
                        data: "postcode"
                    },
                    {
                        data: "area"
                    },
                    {
                        data: "courseType"
                    },
                    {
                        data: "currentCourse"
                    },
                    {
                        data: "lstatus"
                    },
                    {
                        data: "lcstatus"
                    },
                    {
                        data: "lastUpdate"
                    },
                    {
                        data: "creation"
                    }
                ],
                order: [
                    [8, 'desc']
                ],
                pageLength: 25
            });

            // Clear Filters Button Handler
            $("#clearFilters").click(function() {
                // Clear all select fields
                $('select:not([multiple])').val('All');
                $('select[multiple]').val(null).trigger('change'); // Clear Select2 multi-select
                $("input[type=date]").val('');

                // Reload DataTable
                learnersTable.ajax.reload();
            });

            // Bulk Email Form Submit Handler
            $('#bulkEmailForm').on('submit', async function(e) {
                e.preventDefault();

                const campaignId = $('select[name="campaign"]').val();
                const campaignName = $('select[name="campaign"] option:selected').text();

                if (!campaignId) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Please select a campaign',
                        icon: 'error'
                    });
                    return;
                }

                // Get multi-select course values
                const selectedCourses = $('select[name="filterCourse[]"]').val() || [];

                // Set hidden field with JSON string
                $('input[name="filterCourse"]').val(JSON.stringify(selectedCourses));

                // Gather filters
                const filters = {
                    Gender: $('select[name="filterGender"]').val(),
                    Ethnicity: $('select[name="filterEthnicity"]').val(),
                    DOB: $('select[name="filterDOB"]').val(),
                    DOBDate: $('input[name="filterDOBDate"]').val(),
                    Employment: $('select[name="filterEmployment"]').val(),
                    Disability: $('select[name="filterDisability"]').val(),
                    Status: $('select[name="filterStatus"]').val(),
                    CourseType: $('select[name="courseType"]').val(),
                    Area: $('select[name="area"]').val(),
                    Course: selectedCourses // Pass the array directly
                };

                try {
                    // Get formatted filters
                    const filterResponse = await $.ajax({
                        url: 'get-formatted-filters.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            filters
                        }
                    });

                    // Get learner IDs
                    const response = await $.ajax({
                        url: 'get-all-leadID-marketing.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            filters
                        }
                    });

                    if (response.success && response.ids?.length > 0) {
                        // Store IDs in form
                        $('#learnerIDs').val(response.ids.join(','));

                        // Add schedule information
                        const scheduleType = $('#scheduleType').val();
                        if (scheduleType === 'scheduled') {
                            const date = $('#scheduleDate').val();
                            const time = $('#scheduleTime').val();
                            response.schedule = `${date} ${time}`;
                        }

                        // Get emails
                        const emailResponse = await $.ajax({
                            url: 'get-emails-for-ids.php',
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                ids: response.ids
                            }
                        });

                        // Show modal
                        CampaignModal.show(campaignName, response, filterResponse, emailResponse);
                    } else {
                        Swal.fire({
                            title: 'No Recipients',
                            text: 'No learners found with the current filters',
                            icon: 'warning'
                        });
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error',
                        text: 'An error occurred while processing your request',
                        icon: 'error'
                    });
                }
            });
        });
    </script>

</body>

</html>