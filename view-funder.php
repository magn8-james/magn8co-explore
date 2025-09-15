<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$fid = getFID();
$fun = getFunder();

$base_directory = 'uploads/funders/' . getFID();

$child = $_GET['dir'] ?? '';
$dirWithBase = $base_directory . "/" . (urldecode($child)) . "/";
$dirWithoutBase = urldecode($child) . "/";

if ($fun['sofCode'] == 998) {
    $funderName = $fun['sofName'];
} else {
    $sof = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF WHERE code = '" . $fun['sofCode'] . "'", ARRAY_A)[0];
    $funderName = $sof['fe_display'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $newDir = $_POST['create_dir']) {
    mkdir($dirWithBase . $newDir, 0777, true);
    //redirect("?dir={$dirWithBase}{$newDir}");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_FILES['fileToUpload']['size'] > 0) {
    $pathInfo = pathinfo($_FILES['fileToUpload']['name']);

    $file_name = $_POST['file_name'] ?: str_replace(".$pathInfo[extension]", "", $pathInfo['basename']);
    $new_file_name = $file_name . "-" . time() . "." . $pathInfo['extension'];

    if (!file_exists($dirWithBase)) {
        mkdir($dirWithBase, 0777, true);
    }

    move_uploaded_file(
        $_FILES["fileToUpload"]["tmp_name"],
        $dirWithBase . $new_file_name
    );

    //$inserted = $scdb->insert('learner_docs',['leadID' => $cus['ID'], 'docName' => $filename_use, 'displayName' => $doc_title, 'agentID' => $auid]);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $dir = $_POST['delete_item']) {

    $it = new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS);
    $files = new RecursiveIteratorIterator(
        $it,
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($files as $file) {
        if ($file->isDir()) {
            rmdir($file->getRealPath());
        } else {
            unlink($file->getRealPath());
        }
    }
    rmdir($dir);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['assign_subcategory'])) {
    $fid = $_POST['fid'];
    $subCategory = $_POST['subCategory'];
    $amount = $_POST['amount'];
    $date = date('Y-m-d'); // Get the current date in the correct format

    // Check if the sub-category has already been assigned
    $existingAssignment = $scdb->get_var("SELECT COUNT(*) FROM funding_categories WHERE fid = '$fid' AND catID = '$subCategory'");
    if ($existingAssignment > 0) {
        // Sub-category already assigned, redirect with error message
        header("Location: view-funder.php?fid=$fid&error=Sub-category already assigned");
        exit;
    }

    // Insert into funding_categories
    $query = "INSERT INTO funding_categories (fid, date, catID, value) VALUES ('$fid', '$date', '$subCategory', '$amount')";
    $scdb->query($query);

    // Redirect back with a success message
    header("Location: view-funder.php?fid=$fid&success=1");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_subcategory'])) {
    $fid = $_POST['edit_fid'];
    $subCategoryId = $_POST['edit_sub_category_id'];
    $newAmount = $_POST['edit_amount'];

    // Update the funding_categories table
    $query = "UPDATE funding_categories SET value = '$newAmount' WHERE ID = '$subCategoryId' AND fid = '$fid'";
    $scdb->query($query);

    // Redirect back with a success message
    header("Location: view-funder.php?fid=$fid&success=1");
    exit;
}
if (isset($_POST['delete_subcategory'])) {
    $deleteSubCategoryId = $_POST['delete_sub_category_id'];
    $deleteAssignedValue = $_POST['delete_assigned_value'];
    $reassignSubCategoryId = $_POST['reassign_sub_category'];
    $fid = $_POST['delete_fid'];

    // Reassign the value to another sub-category if selected
    if (!empty($reassignSubCategoryId)) {
        $scdb->query("UPDATE funding_categories SET value = value + $deleteAssignedValue WHERE catID = $reassignSubCategoryId AND fid = $fid");
    }

    // Delete the sub-category
    $scdb->query("DELETE FROM funding_categories WHERE ID = $deleteSubCategoryId");

    // Redirect or refresh the page to see changes
    echo "<meta http-equiv='refresh' content='0'>";
}

