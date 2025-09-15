<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);


//define a function to get the next available staff member for a given campaign.
function getNextStaff($campaignID)
{
    global $scdb;
    //retrieve the campaign details
    $campaign = $scdb->get_row("SELECT allUsers, lastUser FROM recruiting_campaigns WHERE ID = '" . $campaignID . "';");
    //gather user IDs associated with the campaign
    if ($campaignID == 1) {
        //if the campaign id is 1 select all the recruiters who are marked available  
        $recruiters = $scdb->get_col("SELECT userID FROM admin_users WHERE availableRecruiter = 1;");
    } else {
        //for other campaigns unserialise the all users field to get an array of user ID's
        $recruiters = unserialize($campaign->allUsers);
    }


    //find next user
    //holds user id of the next staff member
    $next = 0;
    //start with the highest user id
    $minActive = max($recruiters);
    //count of active recruiters
    $activeCount = 0;

    //loop through each recruiter to find the next available one 
    foreach ($recruiters as $recruiter) {
        //check if recruiter is available 
        $activeCheck = $scdb->get_var("SELECT availableRecruiter FROM admin_users WHERE userID = '" . $recruiter . "';");
        if ($activeCheck == 1) {

            //increment the count  of active recruiters
            $activeCount += 1;

            //update the minimum active userID
            if ($recruiter < $minActive) {
                $minActive = $recruiter;
            }

            //determine the nect recruiter based on the last user asssigned
            if ($recruiter > $campaign->lastUser && ($recruiter < $next || $next == 0)) {
                $next = $recruiter;
            }
        }
    }


    //if no next user was  found inside the loop, assign the recruiter with the lowest userID
    if ($next == 0) {
        if ($activeCount >= 1) {
            $next = $minActive;
        }
    }

    //update the last user field in the recruiting_campaigns table with the new user id 
    $updated = $scdb->query(
        "UPDATE recruiting_campaigns SET
        lastUser = '" . $next . "'
        WHERE ID = '" . $campaignID . "';"
    );

    //return the id of the next staff member
    return $next;
}


//define an array mapping data types for column mapping during CSV upload.
$dataTypes =
    [
        "ldcon:firstName" => "First Name",
        "ldcon:lastName" => "Last Name",
        "full:fullName" => "Full Name",
        "email:emailAddress" => "Email Address",
        "tel:tel" => "Mobile Number",
        "ldcon:dob" => "Date of Birth",
        "address:line1" => "Address Line 1",
        "add:line2" => "Address Line 2",
        "add:line3" => "Address Line 3 / City",
        "ldadd:postcode" => "Postcode",
        "con:gender" => "Gender",
        "none:course" => "Course",
        "src:source" => "Source"
    ];



$errorCount = [];


function checkForErrors($value, $column, &$hasErrors, &$errorCount)
{
    if ($value == null || $value == "") {
        $hasErrors = true;
        if (!isset($errorCount[$column])) {
            $errorCount[$column] = 0;
        }
        $errorCount[$column]++;
    }
}



