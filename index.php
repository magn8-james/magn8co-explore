<?php
include 'load.php';
session_start();
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

if ($aul == 22) {
    header("Location: latest-learners.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tid'])) {
        $_SESSION['tid'] = $_POST['tid'];
        exit();
    }
    if (isset($_POST['dash'])) {
        $_SESSION['dash'] = $_POST['dash'];
        exit();
    }
}

$dash = isset($_SESSION['dash']) ? $_SESSION['dash'] : 'tutor';
$tid = isset($_SESSION['tid']) ? $_SESSION['tid'] : 'All';


get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="dist/css/pages/float-chart.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link rel="stylesheet" href="dist/css/pages/index.css" />
<script type="text/javascript" src="dist/js/pages/highlight.pack.js"></script>
<script>
    hljs.initHighlightingOnLoad();
</script>
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link href="assets/node_modules/typeahead.js-master/dist/typehead-min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/chartist-js/dist/chartist.min.css" rel="stylesheet">
<link href="assets/node_modules/chartist-js/dist/chartist-init.css" rel="stylesheet">
<link href="assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css" rel="stylesheet">
<link href="assets/node_modules/css-chart/css-chart.css" rel="stylesheet">
<link href="dist/css/custom.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Dashboard");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row" style="align-items:flex-end;">
                    <div class="col-12">
                        <div class="card bg-dark rounded">
                            <div class="card-body p-2">
                                <div class="col-12 col-md-2 p-0">
                                    <div class="d-flex align-items-center">
                                        <?php if ($auid == 1001) { ?>
                                            <select class="form-control me-2" id="dashboardSelect" style="min-width:300px;">
                                                <option value="tutor" <?php echo $dash == 'tutor' ? 'selected' : ''; ?>>Tutor Dashboard</option>
                                                <option value="le" <?php echo $dash == 'le' ? 'selected' : ''; ?>>Learner Engagement Dashboard</option>
                                            </select>
                                        <?php } ?>
                                        &nbsp;
                                        <select class="form-control" id="tutorSelect" style="min-width:300px;">
                                            <option value="All">All Tutors</option>
                                            <?php
                                            $users = $scdb->get_results("SELECT userID, firstName, lastName FROM admin_users WHERE active = 1;");
                                            foreach ($users as $user) { ?>
                                                <option value="<?php echo $user->userID; ?>" <?php echo $tid == $user->userID ? 'selected' : ''; ?>>
                                                    <?php echo $user->firstName . " " . $user->lastName; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <script>
                                        $("#tutorSelect").change(function() {
                                            var tidValue = $(this).val();
                                            $.ajax({
                                                type: "POST",
                                                url: "index.php",
                                                data: {
                                                    tid: tidValue
                                                },
                                                success: function(response) {
                                                    window.location.reload();
                                                },
                                                error: function(xhr, status, error) {
                                                    console.error("Error posting tutor selection:", error);
                                                }
                                            });
                                        });

                                        $("#dashboardSelect").change(function() {
                                            var dashValue = $(this).val();
                                            $.ajax({
                                                type: "POST",
                                                url: "index.php",
                                                data: {
                                                    dash: dashValue
                                                },
                                                success: function(response) {
                                                    location.reload();
                                                },
                                                error: function(xhr, status, error) {
                                                    console.error("Error posting dashboard selection:", error);
                                                }
                                            });
                                        });
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                // learners engagement is ID 32
                $departments = $scdb->get_row("SELECT departments WHERE userID = '" . $auid . "'")->departments;
                //if (!in_array('32', unserialize($departments))) { 
                if ($dash == 'tutor') {
                    include 'dashboards/tutor_dashboard.php';
                } elseif ($dash == 'le') {
                    include 'dashboards/le_dashboard.php';
                } ?>
            </div>
        </div>
        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- End Wrapper -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- All Jquery -->
        <!-- ============================================================== -->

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
        <script src="assets/node_modules/typeahead.js-master/dist/typeahead.bundle.min.js"></script>
        <script src="assets/node_modules/typeahead.js-master/typeahead.init.js"></script>
        <script src="dist/js/jquery.maskedinput.js"></script>
        <script type="text/javascript" src="dist/js/pages/gauge.js"></script>
        <script>
            jQuery(function($) {
                $("#date_mask").mask("99-99-9999", {
                    placeholder: "dd-mm-yyyy"
                });
                $("#date_mask_2").mask("99-99-9999", {
                    placeholder: "dd-mm-yyyy"
                });
            });
        </script>
        <script>
            function onReady(callback) {
                var intervalID = window.setInterval(checkReady, 500);

                function checkReady() {
                    if (document.getElementsByTagName('body')[0] !== undefined) {
                        window.clearInterval(intervalID);
                        callback.call(this);
                    }
                }
            }

            function show(id, value) {
                document.getElementById(id).style.display = value ? 'block' : 'none';
            }

            onReady(function() {
                show('page', true);
                show('loading', false);
            });
        </script>
        <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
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
        <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
        <script>
            $(function() {
                $('.example').DataTable({
                    "order": [
                        [2, 'asc']
                    ],
                    "displayLength": 25,
                });
            });
        </script>
        <!-- ============================================================== -->
        <script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
        <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
        <script src="assets/node_modules/sparkline/jquery.sparkline.min.js"></script>
        <script src="assets/node_modules/gauge/gauge.min.js"></script>

        <script>
            new Chart(document.getElementById("chartNoCourse"), {
                "type": "doughnut",
                "data": {
                    "datasets": [{
                        "data": [
                            <?php echo $noCoursePercent; ?>, <?php echo 100 - $noCoursePercent; ?>
                        ],
                        "backgroundColor": [
                            "#FFFFFF", "#FFFFFF55"
                        ],
                        "borderJoinStyle": "bevel"
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutoutPercentage: 90,
                    segmentShowStroke: false,
                    events: [],
                    elements: {
                        arc: {
                            roundCorners: 0,
                            borderWidth: 0
                        },
                        center: {
                            maxText: "100%",
                            text: `65%`,
                            fontColor: "#FFFFFF",
                            fontFamily: "Roboto",
                            fontStyle: "normal",
                            minFontSize: 20,
                            maxFontSize: 90
                        }
                    }
                }
            });
        </script>

        <script>
            new Chart(document.getElementById("chartNoLogin"), {
                "type": "doughnut",
                "data": {
                    "datasets": [{
                        "data": [
                            <?php echo $noLoginPercent; ?>, <?php echo 100 - $noLoginPercent; ?>
                        ],
                        "backgroundColor": [
                            "#FFFFFF", "#FFFFFF55"
                        ],
                        "borderJoinStyle": "bevel"
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutoutPercentage: 90,
                    segmentShowStroke: false,
                    events: [],
                    elements: {
                        arc: {
                            roundCorners: 0,
                            borderWidth: 0
                        },
                        center: {
                            maxText: "100%",
                            text: "11%",
                            fontColor: "#FFFFFF",
                            fontFamily: "Roboto",
                            fontStyle: "normal",
                            minFontSize: 20,
                            maxFontSize: 90
                        }
                    }
                }
            });
        </script>

        <script>
            new Chart(document.getElementById("chartOverdue"), {
                "type": "doughnut",
                "data": {
                    "datasets": [{
                        "data": [
                            <?php echo $overduePercent; ?>, <?php echo 100 - $overduePercent; ?>
                        ],
                        "backgroundColor": [
                            "#FFFFFF", "#FFFFFF55"
                        ],
                        "borderJoinStyle": "bevel"
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutoutPercentage: 90,
                    segmentShowStroke: false,
                    events: [],
                    elements: {
                        arc: {
                            roundCorners: 0,
                            borderWidth: 0
                        },
                        center: {
                            maxText: "100%",
                            text: `65%`,
                            fontColor: "#FFFFFF",
                            fontFamily: "Roboto",
                            fontStyle: "normal",
                            minFontSize: 20,
                            maxFontSize: 90
                        }
                    }
                }
            });
        </script>

        <script>
            new Chart(document.getElementById("chartUnmarked"), {
                "type": "doughnut",
                "data": {
                    "datasets": [{
                        "data": [
                            <?php echo $unmarkedPercent; ?>, <?php echo 100 - $unmarkedPercent; ?>
                        ],
                        "backgroundColor": [
                            "#FFFFFF", "#FFFFFF55"
                        ],
                        "borderJoinStyle": "bevel"
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutoutPercentage: 90,
                    segmentShowStroke: false,
                    events: [],
                    elements: {
                        arc: {
                            roundCorners: 0,
                            borderWidth: 0
                        },
                        center: {
                            maxText: "100%",
                            text: `65%`,
                            fontColor: "#FFFFFF",
                            fontFamily: "Roboto",
                            fontStyle: "normal",
                            minFontSize: 20,
                            maxFontSize: 90
                        }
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