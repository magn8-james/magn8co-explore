<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_aim'] == 'add_aim') {

    $courseName = isset($_POST['course_name']) ? addslashes($_POST['course_name']) : "";
    $displayName = isset($_POST['display_name']) ? addslashes($_POST['display_name']) : "";
    $deliveryType = isset($_POST['deliveryType']) ? addslashes($_POST['deliveryType']) : "";
    $funderConRef = isset($_POST['funderConRef']) ? (string) addslashes($_POST['funderConRef']) : "";
    $englishLevel = isset($_POST['englishLevel']) ? (int)$_POST['englishLevel'] : null;
    $mathsLevel = isset($_POST['mathsLevel']) ? (int)$_POST['mathsLevel'] : null;
    $itLevel = isset($_POST['itLevel']) ? (int)$_POST['itLevel'] : null;


    $insertArgs =
        [
            "courseName" => $courseName,
            "displayName" => $displayName,
            "deliveryType" => $deliveryType,
            "sof" => $sof,
            "funderConRef" => $funderConRef,
            "active" => 1,
            "englishLevel" => $englishLevel,
            "mathsLevel" => $mathsLevel,
            "itLevel" => $itLevel
        ];

    simpleInsert("courses", $insertArgs);

    $getID = $scdb->get_row("SELECT ID FROM courses WHERE courseName = '" . $_POST['course_name'] . "' ORDER BY ID DESC");

    if (isset($_POST['aims'])) {
        foreach ($_POST['aims'] as $aim) {
            $insertArgs = [
                "courseID" => $getID->ID,
                "aimID" => $aim['aimId']
            ];
            simpleInsert("course_aims", $insertArgs);
        }
    }

    if (isset($_POST['sof'])) {
        $update = $scdb->query("UPDATE courses SET sof = '" . serialize($_POST['sof']) . "' WHERE ID = " . $getID->ID);
    }

    header('Location: view-course.php?tcid=' . $getID->ID);
}

