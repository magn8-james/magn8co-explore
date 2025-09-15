<?php
include 'load.php';
include 'inc/simple-table.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$courseID = isset($_GET['tcid']) ? $_GET['tcid'] : 0;
$course = $scdb->get_row("SELECT * FROM courses WHERE ID = '" . $courseID . "';");
//$sofs = $scdb->get_results("SELECT sof FROM courses WHERE ID = '" . $tcid . "'", ARRAY_A)[0]; 
$funtype = unserialize($course->sof) ?: [];

$englishMinimum = $scdb->get_var("SELECT level FROM subject_levels WHERE ID = '" . $course->englishLevel . "';");
$mathsMinimum = $scdb->get_var("SELECT level FROM subject_levels WHERE ID = '" . $course->mathsLevel . "';");
$itMinimum = $scdb->get_var("SELECT level FROM subject_levels WHERE ID = '" . $course->itLevel . "';");

$today = date('Y-m-d');
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css"/>
<link href="dist/css/simple-table.css" rel="stylesheet" type="text/css" />
<link href="dist/css/custom.css" rel="stylesheet" type="text/css" />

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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $course->courseName);
                close_breadcrumbs();
            ?>
        
            <div class="row mt-2 flex-wrap">
                <div class="col-4">
                    <div class="card">
                        <div class="card-body">	
                            <h5 class="card-title section_title">Course Details</h5>
                            <hr class="mt-2 mb-0">
                            <div class="row py-2">
                                <div class="col-4"><strong>Delivery Type:</strong></div>
                                <div class="col-8 d-flex justify-content-end">
                                    <?= $course->deliveryType; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4"><strong>English Minimum:</strong></div>
                                <div class="col-8 d-flex justify-content-end">
                                    <?= $englishMinimum; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4"><strong>Maths Minimum:</strong></div>
                                <div class="col-8 d-flex justify-content-end">
                                    <?= $mathsMinimum; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4"><strong>IT Minimum:</strong></div>
                                <div class="col-8 d-flex justify-content-end">
                                    <?= $itMinimum; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4"><strong>Edit Course:</strong></div>
                                <div class="col-8 d-flex justify-content-end">
                                    <a href="edit-course.php?tcid=<?php echo $courseID; ?>"><i class="fas fa-lg fa-pencil-alt"></i></a>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4"><strong>Add Cohort:</strong></div>
                                <div class="col-8 d-flex justify-content-end">
                                    <a href="add-cohort.php?tcid=<?= $courseID; ?>"><i class="fas fa-lg fa-plus"></i></a>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4"><strong>Delete Course:</strong></div>
                                <div class="col-8 d-flex justify-content-end">
                                    <a href="del-course.php?tcid=<?php echo $courseID; ?>"><i class="fas fa-lg fa-trash" style="color: #993333;"></i></a>
                                </div>
                            </div>
                            <hr class="my-0">
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">	
                            <h5 class="card-title section_title">Funders</h5>
                            <hr class="mt-2 mb-0">
                            <?php
                                foreach ($funtype as $key => $funder) 
                                {
                                    if ($funder != 'None')
                                    {
                                        $funderData = $scdb->get_row("SELECT sofName, sofCode FROM funders WHERE ID = '" . $funder . "';"); 
                                ?>
                                        <div class="row py-2">
                                            <div class="col-4"><strong>Funder <?= $key + 1; ?>:</strong></div>
                                            <div class="col-8 d-flex justify-content-end"><?= $funderData->sofCode . " - " . $funderData->sofName; ?></div>
                                        </div>
                                        <hr class="my-0">
                                <?php 
                                    }
                                }

                                if (!is_array($funtype) || count($funtype) == 0)
                                {
                            ?>
                                    <div class="row py-2">
                                        <div class="col-12 text-center">This course has no funders.</div>
                                    </div>
                                    <hr class="my-0">
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-8">
                    <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#activeCohorts" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Active Cohorts</span></a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#archivedCohorts" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Archived Cohorts</span></a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#aims" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Aims</span></a></li>
                    </ul>
                    <div class="tab-content mt-2">
                        <div class="tab-pane active" id="activeCohorts" role="tabpanel">
                            <?php
                                $table = new simpleTable("courseActiveCohorts");
                                
                                $table->setHeaders(["Name", "SOF", "PLH", "Tutors", "Start", "End", "Capacity", "Tools"]);
                                $table->setQuery("SELECT cc.*, MIN(ca.start_date) AS startDate, max(ca.end_date) AS endDate 
                                    FROM course_cohorts cc 
                                    LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID 
                                    WHERE cc.active = 1 
                                    AND cc.courseID = '" . $courseID . "' 
                                    GROUP BY cc.ID
                                ;");

                                $table->setSearchable();
                                $table->setFullSort();
                                $table->setPageControl();
                                $table->setLengthControl();
                                $table->setSort(0, "ASC");
                                $table->setEmptyText("There are no cohorts that match your criteria");
                                $table->setLengthControlText("Cohort");
                                $table->setLengthOptions([0, 10, 25, 50, 100]);

                                $table->setMappings(function ($record) use ($scdb)
                                {
                                    $sof = $scdb->get_var("SELECT sofName FROM funders WHERE ID = '" . $record->sof . "';");
                                    $learnerCount = $scdb->get_var("SELECT COUNT(*) FROM learner_courses WHERE cohortID = '" . $record->ID . "'");
                                    $tutors = [];
                                    $tutorList = "";
                                    $postcodeList = "";
                                    $plh = 0;
                                    $startList = "";
                                    $endList = "";

                                    $cohortAims = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $record->ID . "';");

                                    foreach ($cohortAims as $key => $cohortAim)
                                    {
                                        $plh += $cohortAim->plh;
                                        $tutors[] = $cohortAim->tutorID;
                                        $tutors[] = $cohortAim->supportTutorID;
                                        $tutors[] = $cohortAim->tutorID3;
                                        $tutors[] = $cohortAim->tutorID4;

                                        if ($key != 0)
                                        {
                                            $postcodeList .= "<br>";
                                            $startList .= "<br>";
                                            $endList .= "<br>";
                                        }
                                        
                                        $startList .= date('jS M Y', strtotime($cohortAim->start_date));
                                        $endList .= date('jS M Y', strtotime($cohortAim->end_date));

                                        if ($cohortAim->deliveryPostcode <= 97 && $cohortAim->deliveryPostcode != 0) 
                                        {
                                            $postcodeList .= $scdb->get_var("SELECT postcode FROM venues WHERE ID = '" . $cohortAim->deliveryPostcode . "';");
                                        } 
                                        else if ($cohortAim->deliveryPostcode == 0)
                                        {
                                            $postcodeList .= "ZZ99 9ZZ";
                                        } 
                                        else 
                                        {
                                            $postcodeList .= $ca->postcodeOther;
                                        }
                                    }

                                    foreach ($tutors as $key => $tutor) 
                                    {
                                        if ($tutor != 0 && $tutor != "")
                                        {
                                            if ($tutorList != "")
                                            {
                                                $tutorList .= "<br>";
                                            }
                                            $tutorName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS tutorName FROM admin_users WHERE userID = '" . $tutor . "';");
                                            $tutorList .= $tutorName;
                                        }
                                    }

                                    $tutorList = $tutorList != "" ? $tutorList : "No Tutors";

                                    $percent = ceil(($learnerCount / $record->capacity) * 100);
                                    $capacity = "
                                        <div class='taskBar' title='" . ($record->capacity - $learnerCount) . " spaces remaining.'>
                                            <div class='taskPercent' style='width: " . $percent . "%;' title='" .  $learnerCount . " spaces filled.'></div>
                                        </div>
                                    ";

                                    $sofName = $sof ? $sof : "No Funder";

                                    $tools = "
                                        <a href='duplicate-cohort.php?cid=" . $record->ID . "'><i class='fas fa-copy fa-lg'></i></a> | 
                                        <a href='edit-cohort.php?chid=" . $record->ID . "'><i class='fas fa-pencil-alt fa-lg'></i></a> | 
                                        <a href='del-cohort.php?id=" . $record->ID . "&tcid=" . $record->courseID . "'><i class='fas fa-trash-alt fa-lg' style='color:red;'></i></a>
                                    ";

                                    $title = "<a href='view-cohort.php?cid=" . $record->ID . "'><strong>" . $record->cohortNumber . "</strong></a>";

                                    return [
                                        [$title, $sofName, $plh . " Hours", $tutorList, $startList, $endList, $capacity, $tools],
                                        [$record->cohortNumber, $sofName, $plh, $tutorList, $startList, $endList, $percent, 1]
                                    ];
                                });

                                $table->buildTable();
                            ?>
                        </div>
                        
                        <div class="tab-pane" id="archivedCohorts" role="tabpanel">
                            <?php
                                $table = new simpleTable("courseArchivedCohorts");
                                
                                $table->setHeaders(["Name", "SOF", "PLH", "Tutors", "Start", "End", "Capacity", "Tools"]);
                                $table->setQuery("SELECT cc.*, MIN(ca.start_date) AS startDate, max(ca.end_date) AS endDate 
                                    FROM course_cohorts cc 
                                    LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID 
                                    WHERE cc.active = 0 
                                    AND cc.courseID = '" . $courseID . "' 
                                    GROUP BY cc.ID
                                ;");

                                $table->setSearchable();
                                $table->setFullSort();
                                $table->setPageControl();
                                $table->setLengthControl();
                                $table->setSort(0, "ASC");
                                $table->setEmptyText("There are no cohorts that match your criteria");
                                $table->setLengthControlText("Cohort");
                                $table->setLengthOptions([0, 10, 25, 50, 100]);

                                $table->setMappings(function ($record) use ($scdb)
                                {
                                    $sof = $scdb->get_var("SELECT sofName FROM funders WHERE ID = '" . $record->sof . "';");
                                    $learnerCount = $scdb->get_var("SELECT COUNT(*) FROM learner_courses WHERE cohortID = '" . $record->ID . "'");
                                    $tutors = [];
                                    $tutorList = "";
                                    $postcodeList = "";
                                    $plh = 0;
                                    $startList = "";
                                    $endList = "";

                                    $cohortAims = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $record->ID . "';");

                                    foreach ($cohortAims as $key => $cohortAim)
                                    {
                                        $plh += $cohortAim->plh;
                                        $tutors[] = $cohortAim->tutorID;
                                        $tutors[] = $cohortAim->supportTutorID;
                                        $tutors[] = $cohortAim->tutorID3;
                                        $tutors[] = $cohortAim->tutorID4;

                                        if ($key != 0)
                                        {
                                            $postcodeList .= "<br>";
                                            $startList .= "<br>";
                                            $endList .= "<br>";
                                        }
                                        
                                        $startList .= date('jS M Y', strtotime($cohortAim->start_date));
                                        $endList .= date('jS M Y', strtotime($cohortAim->end_date));

                                        if ($cohortAim->deliveryPostcode <= 97 && $cohortAim->deliveryPostcode != 0) 
                                        {
                                            $postcodeList .= $scdb->get_var("SELECT postcode FROM venues WHERE ID = '" . $cohortAim->deliveryPostcode . "';");
                                        } 
                                        else if ($cohortAim->deliveryPostcode == 0)
                                        {
                                            $postcodeList .= "ZZ99 9ZZ";
                                        } 
                                        else 
                                        {
                                            $postcodeList .= $ca->postcodeOther;
                                        }
                                    }

                                    foreach ($tutors as $key => $tutor) 
                                    {
                                        if ($tutor != 0 && $tutor != "")
                                        {
                                            if ($tutorList != "")
                                            {
                                                $tutorList .= "<br>";
                                            }
                                            $tutorName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS tutorName FROM admin_users WHERE userID = '" . $tutor . "';");
                                            $tutorList .= $tutorName;
                                        }
                                    }

                                    $tutorList = $tutorList != "" ? $tutorList : "No Tutors";

                                    $percent = ceil(($learnerCount / $record->capacity) * 100);
                                    $capacity = "
                                        <div class='taskBar' title='" . ($record->capacity - $learnerCount) . " spaces remaining.'>
                                            <div class='taskPercent' style='width: " . $percent . "%;' title='" .  $learnerCount . " spaces filled.'></div>
                                        </div>
                                    ";

                                    $sofName = $sof ? $sof : "No Funder";

                                    $tools = "
                                        <a href='duplicate-cohort.php?cid=" . $record->ID . "'><i class='fas fa-copy fa-lg'></i></a> | 
                                        <a href='edit-cohort.php?chid=" . $record->ID . "'><i class='fas fa-pencil-alt fa-lg'></i></a> | 
                                        <a href='del-cohort.php?id=" . $record->ID . "&tcid=" . $record->courseID . "'><i class='fas fa-trash-alt fa-lg' style='color:red;'></i></a>
                                    ";

                                    $title = "<a href='view-cohort.php?cid=" . $record->ID . "'><strong>" . $record->cohortNumber . "</strong></a>";

                                    return [
                                        [$title, $sofName, $plh . " Hours", $tutorList, $startList, $endList, $capacity, $tools],
                                        [$record->cohortNumber, $sofName, $plh, $tutorList, $startList, $endList, $percent, 1]
                                    ];
                                });

                                $table->buildTable();
                            ?>
                        </div>
                        
                        <div class="tab-pane" id="aims" role="tabpanel">
                            <?php
                                if ($course->eportfolio == 0)
                                {
                                    $table = new simpleTable("courseAims");
                                    
                                    $table->setHeaders(["Name", "Reference", "GLH", "Value"]);
                                    $table->setQuery("SELECT * FROM course_aims WHERE courseID = '" . $courseID . "';");

                                    $table->setSearchable();
                                    $table->setFullSort();
                                    $table->setPageControl();
                                    $table->setLengthControl();
                                    $table->setSort(0, "ASC");
                                    $table->setEmptyText("There are no aims that match your criteria");
                                    $table->setLengthControlText("Aim");
                                    $table->setLengthOptions([0, 10, 25, 50, 100]);

                                    $table->setMappings(function ($record) use ($scdb)
                                    {
                                        $caim = $scdb->get_row("SELECT * FROM our_aims WHERE ID = '" . $record->aimID . "';");

                                        $title = "<strong>" . $caim->aimName . "</strong>";

                                        return [
                                            [$title, $caim->aimRef, $caim->glh . " Hours", $caim->fundingVal],
                                            [$caim->aimName, $caim->aimRef, $caim->glh, $caim->fundingVal]
                                        ];
                                    });

                                    $table->buildTable();
                                }
                                else
                                {
                                    $table = new simpleTable("courseAimsEPS");
                                    
                                    $table->setHeaders(["Name", "Reference", "Length", "GLH"]);
                                    $table->setQuery("SELECT m.aimID, m.glh, m.length FROM eps_course_modules cm LEFT JOIN eps_modules m ON cm.moduleID = m.ID WHERE cm.courseID = '" . $course->eportfolio . "' AND m.aimID != 0;");

                                    $table->setSearchable();
                                    $table->setFullSort();
                                    $table->setPageControl();
                                    $table->setLengthControl();
                                    $table->setSort(0, "ASC");
                                    $table->setEmptyText("There are no aims that match your criteria");
                                    $table->setLengthControlText("Aim");
                                    $table->setLengthOptions([0, 10, 25, 50, 100]);

                                    $table->setMappings(function ($record) use ($scdb)
                                    {
                                        $caim = $scdb->get_row("SELECT * FROM our_aims WHERE ID = '" . $record->aimID . "';");

                                        $title = "<strong>" . $caim->aimName . "</strong>";

                                        return [
                                            [$title, $caim->aimRef, $record->length . " Days", $record->glh . " Hours"],
                                            [$caim->aimName, $caim->aimRef, $record->length, $record->glh]
                                        ];
                                    });

                                    $table->buildTable();
                                }
                            ?>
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
        });
    });
    $(function () {
        $('#completed_cohorts').DataTable({
            "order": [
                [0, 'asc']
            ],
            "displayLength": 25,
            "scrollY": '400px',
        });
    });
</script>
</body>

</html>