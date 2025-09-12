<?php
include 'load.php';
include 'load-assessment.php';
$cus = getCustomer();
if (!$cus) {
    $_SESSION['onboardingID'] = "New";
    header('Location: assessment-contact-details.php?addlearner=1');
}

$conditions =
    [
        'ID' => $_SESSION['onboardingID']
    ];

$learner = simpleRow('leads', $conditions);


$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-lldd-health-concerns.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;
$pageTitle = $_SESSION['onboardingID'] == "New" ? "Onboarding Form" : "Edit " . $learner->firstName . " " . $learner->lastName;
$lldd = $scdb->get_row("SELECT * FROM onboarding_lldd_health WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);
$llddTypes = [];

if ($lldd && $lldd['lldd']) {
    $llddTypes = $scdb->get_results("SELECT * FROM onboarding_health_problems WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);
    $llddTypes = array_column($llddTypes, 'healthProblemID');
}

$useTypes = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if ($_POST['lldd'] == 1) {
        $useTypes = true;
    }

    $newLLDD = isset($_POST['lldd']) ? addslashes($_POST['lldd']) : "";

    $support = $_POST['support'] ? clean($_POST['support']) : '';
    $ehcp = $_POST['ehcp'] ? clean($_POST['ehcp']) : '';

    $isDifferent = !$lldd ||
        $lldd['lldd'] != $newLLDD ||
        $lldd['support'] != $support;

    if ($isDifferent) {
        $scdb->insert(
            'learner_history',
            [
                'leadID' => $_POST['leadID'],
                'action' => "Updated LLDD and Health Concerns",
                'userID' => $auid
            ]
        );
    }

    if ($lldd) {
        if ($_POST['lldd'] == 1) {
            $scdb->query(
                "UPDATE onboarding_lldd_health SET 
                lldd = 1, 
                support = '" . $support . "', 
				ehcp = '" . $ehcp . "'
                WHERE leadID = '" . $_POST['leadID'] . "'"
            );
        } else {
            $scdb->query(
                "UPDATE onboarding_lldd_health SET 
                lldd = '" . $newLLDD . "', 
                support = '', 
				ehcp = ''
                WHERE leadID = '" . $_POST['leadID'] . "'"
            );
        }
    } else {
        $scdb->insert(
            'onboarding_lldd_health',
            [
                'leadID' => $_POST['leadID'],
                'lldd' => $newLLDD,
                'support' => $support,
                'ehcp' => $ehcp
            ]
        );
    }

    if ($useTypes) {
        $scdb->query("DELETE FROM onboarding_health_problems WHERE leadID = '" . $_POST['leadID'] . "'");
        $lldd_type = isset($_POST['lldd_type']) ? $_POST['lldd_type'] : "";
        $lldd_primary = isset($_POST['lldd_primary']) ? $_POST['lldd_primary'] : "";
        foreach ($lldd_type as $type) {
            $scdb->insert(
                'onboarding_health_problems',
                [
                    'leadID' => (int)$_POST['leadID'],
                    'healthProblemID' => (int)$type,
                    "isPrimary" => $type == $lldd_primary ? 1 : 0
                ]
            );
        }
    }

    $_SESSION['onboardingID'] = $_POST['leadID'];
    header("Location: " . $next);
}

get_header_top();
?>

<link rel="stylesheet" href="/dist/css/assessment-modern.css">


<?php


get_header_end('assessment');


?>


<?php

echo '<div class="page-header-container mt-2">
    <h2 class="text-themecolor w600"><b>' . $pageTitle . '</b></h2>
    <a href="get-learner.php?id=' . $learner->ID . '">
        <button type="button" class="btn btn-info back-to-learner-btn">
            <i class="fas fa-user mr-2"></i> Back To Learner
        </button>
    </a>
</div>';
?>



<div class="row mt-2" id="assessment">
    <div class="assessment-nav">
        <?php include 'templates/partial/process.php'; ?>
    </div>
    <div class="col-12 col-md-6">
        <form class="form-horizontal" method="post">
            <input type="hidden" name="leadID" value="<?php echo $_SESSION['onboardingID'] ?>">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title"><?php echo $page->title ?></h2>
                    <hr>
                    <div class="form-group row mt-2">
                        <div class="col-sm-12">
                            <label for="userlevel" class="col-sm-12 control-label">Do you consider yourself to have any disabilities, health problems or learning difficulties?</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                <select class="form-control" name="lldd" id="lldd" required>
                                    <option value="" selected>--- please select ---</option>
                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LLDDHealthProb ORDER BY code ASC");
                                    foreach ($statuses as $stat) {
                                    ?>
                                        <option value="<?php echo $stat->code; ?>" <?php echo $lldd['lldd'] == $stat->code ? 'selected' : ''; ?>><?php echo $stat->be_display; ?></option>
                                    <?php } ?>
                                </select>
                                <script>
                                    // $("#lldd").change(function() {
                                    //     if ($(this).val() == 1) {
                                    //         $("#has_lldd").removeClass('hidden');
                                    //     } else {
                                    //         $("#has_lldd").addClass('hidden');
                                    //     }
                                    // });
                                </script>
                            </div>
                        </div>
                    </div>
                    <div id="has_lldd" <?php echo $lldd['lldd'] == '1' ? '' : 'class="hidden"'; ?>>
                        <div class="form-group row mt-3">
                            <div class="col-sm-12">
                                <label for="userlevel" class="col-sm-12 control-label">Type of LDD and / or Health Problem Disclosed?</label>
                            </div>
                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LDDCat ORDER BY code ASC");
                            foreach ($statuses as $stat) {
                                if (in_array($stat->code, [1, 2, 3])) {
                                    continue;
                                }
                            ?>
                                <div class="col-6">
                                    <label class="row">
                                        <div class="col-sm-1 text-right">
                                            <input type="checkbox" class="jp-tick lldd_type" value="<?php echo $stat->code; ?>" <?php echo in_array($stat->code, $llddTypes) ? 'checked' : ''; ?> name="lldd_type[]">
                                        </div>
                                        <div class="col-sm-11">
                                            <span><?php echo $stat->be_display; ?></span>
                                        </div>
                                    </label>
                                </div>
                            <?php } ?>
                        </div>

                        <div class="form-group row mt-4">
                            <div class="col-sm-12">
                                <label for="userlevel" class="col-sm-12 control-label">If you have ticked more than one above, please indicate which is your primary one:</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                    <select class="form-control" name="lldd_primary" id="primary">
                                        <option value="" selected id="default">--- please select ---</option>
                                    </select>
                                    <script>
                                        // $("#lldd").change(function() {
                                        //     if ($(this).val() == 1) {
                                        //         $("#has_lldd").removeClass('hidden');
                                        //     } else {
                                        //         $("#has_lldd").addClass('hidden');
                                        //     }
                                        // });
                                    </script>
                                </div>
                            </div>
                        </div>

                        <script>
                            // let concerns = {
                            //     <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LDDCat ldc LEFT JOIN onboarding_health_problems ahp ON ahp.healthProblemID = ldc.code ORDER BY code ASC");
                                    //     foreach ($statuses as $stat) {
                                    //         echo $stat->code . ': "' . $stat->be_display . '",' . PHP_EOL;
                                    //     } 
                                    ?>
                            // };

                            // let $primary = $('#primary');
                            // let updateFunc = function() {

                            //     $primary.children().remove();

                            //     $('input[name="lldd_type[]"]:checked').each(function(index, el) {
                            //         let value = el.value;

                            //         $primary.append("<option value='" + value + "'>" + concerns[value] + "</option>");
                            //     });
                            // };

                            // $(".lldd_type").change(updateFunc);
                            // $(document).ready(updateFunc);
                        </script>

                        <label class="mt-2">If you have ticked any of the above, please provide details, including any support you may need.</label>
                        <div class="form-group row mt-3">
                            <div class="col-sm-12">
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                    <textarea name="support" class="form-control" placeholder="detail here..." rows="5"> <?php echo $lldd['support']; ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <label>Do you have an Education Healthcare Plan? (EHCP)</label>
                            <div class="row">
                                <div class="col-sm-6 form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                        <select class="form-control" name="ehcp">
                                            <option>--- please select ---</option>
                                            <option value="Yes" <?php echo $lldd['ehcp'] ? 'selected' : ''; ?>>Yes</option>
                                            <option value="No" <?php echo $lldd['ehcp'] ? '' : 'selected'; ?>>No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>
        </form>
    </div>
    <div class="assessment-detail">
        <h3>Information</h3>
        <p>Fill in all fields possible. Pressing submit will move you onto the next section.</p>
        <p>All fields marked with a * are mandatory</p>
    </div>
</div>
</div>


<script>
    $(document).ready(function() {
        //function to update the required attribute on the LLDD types
        function updateLLDDRequirement() {
            if ($("#lldd").val() == 1) {
                $(".lldd_type").attr("required", true);
                $("#has_lldd").removeClass('hidden');
            } else {
                $(".lldd_type").removeAttr("required");
                $("#has_lldd").addClass('hidden');
            }
        }

        //call the function initially in case the value is already set to 1
        updateLLDDRequirement();

        //update the requirement when the LLDD field changes
        $("#lldd").change(function() {
            updateLLDDRequirement();
        });

        //ensure that at least one LLDD type is selected before form submission
        $("form").submit(function(e) {
            if ($("#lldd").val() == 1 && $(".lldd_type:checked").length == 0) {
                alert("Please select at least one type of LLDD or Health Problem.");
                e.preventDefault();
                return false;
            }
        });

        //function to update the primary LLDD select options
        let concerns = {
            <?php
            $statuses = $scdb->get_results("SELECT * FROM ilr_LDDCat ldc LEFT JOIN onboarding_health_problems ahp ON ahp.healthProblemID = ldc.code ORDER BY code ASC");
            foreach ($statuses as $stat) {
                echo $stat->code . ': "' . $stat->be_display . '",' . PHP_EOL;
            } ?>
        };

        let $primary = $('#primary');
        let updateFunc = function() {
            $primary.children().remove();

            $('input[name="lldd_type[]"]:checked').each(function(index, el) {
                let value = el.value;

                $primary.append("<option value='" + value + "'>" + concerns[value] + "</option>");
            });
        };

        $(".lldd_type").change(function() {
            updateFunc();

            //check if any lldd_type is checked, if yes, remove required attribute from all
            if ($('.lldd_type:checked').length > 0) {
                $('.lldd_type').removeAttr('required');
            } else {
                //if none is checked, add required attribute to all
                $('.lldd_type').attr('required', true);
            }
        });

        $(document).ready(updateFunc);
    });
</script>

<?php get_footer(); ?>