<?php
include 'load-learner.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$userDetails = $scdb->get_row("SELECT * FROM leads LEFT JOIN onboarding_contact_details ocd ON leads.ID = ocd.leadID WHERE leads.ID = '" . $user->learnerID . "';");

get_header_top();
?>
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
<link rel="stylesheet" href="/dist/css/dropify.min.css">
<link href="dist/css/custom.css" rel="stylesheet" type="text/css" />

<?php
get_header_end();
?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <?php
            get_topbar();
            get_mobile_topbar();
        ?>
        <div class="page-wrapper" style="padding-top: 0px;">
            <div class="learnerPortalBanner"><img src="assets/images/learner_portal_banner.png" alt="Learner Portal Banner"></div>
            <?php 
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Home");
                close_breadcrumbs();
            ?>
            <div class="row justify-content-center mt-3" style="height: calc(100dvh - 580px);">
                <div class="col-10">
                    <div class="homeCards">
                        <a href="profile.php" class="homeCard">
                            <div class="homeCardIcon">
                                <?php
                                    $pfp = $scdb->get_var("SELECT pfp FROM learner_accounts WHERE learnerID = '" . $user->learnerID . "';");
                                    $code = $pfp ? generateFilePointer($pfp) : generateFilePointer("/learner_pfps/defaultPFP.jpg");
                                ?>
                                <img src="../file-viewer.php?id=<?= $code; ?>" alt="Profile Picture">
                            </div>
                            <div class="homeCardTitle">My Profile</div>
                            <div class="homeCardDescription">View your profile and update your details.</div>
                        </a>
                        <a href="courses.php" class="homeCard">
                            <div class="homeCardIcon"><i class="far fa-lg fa-file-alt"></i></div>
                            <div class="homeCardTitle">My Courses</div>
                            <div class="homeCardDescription">View course progress and submit your work.</div>
                        </a>
                        <a href="documents.php" class="homeCard">
                            <div class="homeCardIcon"><i class="far fa-lg fa-folder-open"></i></div>
                            <div class="homeCardTitle">My Documents</div>
                            <div class="homeCardDescription">Upload and manage your documents.</div>
                        </a>
                    </div>
                </div>
            </div>

            <style>
                .page-titles
                {
                    display: none;
                }
            </style>
        </div>
        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>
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

    <script src="/dist/js/dropify.min.js"></script>
    <script>
        $(function() {
            $('.dropify').dropify();
        });
    </script>
</body>

<style>
    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border: none;
    }
</style>

</html>