$englishLevels = $scdb->get_results("SELECT * FROM subject_levels where type = 0 ORDER BY levelOrder");
$mathsLevels = $scdb->get_results("SELECT * FROM subject_levels where type = 1 ORDER BY levelOrder");
$itLevels = $scdb->get_results("SELECT * FROM subject_levels where type = 2 ORDER BY levelOrder");

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Build a Course</p>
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
                    <!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600">Build a Course</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="our-courses.php">All Courses</a></li>
                                <li class="breadcrumb-item active">Build a Course</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <form class="col-12 col-md-8" method="post">
                        <div class="form-horizontal p-t-20">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Course Details</h4>
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="email_address" class="col-sm-12 control-label">Course Name *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                                <input type="text" name="course_name" class="form-control" id="Course Name" placeholder="Course Name" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="email_address" class="col-sm-12 control-label">Display Name *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                                <input type="text" name="display_name" class="form-control" id="Display Name" placeholder="Display Name" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="deliveryType" class="col-sm-6 control-label">Delivery Type: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <select class="form-control" id="deliveryType" name="deliveryType">
                                                    <option value="" selected>--- please select ---</option>
                                                    <option value="Bootcamp" <?php echo $fun['deliveryType'] == "Bootcamp" ? "selected" : null ?>>Bootcamp</option>
                                                    <option value="ASF" <?php echo $fun['deliveryType'] == "ASF" ? "selected" : null ?>>ASF</option>
                                                    <option value="Multiply" <?php echo $fun['deliveryType'] == "Multiply" ? "selected" : null ?>>Multiply</option>
                                                    <option value="Mixed" <?php echo $fun['deliveryType'] == "Mixed" ? "selected" : null ?>>Mixed</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- <div class="col-sm-6">
                                            <label for="schedule" class="col-sm-12 control-label">Schedule: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <select class="form-control" name="schedule">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    $schedules = $scdb->get_results("SELECT * FROM schedules;");
                                                    foreach ($schedules as $schedule) {
                                                    ?>
                                                        <option value="<?php echo $schedule->ID; ?>" <?php echo $schedule->ID == $tc['scheduleID'] ? "selected" : null; ?>><?php echo $schedule->title; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div> -->
                                    </div>
                                    <!-- Combined Dropdowns for English, Maths, and IT Level -->
                                    <div class="form-group row">
                                        <!-- Dropdown for English Level (Type 0) -->
                                        <div class="col-sm-4">
                                            <label for="englishLevel" class="control-label">Minimum English Level: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                                <select class="form-control" id="englishLevel" name="englishLevel">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    foreach ($englishLevels as $level) {
                                                        echo '<option value="' . htmlspecialchars($level->ID) . '">' . htmlspecialchars($level->level) . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Dropdown for Maths Level (Type 1) -->
                                        <div class="col-sm-4">
                                            <label for="mathsLevel" class="control-label">Minimum Maths Level: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-calculator"></i></span>
                                                </div>
                                                <select class="form-control" id="mathsLevel" name="mathsLevel">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    foreach ($mathsLevels as $level) {
                                                        echo '<option value="' . htmlspecialchars($level->ID) . '">' . htmlspecialchars($level->level) . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Dropdown for IT Level (Type 2) -->
                                        <div class="col-sm-4">
                                            <label for="itLevel" class="control-label">Minimum IT Level: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-laptop"></i></span>
                                                </div>
                                                <select class="form-control" id="itLevel" name="itLevel">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    foreach ($itLevels as $level) {
                                                        echo '<option value="' . htmlspecialchars($level->ID) . '">' . htmlspecialchars($level->level) . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <h4 class="card-title section_title">Please select the source of funding: </h4>
                                    <!-- <div class="col-sm-12 row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Learners Contracted</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-users"></i></span></div>
                                                <input type="number" class="form-control" name="conLearners" placeholder="Learners Contracted">
                                            </div>
                                        </div>
                                    </div> -->
                                    <div>
                                        <label class="col-sm-12 control-label">None: </label>
                                        <div class="d-flex flex-wrap">
                                            <div class="col-4">
                                                <label class="row align-items-center mt-4">
                                                    <div class="col-2 text-center">
                                                        <input type="checkbox" name="sof[]" class="jp-tick" value="None">
                                                    </div>
                                                    <div class="col-9">
                                                        <span class="control-label">No Funder</span>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="fundersBootcamp" class="hidden">
                                        <label for="userlevel" class="col-sm-12 control-label mt-2">Bootcamp: </label>
                                        <div class="d-flex flex-wrap">
                                            <?php
                                            $funders = $scdb->get_results("SELECT * FROM funders WHERE deliveryType = 'Bootcamp' ORDER BY ID ASC");
                                            foreach ($funders as $funder) {
                                            ?>
                                                <div class="col-4">
                                                    <label class="row align-items-center mt-4">
                                                        <div class="col-2 text-center">
                                                            <input type="checkbox" name="sof[]" class="jp-tick" value="<?php echo $funder->ID; ?>">
                                                        </div>
                                                        <div class="col-9">
                                                            <span class="control-label"><?php echo $funder->sofCode . " - " . $funder->sofName; ?></span>
                                                        </div>
                                                    </label>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div id="fundersAEB" class="hidden">
                                        <label for="userlevel" class="col-sm-12 control-label mt-2">AEB: </label>
                                        <div class="d-flex flex-wrap">
                                            <?php
                                            $funders = $scdb->get_results("SELECT * FROM funders WHERE deliveryType = 'AEB' ORDER BY ID ASC");
                                            foreach ($funders as $funder) {
                                            ?>
                                                <div class="col-4">
                                                    <label class="row align-items-center mt-4">
                                                        <div class="col-2 text-center">
                                                            <input type="checkbox" name="sof[]" class="jp-tick" value="<?php echo $funder->ID; ?>">
                                                        </div>
                                                        <div class="col-9">
                                                            <span class="control-label"><?php echo $funder->sofCode . " - " . $funder->sofName; ?></span>
                                                        </div>
                                                    </label>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div id="fundersMultiply" class="hidden">
                                        <label for="userlevel" class="col-sm-12 control-label mt-2">Multiply: </label>
                                        <div class="d-flex flex-wrap">
                                            <?php
                                            $funders = $scdb->get_results("SELECT * FROM funders WHERE deliveryType = 'Multiply' ORDER BY ID ASC");
                                            foreach ($funders as $funder) {
                                            ?>
                                                <div class="col-4">
                                                    <label class="row align-items-center mt-4">
                                                        <div class="col-2 text-center">
                                                            <input type="checkbox" name="sof[]" class="jp-tick" value="<?php echo $funder->ID; ?>">
                                                        </div>
                                                        <div class="col-9">
                                                            <span class="control-label"><?php echo $funder->sofCode . " - " . $funder->sofName; ?></span>
                                                        </div>
                                                    </label>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div id="fundersUnassigned" class="hidden">
                                        <label for="userlevel" class="col-sm-12 control-label mt-2">Unassigned: </label>
                                        <div class="d-flex flex-wrap">
                                            <?php
                                            $funders = $scdb->get_results("SELECT * FROM funders WHERE deliveryType = '' ORDER BY ID ASC");
                                            foreach ($funders as $funder) {
                                            ?>
                                                <div class="col-4">
                                                    <label class="row align-items-center mt-4">
                                                        <div class="col-2 text-center">
                                                            <input type="checkbox" name="sof[]" class="jp-tick" value="<?php echo $funder->ID; ?>">
                                                        </div>
                                                        <div class="col-9">
                                                            <span class="control-label"><?php echo $funder->sofCode . " - " . $funder->sofName; ?></span>
                                                        </div>
                                                    </label>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label for="tel" class="col-sm-12 mt-4 control-label">Contract Reference</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                            <input type="text" class="form-control" name="funderConRef" placeholder="Funder Contract Reference" value="">
                                        </div>
                                    </div>

                                    <h4 class="card-title section_title mt-4">Add Aims: </h4>

                                    <?php
                                    if ($fail == 1) { ?>
                                        <div class="more_bg">
                                            <?php echo $fail_copy; ?>
                                        </div>
                                    <?php } ?>
                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Please choose a Learning Aim: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="aim">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $aims = $scdb->get_results("SELECT * FROM our_aims ORDER BY aimName ASC");
                                                    foreach ($aims as $aim) { ?>
                                                        <option value="<?php echo $aim->ID . '_' . $aim->aimRef; ?>"><?php echo $aim->aimName; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row mt-4">
                                        <div class="col-sm-9">
                                            <button type="button" id="" class="btn btn-info btn-lg waves-effect waves-light">Add Aim</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" name="add_aim" value="add_aim" class="btn btn-info btn-lg waves-effect waves-light">Add Course</button>
                                <a href="our-courses.php">
                                    <button type="button" class="btn btn-secondary btn-lg">Cancel</button>
                                </a>
                            </div>
                        </div>
                    </form>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h4 class="card-title section_title">Information</h4>
                                <p>When building a new course for offering, do the following...</p>
                                <p>Give the Course a name and a display name (for Learner Convenience e.g. courses showing on eoi).</p>
                                <p>Change the delivery type to suit the course.</p>
                                <p>Add a minimum academic level for learners able to join the course.</p>
                                <p>Choose the Learning Aim(s) - can choose multiple.</p>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Aims Added to this Course</h4>
                                <div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Aim Reference</th>
                                                <th>Aim Name</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody id="aim_table">
                                        </tbody>
                                    </table>
                                </div>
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
        $("#deliveryType").change(function() {
            if ($(this).val() == 'Bootcamp') {
                $("#fundersBootcamp").removeClass('hidden');
                $("#fundersAEB").addClass('hidden');
                $("#fundersMultiply").addClass('hidden');
                $("#fundersUnassigned").addClass('hidden');
            } else if ($(this).val() == 'AEB') {
                $("#fundersBootcamp").addClass('hidden');
                $("#fundersAEB").removeClass('hidden');
                $("#fundersMultiply").addClass('hidden');
                $("#fundersUnassigned").addClass('hidden');
            } else if ($(this).val() == 'Multiply') {
                $("#fundersBootcamp").addClass('hidden');
                $("#fundersAEB").addClass('hidden');
                $("#fundersMultiply").removeClass('hidden');
                $("#fundersUnassigned").addClass('hidden');
            } else if ($(this).val() == 'Mixed') {
                $("#fundersBootcamp").removeClass('hidden');
                $("#fundersAEB").removeClass('hidden');
                $("#fundersMultiply").removeClass('hidden');
                $("#fundersUnassigned").removeClass('hidden');
            } else {
                $("#fundersBootcamp").addClass('hidden');
                $("#fundersAEB").addClass('hidden');
                $("#fundersMultiply").addClass('hidden');
                $("#fundersUnassigned").addClass('hidden');
            }
        });

        $(document).ready(function() {
            let selectedAims = [];

            $('.btn-info[type="button"]').click(function() {
                let aimSelect = $('select[name="aim"]');
                let aimId = aimSelect.val().split('_')[0];
                let aimRef = aimSelect.val().split('_')[1];

                //stop dupes
                if (!aimId || selectedAims.some(aim => aim.aimId === aimId)) {
                    return;
                }
                let aimName = aimSelect.find('option:selected').text();
                selectedAims.push({
                    aimId: aimId,
                    aimName: aimName,
                    aimRef: aimRef
                });
                updateAimTable();
                addHiddenInputs();
                aimSelect.val('');
            });

            function updateAimTable() {
                let tableBody = $('#aim_table');
                tableBody.empty();

                selectedAims.forEach((aim, index) => {
                    tableBody.append(`
                        <tr>
                            <td>${aim.aimRef}</td>
                            <td>${aim.aimName}</td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-aim" 
                                        data-index="${index}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `);
                });
            }

            function addHiddenInputs() {
                $('.temp-aim-input').remove();

                selectedAims.forEach((aim, index) => {
                    $('form').append(`
                        <input type="hidden" class="temp-aim-input" 
                            name="aims[${index}][aimId]" value="${aim.aimId}">
                    `);
                });
            }

            $(document).on('click', '.remove-aim', function() {
                let index = $(this).data('index');
                selectedAims.splice(index, 1);
                updateAimTable();
                addHiddenInputs();
            });
        });
    </script>
</body>

</html>