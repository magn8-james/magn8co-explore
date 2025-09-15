<?php
include 'load.php';

$flag_filter = isset($_GET['flag']) ? $_GET['flag'] : 'all';

$where_flag = "";
if ($flag_filter != 'all') {
    $where_flag = " AND ft.name = '" . $scdb->escape($flag_filter) . "'";
}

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
            <p class="loader__label">Absent Report</p>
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
                        <h2 class="text-themecolor w600"><b>Absent Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Absent Report</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="row" style="align-items:flex-end;">
                            <div class="col-8"></div>
                            <div class="col-12 col-md-4 mb-4">
                                <h4 class="mt-3">Filter by Flag</h4>
                                <select onchange="location = this.options[this.selectedIndex].value;"
                                    class="form-control">
                                    <option value="absent-report.php?flag=all" <?php if ($flag_filter == 'all') { ?>
                                        selected
                                        <?php } ?>>All Flags
                                    </option>
                                    <?php
                                    $flags = $scdb->get_results("SELECT DISTINCT name FROM flag_types ORDER BY name");
                                    foreach ($flags as $flag) {
                                        echo '<option value="absent-report.php?flag=' . urlencode($flag->name) . '"' . ($flag_filter == $flag->name ? ' selected' : '') . '>' . $flag->name . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <form method="post">
                            <!-- Additional filters if needed -->
                        </form>
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <button id="download-data" class="btn btn-info btn-md">Export Data</button>
                                </div>
                                <div class="table-responsive mt-40">
                                    <table class="table display table-bordered table-striped" id="example">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>Course</th>
                                                <th>Last Positive Attendance</th>
                                                <th>Absent Streak</th>
                                                <th>Attendance Flag</th>
                                                <th>Last Contacted</th>
                                                <th>Last contacted by</th>
                                                <th>Recruitment Officer</th>
                                                <th>Careers Coach</th>
                                                <th>Days since Onboarding</th>
                                                <th style="display: none;">LLDDs</th>
                                                <th style="display: none;">First Flag Time</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $learners = $scdb->get_results("SELECT l.ID, l.firstName, l.lastName, c.courseName, 
                                                MAX(f.flagTime) AS flagTime, 
                                                MIN(f.flagTime) AS firstFlagTime, 
                                                l.dateAdded, 
                                                GROUP_CONCAT(DISTINCT CONCAT(ilc.fe_display, IF(ohp.isPrimary, ' (primary)', '')) SEPARATOR '|') as healthProblems,
                                                (SELECT MAX(regDate) FROM cohort_aim_register WHERE learnerID = l.ID AND attended = 'Present') AS lastPositiveAttendanceDate
                                            FROM leads l
                                            LEFT JOIN flags f ON f.subjectID = l.ID
                                            LEFT JOIN learner_courses lc ON lc.learnerID = l.ID
                                            LEFT JOIN courses c ON c.ID = lc.courseID
                                            LEFT JOIN flag_types ft ON f.flagType = ft.ID
                                            LEFT JOIN onboarding_lldd_health AS olh ON l.ID = olh.leadID
                                            LEFT JOIN onboarding_health_problems AS ohp ON l.ID = ohp.leadID
                                            LEFT JOIN ilr_LDDCat AS ilc ON ohp.healthProblemID = ilc.code
                                            WHERE f.subjectType = 'learner'
                                            AND EXISTS (SELECT 1 FROM cohort_aim_register WHERE learnerID = l.ID AND attended = 'Unauthorised')
                                            $where_flag
                                            GROUP BY l.ID
                                        ");

                                            foreach ($learners as $learner) {
                                                $absenceStreak = 0;
                                                $attendance = $scdb->get_col("SELECT attended FROM cohort_aim_register WHERE learnerID = '" . $learner->ID . "' ORDER BY ID DESC;");
                                                foreach ($attendance as $record) {
                                                    if ($record == "Unauthorised") {
                                                        $absenceStreak += 1;
                                                    } else {
                                                        break;
                                                    }
                                                }

                                                // Check for the last positive attendance date
                                                $lastPositiveAttendanceDate = isset($learner->lastPositiveAttendanceDate) ? date('jS M Y', strtotime($learner->lastPositiveAttendanceDate)) : 'No Positive Attendance';

                                                $attendanceFlags = $scdb->get_results("SELECT f.flagType, ft.name, ft.severity 
                                                FROM flags AS f 
                                                LEFT JOIN flag_types AS ft ON f.flagType = ft.ID
                                                WHERE f.subjectID = '" . $learner->ID . "'");
                                                $attendanceFlagDescriptions = [];
                                                if ($attendanceFlags) {
                                                    foreach ($attendanceFlags as $flag) {
                                                        $color = '';
                                                        switch ($flag->severity) {
                                                            case 1:
                                                                $color = "#339933";
                                                                break;
                                                            case 2:
                                                                $color = "#FF5000";
                                                                break;
                                                            case 3:
                                                                $color = "#993333";
                                                                break;
                                                        }
                                                        $attendanceFlagDescriptions[] = "<span style='color: $color;'>{$flag->name}</span>";
                                                    }
                                                }
                                                $attendanceFlagString = implode('<br>', $attendanceFlagDescriptions);

                                                $lastContact = $scdb->get_results("SELECT es.sendDate, au.firstName, au.lastName 
                                                FROM email_send es
                                                JOIN admin_users au ON es.agentID = au.userID
                                                WHERE es.leadID = '" . $learner->ID . "'
                                                ORDER BY es.sendDate DESC LIMIT 1", ARRAY_A);
                                                $lastContactedDate = isset($lastContact[0]) ? date('jS M Y h:ia', strtotime($lastContact[0]['sendDate'])) : 'N/A';
                                                $lastContactedBy = isset($lastContact[0]) ? $lastContact[0]['firstName'] . ' ' . $lastContact[0]['lastName'] : 'N/A';

                                                $onboardingCoach = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = (SELECT resourceID FROM leads WHERE ID = '" . $learner->ID . "')");
                                                $careersCoach = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = (SELECT careersCoach FROM leads WHERE ID = '" . $learner->ID . "')");
                                                $dateAdded = new DateTime($learner->dateAdded);
                                                $now = new DateTime();
                                                $daysSinceOnboarding = $dateAdded->diff($now)->days;
                                                $formattedFlagTime = date("jS F \a\\t H:i", $learner->flagTime);
                                                $formattedFirstFlagTime = date("jS F \a\\t H:i", $learner->firstFlagTime);
                                                ?>
                                                <tr>
                                                    <td>
                                                        <a href="manage-absence.php?lid=<?php echo $learner->ID; ?>">
                                                            <?php echo $learner->firstName . ' ' . $learner->lastName; ?>
                                                        </a>
                                                    </td>
                                                    <td><?php echo $learner->courseName; ?></td>
                                                    <td><?php echo $lastPositiveAttendanceDate; ?></td>
                                                    <!-- Display the last positive attendance date -->
                                                    <td><?php echo $absenceStreak; ?></td>
                                                    <td><?php echo $attendanceFlagString; ?></td>
                                                    <td><?php echo $lastContactedDate; ?></td>
                                                    <td><?php echo $lastContactedBy; ?></td>
                                                    <td><?php echo $onboardingCoach; ?></td>
                                                    <td><?php echo $careersCoach; ?></td>
                                                    <td><?php echo $daysSinceOnboarding; ?></td>
                                                    <td style="display: none;"><?php echo $learner->healthProblems; ?></td>
                                                    <td style="display: none;"><?php echo $formattedFirstFlagTime; ?></td>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>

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
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script>
        //initialize DataTable
        var table = $('#example').DataTable({
            "order": [
                [0, 'asc']
            ],
            "displayLength": 25,
            "columnDefs": [{
                "targets": [10, 11], // Index of the hidden columns
                "visible": true
            }]
        });

        //click event on download data button
        $('#download-data').click(function () {
            //initialize empty data arrays
            var data = [];
            var headers = [];

            //iterate over each table header and trim text + push to array
            $('#example thead th').each(function () {
                headers.push($(this).text().trim());
            });
            data.push(headers);

            //use DataTables API to get all rows
            table.rows().every(function () {
                var rowData = [];
                //iterate over each cell in a row, trim the text and add it to the row data array
                $(this.node()).find('td').each(function () {
                    rowData.push($(this).text().trim());
                });
                data.push(rowData);
            });

            $.ajax({
                type: "POST",
                url: "export-csv.php",
                contentType: "application/json",
                //send data as JSON
                data: JSON.stringify({
                    data: data
                }),
                success: function (response) {
                    //create a Blob object representing the data as a CSV file
                    var blob = new Blob([response], {
                        type: 'text/csv'
                    });
                    //create a URL for the blob object
                    var downloadUrl = URL.createObjectURL(blob);
                    //create a temp anchor element
                    var a = document.createElement("a");
                    a.href = downloadUrl; //set the href of the anchor to the blob URL
                    a.download =
                        "exported_data.csv"; //set the default download file name
                    document.body.appendChild(a); //append the anchor to the body
                    a.click(); //click the anchor to trigger the download
                    a.remove(); //remove the anchor from the body
                },
                error: function (xhr, status, error) {
                    console.error('Export failed:', error);
                }
            });
        });
    </script>
</body>

</html>