$topups = $scdb->get_results("SELECT * FROM funding_topups WHERE funderID = $fid");
$total_topups = 0;
if ($topups) {
    foreach ($topups as $topup) {
        $total_topups += $topup->topup_value;
    }
}
$total_contract_value = $fun['contract_value'] + $total_topups;

$tot_leads = 426;
$current_per = 37.76;
$ave_daily_leads = 59;
$increase_per = 23.79;
$projected_leads = 1287;
$proj_per = 87.89;

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<script>
    $(document).ready(function() {
        $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
            localStorage.setItem('activeTab', $(e.target).attr('href'));
        });
        var activeTab = localStorage.getItem('activeTab');
        if (activeTab) {
            $('#myTab a[href="' + activeTab + '"]').tab('show');
        }
    });
</script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Funder</p>
        </div>
    </div> -->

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
                        <h2 class="text-themecolor w600"><b><?php echo $fun['sofCode'] . " - " . $fun['sofName']; ?></b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="funders.php">Funders</a></li>
                                <li class="breadcrumb-item active">Learner View</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->

                <div class="row">
                    <div class="col-12 col-md-12">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item"> <a class="nav-link <?php echo isset($_GET['dir']) ? '' : 'active'; ?>" data-toggle="tab" href="#overview" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Funder Overview</span></a></li>
                            <li class="nav-item"> <a class="nav-link <?php echo isset($_GET['dir']) ? 'active' : ''; ?>" data-toggle="tab" href="#file-manager" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">File Manager</span></a></li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#eoi" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Funder Dashboard</span></a></li>

                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane <?php echo isset($_GET['dir']) ? '' : 'active'; ?>" id="overview" role="tabpanel">
                                <?php include('inc/funder_overview.php'); ?>
                            </div>

                            <div class="tab-pane <?php echo isset($_GET['dir']) ? 'active' : ''; ?>" id="file-manager" role="tabpanel">
                                <?php include('inc/file-manager.php'); ?>
                            </div>

                            <div class="tab-pane" id="eoi" role="tabpanel">
                                <?php include('inc/funder_dashboard.php'); ?>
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
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

    <script>
        $(function() {
            // For select 2
            $(".select2").select2();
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
    </script>
    <script>
        $(function() {
            $('#examples').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
    <script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
    <script src="assets/node_modules/sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/node_modules/gauge/gauge.min.js"></script>

    <script>
        new Chart(document.getElementById("chart2"), {
            "type": "bar",
            "data": {
                "labels": [<?php echo $sls; ?>],
                "datasets": [{
                    "label": "Number of Appointments per Source",
                    "data": [<?php echo $lnum; ?>],
                    "fill": false,
                    "backgroundColor": [<?php echo $lcol; ?>],
                    "borderColor": [<?php echo $lcol; ?>],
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

    <script>
        new Chart(document.getElementById("business"), {
            "type": "bar",
            "data": {
                "labels": [<?php echo $business; ?>],
                "datasets": [{
                    "label": "Revenue by Area (£)",
                    "data": [<?php echo $buscnt; ?>],
                    "fill": false,
                    "backgroundColor": [<?php echo $buscol; ?>],
                    "borderColor": [<?php echo $buscol; ?>],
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
                            stepSize: 5000,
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

    <script>
        new Chart(document.getElementById("bookedby"), {
            "type": "bar",
            "data": {
                "labels": [<?php echo $bbu; ?>],
                "datasets": [{
                    "label": "Number of Appointments per User",
                    "data": [<?php echo $bbnum; ?>],
                    "fill": false,
                    "backgroundColor": [<?php echo $bbcol; ?>],
                    "borderColor": [<?php echo $bbcol; ?>],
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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Doughnut chart
            new Chart(document.getElementById("ewByStatus"), {
                type: "doughnut",
                data: {
                    labels: [<?php echo $canr; ?>],
                    datasets: [{
                        data: [<?php echo $cancnt; ?>],
                        backgroundColor: [<?php echo $cancol; ?>],
                        borderColor: "transparent"
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutoutPercentage: 65,
                    legend: {
                        display: true,
                        position: "right",
                    }
                }
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Doughnut chart
            new Chart(document.getElementById("funding"), {
                type: "doughnut",
                data: {
                    labels: [<?php echo $funding; ?>],
                    datasets: [{
                        data: [<?php echo $funcnt; ?>],
                        backgroundColor: [<?php echo $funcol; ?>],
                        borderColor: "transparent"
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutoutPercentage: 65,
                    legend: {
                        display: true,
                        position: "right",
                    }
                }
            });
        });
    </script>

    <script>
        $(function() {
            "use strict";
            // ============================================================== 
            // Foo1 total visit
            // ============================================================== 
            var opts = {
                angle: 0, // The span of the gauge arc
                lineWidth: 0.42, // The line thickness
                radiusScale: 1, // Relative radius
                pointer: {
                    length: 0.64, // // Relative to gauge radius
                    strokeWidth: 0.04, // The thickness
                    color: '#000000' // Fill color
                },
                limitMax: false, // If false, the max value of the gauge will be updated if value surpass max
                limitMin: false, // If true, the min value of the gauge will be fixed unless you set it manually
                colorStart: '#009efb', // Colors
                colorStop: '#009efb', // just experiment with them
                strokeColor: '#E0E0E0', // to see which ones work best for you
                generateGradient: true,
                highDpiSupport: true // High resolution support
            };
            var target = document.getElementById('totalleads'); // your canvas element
            var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
            gauge.maxValue = 100; // set max gauge value
            gauge.setMinValue(0); // Prefer setter over gauge.minValue = 0
            gauge.animationSpeed = 45; // set animation speed (32 is default value)
            gauge.set(<?php echo $current_per; ?>); // set actual value 
            // ============================================================== 
            // Foo1 total visit
            // ============================================================== 
            var opts = {
                angle: 0, // The span of the gauge arc
                lineWidth: 0.42, // The line thickness
                radiusScale: 1, // Relative radius
                pointer: {
                    length: 0.64, // // Relative to gauge radius
                    strokeWidth: 0.04, // The thickness
                    color: '#000000' // Fill color
                },
                limitMax: false, // If false, the max value of the gauge will be updated if value surpass max
                limitMin: false, // If true, the min value of the gauge will be fixed unless you set it manually
                colorStart: '#7460ee', // Colors
                colorStop: '#7460ee', // just experiment with them
                strokeColor: '#E0E0E0', // to see which ones work best for you
                generateGradient: true,
                highDpiSupport: true // High resolution support
            };
            var target = document.getElementById('adleads'); // your canvas element
            var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
            gauge.maxValue = 100; // set max gauge value
            gauge.setMinValue(0); // Prefer setter over gauge.minValue = 0
            gauge.animationSpeed = 45; // set animation speed (32 is default value)
            gauge.set(<?php echo $increase_per; ?>); // set actual value 
            // ============================================================== 
            // Foo1 total visit
            // ============================================================== 
            var opts = {
                angle: 0, // The span of the gauge arc
                lineWidth: 0.42, // The line thickness
                radiusScale: 1, // Relative radius
                pointer: {
                    length: 0.64, // // Relative to gauge radius
                    strokeWidth: 0.04, // The thickness
                    color: '#000000' // Fill color
                },
                limitMax: false, // If false, the max value of the gauge will be updated if value surpass max
                limitMin: false, // If true, the min value of the gauge will be fixed unless you set it manually
                colorStart: '#f62d51', // Colors
                colorStop: '#f62d51', // just experiment with them
                strokeColor: '#E0E0E0', // to see which ones work best for you
                generateGradient: true,
                highDpiSupport: true // High resolution support
            };
            var target = document.getElementById('projectedleads'); // your canvas element
            var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
            gauge.maxValue = 100; // set max gauge value
            gauge.setMinValue(0); // Prefer setter over gauge.minValue = 0
            gauge.animationSpeed = 45; // set animation speed (32 is default value)
            gauge.set(<?php echo $proj_per; ?>); // set actual value 

        });
    </script>
</body>

</html>