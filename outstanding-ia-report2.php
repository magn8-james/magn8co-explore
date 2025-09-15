<?php
include 'load.php';
include 'send-email.php';

// Date filter logic
$fd = date('Y-m-d');
if ((!empty($_POST['date_choice'])) && ($_POST['date_choice'] == 'date_choice')) {
    $from_date = isset($_POST['from_date']) ? $_POST['from_date'] : $fd;
} else {
    $from_date = isset($from_date) ? $from_date : $fd;
}

$from_date_escaped = $scdb->escape($from_date);
$where_date = "AND ca.start_date >= '" . $from_date_escaped . " 00:00:01'";

if (isset($_POST['chtID']) && !empty($_POST['chtID'])) {
    if (in_array('all', $_POST['chtID'])) {
        $where_cohortID = "";
    } else {
        $cohortNumbers = array_map('trim', $_POST['chtID']);
        $cohortNumbers = array_filter($cohortNumbers, function ($value) {
            return $value !== 'all' && $value !== '';
        });

        $cohortNumbers = array_map(function ($value) use ($scdb) {
            return "'" . $scdb->escape($value) . "'";
        }, $cohortNumbers);

        if (!empty($cohortNumbers)) {
            $cohortNumbersList = implode(',', $cohortNumbers);
            $where_cohortID = "AND cc.cohortNumber IN (" . $cohortNumbersList . ")";
        } else {
            $where_cohortID = "AND 1=0";
        }
    }
} else {
    $where_cohortID = "";
}

// Fetch learners and build mapping of learnerID to cohortID
$learners = $scdb->get_results(
    "SELECT
        leads.ID,
        leads.firstName,
        leads.lastName,
        leads.emailAddress,
        leads.tel,
        status.status as statusName,
        leads.statusUpdate,
        oa.aimName,
        cc.ID as cohortID,
        cc.cohortNumber,
        c.courseName,
        au.firstName as resourceFirst,
        au.lastName as resourceLast,
        GROUP_CONCAT(CONCAT(ilc.fe_display, IF(ohp.isPrimary, ' (primary)', '')) SEPARATOR '|') as healthProblems
    FROM leads
    LEFT JOIN status ON leads.status = status.ID
    LEFT JOIN learner_courses AS lc ON leads.ID = lc.learnerID 
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID
    LEFT JOIN courses AS c ON cc.courseID = c.ID
    LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID
    LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
    LEFT JOIN admin_users AS au ON leads.resourceID = au.userID
    LEFT JOIN onboarding_lldd_health AS olh ON leads.ID = olh.leadID
    LEFT JOIN onboarding_health_problems AS ohp ON leads.ID = ohp.leadID
    LEFT JOIN ilr_LDDCat AS ilc ON ohp.healthProblemID = ilc.code
    WHERE leads.status IN (84, 85) " . $where_date . " " . $where_cohortID . "
    GROUP BY leads.ID
    ORDER BY leads.ID ASC"
);
var_dump();
// Build mapping of learnerID to cohortID
$learnerCohortMap = [];
foreach ($learners as $learner) {
    $learnerCohortMap[$learner->ID] = $learner->cohortID;
}

// Handle form submission for sending emails
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sendEmail'])) {
    $selectedLearnerIDs = isset($_POST['learnerIDs']) ? $_POST['learnerIDs'] : [];
    $emailTemplateID = isset($_POST['email_template']) ? $_POST['email_template'] : 0;

    if (!empty($selectedLearnerIDs) && $emailTemplateID) {
        $emailTemplateID = intval($emailTemplateID);
        $emailTemplate = $scdb->get_row("SELECT * FROM emails WHERE ID = '" . $emailTemplateID . "'", ARRAY_A);

        $errors = []; // To collect any errors
        foreach ($selectedLearnerIDs as $learnerID) {
            $learnerID = intval($learnerID);

            // Get cohortID from the mapping
            if (isset($learnerCohortMap[$learnerID]) && $learnerCohortMap[$learnerID]) {
                $cohortID = $learnerCohortMap[$learnerID];
            } else {
                $errors[] = "Cohort ID not found for learner ID: " . $learnerID;
                continue;
            }

            // Call sendEmail function
            $result = sendEmail($learnerID, $cohortID, $emailTemplateID);

            if ($result !== "success") {
                $errors[] = "Failed to send email to learner ID: " . $learnerID . ". Error: " . $result;
            }
        }

        if (!empty($errors)) {
            $message = implode('<br>', $errors);
        } else {
            $message = "Emails have been sent successfully.";
        }
    } else {
        $message = "Please select at least one learner and an email template.";
    }
}

