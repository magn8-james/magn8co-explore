<?php
include 'load.php';
error_reporting(E_ALL);
// ini_set("display_errors", 1);

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

$cohort = $scdb->get_row("SELECT * FROM eps_course_cohorts WHERE ID = '" . $id . "';");
$sessions = $scdb->get_results("SELECT * FROM eps_cohort_sessions WHERE cohortID = '" . $id . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['duplicateCohort']) {
    $name = isset($_POST['name']) ? addslashes($_POST['name']) : "";
    $capacity = isset($_POST['capacity']) ? addslashes($_POST['capacity']) : "";
    $staffID = isset($_POST['staffID']) ? addslashes($_POST['staffID']) : 0;

    $sessionIDs = isset($_POST['sessionIDs']) ? $_POST['sessionIDs'] : [];
    $titles = isset($_POST['titles']) ? $_POST['titles'] : [];
    $times = isset($_POST['times']) ? $_POST['times'] : [];
    $types = isset($_POST['types']) ? $_POST['types'] : [];
    $tutors = isset($_POST['tutors']) ? $_POST['tutors'] : [];

    $inserted = $scdb->insert(
        "eps_course_cohorts",
        [
            "name" => $name,
            "courseID" => $cohort->courseID,
            "capacity" => $capacity,
            "staffID" => $staffID
        ]
    );

    $newCohort = $scdb->getInsert_Id();

    foreach ($sessionIDs as $key => $sessionID) {
        $session = $scdb->get_row("SELECT * FROM eps_cohort_sessions WHERE ID = '" . $sessionID . "';");

        $startTime = isset($times[$key]) ? strtotime($times[$key]) : time();

        $inserted = $scdb->insert(
            "eps_cohort_sessions",
            [
                "cohortID" => $newCohort,
                "title" => $titles[$key],
                "type" => $types[$key],
                "startTime" => $startTime,
                "length" => $session->length,
                "tutor" => $tutors[$key],
                "description" => $session->description
            ]
        );
    }
    header("Location: view-eps-course.php?ccid=$ccid");
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Cohort</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Duplicate Cohort");
                close_breadcrumbs();
                ?>

                <form class="row" method="POST">
                    <div class="col-9">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Sessions</h4>
                                <hr class="my-0">
                                <?php
                                foreach ($sessions as $session) {
                                ?>
                                    <div class="row py-2">
                                        <div class="col-4">
                                            <input type="text" class="form-control" name="titles[]" placeholder="Session Name..." value="<?php echo $session->title; ?>">
                                            <input type="hidden" class="hidden" name="sessionIDs[]" value="<?php echo $session->ID; ?>">
                                        </div>
                                        <div class="col-2">
                                            <input type="datetime-local" class="form-control" name="times[]" value="<?php echo date("Y-m-d\TH:i", $session->startTime); ?>">
                                        </div>
                                        <div class="col-2">
                                            <select name="types[]" class="form-control">
                                                <?php
                                                $types = $scdb->get_results("SELECT * FROM eps_session_types WHERE active = 1;");
                                                foreach ($types as $type) {
                                                ?>
                                                    <option value="<?php echo $type->ID; ?>" <?php echo $type->ID == $session->type ? "selected" : null; ?>><?php echo $type->name; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-2">
                                            <select name="tutors[]" class="form-control">
                                                <?php
                                                $tutors = $scdb->get_results("SELECT au.userID, au.firstName, au.lastName
                                                            FROM admin_users au
                                                            WHERE au.userlevel = 1
                                                            OR au.userlevel = 21
                                                        ;");

                                                foreach ($tutors as $tutor) {
                                                    $tutorName = $tutor->firstName . " " . $tutor->lastName;
                                                ?>
                                                    <option value="<?php echo $tutor->userID; ?>" <?php echo $tutor->userID == $session->tutor ? "selected" : null; ?>><?php echo $tutorName; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-2">
                                            <button class="btn btn-block btn-danger">Remove</button>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                        <script>
                            $(document).on("click", ".btn-danger", function() {
                                $(this).closest(".row").next().remove();
                                $(this).closest(".row").remove();
                            });
                        </script>
                    </div>
                    <div class="col-3">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Cohort Details</h4>
                                <div class="form-group row mb-2">
                                    <div class="col-sm-6">
                                        <label for="name" class="control-label mb-0">Cohort Name:</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                            <input type="text" name="name" class="form-control" placeholder="Cohort Name..." value="<?php echo $cohort->name; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="type" class="control-label mb-0">Capacity:</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                            <input type="number" name="capacity" class="form-control" placeholder="Capacity..." value="<?php echo $cohort->capacity; ?>" min="1" max="100" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-2">
                                    <div class="col-sm-6">
                                        <label for="type" class="control-label mb-0">KSB Trainer:</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                            <select name="staffID" class="form-control">
                                                <option value="">--- Please Select ---</option>
                                                <?php 
                                                    $allStaff = $scdb->get_results("SELECT * FROM admin_users WHERE active = 1;");
                                                    foreach ($allStaff as $staff) 
                                                    {
                                                ?>
                                                        <option value="<?= $staff->userID; ?>" <?= $cohort->staffID == $staff->userID ? "selected" : null; ?>><?= $staff->firstName . " " . $staff->lastName; ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-12">
                                        <label for="time" class="control-label mb-0">Duplicate Cohort:</label>
                                        <button type="submit" class="btn btn-block btn-info" name="duplicateCohort" value="duplicateCohort">Duplicate Cohort</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <style>
            #sessions_wrapper {
                padding: 0px;
            }
        </style>

        <footer class="footer mt-5">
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
            $('#active_cohorts').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
                "autoWidth": false
            });
        });

        $('#sessions').DataTable({
            "order": [
                [2, 'desc']
            ],
            "displayLength": 10,
            "autoWidth": false
        });
    </script>
</body>

</html>