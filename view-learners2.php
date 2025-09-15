<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$s = isset($_GET['s']) ? intval($_GET['s']) : 0;
$d = isset($_GET['d']) ? $_GET['d'] : 'all';
$selectedType = isset($_GET['courseType']) ? $_GET['courseType'] : 'all';
$selectedUser = isset($_GET['user']) ? $_GET['user'] : 'all';
$selectedStatus = isset($_GET['status']) ? $_GET['status'] : 'all';
$selectedPostcode = isset($_GET['postcode']) ? $_GET['postcode'] : '';
$selectedArea = isset($_GET['area']) ? $_GET['area'] : 'all';
$selectedSource = isset($_GET['source']) ? $_GET['source'] : 'all';

$today = date('Y-m-d');
$day2 = date('Y-m-d', strtotime($today . "-1 day"));
$day7 = date('Y-m-d', strtotime($today . "-6 days"));
$day8 = date('Y-m-d', strtotime($today . "-7 days"));
$day14 = date('Y-m-d', strtotime($today . "-13 days"));
$day15 = date('Y-m-d', strtotime($today . "-14 days"));
$day21 = date('Y-m-d', strtotime($today . "-20 days"));
$day22 = date('Y-m-d', strtotime($today . "-21 days"));
$day28 = date('Y-m-d', strtotime($today . "-27 days"));

if ($s == 0) {
    header('Location: all-status-report.php');
    exit;
}

$where = "WHERE leads.status = '" . $s . "'";

if ($selectedType != 'all') {
    $where .= " AND courseChosen = '" . $scdb->escape($selectedType) . "'";
}

if ($selectedUser != 'all') {
    $where .= " AND resourceID = '" . intval($selectedUser) . "'";
}

if (!empty($selectedPostcode)) {
    $selectedPostcodeNormalized = strtoupper(str_replace(' ', '', $selectedPostcode));
    $selectedPostcodeEscaped = $scdb->escape($selectedPostcodeNormalized);

    if (substr($selectedPostcodeEscaped, -4) === '*NUM') {
        $postcodePrefix = substr($selectedPostcodeEscaped, 0, -4);
        $where .= " AND REPLACE(UPPER(postcode), ' ', '') REGEXP '^" . $postcodePrefix . "[0-9]'";
    } elseif (substr($selectedPostcodeEscaped, -1) === '*') {
        $postcodePrefix = substr($selectedPostcodeEscaped, 0, -1);
        $where .= " AND REPLACE(UPPER(postcode), ' ', '') LIKE '" . $postcodePrefix . "%'";
    } else {
        $where .= " AND REPLACE(UPPER(postcode), ' ', '') = '" . $selectedPostcodeEscaped . "'";
    }
}


if ($selectedArea != 'all') {
    $where .= " AND learnerLocation = '" . $scdb->escape($selectedArea) . "'";
}

if (isset($aul) && $aul == 17) {
    $where .= " AND uploaderID = '" . $auid . "'";
}

if (isset($aul) && $aul == 18) {
    $where .= " AND sourceID = 34";
}

if (($selectedSource != 'all') && ($aul != 18)) {
    $where .= " AND sourceID = '" . $selectedSource . "'";
}

if ($d == 'all') {
    $and_date = '';
} elseif ($d == 1) {
    $and_date = " AND statusUpdate = '" . $today . "' ";
} elseif ($d == 2) {
    $and_date = " AND ((statusUpdate <= '" . $day2 . "') AND (statusUpdate >= '" . $day7 . "')) ";
} elseif ($d == 8) {
    $and_date = " AND ((statusUpdate <= '" . $day8 . "') AND (statusUpdate >= '" . $day14 . "')) ";
} elseif ($d == 15) {
    $and_date = " AND ((statusUpdate <= '" . $day15 . "') AND (statusUpdate >= '" . $day21 . "')) ";
} elseif ($d == 22) {
    $and_date = " AND ((statusUpdate <= '" . $day22 . "') AND (statusUpdate >= '" . $day28 . "')) ";
} elseif ($d == 29) {
    $and_date = " AND statusUpdate < '" . $day28 . "' ";
}

$statusName = $scdb->get_var("SELECT status FROM status WHERE ID = '" . $s . "';");

$full_where_clause = $where . $and_date;

get_header_top();
?>

<!-- INSERT PAGE DEPENDENT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->

    <?php get_header_end(); ?>

    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Learners</p>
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
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b>View Learners in <?php echo $statusName; ?></b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="all-status-report.php">All Status Report</a></li>
                                <li class="breadcrumb-item active">Learners by Status</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->

                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Postcode</th>
                                                <th>Date Added</th>
                                                <th>Source</th>
                                                <th>Course</th>
                                                <th>Owner</th>
                                                <th>Last Update</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $apps = $scdb->get_results("SELECT leads.*, ci.name 
                                            FROM leads
                                            LEFT JOIN course_interests AS ci ON leads.courseChosen = ci.ID
                                            $full_where_clause
                                        ");


                                            foreach ($apps as $app) {
                                                $status = $scdb->get_row("SELECT * FROM status WHERE ID = '" . $app->status . "'", ARRAY_A);
                                                $source = $scdb->get_row("SELECT * FROM lead_sources WHERE ID = '" . $app->sourceID . "'", ARRAY_A);
                                                if ($app->statusUpdate > '2000-12-12') {
                                                    $ud = date('d-m-Y', strtotime($app->statusUpdate));
                                                } else {
                                                    $ud = '';
                                                }

                                                $owner = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $app->resourceID . "';");
                                                $owner = $owner ? $owner->firstName . " " . $owner->lastName : "Not Assigned";

                                                if (!empty($app->dateAdded) && $app->dateAdded != '0000-00-00 00:00:00') {
                                                    $dateAddedFormatted = date('d-m-Y', strtotime($app->dateAdded));
                                                } else {
                                                    $dateAddedFormatted = '';
                                                }
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $app->firstName . " " . $app->lastName; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $app->emailAddress; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $app->tel; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $app->postcode; ?>
                                                    </td>
                                                    <td data-order="<?php echo strtotime($dateAddedFormatted) ?>">
                                                        <?php echo $dateAddedFormatted; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $source['source']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $app->name; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $owner; ?>
                                                    </td>
                                                    <td data-order="<?php echo strtotime($ud) ?>">
                                                        <?php echo $ud; ?>
                                                    </td>
                                                    <td align="center"><a href="get-learner.php?id=<?php echo $app->ID; ?>"
                                                            title="view profile"><i class="fas fa-search fa-lg"></i></a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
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
    <!-- DataTables JavaScript -->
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
</body>

</html>