<?php
include 'load-learner.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$lid = $user->learnerID;

if ($_SERVER['REQUEST_METHOD'] == "POST" && $_POST['pfp'] == 'pfp') 
{
    if ($_FILES['pfp']['size'] > 0) 
    {
        $filePath = uploadFile($_FILES["pfp"], "/learner_pfps/");
        
        $updated = $scdb->query("UPDATE learner_accounts SET
            pfp = '" . $filePath . "'
            WHERE learnerID = '" . $lid . "'
        ;");
    }
}

$userDetails = $scdb->get_row("SELECT * FROM leads LEFT JOIN onboarding_contact_details ocd ON leads.ID = ocd.leadID WHERE leads.ID = '" . $lid . "';");
$pfp = $scdb->get_var("SELECT pfp FROM learner_accounts WHERE learnerID = '" . $lid . "';");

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

<!-- END OF PAGE HEAD FILES -->
<?php
get_header_end();
?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <?php
            get_topbar();
            get_mobile_topbar();
            // get_leftbar(); 
        ?>
        <div class="page-wrapper" style="padding-top: 0px;">
            <div class="learnerPortalBanner"><img src="assets/images/learner_portal_banner.png" alt="Learner Portal Banner"></div>
            <?php 
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "My Profile");
                close_breadcrumbs();
            ?>

            <div class="row justify-content-center mt-3">
                <div class="col-6">
                    <div class="card">
                        <div class="card-body">
                            <form method="post" enctype="multipart/form-data">
                                <div class="d-flex">
                                    <div style="width: 150px">
                                        <div class="profilePicture" id="displayPFP">
                                            <?php
                                                $pfp = $scdb->get_var("SELECT pfp FROM learner_accounts WHERE learnerID = '" . $user->learnerID . "';");
                                                $code = $pfp ? generateFilePointer($pfp) : generateFilePointer("/learner_pfps/defaultPFP.jpg");
                                            ?>
                                            <img style="width: 150px;" src="../file-viewer.php?id=<?= $code; ?>" alt="Profile Picture">
                                            <div class="editPFP"><i class="fas fa-pencil-alt"></i></div>
                                        </div>
                                        <div class="profilePicture hidden" id="editPFP">
                                            <input type="file" name="pfp" class="dropify">
                                            <div class="editPFP"><i class="fas fa-times"></i></div>
                                            <button type="submit" name="pfp" value="pfp" class="submitPFP"><i class="fas fa-check"></i></button>
                                        </div>
                                    </div>
                                    <div class="pl-2" style="width: calc(100% - 150px);">
                                        <div class="row">
                                            <div class="col-12">
                                                <h3><strong><?= $userDetails->firstName . " " . $userDetails->lastName; ?></strong></h3>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <h4><?= $userDetails->email; ?></h4>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <h4><?= $userDetails->mobileTel; ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <hr class="mt-2 mb-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center"><strong>Gender:</strong></div>
                                <div class="col-8 text-right">
                                    <?= $userDetails->gender == "M" ? "Male" : "Female"; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center"><strong>DOB:</strong></div>
                                <div class="col-8 text-right">
                                    <?= date("jS M Y", strtotime($userDetails->gender)); ?>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center"><strong>ULN:</strong></div>
                                <div class="col-8 text-right">
                                    <?= $userDetails->ulNumber; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center"><strong>NI Number:</strong></div>
                                <div class="col-8 text-right">
                                    <?= $userDetails->niNumber; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).on("click", ".editPFP", function (event)
            {
                event.stopPropagation();
                $("#displayPFP").toggleClass("hidden");
                $("#editPFP").toggleClass("hidden");
            });
        </script>

        <style>
            #editPFP .dropify-wrapper
            {
                height: 100%;
                border-radius: 15px;
            }
        </style>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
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
    <!-- ============================================================== -->
    <script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
    <script src="assets/node_modules/sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/node_modules/gauge/gauge.min.js"></script>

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