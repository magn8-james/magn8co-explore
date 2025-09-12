<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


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

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-criminal-convictions.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$convictions = $scdb->get_row("SELECT * FROM onboarding_criminal_convictions WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $offences = isset($_POST['offences']) ? addslashes($_POST['offences']) : "";
    $exPrison = isset($_POST['exPrison']) ? addslashes($_POST['exPrison']) : "";
    $release_date = isset($_POST['release_date']) ? addslashes($_POST['release_date']) : "";
    $conDeets = isset($_POST['conDeets']) ? addslashes($_POST['conDeets']) : "";
    $vet = isset($_POST['vet']) ? addslashes($_POST['vet']) : "";
    $curfew = isset($_POST['curfew']) ? addslashes($_POST['curfew']) : "";
    $curfewTimeFrom = isset($_POST['curfewTimeFrom']) ? addslashes($_POST['curfewTimeFrom']) : "";
    $curfewTimeUntil = isset($_POST['curfewTimeUntil']) ? addslashes($_POST['curfewTimeUntil']) : "";
    $nature = isset($_POST['nature']) ? serialize($_POST['nature']) : "";
    $details = isset($_POST['details']) ? addslashes($_POST['details']) : "";
    $supervision = isset($_POST['supervision']) ? serialize($_POST['supervision']) : "";
    $details = isset($_POST['details']) ? addslashes($_POST['details']) : "";

    $hasConvctions = !!$_POST['offences'];

    $supervisor = isset($_POST['supervision']) ? serialize([
        'name' => isset($_POST['supervisor_name']) ? addslashes($_POST['supervisor_name']) : "",
        'tel' => isset($_POST['supervisor_tel']) ? addslashes($_POST['supervisor_tel']) : "",
        'email' => isset($_POST['supervisor_email']) ? addslashes($_POST['supervisor_email']) : "",
    ]) : "";

    $isDifferent = !$convictions ||
        $convictions['hasConvictions'] != $offences ||
        $convictions['exPrison'] != $exPrison ||
        $convictions['release_date'] != $release_date ||
        $convictions['conDeets'] != $conDeets ||
        $convictions['vet'] != $vet ||
        $convictions['curfew'] != $curfew ||
        $convictions['curfewTimeFrom'] != $curfewTimeFrom ||
        $convictions['curfewTimeUntil'] != $curfewTimeUntil ||
        $convictions['nature'] != $nature ||
        $convictions['details'] != $details ||
        $convictions['supervision'] != $supervision ||
        $convictions['supervisor'] != $supervisor;

    if ($isDifferent) {
        $scdb->insert(
            'learner_history',
            [
                'leadID' => $_SESSION['onboardingID'],
                'action' => "Updated Criminal Convictions",
                'isLearner' => 1
            ]
        );
    }

    if ($convictions) {
        $hasConvctions = (int)$hasConvctions;
        $scdb->query(
            "UPDATE onboarding_criminal_convictions SET 
            hasConvictions = '" . $hasConvctions . "', 
            exPrison = '" . $exPrison . "', 
            release_date = '" . $release_date . "', 
            conDeets = '" . $conDeets . "', 
            vet = '" . $vet . "', 
            curfew = '" . $curfew . "', 
            curfewTimeFrom = '" . $curfewTimeFrom . "', 
            curfewTimeUntil = '" . $curfewTimeUntil . "', 
            nature = '" . $nature . "', 
            supervisor = '" . $supervisor . "', 
            supervision = '" . $supervision . "', 
            details = '" . $details . "' 
            WHERE leadID = '" . $_SESSION['onboardingID'] . "'"
        );
    } else {
        $scdb->insert(
            'onboarding_criminal_convictions',
            [
                'leadID' => $_SESSION['onboardingID'],
                'hasConvictions' => $offences,
                'exPrison' => $exPrison,
                'release_date' => $release_date,
                'conDeets' => $conDeets,
                'vet' => $vet,
                'curfew' => $curfew,
                'curfewTimeFrom' => $curfewTimeFrom,
                'curfewTimeUntil' => $curfewTimeUntil,
                'nature' => $nature,
                'details' => $details,
                'supervisor' => $supervisor,
                'supervision' => $supervision
            ]
        );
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
                        <div class="card-body">
                            <h2 class="card-title"><?php echo $page->title ?></h2>
                            <hr><?php
                                $l = null;
                                if ($convictions && isset($convictions['supervision'])) {
                                    $l = @unserialize($convictions['supervision']);
                                    if ($l === false) {
                                        //echo "Error: Unserialization failed.";
                                        $l = []; //set a default empty array to avoid further issues
                                    }
                                }
                                ?>
                            <div class="form-group row mt-2">
                                <label class="pl-2">Are you currently under the supervision of any of the following?</label>
                                <?php
                                foreach (['support' => 'Support Worker', 'probation' => 'Probation Officer', 'social' => 'Social Worker', 'welfare' => 'Welfare Office', 'other' => 'Other'] as $value => $label) {
                                ?>
                                    <div class="col-12 mt-1">
                                        <label class="row">
                                            <div class="col-sm-1 text-right mobile-checkbox-supervision">
                                                <input type="checkbox" class="jp-tick supervision" value="<?php echo $value; ?>" <?php echo (is_array($l) && in_array($value, $l)) ? 'checked' : ''; ?> name="supervision[]">
                                            </div>
                                            <div class="col-sm-11">
                                                <span><?php echo $label; ?></span>
                                            </div>
                                        </label>
                                    </div>
                                <?php } ?>
                            </div>


                            <?php
                            $supervisor = $convictions && $convictions['supervisor'] ? unserialize($convictions['supervisor']) : [];
                            ?>

                            <div id="supervisor" class="hidden">
                                <div class="form-group mt-4">
                                    <label for="tel" class="control-label"><strong>Name Of Supervisor</strong></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <input type="text" name="supervisor_name" class="form-control" placeholder="Supervisor Name" value="<?php echo $supervisor['name']; ?>">
                                    </div>
                                </div>

                                <div class="form-group mt-4">
                                    <label for="tel" class="control-label"><strong>Contact Number</strong></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                        <input type="tel" name="supervisor_tel" class="form-control" placeholder="Supervisor Contact Number" value="<?php echo $supervisor['tel']; ?>">
                                    </div>
                                </div>

                                <div class="form-group mt-4">
                                    <label for="tel" class="control-label"><strong>Email Address</strong></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                        <input type="email" name="supervisor_email" class="form-control" placeholder="Supervisor Email Address" value="<?php echo $supervisor['email']; ?>">
                                    </div>
                                </div>
                            </div>

                            <script>
                                let supervisor = function() {
                                    if ($('.supervision:checked').length) {
                                        $('#supervisor').removeClass('hidden');
                                    } else {
                                        $('#supervisor').addClass('hidden');
                                    }
                                };

                                $('.supervision').on('change', supervisor);
                                $(document).ready(supervisor);
                            </script>

                            <?php
                            if ($convictions['exPrison'] == 1) { ?>
                                <script>
                                    $("#exPrisonQuestions").removeClass('hidden');
                                </script>
                            <?php $teamfortress = 'coconutjpeg'; //need something random to stop the page from crashing
                            } ?>

                            <div class="form-group row mb-3">
                                <div class="col-sm-12">
                                    <label class="control-label">Are you a Prison Leaver or an Outside Candidate?</label>
                                    <div class="row col-sm-12">
                                        <select class="form-control" name="exPrison" id="exPrison">
                                            <option value="">--- please select ---</option>
                                            <option value="1" <?php echo $convictions['exPrison'] == 1 ? 'selected' : null ?>>
                                                Prison Leaver</option>
                                            <option value="2" <?php echo $convictions['exPrison'] == 2 ? 'selected' : null ?>>
                                                Outside Candidate</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div id="exPrisonQuestions" class="<?php echo $convictions['exPrison'] == 2 ? 'hidden' : null; ?>">

                                <div class="form-group row mb-3">
                                    <div class="col-sm-6">
                                        <label for="release_date" class="col-sm-12 control-label">Release Date</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                            <input type="date" name="release_date" class="form-control" value="<?php echo $convictions['release_date']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="conDeets" class="col-sm-6 control-label">Conviction Details</label>
                                        <textarea name="conDeets" class="form-control" rows="3"><?php echo $convictions['conDeets']; ?></textarea>
                                    </div>
                                </div>
                                <div class="form-group row mb-3">
                                    <div class="col-sm-12">
                                        <label class="control-label">Tick or leave the following questions</label>
                                        <div class="row col-sm-12">
                                            <label class="row col-sm-6 mt-2">
                                                <span class="ml-1 control-label">Are you a veteran?</span>
                                                <span class="ml-3 control-label"></span>
                                                <input type="checkbox" class="jp-tick" value="1" name="vet" <?php echo $convictions['vet'] == 1 ? 'checked' : ''; ?>>
                                            </label>
                                            <label class="row col-sm-6 mt-2">
                                                <span class="ml-1 control-label">Do you have a curfew?</span>
                                                <span class="ml-3 control-label"></span>
                                                <input type="checkbox" class="jp-tick" value="1" name="curfew" id="curfew" <?php echo $convictions['curfew'] == 1 ? 'checked' : ''; ?>>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <br>
                                </div>

                                <div id="curfewTimeDiv" class="hidden">
                                    <div class="form-group row mb-3">
                                        <div class="col-sm-6">
                                            <label for="curfewTime" class="col-sm-12 control-label">Curfew Time</label>
                                            <div class="col-sm-3">
                                                <br>
                                            </div>
                                            <div class="input-group">
                                                <label for="curfewTimeFrom">Unavailable from: </label>
                                                <span class="ml-3 control-label"></span>
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="time" name="curfewTimeFrom" class="form-control" value="<?php echo $convictions['curfewTimeFrom']; ?>">
                                            </div>
                                            <div class="input-group">
                                                <label for="curfewTimeFrom">Until: </label>
                                                <span class="ml-3 control-label"></span>
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="time" name="curfewTimeUntil" class="form-control" value="<?php echo $convictions['curfewTimeUntil']; ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <br>
                                    </div>
                                </div>
                                <script>
                                    if ($("#curfew").prop('checked')) {
                                        $("#curfewTimeDiv").removeClass('hidden');
                                    } else {
                                        $("#curfewTimeDiv").addClass('hidden');
                                    }

                                    $("#curfew").on("change", function() {
                                        if ($(this).prop('checked')) {
                                            $("#curfewTimeDiv").removeClass('hidden');
                                        } else {
                                            $("#curfewTimeDiv").addClass('hidden');
                                        }
                                    });
                                </script>

                            </div>

                            <script id="exPrisonQuestions" class="hidden">
                                $("#exPrison").change(function() {
                                    if ($(this).val() == 1) {
                                        $("#exPrisonQuestions").removeClass('hidden');
                                    }
                                });
                                $("#exPrison").change(function() {
                                    if ($(this).val() == 2) {
                                        $("#exPrisonQuestions").addClass('hidden');
                                    }
                                });
                            </script>

                            <div class="form-group row mb-3">
                                <div class="col-sm-12">
                                    <label class="control-label">Do you have any criminal offences?</label>
                                    <div class="row col-sm-12">
                                        <label class="row col-sm-6 mt-2">
                                            <input type="radio" class="jp-tick offences" name="offences" id="offencesYes" value="1" <?php echo $convictions['hasConvictions'] ? 'checked' : ''; ?>>
                                            <span class="ml-1 control-label">Yes</span>
                                        </label>
                                        <label class="row col-sm-6 mt-2">
                                            <input type="radio" class="jp-tick offences" name="offences" id="offencesNo" value="0" <?php echo !$convictions['hasConvictions'] ? 'checked' : ''; ?>>
                                            <span class="ml-1 control-label">No</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div id="offencesQuestions" class="<?php echo $convictions['hasConvictions'] == 0 ? 'hidden' : null; ?>">

                                <div class="form-group row mt-4">
                                    <label class="col-12">What is the nature of the offence?</label>
                                    <?php
                                    $nature = unserialize($convictions['nature'] ?: 'a:0:{}');
                                    foreach (
                                        [
                                            'criminal' => 'Criminal',
                                            'emotional' => 'Emotional Abuse',
                                            'financial' => 'Financial Abuse',
                                            'neglect' => 'Neglect',
                                            'physical' => 'Physical Abuse',
                                            'sex' => 'Sexual Abuse'
                                        ] as $value => $label
                                    ) {
                                    ?>
                                        <div class="col-6 m-t-5">
                                            <label class="row">
                                                <div class="col-sm-1 text-right">
                                                    <input type="checkbox" class="jp-tick" value="<?php echo $value; ?>" <?php echo in_array($value, $nature) ? 'checked' : ''; ?> name="nature[]">
                                                </div>
                                                <div class="col-sm-11">
                                                    <span><?php echo $label; ?></span>
                                                </div>
                                            </label>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="form-group row mt-3">
                                    <div class="col-sm-12">
                                        <label class="row">
                                            <span>Please give more details of the nature of offence (i.e., assault, drug
                                                related, driving offence, etc.)</span>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-Support"></i></span></div>
                                                <textarea name="details" class="form-control" placeholder="detail here..." rows="5" required><?php echo $convictions['details']; ?></textarea>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <script>
                                $("#offencesYes").change(function() {
                                    if ($(this).val() == 1) {
                                        $("#offencesQuestions").removeClass('hidden');
                                    }
                                });
                                $("#offencesNo").change(function() {
                                    if ($(this).val() == 0) {
                                        $("#offencesQuestions").addClass('hidden');
                                    }
                                });
                            </script>

                            <div class="form-group row mt-3 mobile-responsive-form-group">
                                <div class="col-sm-12 text-right">
                                    <button class="btn btn-md btn-info" id="submit-button">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>



                </form>
            </div>
            <div class="assessment-detail">
                <h3>Information</h3>
                <p>Fill in all fields possible. Pressing submit will move you onto the next section.</p>
                <p>All fields marked with a * are mandatory</p>
            </div>
        </div>

        <style>
            label.row {
                flex-wrap: nowrap !important;
            }
        </style>


        <footer> <?php get_eoi_footer(); ?></footer>

    </div>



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
        function toggleRequiredFields() {
            const hasOffences = $("input[name='offences']:checked").val() == "1"; //checks if Yes is selected
            const exPrisonValue = $("#exPrison").val(); //get the value of the exPrison field

            //check if offences is No and exPrison is empty
            if (!hasOffences && exPrisonValue === "") {
                //if no criminal offences and exPrison is empty, remove required from all other fields
                $('input, select, textarea').not('#exPrison, input[name="offences"]').each(function() {
                    $(this).removeAttr('required');
                });
            } else {
                //else, apply the standard required logic based on field visibility
                $('input, select, textarea').not('.supervision, #exPrison, input[name="offences"]').each(function() {
                    if ($(this).is(':visible')) {
                        $(this).attr('required', true);
                    } else {
                        $(this).removeAttr('required');
                    }
                });
            }
        }

        $(document).ready(function() {
            toggleRequiredFields();


            //re-run the function whenever visibility changes (e.g., when a field is shown/hidden)
            $('input, select, textarea').on('change', function() {
                toggleRequiredFields();
            });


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
                    $(".mobile-checkbox-supervision").removeClass("col-sm-1").addClass("col-1");

                } else {
                    //desktop view/ ipad view
                    $("#submit-button").removeClass().addClass("btn btn-md btn-info");
                    $("#card-title-top").removeClass().addClass("card-title");
                    $(".mobile-responsive-form-group").addClass("mt-3");
                    $(".col-adjustment").removeClass("mt-1");
                    $(".mobile-checkbox-supervision").removeClass("col-1").addClass("col-sm-1");
                }
            }

            // Initial check
            handleResize();

            // Listen for resize events
            $(window).on('resize', handleResize);





        });
    </script>


</body>



</html>