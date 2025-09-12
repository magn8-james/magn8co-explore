<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$search_term = isset($_GET['search']) ? $_GET['search'] : NULL;

if(!$search_term) 
{
    header("Location: view-prison-cohort.php?cid=" . $_GET['cohortID'] . "&ccid=" . $_GET['courseID'] . "&message=No+search+term+passed.");
}

$class = $scdb->get_row("SELECT * FROM prison_course_cohorts WHERE ID = '$_GET[cohortID]'", ARRAY_A);
$courseID = $class['courseID'];
$capacity = $class['capacity'];

$message = '';

if ($search_term && $_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_learner']) {
    $id = $_POST['add_learner'];
    $currentLearners = (int)$scdb->get_var("SELECT COUNT(*) FROM learner_prison_courses WHERE cohortID = $_GET[cohortID]");

    if ($currentLearners < $capacity) {
        $scdb->insert('learner_prison_courses', 
        [
            'learnerID' => $id,
            'courseID' => $courseID,
            'cohortID' => $_GET['cohortID']
        ]);

        $message = 'Added learner to course!';

        $currentLearners++;

        if (($capacity * 0.8) < $currentLearners) {
            $message .= " This course is nearly full... only " . ($capacity - $currentLearners) . " places left!";
        }

        header("Location: view-prison-cohort.php?cid=" . $courseID . "&ccid=" . $_GET['cohortID'] . "&message=$message");
    } else {
        $message = 'This course is at capacity.';
    }
}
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
		<p class="loader__label">Find A Learner</p>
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
                $crumbs = array("Home=index.php", "HMP Courses", "View Course=view-prison-course.php?ccid=" . $ccid, "View Cohort=view-prison-cohort.php?cid=" . $courseID . "&ccid=" . $ccid);
                echo get_breadcrumbs("Add Learner to Course", $crumbs); 
            ?> 

			<!--- PAGE CONTENT --->
			<div class="row">
				<div class="col-12 col-md-12">
					<div class="card">
						<div class="card-body">
							<form method="post">
								<div class="table-responsive">
									<table id="example" class="table display table-bordered table-striped">
										<thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>NI Number</th>
                                                <th>Tools</th>
                                            </tr>
										</thead>
										<tbody>
                                            <?php
                                                $apps = $scdb->get_results("SELECT * FROM prison_leads WHERE firstName LIKE '%" . $search_term . "%' OR lastName LIKE '%" . $search_term . "%' OR tel LIKE '%" . $search_term . "%' OR emailAddress LIKE '%" . $search_term . "%'");
                                                foreach ($apps as $app) 
                                                {
                                            ?>
                                                    <tr>
                                                        <td><?php echo $app->firstName . " " . $app->lastName; ?></td>
                                                        <td><?php echo $app->emailAddress; ?></td>
                                                        <td><?php echo $app->tel; ?></td>
                                                        <td><?php echo $app->ni; ?></td>
                                                        <td align="center"><button style="border: none; outline: none; background: none;" name="add_learner" value="<?php echo $app->ID; ?>"><i class="fas fa-user-plus fa-lg"></i></button></td>
                                                    </tr>
                                            <?php 
                                                } 
                                            ?>
										</tbody>
									</table>
								</div>
							</form>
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
    $(function () {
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