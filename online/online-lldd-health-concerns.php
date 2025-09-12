<?php

//validate whether the customer has a securitykey
include "validate-online.php";


function redirectToOnlineURL($url, $secKey)
{
    //swap 'assessment' with 'online' in the URL
    $newURL = str_replace("assessment", "online", $url);

    //append the security key as a query parameter
    $newURL .= "?id=" . $secKey;


    return $newURL;
}

//get the customer
$cus = getCustomer();

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-lldd-health-concerns.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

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
    $allergies = $_POST['allergies'] ? clean($_POST['allergies']) : '';
    $medication = $_POST['medication'] ? clean($_POST['medication']) : '';
    $medicationText = $_POST['medication_text'] ? clean($_POST['medication_text']) : '';
    $allergiesText = $_POST['allergies_text'] ? clean($_POST['allergies_text']) : '';

    $isDifferent = !$lldd ||
        $lldd['lldd'] != $newLLDD ||
        $lldd['support'] != $support ||
        $lldd['allergies'] != $allergies ||
        $lldd['medication'] != $medication ||
        $lldd['medicationText'] != $medicationText ||
        $lldd['allergiesText'] != $allergiesText;

    if ($isDifferent) {
        $scdb->insert(
            'learner_history',
            [
                'leadID' => $_SESSION['onboardingID'],
                'action' => "Updated LLDD and Health Concerns",
                'isLearner' => 1
            ]
        );
    }

    if ($lldd) {
        if ($_POST['lldd'] == 1) {
            $scdb->query(
                "UPDATE onboarding_lldd_health SET 
                lldd = 1, 
                allergies = '" . $allergies . "', 
                medication = '" . $medication . "', 
                support = '" . $support . "', 
                medicationText = '" . $medicationText . "', 
                allergiesText = '" . $allergiesText . "' 
                WHERE leadID = '" . $_SESSION['onboardingID'] . "'"
            );
        } else {
            $scdb->query(
                "UPDATE onboarding_lldd_health SET 
                lldd = '" . $newLLDD . "', 
                allergies = '', 
                medication = '', 
                support = '', 
                medicationText = '', 
                allergiesText = '' 
                WHERE leadID = $_SESSION[onboardingID]"
            );
        }
    } else {
        $scdb->insert(
            'onboarding_lldd_health',
            [
                'leadID' => $_SESSION['onboardingID'],
                'lldd' => $newLLDD,
                'support' => $support,
                'allergies' => $allergies,
                'medication' => $medication,
                'allergiesText' => $allergiesText,
                'medicationText' => $medicationText
            ]
        );
    }

    if ($useTypes) {
        $scdb->query("DELETE FROM onboarding_health_problems WHERE leadID = $_SESSION[onboardingID]");
        $lldd_type = isset($_POST['lldd_type']) ? $_POST['lldd_type'] : "";
        $lldd_primary = isset($_POST['lldd_primary']) ? $_POST['lldd_primary'] : "";
        foreach ($lldd_type as $type) {
            $scdb->insert(
                'onboarding_health_problems',
                [
                    'leadID' => (int)$_SESSION['onboardingID'],
                    'healthProblemID' => (int)$type,
                    "isPrimary" => $type == $lldd_primary ? 1 : 0
                ]
            );
        }
        // $next = redirectToOnlineURL($next, $id);
        // header("Location: " . $next);
    }

    $next = redirectToOnlineURL($next, $id);
    header("Location: " . $next);
}

//include the header maybe replace with a function later on
include "../templates/global/online-form-header.php";
include "../templates/global/online-form-topbar.php"
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->




