<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
session_start();

$cohortID = isset($_GET['chid']) ? $_GET['chid'] : 0;

// Get existing cohort data for editing
$existingCohort = $scdb->get_row("SELECT * FROM course_cohorts WHERE ID = '" . $cohortID . "'");
$existingCohortAims = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $cohortID . "'");

$tcid = isset($existingCohort->courseID) ? intval($existingCohort->courseID) : 0;

$tc = $scdb->get_results("SELECT * FROM courses WHERE ID = '" . $tcid . "'", ARRAY_A)[0];
$courseAims = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $tcid . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_cohort'] == 'edit_cohort') {
    $nds = $scdb->get_results("SELECT * FROM funders");
    foreach ($nds as $nd) {
        if ($_POST['sof'] == $nd->ID) {
            $postName = "cohortLocation_" . $nd->ID;
        }
    }
    $empID = isset($_POST['empID']) ? intval($_POST['empID']) : 0;
    $jcID = isset($_POST['jcID']) ? intval($_POST['jcID']) : 0;

    $updateArgs =
        [
            'cohortNumber' => $_POST['cohortNumber'],
            'target' => $_POST['target'],
            'capacity' => intval($_POST['capacity']),
            'sof' => intval($_POST['sof']),
            'sub_category' => intval($_POST['sub_category']),
            'contractID' => $_POST['contractID'],
            'online' => intval($_POST['courseDelivery']),
            'cohortLocation' => $_POST['cohortLocation']
        ];

    // Update cohort using simpleUpdate
    simpleUpdate('course_cohorts', $updateArgs, ['ID' => $cohortID]);

    // Update or insert cohort aims
    foreach ($courseAims as $key => $courseAim) {
        if ($_POST['postcode_' . $key] == 98 || $_POST['postcode_' . $key] == 99) {
            $po = $_POST['other_postcode_' . $key];
        } else {
            $po = '';
        }

        $aimData = [
            'tutorID' => intval($_POST['tutor_' . $key]),
            'plh' => floatval($_POST['plh_' . $key]),
            'deliveryPostcode' => $_POST['postcode_' . $key],
            'postcodeOther' => $po,
            'start_date' => $_POST['startDate_' . $key],
            'end_date' => $_POST['endDate_' . $key]
        ];

        // Check if cohort aim already exists
        $existingAim = $scdb->get_row("SELECT * FROM cohort_aims WHERE cohortID = '" . $cohortID . "' AND aimID = '" . $courseAim->aimID . "'");

        if ($existingAim) {
            // Update existing record using simpleUpdate
            simpleUpdate('cohort_aims', $aimData, ['cohortID' => $cohortID, 'aimID' => $courseAim->aimID]);
        } else {
            // Insert new record using simpleInsert (already in use)
            $aimData['cohortID'] = $cohortID;
            $aimData['aimID'] = $courseAim->aimID;
            simpleInsert("cohort_aims", $aimData);
        }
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
            <p class="loader__label">Edit Cohort</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit Cohort");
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
                                        <input type="text" name="cohortNumber" class="form-control" placeholder="Cohort Name..." value="<?= htmlspecialchars($existingCohort->cohortNumber ?? '') ?>" required>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 d-flex align-items-center"><strong>Learners:</strong></div>
                                    <div class="col-3">
                                        <input type="number" name="target" class="form-control" placeholder="Minimum Target..." value="<?= htmlspecialchars($existingCohort->target ?? '') ?>" required>
                                    </div>
                                    <div class="col-3">
                                        <input type="number" name="capacity" class="form-control" placeholder="Max Capacity..." value="<?= htmlspecialchars($existingCohort->capacity ?? '') ?>" required>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 d-flex align-items-center"><strong>Source of Funding:</strong></div>
                                    <div class="col-3">
                                        <select name="sof" class="form-control" required>
                                            <option value="">--- Select Funder ---</option>
                                            <?php
                                            $funtype = unserialize($tc['sof']) ?: [];
                                            foreach ($funtype as $funID) {
                                                $fun = $scdb->get_row("SELECT * FROM funders WHERE ID = '" . $funID . "';");
                                                $selected = ($existingCohort && $existingCohort->sof == $funID) ? 'selected' : '';
                                            ?>
                                                <option value="<?= $funID; ?>" <?= $selected ?>><?= $fun->sofName; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <select name="sub_category" class="form-control">
                                            <option value="">--- Select Category ---</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Contract ID:</strong></div>
                                    <div class="col-4">
                                        <input type="text" name="contractID" class="form-control" placeholder="Contract ID..." value="<?= htmlspecialchars($existingCohort->contractID ?? '') ?>">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Location Type:</strong></div>
                                    <div class="col-4">
                                        <select name="courseDelivery" id="delivery" class="form-control" required>
                                            <option value="">--- Please Select ---</option>
                                            <option value="1" <?= ($existingCohort && $existingCohort->online == 1) ? 'selected' : '' ?>>Online Delivery</option>
                                            <option value="2" <?= ($existingCohort && $existingCohort->online == 2) ? 'selected' : '' ?>>Classroom Delivery</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Delivery Location:</strong></div>
                                    <div class="col-4">
                                        <input type="text" name="cohortLocation" class="form-control" placeholder="eg. Bury..." value="<?= htmlspecialchars($existingCohort->cohortLocation ?? '') ?>">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Update Cohort:</strong></div>
                                    <div class="col-4">
                                        <button type="submit" name="edit_cohort" value="edit_cohort" class="btn btn-success btn-block">Update Cohort</button>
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
                                if ($tc['eportfolio'] == 0) {
                                    $aims = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $tcid . "';");

                                    foreach ($aims as $key => $aim) {
                                        $aimDetails = $scdb->get_row("SELECT * FROM our_aims WHERE ID = '" . $aim->aimID . "';");

                                        // Get existing cohort aim data
                                        $existingAim = null;
                                        foreach ($existingCohortAims as $eca) {
                                            if ($eca->aimID == $aim->aimID) {
                                                $existingAim = $eca;
                                                break;
                                            }
                                        }
                                ?>
                                        <div class="row py-2">
                                            <div class="col-12">
                                                <h4><strong><?= $aimDetails->aimRef . " - " . $aimDetails->aimName; ?></strong></h4>
                                            </div>
                                            <div class="col-12">
                                                <div style="background-color: #F5F5F5; border-left: 2px solid #CCCCCC;" class="py-1 pl-2 pr-1">
                                                    <div class="row">
                                                        <div class="col-8 d-flex align-items-center"><strong>Start Date:</strong></div>
                                                        <div class="col-4">
                                                            <input type="datetime-local" name="startDate_<?= $key; ?>" class="form-control" value="<?= $existingAim ? date('Y-m-d\TH:i', strtotime($existingAim->start_date)) : '' ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-1">
                                                        <div class="col-8 d-flex align-items-center"><strong>End Date:</strong></div>
                                                        <div class="col-4">
                                                            <input type="datetime-local" name="endDate_<?= $key; ?>" class="form-control" value="<?= $existingAim ? date('Y-m-d\TH:i', strtotime($existingAim->end_date)) : '' ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-1">
                                                        <div class="col-8 d-flex align-items-center"><strong>Tutor:</strong></div>
                                                        <div class="col-4">
                                                            <select name="tutor_<?= $key; ?>" class="form-control">
                                                                <option value="">--- Please Select ---</option>
                                                                <?php
                                                                $tuts = $scdb->get_results("SELECT a.* FROM accounts a LEFT JOIN account_roles ar ON a.ID = ar.accountID WHERE ar.roleID = '3';");
                                                                foreach ($tuts as $tut) {
                                                                    $selected = ($existingAim && $existingAim->tutorID == $tut->ID) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $tut->ID; ?>" <?= $selected ?>><?= $tut->firstName . " " . $tut->lastName; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-1">
                                                        <div class="col-8 d-flex align-items-center"><strong>Planned Learning Hours:</strong></div>
                                                        <div class="col-4">
                                                            <input type="number" step="0.01" class="form-control" name="plh_<?= $key; ?>" placeholder="eg. 21.5" value="<?= $existingAim ? htmlspecialchars($existingAim->plh) : '' ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-1">
                                                        <div class="col-8 d-flex align-items-center"><strong>Delivery Postcode:</strong></div>
                                                        <div class="col-4">
                                                            <select name="postcode_<?= $key; ?>" class="form-control" id="postcode_<?= $key; ?>">
                                                                <option value="">--- please select ---</option>
                                                                <option value="ZZ99 9ZZ" <?= ($existingAim && $existingAim->deliveryPostcode == 'ZZ99 9ZZ') ? 'selected' : '' ?>>ZZ99 9ZZ</option>
                                                                <option value="98" <?= ($existingAim && $existingAim->deliveryPostcode == '98') ? 'selected' : '' ?>>At Learners Workplace</option>
                                                                <?php
                                                                $asscs = $scdb->get_results("SELECT * FROM venues WHERE active = '1';");
                                                                foreach ($asscs as $assc) {
                                                                    $selected = ($existingAim && $existingAim->deliveryPostcode == $assc->ID) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $assc->ID; ?>" <?= $selected ?>><?= $assc->venueName; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                                <option value="99" <?= ($existingAim && $existingAim->deliveryPostcode == '99') ? 'selected' : '' ?>>Other</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <script>
                                                        $("#postcode_<?= $key; ?>").change(function() {
                                                            $("#other_<?= $key; ?>").addClass('hidden');
                                                            if ($(this).val() == 98 || $(this).val() == 99) $("#other_<?= $key; ?>").removeClass('hidden');
                                                        });

                                                        // Show other postcode field on load if needed
                                                        $(document).ready(function() {
                                                            if ($("#postcode_<?= $key; ?>").val() == 98 || $("#postcode_<?= $key; ?>").val() == 99) {
                                                                $("#other_<?= $key; ?>").removeClass('hidden');
                                                            }
                                                        });
                                                    </script>
                                                    <div class="row mt-1 <?= ($existingAim && ($existingAim->deliveryPostcode == '98' || $existingAim->deliveryPostcode == '99')) ? '' : 'hidden' ?>" id="other_<?= $key; ?>">
                                                        <div class="col-8 d-flex align-items-center"><strong>Other Postcode:</strong></div>
                                                        <div class="col-4">
                                                            <input type="text" name="other_postcode_<?= $key; ?>" class="form-control" placeholder="Delivery Postcode..." value="<?= $existingAim ? htmlspecialchars($existingAim->postcodeOther) : '' ?>">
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
                </form>
            </div>
        </div>
    </div>

    <footer class="footer">
        <?php include("inc/footer-text.php"); ?>
    </footer>
    </div>

    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <script src="dist/js/waves.js"></script>
    <script src="dist/js/sidebarmenu.js"></script>
    <script src="dist/js/custom.min.js"></script>
    <script src="dist/js/pca.js"></script>

    <script>
        $(document).ready(function() {
            // Load sub-categories on page load
            var initialSofID = $('select[name="sof"]').val();
            if (initialSofID) {
                $.ajax({
                    type: 'POST',
                    url: 'fetch_sub_categories.php',
                    data: {
                        sofID: initialSofID,
                        selectedSubCategory: <?= $existingCohort->sub_category ?? 0 ?>
                    },
                    success: function(html) {
                        $('select[name="sub_category"]').html(html);
                    }
                });
            }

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