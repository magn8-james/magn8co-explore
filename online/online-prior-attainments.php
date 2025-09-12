<?php

//validate whether the customer has a securitykey
include "validate-online.php";

//get the customer
$cus = getCustomer();

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-prior-attainments.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$attainments = $scdb->get_row("SELECT * FROM onboarding_prior_attainments WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

//var_dump($_SESSION['onboardingID']);

function redirectToOnlineURL($url, $secKey)
{
    //swap 'assessment' with 'online' in the URL
    $newURL = str_replace("assessment", "online", $url);
    //append the security key as a query parameter
    $newURL .= "?id=" . $secKey;
    return $newURL;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = isset($_POST['hloa']) && $_POST['hloa'] != 99 ? addslashes($_POST['hloaName']) : "";
    $qualInput = isset($_POST['additionalQuals']) ? serialize($_POST['additionalQuals']) : "";
    $hloa = isset($_POST['hloa']) ? addslashes($_POST['hloa']) : "";
    $englishPass = isset($_POST['englishPass']) ? addslashes($_POST['englishPass']) : "";
    $mathsPass = isset($_POST['mathsPass']) ? addslashes($_POST['mathsPass']) : "";

    $isDifferent = !$attainments ||
        $attainments['maxLevel'] != $hloa ||
        $attainments['maxLevelName'] != $name ||
        $attainments['englishPass'] != $englishPass ||
        $attainments['mathsPass'] != $mathsPass ||
        $attainments['additionalQuals'] != $qualInput;

    if ($isDifferent) {
        $scdb->insert(
            'learner_history',
            [
                'leadID' =>  $_SESSION['onboardingID'],
                'action' => "Updated Prior Attainments",
                'isLearner' => 1
            ]
        );
    }

    if ($attainments) {
        $scdb->query(
            "UPDATE onboarding_prior_attainments SET 
				maxLevel = '" . $hloa . "', 
				maxLevelName = '" . $name . "', 
				englishPass = '" . $englishPass . "', 
				mathsPass = '" . $mathsPass . "', 
				additionalQuals = '" . $qualInput . "' 
				WHERE leadID = '" . $_SESSION['onboardingID'] . "'"
        );
    } else {
        $scdb->insert(
            'onboarding_prior_attainments',
            [
                'leadID' => $_SESSION['onboardingID'],
                'maxLevel' => $hloa,
                'maxLevelName' => $name,
                'englishPass' => $englishPass,
                'mathsPass' => $mathsPass,
                'additionalQuals' => $qualInput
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
                            <hr>
                            <label class="mt-2">Please indicate your highest level of achievement prior to starting this programme</label>
                            <div class="radio_choice mt-2">
                                <div class="col-1 text-right">
                                    <input id="hla1" type="radio" name="hloa" value="99" <?php echo $attainments['maxLevel'] == '99' ? 'checked' : ''; ?> class="jp-tick" required>
                                </div>
                                <div class="col-11">
                                    <label for="hla1">No Prior Qualifications</label>
                                </div>
                            </div>
                            <div class="radio_choice mt-2">
                                <div class="col-1 text-right">
                                    <input id="hla2" type="radio" name="hloa" value="1" <?php echo $attainments['maxLevel'] == '1' ? 'checked' : ''; ?> class="jp-tick" required>
                                </div>
                                <div class="col-11">
                                    <label for="hla2">Entry level</label>
                                </div>
                            </div>
                            <div class="radio_choice mt-2">
                                <div class="col-1 text-right">
                                    <input id="hla3" type="radio" name="hloa" value="2" <?php echo $attainments['maxLevel'] == '2' ? 'checked' : ''; ?> class="jp-tick" required>
                                </div>
                                <div class="col-11">
                                    <label for="hla3">Level 1 <span class="small">GCSE/O Level (at grades D-G or fewer than 5 at grades A-C) CSE grade 2 and 3.</span></label>
                                </div>
                            </div>
                            <div class="radio_choice mt-2">
                                <div class="col-1 text-right">
                                    <input id="hla4" type="radio" name="hloa" value="3" <?php echo $attainments['maxLevel'] == '3' ? 'checked' : ''; ?> class="jp-tick" required>
                                </div>
                                <div class="col-11">
                                    <label for="hla4">Level 2 <span class="small">Vocational and technical qualifications at level 2 (not on the level 2 and level 3 legal entitlement list) Functional skills at level 2.</span></label>
                                </div>
                            </div>
                            <div class="radio_choice mt-2">
                                <div class="col-1 text-right">
                                    <input id="hla5" type="radio" name="hloa" value="4" <?php echo $attainments['maxLevel'] == '4' ? 'checked' : ''; ?> class="jp-tick" required>
                                </div>
                                <div class="col-11">
                                    <label for="hla5">Full Level 2<span class="small">GCSE/O Level (5 or more GCSEs grades A*-C or grade 4-9). 2 or 3 AS Levels, CSE Grade 1 (5 or more), 1 A Level.</span></label>
                                </div>
                            </div>
                            <div class="radio_choice mt-2">
                                <div class="col-1 text-right">
                                    <input id="hla6" type="radio" name="hloa" value="5" <?php echo $attainments['maxLevel'] == '5' ? 'checked' : ''; ?> class="jp-tick" required>
                                </div>
                                <div class="col-11">
                                    <label for="hla6">Level 3 <span class="small">Vocational and technical qualifications at level 3 (not on the level 2 and level 3 legal entitlement list)</span></label>
                                </div>
                            </div>
                            <div class="radio_choice mt-2">
                                <div class="col-1 text-right">
                                    <input id="hla6" type="radio" name="hloa" value="6" <?php echo $attainments['maxLevel'] == '6' ? 'checked' : ''; ?> class="jp-tick" required>
                                </div>
                                <div class="col-11">
                                    <label for="hla6">Full Level 3 <span class="small">A Levels (2 or more advanced level passes), 4 or more AS Levels (for AS qualifications regulated before 1 September 2015), QCF Diploma Level 3, NVQ level 3.</span></label>
                                </div>
                            </div>
                            <div class="radio_choice mt-2">
                                <div class="col-1 text-right">
                                    <input id="hla6" type="radio" name="hloa" value="7" <?php echo $attainments['maxLevel'] == '7' ? 'checked' : ''; ?> class="jp-tick" required>
                                </div>
                                <div class="col-11">
                                    <label for="hla6">Level 4 <span class="small">Certificates of higher education, QCF Award / Certificate / Diploma Level 4, HNC, RQF</span></label>
                                </div>
                            </div>
                            <div class="radio_choice mt-2">
                                <div class="col-1 text-right">
                                    <input id="hla6" type="radio" name="hloa" value="8" <?php echo $attainments['maxLevel'] == '8' ? 'checked' : ''; ?> class="jp-tick" required>
                                </div>
                                <div class="col-11">
                                    <label for="hla6">Level 5 <span class="small">Foundation degrees, QCF Award / Certificate / Diploma Level 5, HND, RQF.</span></label>
                                </div>
                            </div>
                            <div class="radio_choice mt-2">
                                <div class="col-1 text-right">
                                    <input id="hla6" type="radio" name="hloa" value="9" <?php echo $attainments['maxLevel'] == '9' ? 'checked' : ''; ?> class="jp-tick" required>
                                </div>
                                <div class="col-11">
                                    <label for="hla6">Level 6 <span class="small">Bachelor's degrees, graduate certificates and diplomas, QCF Award / Certificate / Diploma Level 6, RQF</span></label>
                                </div>
                            </div>
                            <div class="radio_choice mt-2">
                                <div class="col-1 text-right">
                                    <input id="hla6" type="radio" name="hloa" value="10" <?php echo $attainments['maxLevel'] == '10' ? 'checked' : ''; ?> class="jp-tick" required>
                                </div>
                                <div class="col-11">
                                    <label for="hla6">Level 7+ <span class="small">Doctorates, Masters degrees, postgraduate certificates and diplomas, QCF Award / Certificate / Diploma Level 7 or 8, RQF.</span></label>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <label for="tel" class="control-label"><strong>Name of highest qualification</strong></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-trophy"></i></span></div>
                                    <input type="text" name="hloaName" class="form-control" placeholder="Name of highest qualification" value="<?php echo $attainments['maxLevelName']; ?>" required>
                                </div>
                            </div>



                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <label class="mt-3">Do you have a GCSE Grade A* - C or Grade 4 or above in English?</label>
                                    <label class="row col-sm-6 m-t-5">
                                        <input type="radio" class="jp-tick" value="1" name="englishPass" <?php echo $attainments['englishPass'] ? 'checked' : ''; ?> required>
                                        <span class="control-label m-l-5">Yes</span>
                                    </label>
                                    <label class="row col-sm-6 m-t-5">
                                        <input type="radio" class="jp-tick" value="0" name="englishPass" <?php echo !$attainments['englishPass'] ? 'checked' : ''; ?> required>
                                        <span class="control-label m-l-5">No</span>
                                    </label>

                                    <label class="mt-3">Do you have a GCSE Grade A* - C or Grade 4 or above in Maths?</label>
                                    <label class="row col-sm-6 m-t-5">
                                        <input type="radio" class="jp-tick" value="1" name="mathsPass" <?php echo $attainments['mathsPass'] ? 'checked' : ''; ?> required>
                                        <span class="control-label m-l-5">Yes</span>
                                    </label>
                                    <label class="row col-sm-6 m-t-5">
                                        <input type="radio" class="jp-tick" value="0" name="mathsPass" <?php echo !$attainments['mathsPass'] ? 'checked' : ''; ?> required>
                                        <span class="control-label m-l-5">No</span>
                                    </label>
                                </div>
                            </div>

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
        $(document).ready(function() {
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

        });
    </script>


</body>



</html>