if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['confirmUpload'] == 'confirmUpload') {
    $resources = $_POST['resourceID'];
    $allocationType = $_POST['allocationType'];
    $selectedCampaign = $_POST['campaign'];
    $mapping = $_POST['mapping'];

    $csvFile = fopen($_POST['filepath'], 'r');
    if ($csvFile !== false) {
        $headers = fgetcsv($csvFile);
        $resourceIndex = 0;
        $duplicates = 0;
        $problematicUsersCount = 0;

        while (($getData = fgetcsv($csvFile, 10000, ",")) !== false) {
            if (!empty($getData[0])) {
                $leadArguments = [];
                $contactArguments = [];
                $addressArguments = [];
                $hasErrors = false;

                foreach ($headers as $key => $header) {
                    $header = str_replace("﻿", "", $header);
                    $header = str_replace(" ", "", $header);
                    if ($header != "") {
                        $abbr = explode(":", $mapping[$key])[0];
                        $column = explode(":", $mapping[$key])[1];

                        switch ($abbr) {
                            case "full":
                                $nameParts = explode(" ", $getData[$key]);
                                $leadArguments["firstName"] = $nameParts[0];
                                $leadArguments["lastName"] = $nameParts[1] ?? "";
                                $contactArguments["firstName"] = $nameParts[0];
                                $contactArguments["lastName"] = $nameParts[1] ?? "";
                                checkForErrors($getData[$key], "fullName", $hasErrors, $errorCount);
                                break;

                            case "ldcon":
                                $leadArguments[$column] = $getData[$key];
                                $contactArguments[$column] = $getData[$key];
                                checkForErrors($getData[$key], $column, $hasErrors, $errorCount);
                                break;

                            case "ld":
                                $leadArguments[$column] = $getData[$key];
                                checkForErrors($getData[$key], $column, $hasErrors, $errorCount);
                                break;

                            case "con":
                                $contactArguments[$column] = $getData[$key];
                                checkForErrors($getData[$key], $column, $hasErrors, $errorCount);
                                break;

                            case "add":
                                $addressArguments[$column] = $getData[$key];
                                checkForErrors($getData[$key], $column, $hasErrors, $errorCount);
                                break;

                            case "none":
                                $courseID = $scdb->get_var("SELECT ID FROM courses WHERE courseName = '" . $getData[$key] . "';");
                                $leadArguments["selectedCourse"] = $courseID;
                                checkForErrors($courseID, "selectedCourse", $hasErrors, $errorCount);
                                break;

                            case "ldadd":
                                $leadArguments[$column] = $getData[$key];
                                $addressArguments[$column] = $getData[$key];
                                $sof = [105];
                                if (!empty($getData[$key])) {
                                    $sof = $lardb->get_col("SELECT sof FROM aeb_postcodes WHERE postcode = '" . $getData[$key] . "';");
                                }
                                $addressArguments["sof"] = $sof ? serialize($sof) : serialize([105]);
                                checkForErrors($getData[$key], $column, $hasErrors, $errorCount);
                                break;

                            case "email":
                                $leadArguments["emailAddress"] = $getData[$key];
                                $contactArguments["email"] = $getData[$key];
                                checkForErrors($getData[$key], "emailAddress", $hasErrors, $errorCount);
                                break;

                            case "sex":
                                $contactArguments["gender"] = (strtolower($getData[$key]) == "male") ? "M" : "F";
                                checkForErrors($getData[$key], "gender", $hasErrors, $errorCount);
                                break;

                            case "tel":
                                $leadArguments["tel"] = $getData[$key];
                                $contactArguments["mobileTel"] = $getData[$key];
                                checkForErrors($getData[$key], "tel", $hasErrors, $errorCount);
                                break;

                            case "src":
                                $source = $scdb->get_row("SELECT * FROM lead_sources WHERE source = '" . $getData[$key] . "';");
                                $leadArguments["sourceID"] = $source->ID ?? 0;
                                checkForErrors($getData[$key], "source", $hasErrors, $errorCount);
                                break;

                            default:
                                checkForErrors($getData[$key], $column, $hasErrors, $errorCount);
                                break;
                        }
                    }
                }

                // Allocation logic
                $nextStaff = null;
                foreach ($headers as $key => $header) {
                    $abbr = explode(":", $mapping[$key])[0];
                    if ($allocationType == "campaign") {
                        $nextStaff = getNextStaff($selectedCampaign);
                        break;
                    } elseif ($allocationType == "postcode" && $mapping[$key] == "ldadd:postcode") {
                        $postcode = trim($getData[$key]);
                        if (empty($postcode)) {
                            $hasErrors = true;
                            $errorCount['postcode'] = ($errorCount['postcode'] ?? 0) + 1;
                        } else {
                            $foundCampaign = $scdb->get_var("SELECT ID FROM recruiting_campaigns WHERE frID = '" . $postcode . "';");
                            if ($foundCampaign) {
                                $nextStaff = getNextStaff($foundCampaign);
                            } else {
                                $hasErrors = true;
                                $errorCount['postcode_unmatched'] = ($errorCount['postcode_unmatched'] ?? 0) + 1;
                            }
                        }
                        break;
                    } elseif ($allocationType == "course" && $mapping[$key] == "none:course") {
                        $course = $scdb->get_var("SELECT ID FROM courses WHERE courseName = '" . $getData[$key] . "';");
                        $foundCampaign = $scdb->get_var("SELECT ID FROM recruiting_campaigns WHERE courseID = '" . $course . "';");
                        if ($foundCampaign) {
                            $nextStaff = getNextStaff($foundCampaign);
                        }
                        break;
                    }
                }

                // Final assignment and check
                $leadArguments["resourceID"] = $nextStaff;
                $leadArguments["status"] = 1;

                // Check for nulls (including resourceID)
                $foundNull = false;
                foreach ($leadArguments as $key => $value) {
                    if ($value === null || $value === '') {
                        $errorCount[$key] = ($errorCount[$key] ?? 0) + 1;
                        $foundNull = true;
                        $hasErrors = true;
                    }
                }

                // ✅ Only insert if all required data is good
                if (!$hasErrors && !$foundNull) {
                    $checkDuplicate = $scdb->get_var("SELECT count(*) FROM leads WHERE emailAddress = '" . $leadArguments["emailAddress"] . "' OR tel = '" . $leadArguments["tel"] . "';");
                    if ($checkDuplicate == 0) {
                        $inserted = $scdb->insert('leads', $leadArguments);
                        $lead = $scdb->getInsert_Id();
                        $contactArguments["leadID"] = $lead;
                        $addressArguments["leadID"] = $lead;
                        $scdb->insert('onboarding_contact_details', $contactArguments);
                        $scdb->insert('onboarding_address', $addressArguments);
                    } else {
                        $duplicates++;
                    }
                } else {
                    $problematicUsersCount++;
                }
            }
        }

        // Error reporting
        $errorMessage = "";
        if (!empty($errorCount)) {
            $errorMessage = "<p><strong>Errors encountered:</strong></p>";
            $errorMessage .= "<span class='tooltip-hover'>{$problematicUsersCount} learners had errors.";
            $errorMessage .= "<span class='tooltip-content'><ul>";
            foreach ($errorCount as $key => $count) {
                $errorMessage .= "<li>Field '{$key}' had {$count} errors.</li>";
            }
            $errorMessage .= "</ul></span></span>";
        }

        if ($duplicates == 0 && empty($errorMessage)) {
            header('Location: all-learners.php');
            exit;
        } else {
            if ($duplicates > 0) {
                $duplicateMessage = "<p><strong>Note:</strong> {$duplicates} learners were not uploaded due to duplicate email or phone number.</p><hr>";
            }
        }
    } else {
        echo "<script>alert('Reupload Learner CSV');</script>";
    }
}




