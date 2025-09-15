<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
$cc = getCustomCourse($ccid);

$criteria = $scdb->get_var("SELECT COUNT(ID) FROM custom_course_criteria WHERE courseID = '" . $ccid . "';");
$accessCount = count(unserialize($cc['accessTo']));

$today = date('Y-m-d');
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css"/>

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<body class="horizontal-nav skin-megna fixed-layout">
<div class="preloader">
	<div class="loader">
		<div class="loader__figure"></div>
		<p class="loader__label">View Course</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Course");
                bread_button("Preview Course", "preview-learner-course.php?pid=" . $ccid, "fa-search");
                close_breadcrumbs();
            ?>

            <!--- PAGE CONTENT --->

            <div class="row mt-4 flex-wrap">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">	
                            <h5 class="card-title section_title">Course Details</h5>
							<p class="mt-3"><?php echo $cc['courseDescription'];?></p>
                            <hr>
							<p class="mt-3">Access to <?php echo $accessCount;?> private Folder<?php echo $accessCount != 1 ? "s" : null; ?>.</p>
                            <?php 
                                if ($aul == 1)
                                {
                            ?>
                                    <div class="col-12 text-right">
                                        <a href="edit-custom-course.php?ccid=<?php echo $ccid;?>"><i class="fas fa-pencil-alt fa-lg" style="color:green"></i></a> 
                                        <a href="del-custom-course.php?ccid=<?php echo $ccid;?>"><i class="fas fa-trash-alt ml-2 fa-lg" style="color:red"></i></a>
                                    </div>
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">	
                            <h5 class="card-title section_title">Course Criteria</h5>
							<p class="mt-3">This course has <?php echo $criteria; ?> criteria to be met.</p>
                            <?php 
                                if ($aul == 1)
                                {
                            ?>
                                    <div class="col-12 text-right">
                                        <a href="custom-course-criteria.php?ccid=<?php echo $ccid;?>"><i class="fas fa-pencil-alt fa-lg" style="color:green"></i></a>
                                    </div>
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                </div>
                <?php 
                    if ($aul == 1)
                    {
                ?>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">	
                                    <h5 class="card-title section_title">Enroll a learner</h5>
                                    <form action="add-learner-to-custom-cohort.php">
                                        <input type="text" class="hidden" name="courseID" value="<?php echo $ccid; ?>">
                                        <div class="form-group row mb-0">
                                            <div class="col-sm-6">
                                                <label for="search" class="col-sm-12 control-label">Search for a learner:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                    <input type="text" name="search" class="form-control" placeholder="Search...">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="search" class="col-sm-12 control-label">Assign to:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                    <select name="staff" class="form-control" required>
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            $users = $scdb->get_results("SELECT userID, firstName, lastName FROM admin_users WHERE active = 1;");
                                                            foreach ($users as $user)
                                                            {
                                                        ?>
                                                                <option value="<?php echo $user->userID; ?>"><?php echo $user->firstName . " " . $user->lastName; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-md btn-info mt-2">Search</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                ?>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">	
                            <?php 
                                $aims = $scdb->get_results("SELECT * FROM custom_course_aims WHERE courseID = '" . $ccid . "' ORDER BY courseOrder ASC");
                            ?>
                            <h5 class="card-title section_title"><?php echo count($aims); ?> Course Modules</h5>
                            <?php
                                $i = 1;
                                foreach ($aims as $key => $aim) 
                                {
                                    $caim = $scdb->get_results("SELECT * FROM custom_aims WHERE ID = '" . $aim->aimID . "'", ARRAY_A)[0];
                            ?>
                                    <div class="row row_border mt-3 <?php echo $key > 2 ? "moduleRow hidden" : null; ?>">
                                        <div class="col-4"><strong><?php echo $caim['aimName']; ?></strong></div>
                                        <div class="col-8"><?php echo $caim['aimDescription']; ?></div>
                                    </div>
                            <?php 
                                    $i++; 
                                } 
                            ?>
                            <?php 
                                if (count($aims) > 2)
                                {
                            ?>
                                    <button type="button" id="showModules" class="btn btn-md btn-info">View All</button>
                                    <button type="button" id="hideModules" class="btn btn-md btn-info hidden">View Less</button>
                                    <script>
                                        $("#showModules").click(function ()
                                        {
                                            $("#showModules").addClass("hidden");
                                            $(".moduleRow").removeClass("hidden");
                                            $("#hideModules").removeClass("hidden");
                                        });
                                        $("#hideModules").click(function ()
                                        {
                                            $("#hideModules").addClass("hidden");
                                            $(".moduleRow").addClass("hidden");
                                            $("#showModules").removeClass("hidden");
                                        });
                                    </script>
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
		
            <div class="row mt-4" id="activeCohorts">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">	
                            <h4 class="card-title section_title">Active Learners</h4>
                            <button type="button" id="showArchived" class="btn btn-md btn-info">View Past Learners</button>
                            <table id="active_cohorts" class="table display table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Progress</th>
                                        <th>Tutor</th>
                                        <th>Start Date</th>
                                        <th>Estimated End Date</th>
                                        <th>Tools</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $learners = $scdb->get_results("SELECT * FROM learner_custom_courses WHERE courseID = '" . $ccid . "' AND status = 1");
                                        foreach ($learners as $learner) 
                                        {
                                            $learnerDetails = $scdb->get_row("SELECT ID, firstName, lastName FROM leads WHERE ID = '" . $learner->learnerID . "';");
                                            $learnerName = $learnerDetails->firstName . " " . $learnerDetails->lastName;
                                            $tutor = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $learner->staffID . "';");
                                    ?>
                                            <tr>
                                                <td><?php echo $learnerName; ?></td>
                                                <td><?php echo $learner->progress == 0 ? "Not Started" : $learner->progress . "%"; ?></td>
                                                <td><?php echo $tutor->firstName . " " . $tutor->lastName; ?></td>
                                                <td><?php echo date("jS F Y", $learner->start_date); ?></td>
                                                <td><?php echo date("jS F Y", $learner->end_date); ?></td>
                                                <td>
                                                    <a href="view-learner-course.php?cid=<?php echo $learner->ID; ?>"><i class="fas fa-search fa-lg"></i></a> | 
                                                    <a href="view-learner-criteria.php?cid=<?php echo $learner->ID; ?>"><i class="fas fa-clipboard-list fa-lg" style="color: green;"></i></a>
                                                    <?php 
                                                        if ($aul == 1)
                                                        {
                                                    ?>
                                                             | <a href="remove-learner-from-custom-course.php?id=<?php echo $learnerDetails->ID; ?>&ccid=<?php echo $ccid; ?>"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a>
                                                    <?php
                                                        }
                                                    ?>
                                                </td>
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
		
           <div class="row mt-4 hidden" id="archivedCohorts">
                <div class="col-md-12">
                	<div class="card">
                        <div class="card-body">	
                            <h4 class="card-title section_title">Past Learners</h4>
                            <button type="button" id="showActive" class="btn btn-md btn-info">View Active Learners</button>
                            <table id="completed_cohorts" class="table display table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Progress</th>
                                        <th>Start Date</th>
                                        <th>Estimated End Date</th>
                                        <th>Status</th>
                                        <th>Tools</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $learners = $scdb->get_results("SELECT * FROM learner_custom_courses WHERE courseID = '" . $ccid . "' AND status = 2");
                                        foreach ($learners as $learner) 
                                        {
                                            $learner = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = '" . $learner->learnerID . "';");
                                            $learnerName = $learner->firstName . " " . $learner->lastName;
                                    ?>
                                            <tr>
                                                <td><?php echo $learnerName; ?></td>
                                                <td><?php echo $learner->progress; ?></td>
                                                <td><?php echo $learner->start_date; ?></td>
                                                <td><?php echo $learner->end_date; ?></td>
                                                <td><?php echo $learner->status; ?></td>
                                                <td>
                                                    <a href="view-custom-cohort.php?cid=<?php echo $cht->ID; ?>"><i class="fas fa-search fa-lg"></i></a>&nbsp; 
                                                    <a href="duplicate-custom-cohort.php?cid=<?php echo $cht->ID; ?>"><i class="fas fa-copy fa-lg"></i></a>&nbsp; 
                                                    <a href="edit-custom-cohort.php?chid=<?php echo $cht->ID; ?>"><i class="fas fa-pencil-alt fa-lg"></i></a>&nbsp; 
                                                    <a href="del-custom-cohort.php?id=<?php echo $cht->ID;?>&tcid=<?php echo $tcid;?>"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a>
                                                </td>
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
            <script>
                $("#showArchived").click(function ()
                {
                    $("#activeCohorts").addClass("hidden");
                    $("#archivedCohorts").removeClass("hidden");
                });
                $("#showActive").click(function ()
                {
                    $("#activeCohorts").removeClass("hidden");
                    $("#archivedCohorts").addClass("hidden");
                });
            </script>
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
<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
<script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

<script>
    $(function () {
        // For select 2
        $(".select2").select2();
        $('.dropify').dropify();

    });
</script>
<script>
    $(function () {
        $('#active_cohorts').DataTable({
            "order": [
                [0, 'asc']
            ],

            "displayLength": 25,
            "scrollY": '400px',
            "autoWidth": false
        });
    });
    $(function () {
        $('#completed_cohorts').DataTable({
            "order": [ 
                [0, 'asc']
            ],
            "displayLength": 25,
            "scrollY": '400px',
            "autoWidth": false
        });
    });
</script>
</body>

</html>