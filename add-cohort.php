<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
session_start();

$tcid = isset($_GET['tcid']) ? $_GET['tcid'] : $_SESSION['tcid'];
$tc = $scdb->get_results("SELECT * FROM courses WHERE ID = '" . $tcid . "'", ARRAY_A)[0];
$courseAims = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $tcid . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_cohort'] == 'add_cohort') 
{
    $nds = $scdb->get_results("SELECT * FROM funders");
    foreach ($nds as $nd) 
    {
        if ($_POST['sof'] == $nd->ID) 
        {
            $postName = "cohortLocation_" . $nd->ID;
        }
    }
    $empID = isset($_POST['empID']) ? intval($_POST['empID']) : 0;
    $jcID = isset($_POST['jcID']) ? intval($_POST['jcID']) : 0;

    $insertArgs = 
    [
        'courseID' => intval($tcid),
        'cohortNumber' => $_POST['cohortNumber'],
        'target' => $_POST['target'],
        'capacity' => intval($_POST['capacity']),
        'sof' => intval($_POST['sof']),
        'sub_category' => intval($_POST['sub_category']),
        'contractID' => $_POST['contractID'],
        'online' => intval($_POST['courseDelivery']),
        'cohortLocation' => $_POST['cohortLocation'],
        'createDate' => time()
    ];

    $inserted = simpleInsert("course_cohorts", $insertArgs);
    $cohortID = $inserted->ID;

    foreach ($courseAims as $key => $courseAim)
    {
        if ($_POST['postcode_' . $key] == 98 || $_POST['postcode_' . $key] == 99) 
        {
            $po = $_POST['other_postcode_' . $key];
        } 
        else 
        {
            $po = '';
        }

        $insertArgs = 
        [
            'cohortID' => $cohortID,
            'aimID' => $courseAim->aimID,
            'tutorID' => intval($_POST['tutor_' . $key]),
            'plh' => floatval($_POST['plh_' . $key]),
            'deliveryPostcode' => $_POST['postcode_' . $key],
            'postcodeOther' => $po,
            'start_date' => $_POST['startDate_' . $key],
            'end_date' => $_POST['endDate_' . $key]
        ];

        $inserted = simpleInsert("cohort_aims", $insertArgs);
    }

    header('Location: view-course.php?tcid=' . $tcid);
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>

    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add a cohort</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Add Cohort");
                    close_breadcrumbs();
                ?>

                <form class="row" method="post">
                    <div class="col-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Cohort Details</h4>
                                <hr class="mt-2 mb-0">
                                <div class="row py-2">
                                    <div class="col-6 d-flex align-items-center"><strong>Cohort Name:</strong></div>
                                    <div class="col-6">
                                        <input type="text" name="cohortNumber" class="form-control" placeholder="Cohort Name..." required>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 d-flex align-items-center"><strong>Learners:</strong></div>
                                    <div class="col-3">
                                        <input type="number" name="target" class="form-control" placeholder="Minimum Target..." required>
                                    </div>
                                    <div class="col-3">
                                        <input type="number" name="capacity" class="form-control" placeholder="Max Capacity..." required>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 d-flex align-items-center"><strong>Source of Funding:</strong></div>
                                    <div class="col-3">
                                        <select name="sof" class="form-control" required>
                                            <option value="" selected>--- Select Funder ---</option>
                                            <?php
                                                $funtype = unserialize($tc['sof']) ?: [];
                                                foreach ($funtype as $funID) 
                                                {
                                                    $fun = $scdb->get_row("SELECT * FROM funders WHERE ID = '" . $funID . "';");
                                            ?>
                                                    <option value="<?= $funID; ?>"><?= $fun->sofName; ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <select name="sub_category" class="form-control">
                                            <option value="" selected>--- Select Category ---</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Contract ID:</strong></div>
                                    <div class="col-4">
                                        <input type="text" name="contractID" class="form-control" placeholder="Contract ID...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Location Type:</strong></div>
                                    <div class="col-4">
                                        <select name="courseDelivery" id="delivery" class="form-control" required>
                                            <option value="">--- Please Select ---</option>
                                            <option value="1">Online Delivery</option>
                                            <option value="2">Classroom Delivery</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Delivery Location:</strong></div>
                                    <div class="col-4">
                                        <input type="text" name="cohortLocation" class="form-control" placeholder="eg. Bury...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Add Cohort:</strong></div>
                                    <div class="col-4">
                                        <button type="submit" name="add_cohort" value="add_cohort" class="btn btn-success btn-block">Add Cohort</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Learning Aims</h4>
                                <hr class="mt-2 mb-0">
                                <?php
                                    if ($tc['eportfolio'] == 0)
                                    {
                                        $aims = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $tcid . "';");

                                        foreach ($aims as $key => $aim) 
                                        {
                                            $aimDetails = $scdb->get_row("SELECT * FROM our_aims WHERE ID = '" . $aim->aimID . "';");
                                ?>
                                            <div class="row py-2">
                                                <div class="col-12"><h4><strong><?= $aimDetails->aimRef . " - " . $aimDetails->aimName; ?></strong></h4></div>
                                                <div class="col-12">
                                                    <div style="background-color: #F5F5F5; border-left: 2px solid #CCCCCC;" class="py-1 pl-2 pr-1">
                                                        <div class="row">
                                                            <div class="col-8 d-flex align-items-center"><strong>Start Date:</strong></div>
                                                            <div class="col-4">
                                                                <input type="datetime-local" name="startDate_<?= $key; ?>" class="form-control" required>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-1">
                                                            <div class="col-8 d-flex align-items-center"><strong>End Date:</strong></div>
                                                            <div class="col-4">
                                                                <input type="datetime-local" name="endDate_<?= $key; ?>" class="form-control" required>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-1">
                                                            <div class="col-8 d-flex align-items-center"><strong>Tutor:</strong></div>
                                                            <div class="col-4">
                                                                <select name="tutor_<?= $key; ?>" class="form-control">
                                                                    <option value="" selected>--- Please Select ---</option>
                                                                    <?php
                                                                        $tuts = $scdb->get_results("SELECT a.* FROM accounts a LEFT JOIN account_roles ar ON a.ID = ar.accountID WHERE ar.roleID = '3';");
                                                                        foreach ($tuts as $tut) 
                                                                        {
                                                                    ?>
                                                                            <option value="<?= $tut->ID; ?>"><?= $tut->firstName . " " . $tut->lastName; ?></option>
                                                                    <?php
                                                                        } 
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-1">
                                                            <div class="col-8 d-flex align-items-center"><strong>Planned Learning Hours:</strong></div>
                                                            <div class="col-4">
                                                                <input type="number" step="0.01" class="form-control" name="plh_<?= $key; ?>" placeholder="eg. 21.5" required>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-1">
                                                            <div class="col-8 d-flex align-items-center"><strong>Delivery Postcode:</strong></div>
                                                            <div class="col-4">
                                                                <select name="postcode_<?= $key; ?>" class="form-control" id="postcode_<?= $key; ?>">
                                                                    <option value="" selected>--- please select ---</option>
                                                                    <option value="ZZ99 9ZZ">ZZ99 9ZZ</option>
                                                                    <option value="98">At Learners Workplace</option>
                                                                    <?php
                                                                        $asscs = $scdb->get_results("SELECT * FROM venues WHERE active = '1';");
                                                                        foreach ($asscs as $assc) 
                                                                        {
                                                                    ?>
                                                                            <option value="<?= $assc->ID; ?>"><?= $assc->venueName; ?></option>
                                                                    <?php
                                                                        } 
                                                                    ?>
                                                                    <option value="99">Other</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <script>
                                                            $("#postcode_<?= $key; ?>").change(function() 
                                                            {
                                                                $("#other_<?= $key; ?>").addClass('hidden');
                                                                if ($(this).val() == 98 || $(this).val() == 99) $("#other_<?= $key; ?>").removeClass('hidden');
                                                            });
                                                        </script>
                                                        <div class="row mt-1 hidden" id="other_<?= $key; ?>">
                                                            <div class="col-8 d-flex align-items-center"><strong>Other Postcode:</strong></div>
                                                            <div class="col-4">
                                                                <input type="text" name="other_postcode_<?= $key; ?>" class="form-control" placeholder="Delivery Postcode...">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                <?php
                                        }
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- <script>
                        $(document).ready(function() {
                            $("#autofill_<?php echo $i; ?>").click(function() {
                                var start = $("input[name=startDate_1]").val();
                                var end = $("input[name=endDate_1]").val();
                                var tut = $("select[name=tutor_1]").val();
                                var supTut = $("select[name=supportTutor_1]").val();
                                var plh = $("input[name=plh_1]").val();
                                var postcode = $("select[name=postcode_1]").val();
                                var conLearners = $("input[name=conLearners_1]").val();

                                $("input[name=startDate_<?php echo $i; ?>]").val(start);
                                $("input[name=endDate_<?php echo $i; ?>]").val(end);
                                $("select[name=tutor_<?php echo $i; ?>]").val(tut);
                                $("select[name=supportTutor_<?php echo $i; ?>]").val(supTut);
                                $("input[name=plh_<?php echo $i; ?>]").val(plh);
                                $("select[name=postcode_<?php echo $i; ?>]").val(postcode);
                                $("input[name=conLearners_<?php echo $i; ?>]").val(conLearners);
                            });
                        });
                    </script> -->
                </form>
            </div>
        </div>
    </div>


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
    <script src="dist/js/pca.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <script>
        $(document).ready(function() {
            $('select[name="sof"]').change(function() {
                var sofID = $(this).val();
                if (sofID) {
                    $.ajax({
                        type: 'POST',
                        url: 'fetch_sub_categories.php',
                        data: {
                            sofID: sofID
                        },
                        success: function(html) {
                            $('select[name="sub_category"]').html(html);
                        }
                    });
                } else {
                    $('select[name="sub_category"]').html('<option value="">--- please select ---</option>');
                }
            });
        });
    </script>

</body>

</html>