?>

<?php


if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['uploadCSV'] == 'uploadCSV') {
    $fileMimes = array(
        'text/x-comma-separated-values',
        'text/comma-separated-values',
        'application/octet-stream',
        'application/vnd.ms-excel',
        'application/x-csv',
        'text/x-csv',
        'text/csv',
        'application/csv',
        'application/excel',
        'application/vnd.msexcel',
        'text/plain'
    );
    if ($_FILES['csvupload']['size'] > 0 && is_uploaded_file($_FILES['csvupload']['tmp_name']) && in_array($_FILES['csvupload']['type'], $fileMimes)) {
        $csvFile = fopen($_FILES['csvupload']['tmp_name'], 'r');
        $headers = fgetcsv($csvFile);
        move_uploaded_file($_FILES["csvupload"]["tmp_name"], "uploaded_docs/latest-" . $_FILES["csvupload"]["name"]);
        $filePath = "uploaded_docs/latest-" . $_FILES["csvupload"]["name"];
    }
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Upload Leaner CSV</p>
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
                        <h2 class="text-themecolor w600"><b>Upload Learner CSV</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Upload Learner CSV</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Upload CSV</h4>
                                <?php
                                if (isset($duplicateMessage) && $duplicateMessage) {
                                    echo $duplicateMessage;
                                }
                                if (isset($errorMessage) && $errorMessage) {
                                    echo $errorMessage;
                                }
                                ?>
                                <p class="mt-3">Use the field below to upload the CSV. Once uploaded you will be prompted to identify the columns.</p>

                                <form method="post" enctype="multipart/form-data">
                                    <?php
                                    if ($fail == 1) {
                                        echo "<p class='text-danger'><strong>" . $fail_copy . "</strong></p>";
                                    }
                                    ?>
                                    <input type="file" name="csvupload" class="dropify">
                                    <p class="mt-2"><strong><i>When uploading the csv document, ensure that the header row is the 1st row.</i></strong></p>
                                    <button type="submit" class="btn btn-success btn-lg waves-effect waves-light mt-4" name="uploadCSV" value="uploadCSV">Upload CSV</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-8">
                        <div class="card <?php echo !isset($headers) ? "hidden" : null; ?>">
                            <div class="card-body">
                                <h4 class="card-title section_title">Column Mapping</h4>
                                <p class="mt-3">Use the dropdowns below to select which data is stored in each column.</p>
                                <div class="row mb-2">
                                    <div class="col-4"><strong>CSV Column</strong></div>
                                    <div class="col-4"></div>
                                    <div class="col-4"><strong>Type Of Data</strong></div>
                                </div>
                                <hr class="my-0">
                                <form method="post">
                                    <?php
                                    foreach ($headers as $header) {
                                        $header = str_replace("﻿", "", $header);
                                        $header = str_replace(" ", "", $header);
                                        if ($header != "") {
                                    ?>
                                            <div class="row py-2">
                                                <div class="col-4 align-self-center"><strong><?php echo $header; ?></strong></div>
                                                <div class="col-4"></div>
                                                <div class="col-4">
                                                    <select name="mapping[]" class="form-control" required>
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                        foreach ($dataTypes as $type => $display) {
                                                        ?>
                                                            <option value="<?php echo $type; ?>"><?php echo $display; ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                    <?php
                                        }
                                    }
                                    ?>
                                    <div class="form-group row mt-3 mb-0">
                                        <div class="col-sm-6">
                                            <label for="allocationType" class="col-sm-12 control-label mb-0">Allocation Type</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-users"></i></span></div>
                                                <select name="allocationType" id="allocationType" class="form-control" required>
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <option value="campaign">Campaign</option>
                                                    <!-- <option value="postcode">Postcode</option>
                                                    <option value="course">Course</option> -->
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 hidden" id="campaignSelect">
                                            <label for="campaign" class="col-sm-12 control-label mb-0">Campaign</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-users"></i></span></div>
                                                <select name="campaign" id="campaignAllocation" class="form-control">
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <?php
                                                    $campaigns = $scdb->get_results("SELECT * FROM recruiting_campaigns;");
                                                    foreach ($campaigns as $campaign) {
                                                    ?>
                                                        <option value="<?php echo $campaign->ID ?>"><?php echo $campaign->name; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        $("#allocationType").change(function() {
                                            $("#campaignSelect").addClass("hidden");
                                            $("#campaignAllocation").attr("required", false);
                                            if ($(this).val() == "campaign") {
                                                $("#campaignSelect").removeClass("hidden");
                                                $("#campaignAllocation").attr("required", true);
                                            }
                                        });
                                    </script>
                                    <input type="text" class="hidden" hidden name="filepath" value="<?php echo $filePath; ?>">
                                    <button type="submit" class="btn btn-success btn-lg waves-effect waves-light mt-3" name="confirmUpload" value="confirmUpload">Confirm Upload</button>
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


    <style>
        .tooltip-hover {
            position: relative;
            display: inline-block;
            cursor: pointer;
            border-bottom: 1px dashed #000;
        }

        .tooltip-hover .tooltip-content {
            visibility: hidden;
            width: 220px;
            background-color: #f9f9f9;
            color: #000;
            text-align: left;
            padding: 10px;
            border-radius: 6px;
            position: absolute;
            z-index: 9999;
            bottom: -50%;
            left: 0;
            margin-left: 0;
            box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.1);
        }

        .tooltip-hover:hover .tooltip-content {
            visibility: visible;
        }
    </style>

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
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script>
        $(function() {
            $('.dropify').dropify();
        });
    </script>
    <script>
        $(function() {
            $('#example').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });

        $("#template").change(function() {
            if ($(this).val() == 'et') {
                $("#engagementCSV").removeClass('hidden');
            } else {
                $("#engagementCSV").addClass('hidden');
            }
            if ($(this).val() == 'tj') {
                $("#totalJobsCSV").removeClass('hidden');
            } else {
                $("#totalJobsCSV").addClass('hidden');
            }
            if ($(this).val() == 'jForm') {
                $("#jFormCSV").removeClass('hidden');
            } else {
                $("#jFormCSV").addClass('hidden');
            }
            if ($(this).val() == 'meta') {
                $("#metaCSV").removeClass('hidden');
            } else {
                $("#metaCSV").addClass('hidden');
            }
        });
    </script>
</body>

</html>