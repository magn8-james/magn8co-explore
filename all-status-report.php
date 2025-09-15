<?php
include 'load.php';

// Function to fetch form details
$selectedType = isset($_POST['courseType']) ? $_POST['courseType'] : (isset($_GET['courseType']) ? $_GET['courseType'] : 'all');
$selectedUser = isset($_POST['user']) ? $_POST['user'] : (isset($_GET['user']) ? $_GET['user'] : $auid);
$selectedStatus = isset($_POST['status']) ? $_POST['status'] : (isset($_GET['status']) ? $_GET['status'] : 'all');
$selectedPostcode = isset($_POST['postcode']) ? $_POST['postcode'] : (isset($_GET['postcode']) ? $_GET['postcode'] : '');
$selectedArea = isset($_POST['area']) ? $_POST['area'] : (isset($_GET['area']) ? $_GET['area'] : 'all');
$selectedSource = isset($_POST['source']) ? $_POST['source'] : (isset($_GET['source']) ? $_GET['source'] : 'all');


$resourceIDs = $scdb->get_col("SELECT DISTINCT(resourceID) FROM leads WHERE resourceID != 0;");

if ($selectedType != "all" && $selectedType != "na") {
    $whereType = " AND l.courseChosen = '" . $selectedType . "'";
} else if ($selectedType == "na") {
    $whereType = " AND l.courseChosen IS NULL";
} else {
    $whereType = "";
}

if ($selectedUser == $auid && !in_array($auid, $resourceIDs))
{
    $selectedUser = 'all';
}

if ($selectedUser != 'all' && $selectedUser != 'na') {
    $whereUser = " AND l.resourceID = '" . intval($selectedUser) . "'";
} else if ($selectedUser == 'na') {
    $whereUser = " AND l.resourceID = 0";
} else {
    $whereUser = "";
}

if ($aul == 17) {
    $whereUploader = " AND uploaderID = '" . $auid . "'";
} else {
    $whereUploader = "";
}

if ($selectedArea != "all" && $selectedArea != "na") {
    $whereArea = " AND l.learnerLocation = '" . $scdb->escape($selectedArea) . "'";
} else if ($selectedArea == "na") {
    $whereArea = " AND l.learnerLocation IS NULL";
} else {
    $whereArea = "";
}

$wherePostcode = '';
if (!empty($selectedPostcode)) {
    if ($selectedPostcode == 'no_postcode') {
        $wherePostcode = " AND (l.postcode IS NULL OR l.postcode = '')";
    } else {
        $selectedPostcodeNormalized = strtoupper(str_replace(' ', '', $selectedPostcode));
        $selectedPostcodeEscaped = $scdb->escape($selectedPostcodeNormalized);

        if (substr($selectedPostcodeEscaped, -4) === '*NUM') {
            $postcodePrefix = substr($selectedPostcodeEscaped, 0, -4);
            $wherePostcode = " AND REPLACE(UPPER(l.postcode), ' ', '') REGEXP '^" . $postcodePrefix . "[0-9]'";
        } elseif (substr($selectedPostcodeEscaped, -1) === '*') {
            $postcodePrefix = substr($selectedPostcodeEscaped, 0, -1);
            $wherePostcode = " AND REPLACE(UPPER(l.postcode), ' ', '') LIKE '" . $postcodePrefix . "%'";
        } else {
            $wherePostcode = " AND REPLACE(UPPER(l.postcode), ' ', '') = '" . $selectedPostcodeEscaped . "'";
        }
    }
}

if ($aul != 18) {
    if (($selectedSource != 'all') && ($selectedSource != 'na')) {
        $whereSource = "AND l.sourceID = '" . $selectedSource . "'";
    } else if ($selectedSource == 'na') {
        $whereSource = " AND (l.sourceID IS NULL OR l.sourceID = 0)";
    } else {
        $whereSource = "";
    }
} else {
    $whereSource = " AND l.sourceID = 34";
}

$statusParts = explode('_', $selectedStatus);
if ($selectedStatus != "all" && $selectedStatus != "contacted") {
    if ($statusParts[0] == 'learner')
    {
        $whereStatus = " WHERE cd.ID = '" . $statusParts[1] . "' AND cd.Source = 'Learner'";
    }
    else
    {
        $whereStatus = " WHERE cd.ID = '" . $statusParts[1] . "' AND cd.Source = 'Learner Course'";
    }
} else if ($selectedStatus == "contacted") {
    $whereStatus = " WHERE cd.ID IN (63, 64, 65, 66, 67) AND cd.Source = 'Learner'";
} else {
    $whereStatus = "";
}