$email_templates = $scdb->get_results("SELECT * FROM emails WHERE emType = '1'", ARRAY_A);

$allCohortNumbers = $scdb->get_col("SELECT DISTINCT cohortNumber FROM course_cohorts WHERE cohortNumber IS NOT NULL AND cohortNumber != '' ORDER BY cohortNumber ASC");

get_header_top();
?>
<!-- INSERT PAGE DEPENDENT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Outstanding IA Report</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <!-- Page Titles -->
                <div class="row page-titles">
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b>Outstanding IA Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Outstanding IA Report</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!-- Page Content -->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <form method="post">
                            <div class="d-block d-md-flex mt-3 col-12">
                                <div class="d-flex col-12 col-md-10" style="margin-bottom:20px">
                                    <div class="col-6">
                                        <h4>Cohort ID:</h4>
                                        <select name="chtID[]" class="form-control" multiple id="cohortSelect">
                                            <option value="all" <?php echo (isset($_POST['chtID']) && in_array('all', $_POST['chtID'])) ? 'selected' : ''; ?>>All Cohort IDs</option>
                                            <?php
                                            foreach ($allCohortNumbers as $chtID) {
                                                if (empty($chtID))
                                                    continue;
                                                ?>
                                                <option value="<?php echo htmlspecialchars($chtID); ?>" <?php echo (isset($_POST['chtID']) && in_array($chtID, $_POST['chtID'])) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($chtID); ?>
                                                </option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <h4>Start Date After:</h4>
                                        <input type="date" class="form-control" name="from_date"
                                            value="<?php echo htmlspecialchars($from_date); ?>">
                                    </div>
                                </div>
                                <div class="col-12 col-md-2 d-flex justify-content-end align-items-end"
                                    style="margin-bottom:20px;">
                                    <button type="submit" class="btn btn-info" name="date_choice" value="date_choice"
                                        style="min-width: 150px;">Filter</button>
                                </div>
                            </div>
                        </form>

                        <div class="card">
                            <div class="card-body">
                                <?php if (isset($message)) { ?>
                                    <div class="alert alert-info">
                                        <?php echo htmlspecialchars($message); ?>
                                    </div>
                                <?php } ?>
                                <form method="POST">
                                    <div class="d-flex justify-content-between mb-3">
                                        <div class="align-self-end">
                                            <button id="download-data" type="button" class="btn btn-info btn-md">Export
                                                Data</button>
                                        </div>
                                        <div class="d-flex">
                                            <div class="form-group mb-0">
                                                <label for="emailTemplateSelect"><b>Select Email Template to
                                                        Send:</b></label>
                                                <select name="email_template" id="emailTemplateSelect"
                                                    class="form-control" required>
                                                    <option value="">--- please select ---</option>
                                                    <?php foreach ($email_templates as $email) { ?>
                                                        <option value="<?php echo intval($email['ID']); ?>">
                                                            <?php echo htmlspecialchars($email['subject']); ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="align-self-end ml-2">
                                                <button type="submit" class="btn btn-info btn-md" name="sendEmail">Send
                                                    Email to Selected</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive mt-40">
                                        <table class="table display table-bordered table-striped" id="example">
                                            <thead>
                                                <tr>
                                                    <th><input type="checkbox" id="selectAllLearners"></th>
                                                    <th>System ID</th>
                                                    <th>Full Name</th>
                                                    <th>Email Address</th>
                                                    <th>Telephone</th>
                                                    <th>Status</th>
                                                    <th>Last Status Change</th>
                                                    <th>Planned Course</th>
                                                    <th>Cohort ID</th>
                                                    <th>Actual Course Start Date</th>
                                                    <th>Learner LLDD</th>
                                                    <th>Recruitment Officer</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($learners as $learner) {
                                                    $statusID = $learner->ID;
                                                    $fullName = $learner->firstName . ' ' . $learner->lastName;
                                                    $statusName = $learner->statusName;
                                                    $statusUpdate = $learner->statusUpdate;
                                                    $cohortID = $learner->cohortID; // Use cohortID from the query
                                                    $cohortNumber = $learner->cohortNumber;
                                                    $resourcer = $learner->resourceFirst . ' ' . $learner->resourceLast;
                                                    $healthProblems = $learner->healthProblems ? $learner->healthProblems : 'No LLDD';
                                                    $startDate = $scdb->get_var("SELECT MIN(start_date) FROM cohort_aims WHERE cohortID = '" . $learner->cohortID . "';");
                                                    $startDate = date("jS F Y", strtotime($startDate));
                                                    ?>
                                                    <tr>
                                                        <td><input type="checkbox" name="learnerIDs[]"
                                                                value="<?php echo intval($statusID); ?>"></td>
                                                        <td>
                                                            <?php echo intval($statusID); ?>
                                                        </td>
                                                        <td><a
                                                                href="get-learner.php?id=<?php echo intval($learner->ID); ?>">
                                                                <?php echo htmlspecialchars($fullName); ?>
                                                            </a></td>
                                                        <td>
                                                            <?php echo htmlspecialchars(stripslashes($learner->emailAddress)); ?>
                                                        </td>
                                                        <td>
                                                            <?php echo htmlspecialchars($learner->tel); ?>
                                                        </td>
                                                        <td>
                                                            <?php echo htmlspecialchars($statusName); ?>
                                                        </td>
                                                        <td>
                                                            <?php echo date("d/m/Y", strtotime($statusUpdate)); ?>
                                                        </td>
                                                        <td>
                                                            <?php echo htmlspecialchars($learner->courseName); ?>
                                                        </td>
                                                        <td>
                                                            <?php echo htmlspecialchars($cohortNumber); ?>
                                                        </td>
                                                        <td>
                                                            <?php echo ($startDate == "1st January 1970") ? "N/A" : htmlspecialchars($startDate); ?>
                                                        </td>
                                                        <td>
                                                            <?php echo str_replace('|', '<br>', htmlspecialchars($healthProblems)); ?>
                                                        </td>
                                                        <td>
                                                            <?php echo htmlspecialchars($resourcer); ?>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <?php include("inc/footer-text.php"); ?>
            </footer>
        </div>

        <!-- All Jquery -->
        <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
        <!-- Bootstrap popper Core JavaScript -->
        <script src="assets/node_modules/popper/popper.min.js"></script>
        <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
        <!-- Slimscrollbar scrollbar JavaScript -->
        <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
        <!-- Wave Effects -->
        <script src="dist/js/waves.js"></script>
        <!-- Menu sidebar -->
        <script src="dist/js/sidebarmenu.js"></script>
        <!-- Custom JavaScript -->
        <script src="dist/js/custom.min.js"></script>
        <!-- DataTables JavaScript -->
        <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
        <script>
            var table = $('#example').DataTable({
                "order": [
                    [1, 'asc']
                ],
                "displayLength": 25
            });
            $('#download-data').click(function () {
                var data = [];
                var headers = [];

                $('#example thead th').each(function () {
                    headers.push($(this).text().trim());
                });
                data.push(headers);

                table.rows().every(function () {
                    var rowData = [];
                    $(this.node()).find('td').each(function () {
                        rowData.push($(this).text().trim());
                    });
                    data.push(rowData);
                });

                $.ajax({
                    type: "POST",
                    url: "export-csv.php",
                    contentType: "application/json",
                    data: JSON.stringify({
                        data: data
                    }),
                    success: function (response) {
                        var blob = new Blob([response], {
                            type: 'text/csv'
                        });
                        var downloadUrl = URL.createObjectURL(blob);
                        var a = document.createElement("a");
                        a.href = downloadUrl;
                        a.download = "exported_data.csv";
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                    },
                    error: function (xhr, status, error) {
                        console.error('Export failed:', error);
                    }
                });
            });

            document.getElementById('selectAllLearners').onclick = function () {
                var checkboxes = document.getElementsByName('learnerIDs[]');
                for (var checkbox of checkboxes) {
                    checkbox.checked = this.checked;
                }
            }

            $('#cohortSelect').on('change', function () {
                var selectedValues = $(this).val();
                if (selectedValues && selectedValues.indexOf('all') >= 0) {
                    $(this).val(['all']);
                } else if (selectedValues && selectedValues.length > 0) {
                    $(this).find('option[value="all"]').prop('selected', false);
                }
            });
        </script>

</body>

</html>