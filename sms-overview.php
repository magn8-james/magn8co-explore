<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="dist/css/custom.css" rel="stylesheet" type="text/css" />

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <script>
        $(document).ready(function() {
            $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
                localStorage.setItem('activeTab', $(e.target).attr('href'));
            });
            let found = false;
            console.log(Array.from(document.getElementById("myTab").getElementsByTagName('li')));
            Array.from(document.getElementById("myTab").getElementsByTagName('li')).forEach((element) => {
                console.log("#" + element.getElementsByTagName('a')[0].href.split("#")[1]);
                console.log(localStorage.getItem("activeTab"));
                if ("#" + element.getElementsByTagName('a')[0].href.split("#")[1] == localStorage.getItem("activeTab")) {
                    $('#myTab a[href="#' + element.getElementsByTagName('a')[0].href.split("#")[1] + '"]').tab('show');
                    found = true;
                }
            });
            if (!found) {
                var activeTab = document.getElementById("myTab").getElementsByTagName('li')[0].getElementsByTagName('a')[0];
                if (activeTab) {
                    $('#myTab a[href="#' + activeTab.href.split("#")[1] + '"]').tab('show');
                }
            }
        });
    </script>
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">SMS Overview</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "SMS Overview");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-12 col-md-12">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#campaigns" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Past Campaigns</span></a></li>
                        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#templates" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Templates</span></a></li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#transactional" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Transactional Queue</span></a></li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#bulk" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Bulk Queue</span></a></li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#lists" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Contact Lists</span></a></li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#blocklist" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Blocklist</span></a></li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#optout" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Opt Out List</span></a></li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#dead" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Dead List</span></a></li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane" id="campaigns" role="tabpanel">
                                <?php include('inc/sms-campaign-list.php'); ?>
                            </div>
                            <div class="tab-pane" id="templates" role="tabpanel">
                                <?php include('inc/sms-template-list.php'); ?>
                            </div>
                            <div class="tab-pane" id="transactional" role="tabpanel">
                                <?php include('inc/sms-transactional-queue.php'); ?>
                            </div>
                            <div class="tab-pane" id="bulk" role="tabpanel">
                                <?php include('inc/sms-bulk-queue.php'); ?>
                            </div>
                            <div class="tab-pane" id="lists" role="tabpanel">
                                <?php include('inc/sms-lists.php'); ?>
                            </div>
                            <div class="tab-pane" id="blocklist" role="tabpanel">
                                <?php include('inc/sms-block-list.php'); ?>
                            </div>
                            <div class="tab-pane" id="optout" role="tabpanel">
                                <?php include('inc/sms-optout-list.php'); ?>
                            </div>
                            <div class="tab-pane" id="dead" role="tabpanel">
                                <?php include('inc/sms-dead-list.php'); ?>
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
</body>

</html>