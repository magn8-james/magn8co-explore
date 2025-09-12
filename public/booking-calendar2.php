<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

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
            <p class="loader__label">Booking Calendar</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Booking Calendar");
                    close_breadcrumbs();
                ?>
                <div class="col-12 row">
                    <div id="tables" class="col-8">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#confirmed" tab="tab1" role="tab">
                                    <span class="hidden-sm-up">
                                        <i class="fas fa-clipboard-list"></i>
                                    </span>
                                    <span class="hidden-xs-down">Confirmed Bookings</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#reschedule" id="tab2" role="tab">
                                    <span class="hidden-sm-up">
                                        <i class="fas fa-clipboard-list"></i>
                                    </span>
                                    <span class="hidden-xs-down">Reschedule Bookings</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#pending" id="tab3" role="tab">
                                    <span class="hidden-sm-up">
                                        <i class="fas fa-clipboard-list"></i>
                                    </span>
                                    <span class="hidden-xs-down">Pending Bookings</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#unsent" id="tab4" role="tab">
                                    <span class="hidden-sm-up">
                                        <i class="fas fa-clipboard-list"></i>
                                    </span>
                                    <span class="hidden-xs-down">Unsent Bookings</span>
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane" id="recruiterCheck" role="tabpanel">
                                <!-- <?php include('inc/dpa_recruiter_check.php'); ?> -->
                            </div>
                            <div class="tab-pane" id="enrolSent" role="tabpanel">
                                <!-- <?php include('inc/dpa_enrol_sent.php'); ?> -->
                            </div>
                        </div>
                    </div>
                    <div id="forms" class="col-4">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab2">
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#view" tab="stab1" role="tab">
                                    <span class="hidden-sm-up">
                                        <i class="fas fa-clipboard-list"></i>
                                    </span>
                                    <span class="hidden-xs-down">View Bookings</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#availability" id="stab2" role="tab">
                                    <span class="hidden-sm-up">
                                        <i class="fas fa-clipboard-list"></i>
                                    </span>
                                    <span class="hidden-xs-down">My Availability</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#schedule" id="stab3" role="tab">
                                    <span class="hidden-sm-up">
                                        <i class="fas fa-clipboard-list"></i>
                                    </span>
                                    <span class="hidden-xs-down">Schedule Booking</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#manual" id="stab4" role="tab">
                                    <span class="hidden-sm-up">
                                        <i class="fas fa-clipboard-list"></i>
                                    </span>
                                    <span class="hidden-xs-down">Manual Booking</span>
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane" id="recruiterCheck" role="tabpanel">
                                <!-- <?php include('inc/dpa_recruiter_check.php'); ?> -->
                            </div>
                            <div class="tab-pane" id="enrolSent" role="tabpanel">
                                <!-- <?php include('inc/dpa_enrol_sent.php'); ?> -->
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
</html>