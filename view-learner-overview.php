<?php
include 'load.php';
include 'inc/simple-table.php';

$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $cid . "';");
$course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" . $learnerCourse->courseID . "';");

// Fetch learner's name
$learner = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = '" . $learnerCourse->learnerID . "';");
$learnerName = $learner->firstName . ' ' . $learner->lastName;

/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$cus = getCustomer();
get_header_top(); ?>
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
<link href="dist/css/simple-table.css" rel="stylesheet" type="text/css" />

<?php
get_header_end();
?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <?php
            get_topbar();
            get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $learnerName);
                    bread_button("View Learner", "get-learner.php?id=" . $learnerCourse->learnerID, "fa-search");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-12 col-md-12">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item">
                                <a class="nav-link <?php echo (!isset($_GET['tab']) || $_GET['tab'] == 'course') ? 'active' : ''; ?>" data-toggle="tab" href="#course" role="tab" onclick="setTab('course')">
                                    <span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span>
                                    <span class="hidden-xs-down">Course Overview</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'offthejob') ? 'active' : ''; ?>" data-toggle="tab" href="#offthejob" role="tab" onclick="setTab('offthejob')">
                                    <span class="hidden-sm-up"><i class="fas fa-address-card"></i></span>
                                    <span class="hidden-xs-down">Off The Job</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'register') ? 'active' : ''; ?>" data-toggle="tab" href="#register" role="tab" onclick="setTab('register')">
                                    <span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span>
                                    <span class="hidden-xs-down">Register</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'knowledgeChecks') ? 'active' : ''; ?>" data-toggle="tab" href="#knowledgeChecks" role="tab" onclick="setTab('knowledgeChecks')">
                                    <span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span>
                                    <span class="hidden-xs-down">Knowledge Checks</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'skillsScans') ? 'active' : ''; ?>" data-toggle="tab" href="#skillsScans" role="tab" onclick="setTab('skillsScans')">
                                    <span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span>
                                    <span class="hidden-xs-down">Skills Scans</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'reviews') ? 'active' : ''; ?>" data-toggle="tab" href="#reviews" role="tab" onclick="setTab('reviews')">
                                    <span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span>
                                    <span class="hidden-xs-down">Reviews</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'links') ? 'active' : ''; ?>" data-toggle="tab" href="#links" role="tab" onclick="setTab('links')">
                                    <span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span>
                                    <span class="hidden-xs-down">Links</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'chat') ? 'active' : ''; ?>" data-toggle="tab" href="#chat" role="tab" onclick="setTab('chat')">
                                    <span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span>
                                    <span class="hidden-xs-down">Chat</span>
                                </a>
                            </li>
                            <?php
                                if ($aul == 22)
                                {
                            ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'reviews') ? 'active' : ''; ?>" data-toggle="tab" href="#reviews" role="tab" onclick="setTab('reviews')">
                                            <span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span>
                                            <span class="hidden-xs-down">Reviews</span>
                                        </a>
                                    </li>
                            <?php
                                }
                            ?>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane <?php echo (!isset($_GET['tab']) || $_GET['tab'] == 'course') ? 'active' : ''; ?>" id="course" role="tabpanel">
                                <?php include('view-learner-course.php'); ?>
                            </div>
                            <div class="tab-pane <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'offthejob') ? 'active' : ''; ?>" id="offthejob" role="tabpanel">
                                <?php include('view-learner-off-the-job.php'); ?>
                            </div>
                            <div class="tab-pane <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'register') ? 'active' : ''; ?>" id="register" role="tabpanel">
                                <?php include('view-learner-eps-register.php'); ?>
                            </div>
                            <div class="tab-pane <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'knowledgeChecks') ? 'active' : ''; ?>" id="knowledgeChecks" role="tabpanel">
                                <?php include('view-learner-eps-knowledge.php'); ?>
                            </div>
                            <div class="tab-pane <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'skillsScans') ? 'active' : ''; ?>" id="skillsScans" role="tabpanel">
                                <?php include('view-learner-eps-skills-scans.php'); ?>
                            </div>
                            <div class="tab-pane <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'reviews') ? 'active' : ''; ?>" id="reviews" role="tabpanel">
                                <?php include('view-learner-reviews.php'); ?>
                            </div>
                            <div class="tab-pane <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'links') ? 'active' : ''; ?>" id="links" role="tabpanel">
                                <?php include('view-learner-eps-links.php'); ?>
                            </div>
                            <div class="tab-pane <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'chat') ? 'active' : ''; ?>" id="chat" role="tabpanel">
                                <?php include('view-learner-eps-chats.php'); ?>
                            </div>
                            <?php
                                if ($aul == 22)
                                {
                            ?>
                                    <div class="tab-pane <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'reviews') ? 'active' : ''; ?>" id="reviews" role="tabpanel">
                                        <?php include('view-learner-eps-reviews.php'); ?>
                                    </div>
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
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
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="dist/js/jquery.maskedinput.js"></script>
    <script type="text/javascript" src="dist/js/pages/gauge.js"></script>

</body>

</html>

<style>
    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border: none;
    }
</style>

<script>
    //function to update the URL with the active tab
    function setTab(tabName) {
        const url = new URL(window.location.href);
        url.searchParams.set('tab', tabName);
        window.history.pushState({}, '', url);
        adjustTableWidth();
    }

    //function to adjust the table width
    function adjustTableWidth() {
        $('[id^=taskList_]').each(function() {
            $(this).css('width', '100%');
        });
    }

    $(document).ready(function() {

        //trigger the setTab function on tab click
        $('#myTab a[data-toggle="tab"]').on('click', function(e) {
            const tabName = $(this).attr('href').substring(1); //get the tab name (remove the #)
            setTab(tabName);
        });

        //ensure the correct tab is shown when the page loads based on the URL
        const activeTab = new URLSearchParams(window.location.search).get('tab');
        if (activeTab) {
            $('#myTab a[data-toggle="tab"][href="#' + activeTab + '"]').tab('show');
        } else {
            $('#myTab a[data-toggle="tab"][href="#course"]').tab('show');
        }

        //adjust the table width when the Course tab is shown
        $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
            const activeTab = $(e.target).attr('href'); //get the active tab
            if (activeTab === '#course') {
                console.log('Course tab is active, adjusting table width');
                adjustTableWidth(); //adjust table width
            }
        });

        //initial adjustment if the Course tab is already active
        if ($('#course').hasClass('active')) {
            adjustTableWidth();
        }

        //manually trigger the 'shown.bs.tab' event for the active tab on page load
        $('#myTab a[data-toggle="tab"].active').trigger('shown.bs.tab');



    });
</script>