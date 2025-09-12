<?php
include 'load.php';

$selectedType = isset($_POST['courseType']) ? $_POST['courseType'] : 'all';
$selectedUser = isset($_POST['user']) ? $_POST['user'] : 'all';
$selectedStatus = isset($_POST['status']) ? $_POST['status'] : 'all';
$selectedPostcode = isset($_POST['postcode']) ? $_POST['postcode'] : '';
$selectedArea = isset($_POST['area']) ? $_POST['area'] : 'all';
$selectedSource = isset($_POST['source']) ? $_POST['source'] : 'all';

$aul = isset($aul) ? $aul : null;

$today = date('Y-m-d');
$day2 = date('Y-m-d', strtotime($today . "-1 day"));
$day7 = date('Y-m-d', strtotime($today . "-6 days"));
$day8 = date('Y-m-d', strtotime($today . "-7 days"));
$day14 = date('Y-m-d', strtotime($today . "-13 days"));
$day15 = date('Y-m-d', strtotime($today . "-14 days"));
$day21 = date('Y-m-d', strtotime($today . "-20 days"));
$day22 = date('Y-m-d', strtotime($today . "-21 days"));
$day28 = date('Y-m-d', strtotime($today . "-27 days"));

get_header_top();
?>

<!-- INSERT PAGE DEPENDENT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<!-- Include Select2 CSS -->
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" />
<!-- Include Select2 Bootstrap 4 Theme CSS -->
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.3.2/dist/select2-bootstrap4.min.css"
    rel="stylesheet" />

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">All Status Report</p>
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
                        <h2 class="text-themecolor w600"><b>All Status Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">All Status Report</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <?php if ($aul != 18) { ?>
                    <form method="POST" class="row align-items-end">
                        <div class="col-12 col-md-3 mb-3">
                            <h4 class="mt-3">Choose Area</h4>
                            <select class="form-control" name="area">
                                <option value="all" <?php echo $selectedArea == "all" ? "selected" : null; ?>>All Areas
                                </option>
                                <?php
                                $areas = $scdb->get_col("SELECT DISTINCT(learnerLocation) FROM leads WHERE gravityFormLead = 1");
                                foreach ($areas as $area) {
                                ?>
                                    <option value="<?php echo $area; ?>" <?php echo $selectedArea == $area ? "selected" : null; ?>>
                                        <?php echo $area; ?>
                                    </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-3 mb-3">
                            <h4 class="mt-3">Postcode</h4>
                            <select id="postcodeSelect" name="postcode" class="form-control">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3 mb-3">
                            <h4 class="mt-3">Choose Course Type</h4>
                            <select class="form-control" name="courseType">
                                <option value="all" <?php echo $selectedType == "all" ? "selected" : null; ?>>All Types
                                </option>
                                <?php
                                $types = $scdb->get_col("SELECT DISTINCT(courseChosen) FROM leads WHERE gravityFormLead = 1");
                                foreach ($types as $type) {
                                    $displayName = $scdb->get_var("SELECT name FROM course_interests WHERE ID = '" . $type . "';");
                                ?>
                                    <option value="<?php echo $type; ?>" <?php echo $selectedType == $type ? "selected" : null; ?>>
                                        <?php echo $displayName; ?>
                                    </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-3 mb-3">
                            <h4 class="mt-3">Learner Owner</h4>
                            <select class="form-control" name="user">
                                <option value="all" <?php echo $selectedUser == "all" ? "selected" : null; ?>>All Learner
                                    Owners</option>
                                <?php
                                $resourceIDs = $scdb->get_col("SELECT DISTINCT(resourceID) FROM leads WHERE resourceID != 0;");
                                foreach ($resourceIDs as $resourceID) {
                                    $user = $scdb->get_row("SELECT userID, firstName, lastName FROM admin_users WHERE userID = '" . $resourceID . "';");
                                ?>
                                    <option value="<?php echo $user->userID; ?>" <?php echo $selectedUser == $user->userID ? "selected" : null; ?>>
                                        <?php echo $user->firstName . " " . $user->lastName; ?>
                                    </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-3 mb-3">
                            <h4 class="mt-3">Status</h4>
                            <select class="form-control" name="status">
                                <option value="all" <?php echo $selectedStatus == "all" ? "selected" : null; ?>>All Statuses
                                </option>
                                <?php
                                $status_options = $scdb->get_results("SELECT ID, status FROM status ORDER BY status ASC");
                                foreach ($status_options as $status_option) {
                                ?>
                                    <option value="<?php echo $status_option->ID; ?>" <?php echo $selectedStatus == $status_option->ID ? "selected" : null; ?>>
                                        <?php echo htmlspecialchars($status_option->status); ?>
                                    </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-3 mb-3">
                            <h4 class="mt-3">Sources</h4>
                            <select class="form-control" name="source">
                                <option value="all" <?php echo $selectedStatus == "all" ? "selected" : null; ?>>All Sources
                                </option>
                                <?php
                                $source_options = $scdb->get_results("SELECT ID, source FROM lead_sources WHERE active = 1 ORDER BY source ASC");
                                foreach ($source_options as $source_option) {
                                ?>
                                    <option value="<?php echo $source_option->ID; ?>" <?php echo $selectedSource == $source_option->ID ? "selected" : null; ?>>
                                        <?php echo htmlspecialchars($source_option->source); ?>
                                    </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-12 d-flex justify-content-end mb-2">
                            <button type="submit" class="btn btn-success" name="filterReport" value="filterReport">Filter
                                Report</button>
                        </div>
                    </form>
                <?php } ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <button id="exportBtn" class="btn btn-info btn-md">Export Data</button>
                                <div class="table-responsive mt-40">
                                    <table class="table display table-bordered table-striped mt-3" id="example">
                                        <thead>
                                            <tr>
                                                <th>Status Name</th>
                                                <th style="text-align:center;">Cases</th>
                                                <th style="text-align:center;">1 day</th>
                                                <th style="text-align:center;">2-7 days</th>
                                                <th style="text-align:center;">8-14 days</th>
                                                <th style="text-align:center;">15-21 days</th>
                                                <th style="text-align:center;">22-28 days</th>
                                                <th style="text-align:center;">29+ days</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $whereType = $selectedType != "all" ? " AND courseChosen = '" . $selectedType . "'" : "";

                                            if ($selectedUser != 'all') {
                                                $whereUser = " AND resourceID = '" . intval($selectedUser) . "'";
                                            } else {
                                                $whereUser = "";
                                            }

                                            $whereSource = ($aul == 18) ? " AND sourceID = 34" : "";

                                            if ($aul == 17) {
                                                $whereUploader = " AND uploaderID = '" . $auid . "'";
                                            } else {
                                                $whereUploader = "";
                                            }

                                            $whereArea = $selectedArea != "all" ? " AND learnerLocation = '" . $scdb->escape($selectedArea) . "'" : "";

                                            $statusWhereClause = '';
                                            if ($selectedStatus != 'all') {
                                                $statusID = intval($selectedStatus);
                                                $statusWhereClause = " WHERE ID = '" . $statusID . "'";
                                            }

                                            $wherePostcode = '';
                                            if (!empty($selectedPostcode)) {
                                                $selectedPostcodeNormalized = strtoupper(str_replace(' ', '', $selectedPostcode));
                                                $selectedPostcodeEscaped = $scdb->escape($selectedPostcodeNormalized);

                                                if (substr($selectedPostcodeEscaped, -4) === '*NUM') {
                                                    $postcodePrefix = substr($selectedPostcodeEscaped, 0, -4);
                                                    $wherePostcode = " AND REPLACE(UPPER(postcode), ' ', '') REGEXP '^" . $postcodePrefix . "[0-9]'";
                                                } elseif (substr($selectedPostcodeEscaped, -1) === '*') {
                                                    $postcodePrefix = substr($selectedPostcodeEscaped, 0, -1);
                                                    $wherePostcode = " AND REPLACE(UPPER(postcode), ' ', '') LIKE '" . $postcodePrefix . "%'";
                                                } else {
                                                    $wherePostcode = " AND REPLACE(UPPER(postcode), ' ', '') = '" . $selectedPostcodeEscaped . "'";
                                                }
                                            }

                                            $statuses = $scdb->get_results("SELECT * FROM status" . $statusWhereClause . " ORDER BY status ASC");

                                            if (($selectedSource != 'all') && ($aul != 18)) {
                                                $whereSource = "AND sourceID = '" . $selectedSource . "'";
                                            }

                                            $totalCases = 0;
                                            $totalToday = 0;
                                            $total2_7 = 0;
                                            $total8_14 = 0;
                                            $total15_21 = 0;
                                            $total22_28 = 0;
                                            $total29 = 0;

                                            foreach ($statuses as $status) {
                                                $statusID = intval($status->ID);
                                                $cases = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '" . $status->ID . "'" . $whereType . $whereUser . $wherePostcode . $whereArea . $whereSource);
                                                $c_today = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '" . $status->ID . "' AND statusUpdate = '" . $today . "'" . $whereType . $whereUser . $wherePostcode . $whereArea . $whereSource);
                                                $c_2_7 = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '" . $status->ID . "' AND ((statusUpdate <= '" . $day2 . "') AND (statusUpdate >= '" . $day7 . "'))" . $whereType . $whereUser . $wherePostcode . $whereArea . $whereSource);
                                                $c_8_14 = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '" . $status->ID . "' AND ((statusUpdate <= '" . $day8 . "') AND (statusUpdate >= '" . $day14 . "'))" . $whereType . $whereUser . $wherePostcode . $whereArea . $whereSource);
                                                $c_15_21 = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '" . $status->ID . "' AND ((statusUpdate <= '" . $day15 . "') AND (statusUpdate >= '" . $day21 . "'))" . $whereType . $whereUser . $wherePostcode . $whereArea . $whereSource);
                                                $c_22_28 = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '" . $status->ID . "' AND ((statusUpdate <= '" . $day22 . "') AND (statusUpdate >= '" . $day28 . "'))" . $whereType . $whereUser . $wherePostcode . $whereArea . $whereSource);
                                                $c_29 = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '" . $status->ID . "' AND statusUpdate < '" . $day28 . "'" . $whereType . $whereUser . $wherePostcode . $whereArea . $whereSource);


                                                $totalCases += $cases;
                                                $totalToday += $c_today;
                                                $total2_7 += $c_2_7;
                                                $total8_14 += $c_8_14;
                                                $total15_21 += $c_15_21;
                                                $total22_28 += $c_22_28;
                                                $total29 += $c_29;

                                                $baseQueryParams = array(
                                                    's' => $status->ID,
                                                    'courseType' => $selectedType,
                                                    'user' => $selectedUser,
                                                    'status' => $selectedStatus,
                                                    'postcode' => $selectedPostcode,
                                                    'area' => $selectedArea,
                                                    'source' => $selectedSource
                                                );
                                            ?>

                                                <tr>
                                                    <td>
                                                        <?php echo $status->status; ?>
                                                    </td>

                                                    <td style="text-align:center;background:#97c66c;color:white;">
                                                        <a href="view-learners.php?<?php
                                                                                    $params = $baseQueryParams;
                                                                                    echo http_build_query($params);
                                                                                    ?>">
                                                            <?php echo $cases; ?>
                                                        </a>
                                                    </td>
                                                    <!-- '1 Day' Link (d=1) -->
                                                    <td style="text-align:center;">
                                                        <a href="view-learners.php?<?php
                                                                                    $params = $baseQueryParams;
                                                                                    $params['d'] = 1;
                                                                                    echo http_build_query($params);
                                                                                    ?>">
                                                            <?php echo $c_today; ?>
                                                        </a>
                                                    </td>
                                                    <!-- '2-7 Days' Link (d=2) -->
                                                    <td style="text-align:center;">
                                                        <a href="view-learners.php?<?php
                                                                                    $params = $baseQueryParams;
                                                                                    $params['d'] = 2;
                                                                                    echo http_build_query($params);
                                                                                    ?>">
                                                            <?php echo $c_2_7; ?>
                                                        </a>
                                                    </td>
                                                    <!-- '8-14 Days' Link (d=8) -->
                                                    <td style="text-align:center;">
                                                        <a href="view-learners.php?<?php
                                                                                    $params = $baseQueryParams;
                                                                                    $params['d'] = 8;
                                                                                    echo http_build_query($params);
                                                                                    ?>">
                                                            <?php echo $c_8_14; ?>
                                                        </a>
                                                    </td>
                                                    <!-- '15-21 Days' Link (d=15) -->
                                                    <td style="text-align:center;">
                                                        <a href="view-learners.php?<?php
                                                                                    $params = $baseQueryParams;
                                                                                    $params['d'] = 15;
                                                                                    echo http_build_query($params);
                                                                                    ?>">
                                                            <?php echo $c_15_21; ?>
                                                        </a>
                                                    </td>
                                                    <!-- '22-28 Days' Link (d=22) -->
                                                    <td style="text-align:center;">
                                                        <a href="view-learners.php?<?php
                                                                                    $params = $baseQueryParams;
                                                                                    $params['d'] = 22;
                                                                                    echo http_build_query($params);
                                                                                    ?>">
                                                            <?php echo $c_22_28; ?>
                                                        </a>
                                                    </td>
                                                    <!-- '29+ Days' Link (d=29) -->
                                                    <td style="text-align:center;">
                                                        <a href="view-learners.php?<?php
                                                                                    $params = $baseQueryParams;
                                                                                    $params['d'] = 29;
                                                                                    echo http_build_query($params);
                                                                                    ?>">
                                                            <?php echo $c_29; ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php } ?>

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td><strong>Total</strong></td>
                                                <td style="text-align:center;background:#97c66c;color:white;">
                                                    <strong><?php echo $totalCases; ?></strong>
                                                </td>
                                                <!-- <td style="text-align:center;"><strong><?php echo $totalToday; ?></strong></td>
                                                <td style="text-align:center;"><strong><?php echo $total2_7; ?></strong></td>
                                                <td style="text-align:center;"><strong><?php echo $total8_14; ?></strong></td>
                                                <td style="text-align:center;"><strong><?php echo $total15_21; ?></strong></td>
                                                <td style="text-align:center;"><strong><?php echo $total22_28; ?></strong></td>
                                                <td style="text-align:center;"><strong><?php echo $total29; ?></strong></td> -->
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <form id="exportForm" action="export_report.php" method="post"
                                        style="display: none;">
                                        <input type="hidden" name="courseType" value="<?php echo $selectedType; ?>">
                                        <input type="hidden" name="user" value="<?php echo $selectedUser; ?>">
                                        <input type="hidden" name="status" value="<?php echo $selectedStatus; ?>">
                                        <input type="hidden" name="postcode" value="<?php echo $selectedPostcode; ?>">
                                        <input type="hidden" name="area" value="<?php echo $selectedArea; ?>">
                                        <input type="hidden" name="source" value="<?php echo $selectedSource; ?>">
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

    <!-- JQUERY -->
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
    <!-- DataTables JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <!-- Include Select2 JS -->
    <script src="assets/node_modules/select2/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#postcodeSelect').select2({
                placeholder: 'Type a postcode',
                allowClear: true,
                minimumInputLength: 1,
                width: '100%',
                ajax: {
                    url: 'fetch_postcodes.php',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            searchTerm: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });

            <?php if (!empty($selectedPostcode)): ?>
                var selectedPostcode = <?php echo json_encode($selectedPostcode); ?>;
                var displayText = selectedPostcode;

                if (selectedPostcode.endsWith('*NUM')) {
                    var prefix = selectedPostcode.slice(0, -4);
                    displayText = 'All postcodes starting with "' + prefix + '" followed by a number';
                } else if (selectedPostcode.endsWith('*')) {
                    var prefix = selectedPostcode.slice(0, -1);
                    displayText = 'All postcodes starting with "' + prefix + '"';
                }

                var option = new Option(displayText, selectedPostcode, true, true);
                $('#postcodeSelect').append(option).trigger('change');
            <?php endif; ?>

            $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 100
            });

            function updateExportFormFields() {
                $('#exportForm input[name="courseType"]').val($('select[name="courseType"]').val());
                $('#exportForm input[name="user"]').val($('select[name="user"]').val());
                $('#exportForm input[name="status"]').val($('select[name="status"]').val());
                $('#exportForm input[name="postcode"]').val($('#postcodeSelect').val());
                $('#exportForm input[name="area"]').val($('select[name="area"]').val());
            }

            $('select[name="courseType"], select[name="user"], select[name="status"], #postcodeSelect').change(updateExportFormFields);

            $('#exportBtn').click(function(e) {
                e.preventDefault();
                updateExportFormFields();
                $('#exportForm').submit();
            });
        });
    </script>


</body>

</html>