$conditions = $whereType . $whereUser . $whereUploader . $whereArea . $wherePostcode . $whereSource;

$baseQueryParams = array(
    'courseType' => $selectedType,
    'user' => $selectedUser,
    'status' => $selectedStatus,
    'postcode' => $selectedPostcode,
    'area' => $selectedArea,
    'source' => $selectedSource
);

$aul = isset($aul) ? $aul : null;

$statusIDs = [];
$userDepts = unserialize($scdb->get_var("SELECT departments FROM admin_users WHERE userID = '" . $auid . "';"));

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

                <form method="POST" class="row align-items-end">
                    <div class="col-12 col-md-3 mb-3">
                        <h4 class="mt-3">Choose Area</h4>
                        <select class="form-control" name="area">
                            <option value="all" <?php echo $selectedArea == "all" ? "selected" : null; ?>>All Areas
                            </option>
                            <option value="na" <?php echo $selectedArea == "na" ? "selected" : null; ?>>Not Provided
                            </option>
                            <?php
                            $areas = $scdb->get_col("SELECT DISTINCT(learnerLocation) FROM leads WHERE gravityFormLead = 1 AND learnerLocation != '';");
                            foreach ($areas as $area) {
                            ?>
                                <option value="<?php echo $area; ?>" <?php echo $selectedArea == $area ? "selected" : null; ?>>
                                    <?php echo $area; ?>
                                </option>
                            <?php
                            }
                            ?>
                            <option value="North East Midlands" <?php echo $cus['l.learnerLocation'] == 'North East Midlands' ? 'selected' : null; ?>>North East Midlands</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <h4 class="mt-3">Postcode</h4>
                        <select id="postcodeSelect" name="postcode" class="form-control">
                            <option value=""></option>
                            <option value="no_postcode" <?php echo $selectedPostcode == "no_postcode" ? "selected" : null; ?>>No Postcode</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <h4 class="mt-3">Choose Course Type</h4>
                        <select class="form-control" name="courseType">
                            <option value="all" <?php echo $selectedType == "all" ? "selected" : null; ?>>All Types</option>
                            <option value="na" <?php echo $selectedType == "na" ? "selected" : null; ?>>Not Provided</option>
                            <?php
                                $types = $scdb->get_col("SELECT DISTINCT(courseChosen) FROM leads");
                                foreach ($types as $type) {
                                    $displayName = $scdb->get_var("SELECT name FROM course_interests WHERE ID = '" . $type . "';");
                                    if ($displayName != "" && $displayName != NULL) {
                            ?>
                                        <option value="<?php echo $type; ?>" <?php echo $selectedType == $type ? "selected" : null; ?>>
                                            <?php echo $displayName; ?>
                                        </option>
                            <?php
                                    }
                                }
                            ?>
                            <option value="684" <?php echo $cus['l.courseChosen'] == '684' ? 'selected' : null; ?>>L2 Certificate in Cyber Security</option>
                            <option value="685" <?php echo $cus['l.courseChosen'] == '685' ? 'selected' : null; ?>>L2 Certificate in Understanding Coding</option>
                            <option value="686" <?php echo $cus['l.courseChosen'] == '686' ? 'selected' : null; ?>>L2 Certificate in Digital Skills for Work</option>
                            <option value="687" <?php echo $cus['l.courseChosen'] == '687' ? 'selected' : null; ?>>L2 Certificate in Data</option>
                            <option value="688" <?php echo $cus['l.courseChosen'] == '688' ? 'selected' : null; ?>>L3 Certificate in Data</option>
                            <option value="689" <?php echo $cus['l.courseChosen'] == '689' ? 'selected' : null; ?>>Business Data Analytics</option>
                            <option value="690" <?php echo $cus['l.courseChosen'] == '690' ? 'selected' : null; ?>>Infrastructure Technician</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <h4 class="mt-3">Learner Owner</h4>
                        <select class="form-control" name="user">
                            <option value="all" <?php echo $selectedUser == "all" ? "selected" : null; ?>>All Learner
                                Owners</option>
                            <option value="na" <?php echo $selectedUser == "na" ? "selected" : null; ?>>Not Provided
                            </option>
                            <?php
                            foreach ($resourceIDs as $resourceID) {
                                $user = $scdb->get_row("SELECT userID, firstName, lastName, departments FROM admin_users WHERE userID = '" . $resourceID . "';");
                                $depts = unserialize($user->departments);
                                $depts = is_array($depts) ? $depts : [];
                                if (in_array(27, $depts)) {
                            ?>
                                    <option value="<?php echo $user->userID; ?>" <?php echo $selectedUser == $user->userID ? "selected" : null; ?>>
                                        <?php echo $user->firstName . " " . $user->lastName; ?>
                                    </option>
                            <?php
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <h4 class="mt-3">Status</h4>
                        <select class="form-control" name="status">
                            <option value="all" <?php echo $selectedStatus == "all" ? "selected" : null; ?>>All Statuses</option>
                            <option value="contacted" <?php echo $selectedStatus == "contacted" ? "selected" : null; ?>>Contacted</option>
                            <optgroup label="Learner Statuses">
                                <?php
                                    $statuses = $scdb->get_results("SELECT * FROM status WHERE active = 1 ORDER BY status ASC;");
                                    foreach ($statuses as $status) 
                                    {
                                ?>
                                        <option value="learner_<?php echo $status->ID; ?>" <?php echo ($statusParts[0] == 'learner') && ($statusParts[1] == $status->ID) ? "selected" : null; ?>> <?php echo $status->status; ?></option>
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
                                        <option value="course_<?php echo $status->ID; ?>" <?php echo ($statusParts[0] == 'course') && ($statusParts[1] == $status->ID) ? "selected" : null; ?>> <?php echo $status->status; ?></option>
                                <?php
                                    }
                                ?>
                            </optgroup>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <h4 class="mt-3">Sources</h4>
                        <select class="form-control" name="source">
                            <option value="all" <?php echo $selectedSource == "all" ? "selected" : null; ?>>All Sources
                            </option>
                            <option value="na" <?php echo $selectedSource == "na" ? "selected" : null; ?>>Not Provided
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
                    <div class="col-12 col-md-3 mb-3">
                        <h4 class="mt-3">Choose Course Cohort</h4>
                        <select class="form-control" name="cohort">
                            <option value="all" <?php echo $selectedCohort == "all" ? "selected" : null; ?>>All Cohorts
                            </option>
                            <?php
                            $cohort_options = $scdb->get_results("SELECT ID, cohortNumber FROM course_cohorts WHERE courseID = '" . $selectedCourse . "' AND active = 1 ORDER BY cohortNumber ASC");
                            foreach ($cohort_options as $cohort_option) {
                            ?>
                                <option value="<?php echo $cohort_option->ID; ?>" <?php echo $selectedCohort == $cohort_option->ID ? "selected" : null; ?>>
                                    <?php echo stripslashes($cohort_option->cohortNumber); ?>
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
                                                <th>Status Type</th>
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
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td><strong>Total</strong></td>
                                                <td></td>
                                                <td id="total-cases" style="text-align:center;background:#97c66c;color:white;">
                                                    <!-- Total cases will be inserted dynamically -->
                                                </td>
                                                <td colspan="6"></td> <!-- Empty cells to match table structure -->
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

            function updateExportFormFields() {
                $('#exportForm input[name="courseType"]').val($('select[name="courseType"]').val());
                $('#exportForm input[name="user"]').val($('select[name="user"]').val());
                $('#exportForm input[name="status"]').val($('select[name="status"]').val());
                $('#exportForm input[name="postcode"]').val($('#postcodeSelect').val());
                $('#exportForm input[name="area"]').val($('select[name="area"]').val());
                $('#exportForm input[name="source"]').val($('select[name="source"]').val());
            }

            $('select[name="courseType"], select[name="user"], select[name="status"], select[name="source"], #postcodeSelect').change(updateExportFormFields);

            $('#exportBtn').click(function(e) {
                e.preventDefault();
                updateExportFormFields();
                $('#exportForm').submit();
            });
        });

        $(document).ready(function() {
            const conditions = <?php echo json_encode($conditions); ?>;
            const whereStatus = <?php echo json_encode($whereStatus); ?>;
            const baseQueryParams = <?php echo json_encode($baseQueryParams); ?>;

            function generateLearnerUrl(baseParams, row, extraParams = {}) {
                // Clone the base params to avoid modifying the original object
                let updatedParams = { ...baseParams };

                if (row.ID == 0)
                {
                    updatedParams['s'] = 'contacted';
                }
                else
                {
                    updatedParams['s'] = row.ID;
                }

                // Set the 'ss' parameter based on the row's source
                switch (row.source) {
                    case 'Manual':
                        updatedParams['ss'] = 'm';
                        break;
                    case 'Learner':
                        updatedParams['ss'] = 'l';
                        break;
                    case 'Learner Course':
                        updatedParams['ss'] = 'lc';
                        break;
                    default:
                        updatedParams['ss'] = ''; // Default or handle unknown sources
                }

                // Add any additional dynamic parameters (e.g., day)
                updatedParams = { ...updatedParams, ...extraParams };

                // Convert the params to a query string
                return `view-learners.php?${$.param(updatedParams)}`;
            }

            $('#example').DataTable({
                "serverSide": true,
                "processing": true,
                "ajax": {
                    "url": "all_status_report_data.php",
                    "type": "POST",
                    "data": function(d)
                        {
                            d.conditions = conditions;
                            d.whereStatus = "";
                            d.searchValue = $('#example_filter input').val(); // Grab the search value dynamically
                        }
                },
                "columns": [{
                        "data": "status"
                    },
                    {
                        "data": "type",
                        "render": function(data, type, row)
                        {
                            if (row.source == 'Manual' || row.source == 'Learner')
                            {
                                return "Learner";
                            }
                            else
                            {
                                return "Learner Course";
                            }

                        }
                    },
                    {
                        "data": "cases",
                        "createdCell": function(td, cellData, row, rowIndex, colIndex) {
                            // Apply styles directly to the <td> element
                            $(td).css({
                                "text-align": "center",
                                "background": "#97c66c",
                                "color": "white"
                            });
                            
                            // Add the link inside the <td>
                            const url = generateLearnerUrl(baseQueryParams, row);
                            $(td).html(`<a href="${url}" style="color: white; text-decoration: none;">${row.cases}</a>`);
                            console.log(row.cases);
                        }
                    },
                    {
                        "data": "day1",
                        "createdCell": function(td, cellData, row, rowIndex, colIndex) {
                            // Apply styles directly to the <td> element
                            $(td).css({
                                "text-align": "center"
                            });
                            
                            // Add the link inside the <td>
                            const url = generateLearnerUrl(baseQueryParams, row, { d:1 });
                            $(td).html(`<a href="${url}">${row.day1}</a>`);
                        }
                    },
                    {
                        "data": "day2",
                        "createdCell": function(td, cellData, row, rowIndex, colIndex) {
                            // Apply styles directly to the <td> element
                            $(td).css({
                                "text-align": "center"
                            });
                            
                            // Add the link inside the <td>
                            const url = generateLearnerUrl(baseQueryParams, row, { d:2 });
                            $(td).html(`<a href="${url}">${row.day2}</a>`);
                        }
                    },
                    {
                        "data": "day8",
                        "createdCell": function(td, cellData, row, rowIndex, colIndex) {
                            // Apply styles directly to the <td> element
                            $(td).css({
                                "text-align": "center"
                            });
                            
                            // Add the link inside the <td>
                            const url = generateLearnerUrl(baseQueryParams, row, { d:8 });
                            $(td).html(`<a href="${url}">${row.day8}</a>`);
                        }
                    },
                    {
                        "data": "day15",
                        "createdCell": function(td, cellData, row, rowIndex, colIndex) {
                            // Apply styles directly to the <td> element
                            $(td).css({
                                "text-align": "center"
                            });
                            
                            // Add the link inside the <td>
                            const url = generateLearnerUrl(baseQueryParams, row, { d:15 });
                            $(td).html(`<a href="${url}">${row.day15}</a>`);
                        }
                    },
                    {
                        "data": "day22",
                        "createdCell": function(td, cellData, row, rowIndex, colIndex) {
                            // Apply styles directly to the <td> element
                            $(td).css({
                                "text-align": "center"
                            });
                            
                            // Add the link inside the <td>
                            const url = generateLearnerUrl(baseQueryParams, row, { d:22 });
                            $(td).html(`<a href="${url}">${row.day22}</a>`);
                        }
                    },
                    {
                        "data": "day29",
                        "createdCell": function(td, cellData, row, rowIndex, colIndex) {
                            // Apply styles directly to the <td> element
                            $(td).css({
                                "text-align": "center"
                            });
                            
                            // Add the link inside the <td>
                            const url = generateLearnerUrl(baseQueryParams, row, { d:29 });
                            $(td).html(`<a href="${url}">${row.day29}</a>`);
                        }
                    }
                ],
                "footerCallback": function(row, data, start, end, display) {
                    // Sum the "cases" column
                    let totalCases = 0;
                    
                    // Loop through the data to calculate the total sum for the "cases" column
                    data.forEach(function(row) {
                        totalCases += parseInt(row.cases, 10) || 0;  // Make sure to handle non-numeric values (e.g., null)
                    });

                    // Update the footer with the total cases
                    $('#total-cases').html(`<strong>${totalCases}</strong>`);
                },
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 100
            });
        });
    </script>


</body>

</html>