<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$search_term = isset($_POST['search']) ? $_POST['search'] : NULL;
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Search Results</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Search Results");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Search Results</h4>
                                <h6 class="card-subtitle">Below is a list of Learners, based on the search term of <b><?php echo $search_term; ?></b>.</h6>
                                <div class="table-responsive m-t-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Status</th>
                                                <th>Course</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Modified query to include both EPS courses and regular courses
                                            $apps = $scdb->get_results("
                                                    SELECT 
                                                        leads.*,
                                                        eps_courses.courseName AS eps_course_name,
                                                        learner_eps_courses.start_date AS eps_start_date,
                                                        learner_eps_courses.end_date AS eps_end_date,
                                                        courses.courseName AS regular_course_name,
                                                        courses.ID AS regular_course_id
                                                    FROM leads 
                                                    LEFT JOIN learner_eps_courses ON leads.ID = learner_eps_courses.learnerID
                                                    LEFT JOIN eps_courses ON learner_eps_courses.courseID = eps_courses.ID
                                                    LEFT JOIN learner_courses ON leads.ID = learner_courses.learnerID
                                                    LEFT JOIN courses ON learner_courses.courseID = courses.ID
                                                    LEFT JOIN onboarding_contact_details ON leads.ID = onboarding_contact_details.leadID 
                                                    WHERE 
                                                        leads.firstName LIKE '%" . $search_term . "%'
                                                        OR leads.lastName LIKE '%" . $search_term . "%' 
                                                        OR CONCAT(leads.firstName, ' ', leads.lastName) LIKE '%" . $search_term . "%'
                                                        OR CASE 
                                                            WHEN INSTR('" . $search_term . "', ' ') > 0 THEN 
                                                                (leads.firstName LIKE CONCAT('%', SUBSTRING_INDEX('" . $search_term . "', ' ', 1), '%') 
                                                                AND leads.lastName LIKE CONCAT('%', SUBSTRING_INDEX('" . $search_term . "', ' ', -1), '%'))
                                                            ELSE 0
                                                        END
                                                        OR leads.tel LIKE '%" . $search_term . "%'
                                                        OR REPLACE(leads.tel, ' ', '') LIKE '%" . $search_term . "%'
                                                        OR leads.emailAddress LIKE '%" . $search_term . "%'
                                                        OR onboarding_contact_details.niNumber LIKE '%" . $search_term . "%'
                                                        OR onboarding_contact_details.lrNumber LIKE '%" . $search_term . "%'
                                                        OR onboarding_contact_details.ulNumber LIKE '%" . $search_term . "%' 
                                                    
                                                    GROUP BY leads.ID
                                                ");

                                            foreach ($apps as $app) {
                                                $status = $scdb->get_results("SELECT * FROM status WHERE ID = '" . $app->status . "'", ARRAY_A)[0];

                                                //determine the course type and name to display
                                                $course_name = "No Course";
                                                $start_date = null;
                                                $end_date = null;

                                                //if EPS course exists use that course info
                                                if (!empty($app->eps_course_name)) {
                                                    $course_name = $app->eps_course_name;
                                                    $start_date = $app->eps_start_date;
                                                    $end_date = $app->eps_end_date;
                                                }
                                                //check for regular course - learner_courses
                                                else if (!empty($app->regular_course_name)) {
                                                    $course_name = $app->regular_course_name;

                                                    //get cohort aims results for this learner to find min start date and max end date
                                                    $aims = $scdb->get_results("
                                                            SELECT 
                                                                MIN(startDate) as min_start_date,
                                                                MAX(endDate) as max_end_date
                                                            FROM 
                                                                cohort_aims_results
                                                            WHERE 
                                                                learnerID = '{$app->ID}'
                                                        ");

                                                    if (!empty($aims) && is_array($aims) && count($aims) > 0) {
                                                        $start_date = $aims[0]->min_start_date;
                                                        $end_date = $aims[0]->max_end_date;
                                                    }
                                                }
                                            ?>
                                                <tr>
                                                    <td><a href="get-learner.php?id=<?php echo $app->ID; ?>" title="view profile"><?php echo $app->firstName . " " . $app->lastName; ?></a></td>
                                                    <td><?php echo $app->emailAddress; ?></td>
                                                    <td><?php echo $app->tel; ?></td>
                                                    <td><?php echo $status['status']; ?></td>
                                                    <td><?php echo $course_name; ?></td>
                                                    <td><?php echo $start_date ? date("jS M Y", $start_date) : "None"; ?></td>
                                                    <td><?php echo $end_date ? date("jS M Y", $end_date) : "None"; ?></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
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
    <!--morris JavaScript -->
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