<?php
include 'load.php';
get_header_top();

$cohorts = $scdb->get_results("SELECT DISTINCT cohortNumber
                                FROM course_cohorts
                                WHERE cohortNumber IS NOT NULL
                                ORDER BY cohortNumber ASC
                            ");

$consultants = $scdb->get_results("SELECT DISTINCT CONCAT(firstName, ' ', lastName) AS name
                                    FROM admin_users
                                    WHERE departments LIKE '%\"29\"%'
                                    ORDER BY name ASC
                                ");

// Format function
function formattedDate($datetime) {
    return $datetime !== "0000-00-00 00:00:00" ? date('d/m/Y H:i', strtotime($datetime)) : null;
}

$learners = $scdb->get_results(" SELECT DISTINCT(l.ID),
l.firstName,
l.lastName,
l.careersCoach,
c.courseName,
DATE_FORMAT(MIN(ca.start_date), '%d/%m/%Y') AS earliest_start_date,
DATE_FORMAT(MAX(ca.end_date), '%d/%m/%Y') AS latest_end_date,
cc.cohortNumber,
lc.cohortID AS theCohortID,
CONCAT(au.firstName, ' ', au.lastName) AS consultantName,
ca.plh AS planned_glh,
(
    SELECT SUM(car.sessionLength)
    FROM cohort_aim_register car
    JOIN cohort_aims ca2 ON car.cohortAimID = ca2.ID
    WHERE car.learnerID = l.ID
        AND ca2.cohortID = lc.cohortID
        AND car.attended = 'Present'
) AS full_sessions,
(
    SELECT SUM(car.latenessValue)
    FROM cohort_aim_register car
    JOIN cohort_aims ca2 ON car.cohortAimID = ca2.ID
    WHERE car.learnerID = l.ID
        AND ca2.cohortID = lc.cohortID
        AND car.attended = 'Partial Session'
) AS partial_sessions,
ca.cohortGroup
FROM leads l
LEFT JOIN learner_courses lc ON l.ID = lc.learnerID
LEFT JOIN courses c ON lc.courseID = c.ID
LEFT JOIN cohort_aims ca ON lc.cohortID = ca.cohortID
LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID
LEFT JOIN admin_users au ON l.careersCoach = au.userID
GROUP BY l.ID
");

$bulkTimeSheetID=[];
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
            <p class="loader__label">Completions Report - Milestone 1</p>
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
                        <h2 class="text-themecolor w600"><b>Completions Report - Milestone 1</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Completions Report - Milestone 1</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row" style="align-items:flex-start;">
                                    <div class="col-12 col-md-4">
                                        <?php
                                        $s = isset($_GET['s']) ? $_GET['s'] : 'all';
                                        ?>
                                        <button id="exportBtn" class="btn btn-info btn-md">Export Data</button>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        &nbsp;
                                    </div>
                                    <div class="col-12 col-md-4">
                                    </div>
                                </div>

                                <div class="row mt-3 mb-3" style="align-items:flex-end;">
                                    <div class="col-12 col-sm-6 col-md-2">
                                        <label for="milestoneFilter" class="font-weight-bold">Milestone 1</label>
                                        <select id="milestoneFilter" class="form-control">
                                            <option value="">All</option>
                                            <option value="hit">Reached</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-2">
                                        <label for="completionFilter" class="font-weight-bold">Completion</label>
                                        <select id="completionFilter" class="form-control">
                                            <option value="">All</option>
                                            <option value="completed">Completed</option>
                                            <option value="notcompleted">Not Completed</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-2">
                                        <label for="cohortFilter" class="font-weight-bold">Cohort</label>
                                        <select id="cohortFilter" class="form-control">
                                            <option value="">All</option>
                                            <?php
                                            if (!empty($cohorts)) {
                                                foreach ($cohorts as $row) {
                                                    $cohortNumber = $row->cohortNumber;
                                                    echo "<option value=\"{$cohortNumber}\">{$cohortNumber}</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-2">
                                        <label for="consultantFilter" class="font-weight-bold">Consultant</label>
                                        <select id="consultantFilter" class="form-control">
                                            <option value="">All</option>
                                            <?php
                                            if (!empty($consultants)) {
                                                foreach ($consultants as $row) {
                                                    $consultantName = $row->name;
                                                    echo "<option value=\"{$consultantName}\">{$consultantName}</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <!-- <div class="col-12 col-sm-6 col-md-2">
                                        <label for="dateFilter" class="font-weight-bold">Select Date</label>
                                        <input type="date" id="dateFilter" class="form-control">
                                    </div> -->

                                    <div class="col-12 col-sm-6 col-md-2">
                                        <label for="startDateFilter" class="font-weight-bold">Start Date</label>
                                        <input type="date" id="startDateFilter" class="form-control">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-2">
                                        <label for="endDateFilter" class="font-weight-bold">End Date</label>
                                        <input type="date" id="endDateFilter" class="form-control">
                                    </div>

                                </div>

                                <div class="table-responsive mt-40">
                                    <table class="table display table-bordered table-striped" id="example">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Cohort</th>
                                                <th>Career Support Consultant</th>
                                                <th>Current GLH</th>
                                                <th>Completed</th>
                                                <th>Milestone 1</th>
                                                <th>
                                                    Timesheet
                                                    <div class="mt-2">
                                                        <button type="button" id="viewAllSignedBtn" class="btn btn-sm btn-secondary">View All</button>
                                                        <button type="button" id="exportAllSignedBtn" class="btn btn-sm btn-secondary">Export All</button>
                                                        <button type="button" name="bulkSendEsign" value="bulkSendEsign" id="bulkSendEsign" class="btn btn-sm btn-secondary">Bulk Send E-sign</button>
                                                    </div>
                                                    <form id="bulkSendForm" method="post" style="display: none;">
                                                        <input type="hidden" name="bulkTimeSheetID" id="bulkTimeSheetID" value="<?php echo json_encode($bulkTimeSheetID); ?>">
                                                    </form>
                                                </th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="learnerTableBody">
                                            <?php
                                            $current_date = date('Y-m-d');

                                            foreach ($learners as $learner) {

                                                $actual_glh = ($learner->full_sessions + $learner->partial_sessions) ?: 0;
                                                $planned_glh = $learner->planned_glh;

                                                $dateReached80 = '';
                                                $sessions = [];
                                                if ($planned_glh > 0) {
                                                    $threshold = 0.8 * $planned_glh;
                                                    $sessions = $scdb->get_results("SELECT regDate, attended,
                                                            CASE
                                                                WHEN attended = 'Present' THEN sessionLength
                                                                WHEN attended = 'Partial Session' THEN latenessValue
                                                                ELSE 0
                                                            END AS actualLength
                                                        FROM cohort_aim_register car
                                                        JOIN cohort_aims ca2 ON car.cohortAimID = ca2.ID
                                                        WHERE car.learnerID = {$learner->ID}
                                                        AND ca2.cohortID = {$learner->theCohortID}
                                                        ORDER BY regDate ASC
                                                    ");

                                                    $runningTotal = 0;
                                                    foreach ($sessions as $session) {
                                                        $runningTotal += (float) $session->actualLength;
                                                        if ($runningTotal >= $threshold) {
                                                            $dateReached80 = $session->regDate;
                                                            break;
                                                        }
                                                    }
                                                }

                                                $totalSessions = $scdb->get_var("SELECT COUNT(*)
                                                                                FROM cohort_aim_register car
                                                                                JOIN cohort_aims ca2 ON car.cohortAimID = ca2.ID
                                                                                WHERE car.learnerID = {$learner->ID}
                                                                                AND ca2.cohortID = {$learner->theCohortID}
                                                                            ");

                                                $presentSessions = $scdb->get_var("SELECT COUNT(*)
                                                                            FROM cohort_aim_register car
                                                                            JOIN cohort_aims ca2 ON car.cohortAimID = ca2.ID
                                                                            WHERE car.learnerID = {$learner->ID}
                                                                            AND ca2.cohortID = {$learner->theCohortID}
                                                                            AND car.attended = 'Present'
                                                                        ");

                                                $attendedEverything = ($totalSessions > 0 && $totalSessions == $presentSessions);

                                                $notCompletedCount = $scdb->get_var("SELECT COUNT(*)
                                                                                    FROM cohort_aims_results
                                                                                    WHERE learnerID = {$learner->ID}
                                                                                    AND cohortID = {$learner->theCohortID}
                                                                                    AND compStatus != 2
                                                                                ");
                                                $allAimsComplete = ($notCompletedCount == 0);

                                                if ($attendedEverything && $allAimsComplete) {
                                                    $completedLabel = "Completed";
                                                } else {
                                                    $completedLabel = "Not Completed";
                                                }

                                                $startOfLearning = null;
                                                $milestone1 = '';
                                                if (!empty($sessions)) {
                                                    foreach ($sessions as $session) {
                                                        if ($session->attended === 'Present') {
                                                            $startOfLearning = $session->regDate;
                                                            break;
                                                        }
                                                    }
                                                    if ($startOfLearning) {
                                                        $earliestMilestoneDate = date('Y-m-d', strtotime($startOfLearning . ' +14 days'));
                                                        foreach ($sessions as $session) {
                                                            if ($session->regDate >= $earliestMilestoneDate && $session->attended === 'Present') {
                                                                $milestone1 = $session->regDate;
                                                                break;
                                                            }
                                                        }
                                                    }
                                                }
                                            ?>
                                                <tr data-learner-id="<?php echo $learner->ID; ?>">
                                                    <td>
                                                        <a href="get-learner.php?id=<?php echo $learner->ID; ?>">
                                                            <?php echo $learner->firstName . ' ' . $learner->lastName; ?>
                                                        </a>
                                                    </td>
                                                    <td><?php echo $learner->earliest_start_date; ?></td>
                                                    <td><?php echo $learner->latest_end_date; ?></td>
                                                    <td><?php echo $learner->cohortNumber; ?></td>
                                                    <td><?php echo $learner->consultantName; ?></td>
                                                    <td>
                                                        <?php
                                                        $percentage = ($planned_glh > 0)
                                                            ? round(($actual_glh / $planned_glh) * 100, 1)
                                                            : 0;
                                                        echo "{$actual_glh} ({$percentage}%)";
                                                        ?>
                                                    </td>
                                                    <!-- <td>
                                                        <?php //echo (!empty($dateReached80)) ? date('d/m/Y', strtotime($dateReached80)) : ''; ?>
                                                    </td> -->
                                                    <td>
                                                        <?php echo $completedLabel; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo ($milestone1)
                                                            ? date('d/m/Y', strtotime($milestone1))
                                                            : '';
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        // || ($planned_glh > 0 && $percentage >= 80)
                                                        if ($milestone1) {
                                                            $signature = $scdb->get_var("SELECT `signature` FROM admin_users WHERE userID = '" . $auid . "';");
                                                            if ($signature && $signature != '') {
                                                                $cid = $scdb->get_var("SELECT ID FROM cohort_aims WHERE cohortGroup = '" . $learner->cohortGroup . "' ORDER BY ID ASC;");

                                                                $timesheet = $scdb->get_row("SELECT ID FROM cohort_timesheets WHERE cohortID = '" . $learner->theCohortID . "' AND learnerID = '" . $learner->ID . "';");
                                                                if ($timesheet) {
                                                        ?>
                                                                    <a href="generate-timesheet.php?cid=<?php echo $cid; ?>&lid=<?php echo $learner->ID ?>"><button class="btn btn-md btn-info">Regenerate</button></a> &nbsp;
                                                                    <?php
                                                                    $checkSigned = $scdb->get_row("SELECT COUNT(*) AS found, docName FROM learner_docs WHERE leadID = '" . $learner->ID . "' AND displayName LIKE '%Learner Signed Timesheet%' AND active = 1;");
                                                                    if ($checkSigned->found >= 1) {
                                                                    ?>
                                                                        <a href="portal/<?php echo $checkSigned->docName; ?>" target="_blank">
                                                                            <button type="button" class="btn btn-md btn-info">View Signed Document</button>
                                                                        </a>
                                                                        <?php
                                                                    } else {
                                                                        $tutorSignature = $scdb->get_var("SELECT signature FROM accounts WHERE ID = '" . $auid . "'");
                                                                        if ($tutorSignature != "" || !isset($tutorSignature)) {
                                        
                                                                            $bulkTimeSheetID[] = [$cid,$timesheet->ID];
                                                                        ?>
                                                                            <a href="send-timesheet-esign.php?tid=<?php echo $timesheet->ID; ?>&cid=<?php echo $cid; ?>"><button type="button" class="btn btn-md btn-info">E-Sign</button></a>
                                                                        <?php } else { ?>
                                                                            <button type="button" class="btn btn-md btn-info signatureAlert">E-Sign</button>
                                                                    <?php
                                                                        }
                                                                    }
                                                                    ?>
                                                                <?php
                                                                } else {

                                                                ?>
                                                                    <a href="generate-timesheet.php?cid=<?php echo $cid; ?>&lid=<?php echo $learner->ID ?>"><button class="btn btn-md btn-info">Generate</button></a>
                                                                <?php
                                                                }
                                                            } else {
                                                                ?>
                                                                <span style="color: red;">No Signature Detected On Account. Please Set Up Your Signature To View Documents. </span>
                                                            <?php
                                                            }
                                                        } else {
                                                            ?>
                                                             <!-- or GLH Below 80% -->
                                                            <span style="color: red;">Milestone Not Reached or GLH Below 80%</span>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                    <?php
                                                        
                                                            $esign_details = $scdb->get_results("SELECT * FROM esign_details WHERE docID = '" . $timesheet->ID . "' ORDER BY id DESC LIMIT 1;");

                                                            if (!empty($esign_details) && $milestone1) {
                                                                $first_esign = $esign_details[0];

                                                                $sent     = $first_esign->sentDate;
                                                                $read     = $first_esign->readDate;
                                                                $signed   = $first_esign->signedDate;

                                                                if ($sent && $read && $signed && $sent !== "0000-00-00 00:00:00" && $read !== "0000-00-00 00:00:00" && $signed !== "0000-00-00 00:00:00") {
                                                                    echo "<span style='color:green;'>Signed by learner on: " . formattedDate($signed) . "</span><br>";
                                                                } elseif ($sent && $read && $sent !== "0000-00-00 00:00:00" && $read !== "0000-00-00 00:00:00") {
                                                                    echo "<span style='color:orange;'>Viewed on: " . formattedDate($read) . " — awaiting signature</span><br>";
                                                                } elseif ($sent !== "0000-00-00 00:00:00") {
                                                                    echo "<span style='color:blue;'>Email sent on: " . formattedDate($sent) . " — not yet viewed</span><br>";
                                                                } else {
                                                                    echo "<span style='color:red;'>Not sent</span><br>";
                                                                }
                                                            }
                                                       
                                                    ?>
                                                    </td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <form method="post" style="display: none;">
                                        <input type="hidden" name="filtered_ids" id="filtered_ids" value="" />
                                    </form>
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
    $(document).ready(function() {
        $('#bulkSendEsign').on('click', function () {
            // Set the hidden input's value as a stringified JSON array
            $('#bulkTimeSheetID').val('<?php echo json_encode($bulkTimeSheetID); ?>');

            // Log the raw PHP array injected into JS
            console.log(<?php echo json_encode($bulkTimeSheetID); ?>);

            // Log the hidden input value (now a JSON string)
            console.log($('#bulkTimeSheetID').val());

            // Parse it back into a JS array
            const rawValue = $('#bulkTimeSheetID').val();
            const realArray = JSON.parse(rawValue);

            // Confirm you now have a proper 2D array
            console.log(realArray);
            $('#bulkSendForm').submit();

        });
    });
</script>
    <script>
        $(document).ready(function() {
            var table = $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25
            });

            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {

                    // 1) Milestone 1 filter
                    var milestoneFilter = $('#milestoneFilter').val();
                    var milestoneValue = data[8].trim();
                    if (milestoneFilter === 'hit') {
                        if (milestoneValue === '') return false;
                    }

                    // 2) Completion filter
                    var completionFilter = $('#completionFilter').val();
                    var completionValue = data[7].trim();
                    if (completionFilter === 'completed' && completionValue !== 'Completed') {
                        return false;
                    }
                    if (completionFilter === 'notcompleted' && completionValue !== 'Not Completed') {
                        return false;
                    }

                    // // 3) 80% GLH filter
                    // var glhFilter = $('#glhFilter').val();
                    // var glhValue = data[6].trim();
                    // if (glhFilter === 'reached' && glhValue === '') {
                    //     return false;
                    // }
                    // if (glhFilter === 'notreached' && glhValue !== '') {
                    //     return false;
                    // }

                    // 4) Cohort filter
                    var cohortFilter = $('#cohortFilter').val();
                    var cohortValue = data[3].trim();
                    if (cohortFilter && cohortFilter !== cohortValue) {
                        return false;
                    }

                    // 5) Consultant filter
                    var consultantFilter = $('#consultantFilter').val();
                    var consultantValue = data[4].trim();
                    if (consultantFilter && consultantFilter !== consultantValue) {
                        return false;
                    }

                    // // 6) Date filter
                    // var dateFilter = $('#dateFilter').val();
                    // var milestone1Date = data[8].trim();
                    // var glhDateReached = data[6].trim();

                    // var parts = dateFilter.split("-");
                    // var formattedDate = parts[2] + "/" + parts[1] + "/" + parts[0];
                    // console.log(formattedDate);

                    
                    // if (dateFilter) {
                    //     // Include rows where either date matches the filter
                    //     if (milestone1Date !== formattedDate && glhDateReached !== formattedDate) {
                    //         return false;
                    //     }
                    // }
                    
                    // 7) Start Date filter
                    var startDateFilter = $('#startDateFilter').val();
                    var startDateValue = data[1].trim();
                    let parts = startDateFilter.split("-");
                    let formattedStartDate = `${parts[2]}/${parts[1]}/${parts[0]}`;
  
                    if (startDateFilter) {
                        if (startDateValue !== formattedStartDate) {
                            return false;
                        }
                    }

                    // 8) End Date filter
                    var endDateFilter = $('#endDateFilter').val();
                    var endDateValue = data[2].trim();

                    if (endDateFilter) {
                        let endDateParts = endDateFilter.split("-");
                        let formattedEndDate = `${endDateParts[2]}/${endDateParts[1]}/${endDateParts[0]}`;
                        
                        if (endDateValue !== formattedEndDate) {
                            return false;
                        }
                    }

                    return true;
                }
            );
            // #glhFilter,
            $('#milestoneFilter, #completionFilter, #cohortFilter, #consultantFilter, #startDateFilter, #endDateFilter').on('change', function() {
                table.draw();
            });


            $('#exportBtn').on('click', function() {
                let visibleRows = table.rows({
                    filter: 'applied'
                }).data().toArray();

                // 1) Insert a CSV header row (matching your 9 columns)
                let csvContent = [
                    [
                        "Learner Name",
                        "Start Date",
                        "End Date",
                        "Cohort",
                        "Career Support Consultant",
                        "Current GLH",
                        "Completed",
                        "Milestone 1"
                    ].join(",")
                ];
                // "Current GLH",

                // 2) For each row currently in DataTables
                visibleRows.forEach(function(rowArray) {
                    const plainTextCells = rowArray.map(function(cellHtml, index) {
                        let $cell = $("<div>").html(cellHtml);
                        if (index === 0) {
                            return $cell.find('a').text().trim();
                        }
                        return $cell.text().trim();
                    });

                    csvContent.push(
                        plainTextCells.map(csvSafe).join(",")
                    );
                });


                // 3) Join all lines with newline
                let csvString = csvContent.join("\r\n");

                // 4) Trigger a browser download
                let blob = new Blob([csvString], {
                    type: "text/csv;charset=utf-8;"
                });
                let url = URL.createObjectURL(blob);

                let link = document.createElement("a");
                link.setAttribute("href", url);
                link.setAttribute("download", "completions_report_milestone1_export.csv");
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            });

            function csvSafe(str) {
                if (str == null) return "";
                str = String(str).replace(/"/g, '""');
                if (/[",\r\n]/.test(str)) {
                    return `"${str}"`;
                }
                return str;
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#viewAllSignedBtn').on('click', function() {
                let table = $('#example').DataTable();
                let visibleRows = table.rows({
                    filter: 'applied'
                }).data().toArray();
                let pdfContainer = $('#pdfContainer');
                pdfContainer.empty(); // Clear previous content

                visibleRows.forEach(function(rowArray) {
                    // The “View Signed Document” cell is at index 9 (Timesheet column)
                    let $cell = $("<div>").html(rowArray[9]);
                    let $viewSignedBtn = $cell.find('a:contains("View Signed Document")');
                    if ($viewSignedBtn.length > 0) {
                        let docHref = $viewSignedBtn.attr('href') || '';
                        if (docHref) {
                            // Embed the PDF in an iframe
                            pdfContainer.append(`
                                <div class="mb-3">
                                    <iframe src="${docHref}" width="100%" height="500px" style="border: 1px solid #ccc;"></iframe>
                                </div>
                            `);
                        }
                    }
                });

                if (pdfContainer.children().length === 0) {
                    pdfContainer.html('<p>No signed documents found in the filtered results.</p>');
                }

                $('#viewAllModal').modal('show');
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // View All functionality (already implemented)
            $('#viewAllSignedBtn').on('click', function() {
                let table = $('#example').DataTable();
                let visibleRows = table.rows({
                    filter: 'applied'
                }).data().toArray();
                let pdfContainer = $('#pdfContainer');
                pdfContainer.empty(); // Clear previous content

                visibleRows.forEach(function(rowArray) {
                    let $cell = $("<div>").html(rowArray[9]);
                    let $viewSignedBtn = $cell.find('a:contains("View Signed Document")');
                    if ($viewSignedBtn.length > 0) {
                        let docHref = $viewSignedBtn.attr('href') || '';
                        if (docHref) {
                            pdfContainer.append(`
                                <div class="mb-3">
                                    <iframe src="${docHref}" width="100%" height="500px" style="border: 1px solid #ccc;"></iframe>
                                </div>
                            `);
                        }
                    }
                });

                if (pdfContainer.children().length === 0) {
                    pdfContainer.html('<p>No signed documents found in the filtered results.</p>');
                }

                $('#viewAllModal').modal('show');
            });

            // Export All functionality
            $('#exportAllSignedBtn').on('click', function() {
                let table = $('#example').DataTable();
                let visibleRows = table.rows({
                    filter: 'applied'
                }).data().toArray();

                visibleRows.forEach(function(rowArray) {
                    let $cell = $("<div>").html(rowArray[9]);
                    let $viewSignedBtn = $cell.find('a:contains("View Signed Document")');
                    if ($viewSignedBtn.length > 0) {
                        let docHref = $viewSignedBtn.attr('href') || '';
                        if (docHref) {
                            // Trigger download for each PDF
                            let link = document.createElement('a');
                            link.href = docHref;
                            link.download = docHref.split('/').pop(); // Use the file name from the URL
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        }
                    }
                });

                alert('Export initiated for all signed documents.');
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#viewAllSignedBtn').on('click', function() {
                let table = $('#example').DataTable();
                let visibleRows = table.rows({
                    filter: 'applied'
                }).data().toArray();
                let pdfContainer = $('#pdfContainer');
                pdfContainer.empty(); // Clear previous content

                visibleRows.forEach(function(rowArray) {
                    let $cell = $("<div>").html(rowArray[9]);
                    let $viewSignedBtn = $cell.find('a:contains("View Signed Document")');
                    if ($viewSignedBtn.length > 0) {
                        let docHref = $viewSignedBtn.attr('href') || '';
                        if (docHref) {
                            // Embed the PDF in an iframe with increased height
                            pdfContainer.append(`
                            <div class="mb-3">
                                <iframe src="${docHref}" width="100%" height="700px" style="border: 1px solid #ccc;"></iframe>
                            </div>
                        `);
                        }
                    }
                });

                if (pdfContainer.children().length === 0) {
                    pdfContainer.html('<p>No signed documents found in the filtered results.</p>');
                }

                $('#viewAllModal').modal('show');
            });
        });
    </script>
    <!-- Add this modal at the end of the body -->
    <div class="modal fade" id="viewAllModal" tabindex="-1" role="dialog" aria-labelledby="viewAllModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-wide modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewAllModalLabel">View All Signed Timesheets</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="pdfContainer" style="max-height: 80vh; overflow-y: auto;">
                    <!-- PDFs will be embedded here -->
                </div>
            </div>
        </div>
    </div>
    <style>
        .modal-dialog-wide {
            max-width: 90%;
        }
    </style>
</body>

</html>