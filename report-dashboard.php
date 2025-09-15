<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

//var_dump($auid);

$access = $scdb->get_row("SELECT access FROM user_levels WHERE ID = " . $aul . ";")->access;
$access = unserialize($access);
$displayAccess = [];
foreach ($access as $feature) {
    $feature->value == 1 ? array_push($displayAccess, $feature->name) : null;
}

$featuresData = $scdb->get_row("SELECT optionValue FROM admin_options WHERE optionName = 'featureTabs'")->optionValue;
$featuresData = unserialize($featuresData);
$displayTabs = [];

foreach ($featuresData as $feature) {
    if (count($feature->tabs) > 0) {
        foreach ($feature->tabs as $tab) {
            $tab->value == 1 ? array_push($displayTabs, $tab->name) : null;
        }
    }
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link rel="stylesheet" href="/dist/css/assessment.css">
<link rel="stylesheet" href="/dist/css/dropify.min.css">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Report Dashboard</p>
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
                        <h2 class="text-themecolor w600"><b>Report Dashboard</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Report Dashboard</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row mt-2">
                    <div class="assessment-nav">
                        <div class="process">
                            <div class="process-item active" id="compliance">Compliance Reports</div>
                            <div class="process-item" id="delivery">Delivery Reports</div>
                            <div class="process-item" id="enrolment">Enrolment Reports</div>
                            <div class="process-item" id="ilr">ILR Reports</div>
                            <div class="process-item" id="finance">Finance Reports</div>
                            <div class="process-item" id="journey">Learner Journey Reports</div>
                            <div class="process-item" id="marketing">Marketing Reports</div>
                            <div class="process-item" id="progressions">Progressions Reports</div>
                            <div class="process-item" id="other">Other Reports</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <table class="table display table-bordered table-striped" id="complianceReports" style="min-width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50%;">Compliance Report</th>
                                                <th style="width: 50%;">Report Type</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // if (in_array("edi-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="edi-report.php"><strong>EDI Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>

                                            <?php
                                            // }
                                            // if (in_array("document-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="document-report.php"><strong>Outstanding Document Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("recruiter-check-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="recruiter-check-report.php"><strong>Compliance Document Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("file-type-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="file-type-report.php"><strong>File Type Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("ncfe-registration-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="export_ncfe_registration_report.php"><strong>NCFE Registration Report</strong></a></td>
                                                <td>Exportable Only</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("numbers-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="numbers-report.php"><strong>Numbers Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("rejection-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="rejection-report.php"><strong>Rejection Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            ?>
                                        </tbody>
                                    </table>
                                    <table class="table display table-bordered table-striped hidden" id="deliveryReports" style="min-width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50%;">Delivery Report</th>
                                                <th style="width: 50%;">Report Type</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><a href="reports/delivery/trainer-performance-report.php"><strong>Trainer Performance Report</strong></a></td>
                                                <td>Digital Only</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table display table-bordered table-striped hidden" id="enrolmentReports" style="min-width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50%;">Enrolment Report</th>
                                                <th style="width: 50%;">Report Type</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // if (in_array("all-status-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="all-status-report.php"><strong>All Status Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("course-schedule-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="course-schedule-report.php"><strong>Course Schedule Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("duplicate-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="duplicate-report.php"><strong>Duplicate Report</strong></a></td>
                                                <td>Digital Only</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("enrolment-rejection-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="enrolment-rejection-report.php"><strong>Enrolment Rejection Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("outstanding-ia-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="outstanding-ia-report.php"><strong>Outstanding IA Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("processing-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="processing-report.php"><strong>Processing Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("recruiter-check-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="recruiter-check-report.php"><strong>Recruiter Check Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("refer-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="refer-report.php"><strong>Refer A Friend Report</strong></a></td>
                                                <td>Digital Only</td>
                                            </tr>
                                            <?php
                                            // }
                                            ?>
                                        </tbody>
                                    </table>
                                    <table class="table display table-bordered table-striped hidden" id="ilrReports" style="min-width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50%;">ILR Report</th>
                                                <th style="width: 50%;">Report Type</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // if (in_array("all-ilr-learners-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="export_all_ilr_learners_report.php"><strong>All ILR Learners Report</strong></a></td>
                                                <td>Exportable Only</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("coding-check-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="export_coding_check_report.php"><strong>Coding Check Report</strong></a></td>
                                                <td>Exportable Only</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("paperwork-tracking-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="paperwork-tracking-report.php"><strong>Paperwork Tracking Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("progression-check-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="export_progression_check_report.php"><strong>Progression Check Report</strong></a></td>
                                                <td>Exportable Only</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("recruitment-comms-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="recruitment-comms-report.php"><strong>Recruitment Comms Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("skills-bootcamps-datasheets-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="export_skills_bootcamps_datasheets_report.php"><strong>Skills Bootcamps Datasheets Report</strong></a></td>
                                                <td>Exportable Only</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("wmca-wraparound-template-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="export_wmca_wraparound_template_report.php"><strong>WMCA Wraparound Support Claim Template Report</strong></a></td>
                                                <td>Exportable Only</td>
                                            </tr>
                                            <?php
                                            // }
                                            ?>
                                        </tbody>
                                    </table>


                                    <table class="table display table-bordered table-striped hidden" id="financeReports" style="min-width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50%;">Finance Reports</th>
                                                <th style="width: 50%;">Report Type</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><a href="monthly-learner-billing-summary.php"><strong>Monthly Billing Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>

                                        </tbody>
                                    </table>

                                    <table class="table display table-bordered table-striped hidden" id="journeyReports" style="min-width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50%;">Learner Journey Report</th>
                                                <th style="width: 50%;">Report Type</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            //if (in_array("absent-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="absent-report.php"><strong>Absent Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            //}
                                            //if (in_array("attendance-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="attendance-report.php"><strong>Attendance Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            //}
                                            //if (in_array("completions-milestone1", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="completions-milestone1.php"><strong>Milestone 1 Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            //}
                                            ?>
                                        </tbody>
                                    </table>
                                    <table class="table display table-bordered table-striped hidden" id="marketingReports" style="min-width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50%;">Marketing Report</th>
                                                <th style="width: 50%;">Report Type</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // if (in_array("all-source-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="all-source-report.php"><strong>All Source Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("course-rag-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="course-rag-report.php"><strong>Course RAG Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            ?>
                                        </tbody>
                                    </table>
                                    <table class="table display table-bordered table-striped hidden" id="progressionsReports" style="min-width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50%;">Progressions Report</th>
                                                <th style="width: 50%;">Report Type</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // if (in_array("final-progression-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="final-progression-report.php"><strong>Claim Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            // }
                                            // if (in_array("progressions-report", $displayTabs)) {
                                            ?>
                                            <tr>
                                                <td><a href="progressions-report.php"><strong>Progressions Report</strong></a></td>
                                                <td>Digital & Exportable</td>
                                            </tr>
                                            <?php
                                            //     }
                                            // }
                                            ?>
                                        </tbody>
                                    </table>
                                    <table class="table display table-bordered table-striped hidden" id="otherReports" style="min-width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50%;">Other Report</th>
                                                <th style="width: 50%;">Report Type</th>
                                            </tr>
                                        </thead>
                                        <tbody>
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
</body>

<script>
    $(document).ready(function() {
        function deactivate() {
            if ($('#compliance').hasClass('active')) {
                $('#compliance').removeClass('active');
                $('#complianceReports').addClass('hidden');
            }
            if ($('#delivery').hasClass('active')) {
                $('#delivery').removeClass('active');
                $('#deliveryReports').addClass('hidden');
            }
            if ($('#enrolment').hasClass('active')) {
                $('#enrolment').removeClass('active');
                $('#enrolmentReports').addClass('hidden');
            }
            if ($('#ilr').hasClass('active')) {
                $('#ilr').removeClass('active');
                $('#ilrReports').addClass('hidden');
            }
            if ($('#journey').hasClass('active')) {
                $('#journey').removeClass('active');
                $('#journeyReports').addClass('hidden');
            }
            if ($('#marketing').hasClass('active')) {
                $('#marketing').removeClass('active');
                $('#marketingReports').addClass('hidden');
            }
            if ($('#progressions').hasClass('active')) {
                $('#progressions').removeClass('active');
                $('#progressionsReports').addClass('hidden');
            }
            if ($('#other').hasClass('active')) {
                $('#other').removeClass('active');
                $('#otherReports').addClass('hidden');
            }
            if ($('#finance').hasClass('active')) {
                $('#finance').removeClass('active');
                $('#financeReports').addClass('hidden');
            }
        }

        $('#compliance').on('click', function() {
            if (!$('#compliance').hasClass('active')) {
                deactivate();
                $('#compliance').addClass('active');
                $('#complianceReports').removeClass('hidden');
            }
        });
        $('#delivery').on('click', function() {
            if (!$('#delivery').hasClass('active')) {
                deactivate();
                $('#delivery').addClass('active');
                $('#deliveryReports').removeClass('hidden');
            }
        });
        $('#enrolment').on('click', function() {
            if (!$('#enrolment').hasClass('active')) {
                deactivate();
                $('#enrolment').addClass('active');
                $('#enrolmentReports').removeClass('hidden');
            }
        });
        $('#ilr').on('click', function() {
            if (!$('#ilr').hasClass('active')) {
                deactivate();
                $('#ilr').addClass('active');
                $('#ilrReports').removeClass('hidden');
            }
        });
        $('#journey').on('click', function() {
            if (!$('#journey').hasClass('active')) {
                deactivate();
                $('#journey').addClass('active');
                $('#journeyReports').removeClass('hidden');
            }
        });
        $('#marketing').on('click', function() {
            if (!$('#marketing').hasClass('active')) {
                deactivate();
                $('#marketing').addClass('active');
                $('#marketingReports').removeClass('hidden');
            }
        });
        $('#finance').on('click', function() {
            if (!$('#finance').hasClass('active')) {
                deactivate();
                $('#finance').addClass('active');
                $('#financeReports').removeClass('hidden');
            }
        });
        $('#progressions').on('click', function() {
            if (!$('#progressions').hasClass('active')) {
                deactivate();
                $('#progressions').addClass('active');
                $('#progressionsReports').removeClass('hidden');
            }
        });
        $('#other').on('click', function() {
            if (!$('#other').hasClass('active')) {
                deactivate();
                $('#other').addClass('active');
                $('#otherReports').removeClass('hidden');
            }
        });
    });
</script>

</html>