<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <div class="row" id="assessment">
            <div class="assessment-nav">
                <?php include '../templates/partial/process-online.php'; ?>
            </div>
            <div class="col-12" id="resize-with-js">
                <form class="form-horizontal" method="post">
                    <div class="card test2">
                        <div class="card-body lldd-page">
                            <h2 class="card-title"><?php echo $page->title ?></h2>
                            <hr>
                            <div class="form-group row mt-2">
                                <div class="col-sm-12">
                                    <label for="userlevel" class="col-sm-12 control-label">Do you consider yourself to have any disabilities, health problems or learning difficulties?</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <select class="form-control" name="lldd" id="lldd">
                                            <option value="" selected>--- please select ---</option>
                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LLDDHealthProb ORDER BY code ASC");
                                            foreach ($statuses as $stat) {
                                            ?>
                                                <option value="<?php echo $stat->code; ?>" <?php echo $lldd['lldd'] == $stat->code ? 'selected' : ''; ?>><?php echo $stat->be_display; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div id="has_lldd" <?php echo $lldd['lldd'] == '1' ? '' : 'class="hidden"'; ?>>
                                <div class="form-group row mt-3">
                                    <div class="col-sm-12">
                                        <label for="userlevel" class="col-sm-12 control-label">Type of LDD and / or Health Problem Disclosed?</label>
                                    </div>
                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LDDCat ORDER BY code ASC");
                                    foreach ($statuses as $stat) { ?>
                                        <div class="col-6">
                                            <div class="form-check mb-1">
                                                <input type="checkbox" class="form-check-input jp-tick lldd_type mr-2" value="<?php echo $stat->code; ?>"
                                                    <?php echo in_array($stat->code, $llddTypes) ? 'checked' : ''; ?> name="lldd_type[]">
                                                <label class="form-check-label ml-2">
                                                    <?php echo $stat->be_display; ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>


                            <div class="form-group row mt-4">
                                <div class="col-sm-12">
                                    <label for="userlevel" class="col-sm-12 control-label">If you have ticked more than one above, please indicate which is your primary one:</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <select class="form-control" name="lldd_primary" id="primary">
                                            <option value="" selected id="default">--- please select ---</option>
                                        </select>

                                    </div>
                                </div>
                            </div>





                            <div class="form-group mt-3" id="medicationSection">
                                <label>Are you taking any medication at the moment?</label>
                                <div class="row">
                                    <div class="col-sm-6 form-group">
                                        <!-- Medication Select -->
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pills"></i></span></div>
                                            <select class="form-control" name="medication">
                                                <option>--- please select ---</option>
                                                <option value="1" <?php echo $lldd['medication'] ? 'selected' : ''; ?>>Yes</option>
                                                <option value="0" <?php echo $lldd['medication'] ? '' : 'selected'; ?>>No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 <?php echo $lldd['medication'] ? '' : 'hidden'; ?>" id="medicationSupport">
                                        <!-- Medication Details Textarea -->
                                        <label>Please provide details, including any support you may need.</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                            <textarea name="medication_text" class="form-control" placeholder="detail here..." rows="5"><?php echo $lldd['medicationText']; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="form-group mt-3" id="allergiesSection">
                                <label>Do you have any allergies?</label>
                                <div class="row">
                                    <div class="col-sm-6 form-group">
                                        <!-- Allergies Select -->
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-fish"></i></span></div>
                                            <select class="form-control" name="allergies">
                                                <option>--- please select ---</option>
                                                <option value="1" <?php echo $lldd['allergies'] ? 'selected' : ''; ?>>Yes</option>
                                                <option value="0" <?php echo $lldd['allergies'] ? '' : 'selected'; ?>>No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 <?php echo $lldd['allergies'] ? '' : 'hidden'; ?>" id="allergiesDetails">
                                        <!-- Allergies Details Textarea -->
                                        <label>Please provide details below.</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-fish"></i></span></div>
                                            <textarea name="allergies_text" class="form-control" placeholder="detail here..." rows="5"><?php echo $lldd['allergiesText']; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group row mt-3 mobile-responsive-form-group">
                                <div class="col-sm-12 text-right">
                                    <button class="btn btn-md btn-info" id="submit-button">Submit</button>
                                </div>
                            </div>
                        </div>

                    </div>

            </div>
            </form>
            <div class="assessment-detail">
                <h3>Information</h3>
                <p>Fill in all fields possible. Pressing submit will move you onto the next section.</p>
                <p>All fields marked with a * are mandatory</p>
            </div>
        </div>

    </div>


    <footer> <?php get_eoi_footer(); ?></footer>




    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="../assets/node_modules/popper/popper.min.js"></script>
    <script src="../assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="../dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="../dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="../dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="../dist/js/custom.min.js"></script>




    <script>
        $(document).ready(function() {
            function toggleRequiredFields() {
                //select all inputs, except checkboxes (which don't need to be required)
                $('input, select, textarea').not('[type=checkbox]').each(function() {
                    if ($(this).is(':visible')) {
                        //if the field is visible, make it required
                        $(this).attr('required', true);
                    } else {
                        //if the field is hidden, remove the required attribute
                        $(this).removeAttr('required');
                    }
                });
            }


            $("#title").change(function() {
                if ($(this).val() == 5) {
                    $("#other").removeClass('hidden');
                } else {
                    $("#other").addClass('hidden');
                }
            });

            $("#em_type").change(function() {
                if ($(this).val() == 4) {
                    $("#em_other").removeClass('hidden');
                } else {
                    $("#em_other").addClass('hidden');
                }
            });
            const $hamburger = $(".hamburger");
            const $navMenu = $(".nav-menu");
            const $navLink = $(".nav-link");

            $hamburger.on("click", function() {
                $hamburger.toggleClass("active");
                $navMenu.toggleClass("active");

                if ($("body").hasClass("menu-active")) {
                    //menu is already active, so we're closing it
                    $("body").removeClass("menu-active");
                    $("body").css({
                        top: ''
                    });
                    window.scrollTo(0, scrollPosition);
                } else {
                    //menu is not active, so we're opening it
                    scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
                    $("body").addClass("menu-active");
                    $("body").css({
                        top: -scrollPosition + 'px'
                    });
                }
            });

            $navLink.on("click", function() {
                $hamburger.removeClass("active");
                $navMenu.removeClass("active");
                $("body").removeClass("menu-active");
                $("body").css({
                    top: ''
                });
                window.scrollTo(0, scrollPosition);
            });




            function handleResize() {
                //handles the resize of the main card
                if ($(window).width() >= 960) {
                    $('#resize-with-js').addClass('col-md-6');
                } else {
                    $('#resize-with-js').removeClass('col-md-6');
                }



                if ($(window).width() <= 575) {
                    //mobile view adjustments
                    $("#submit-button").removeClass().addClass("btn btn-info btn-md btn-block mt-2");
                    $("#card-title-top").removeClass().addClass("card-title text-centre text-md-left");
                    $(".mobile-responsive-form-group").removeClass("mt-3");
                    $(".form-group").css({
                        "margin-bottom": "0px"
                    });
                    $(".col-adjustment").addClass("mt-1");

                } else {
                    //desktop view/ ipad view
                    $("#submit-button").removeClass().addClass("btn btn-md btn-info");
                    $("#card-title-top").removeClass().addClass("card-title");
                    $(".mobile-responsive-form-group").addClass("mt-3");
                    $(".col-adjustment").removeClass("mt-1");
                }
            }

            // Initial check
            handleResize();

            // Listen for resize events
            $(window).on('resize', handleResize);

            $('[name=allergies]').on('change', function() {
                if ($(this).val() == 1) {
                    $('#allergies').removeClass('hidden');
                } else {
                    $('#allergies').addClass('hidden');
                }
            })

            $('[name=medication]').on('change', function() {
                if ($(this).val() == 1) {
                    $('#support').removeClass('hidden');
                } else {
                    $('#support').addClass('hidden');
                }
            })

            let concerns = {
                <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LDDCat ldc LEFT JOIN onboarding_health_problems ahp ON ahp.healthProblemID = ldc.code ORDER BY code ASC");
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

            $(".lldd_type").change(updateFunc);
            $(document).ready(updateFunc);


            $("#lldd").change(function() {
                if ($(this).val() == 1) {
                    $("#has_lldd").removeClass('hidden');
                } else {
                    $("#has_lldd").addClass('hidden');
                }
            });

            $("#lldd").change(function() {
                if ($(this).val() == 1) {
                    $("#has_lldd").removeClass('hidden');
                } else {
                    $("#has_lldd").addClass('hidden');
                }
            });



            function checkLLDDValue() {
                var llddValue = $('#lldd').val();
                console.log("The selected value is: " + llddValue);

                if (llddValue == "1") {
                    // Show the 'has_lldd' section
                    $("#has_lldd").removeClass('hidden');

                    // Show and enable the fields
                    $('#primary').closest('.form-group').removeClass('hidden');
                    $('#supportDetails').closest('.form-group').removeClass('hidden');
                    $('#medicationSection').removeClass('hidden');
                    $('#allergiesSection').removeClass('hidden');

                    $('#primary').attr('disabled', false);
                    $('#supportDetails').attr('disabled', false);
                    $('[name="medication"]').attr('disabled', false);
                    $('[name="allergies"]').attr('disabled', false);

                    // Trigger change events to show/hide details based on select values
                    $('[name=medication]').trigger('change');
                    $('[name=allergies]').trigger('change');

                } else {
                    // Hide the 'has_lldd' section
                    $("#has_lldd").addClass('hidden');

                    // Hide and disable the additional fields
                    $('#primary').closest('.form-group').addClass('hidden');
                    $('#supportDetails').closest('.form-group').addClass('hidden');
                    $('#medicationSection').addClass('hidden');
                    $('#allergiesSection').addClass('hidden');
                    $('#medicationSupport').addClass('hidden');
                    $('#allergiesDetails').addClass('hidden');

                    $('#primary').attr('disabled', true);
                    $('#supportDetails').attr('disabled', true);
                    $('[name="medication"]').attr('disabled', true);
                    $('[name="allergies"]').attr('disabled', true);
                }

                //toggle required attributes based on visibility
                toggleRequiredFields();
            }

            // Run the function on page load and when the select changes
            checkLLDDValue();
            $('#lldd').on('change', checkLLDDValue);

            // Medication Select Change Event
            $('[name=medication]').on('change', function() {
                if ($(this).val() == "1") {
                    $('#medicationSupport').removeClass('hidden');
                } else {
                    $('#medicationSupport').addClass('hidden');
                }
                toggleRequiredFields();
            });

            // Allergies Select Change Event
            $('[name=allergies]').on('change', function() {
                if ($(this).val() == "1") {
                    $('#allergiesDetails').removeClass('hidden');
                } else {
                    $('#allergiesDetails').addClass('hidden');
                }
                toggleRequiredFields();
            });

            // Initial check for medication and allergies selects
            $('[name=medication]').trigger('change');
            $('[name=allergies]').trigger('change');


        });
    </script>


</body>



</html>