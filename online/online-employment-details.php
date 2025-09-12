<?php

//validate whether the customer has a securitykey
include "validate-online.php";

//get the customer
$cus = getCustomer();

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-employment-details.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$employment = $scdb->get_row("SELECT * FROM onboarding_employment WHERE leadID = " . $_SESSION['onboardingID']);
$employed = $scdb->get_row("SELECT * FROM onboarding_employed WHERE leadID = " . $_SESSION['onboardingID']);
$unemployment = $scdb->get_row("SELECT * FROM onboarding_unemployed WHERE leadID = " . $_SESSION['onboardingID']);
$leadID = $_SESSION['onboardingID'];
$niNumber = $scdb->get_var("SELECT niNumber FROM onboarding_contact_details WHERE leadID = " . $leadID);
$benefits = $employment->benefits ?? $employed->benefits ?? $unemployment->benefits ?? 0;

// var_dump($add);

function redirectToOnlineURL($url, $secKey)
{
    //swap 'assessment' with 'online' in the URL
    $newURL = str_replace("assessment", "online", $url);
    //append the security key as a query parameter
    $newURL .= "?id=" . $secKey;
    return $newURL;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $empStat = isset($_POST['employmentStatus']) ? $_POST['employmentStatus'] : 0;
    $selfEmployed = isset($_POST['selfEmployed']) ? 1 : 0;
    $hoursWorked = isset($_POST['workHours']) ? $_POST['workHours'] : 0;
    $benefits = isset($_POST['benefit']) ? $_POST['benefit'] : 0;
    $lengthUnemployed = isset($_POST['unemploymentDuration']) ? $_POST['unemploymentDuration'] : 0;
    $redundant = isset($_POST['redundant']) ? 1 : 0;
    // $nationalInsuranceNumber = isset($_POST['nationalInsuranceNumber']) ? $_POST['nationalInsuranceNumber'] : '';

    // update or insert into onboarding_employment
    $check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_employment WHERE leadID = '" . $leadID . "'");
    if (!$check) {
        $scdb->insert('onboarding_employment', [
            'leadID' => $leadID,
            'employmentCode' => $empStat,
            'selfEmployed' => $selfEmployed
        ]);
    } else {
        $scdb->query("UPDATE onboarding_employment SET
            employmentCode = '" . $empStat . "',
            selfEmployed = '" . $selfEmployed . "'
            WHERE leadID = '" . $leadID . "'");
    }

    if ($empStat == 10) {
        // update or insert into onboarding_employed
        $check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_employed WHERE leadID = '" . $leadID . "'");
        if (!$check) {
            $scdb->insert('onboarding_employed', [
                'leadID' => $leadID,
                'hoursWorked' => $hoursWorked,
                'benefits' => $benefits
            ]);
        } else {
            $scdb->query("UPDATE onboarding_employed SET
                hoursWorked = '" . $hoursWorked . "',
                benefits = '" . $benefits . "'
                WHERE leadID = '" . $leadID . "'");
        }

        // remove from onboarding_unemployed
        $scdb->query("DELETE FROM onboarding_unemployed WHERE leadID = '" . $leadID . "'");
    } else {
        // update or insert into onboarding_unemployed
        $check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_unemployed WHERE leadID = '" . $leadID . "'");
        if (!$check) {
            $scdb->insert('onboarding_unemployed', [
                'leadID' => $leadID,
                'unemploymentLength' => $lengthUnemployed,
                'benefits' => $benefits,
                'redundancy' => $redundant
            ]);
        } else {
            $scdb->query("UPDATE onboarding_unemployed SET
                unemploymentLength = '" . $lengthUnemployed . "',
                benefits = '" . $benefits . "',
                redundancy = '" . $redundant . "'
                WHERE leadID = '" . $leadID . "'");
        }

        // remove from onboarding_employed
        $scdb->query("DELETE FROM onboarding_employed WHERE leadID = '" . $leadID . "'");
    }

    // Update national insurance number in onboarding_contact_details if provided
    // if (!empty($nationalInsuranceNumber)) {
    //     $scdb->query("UPDATE onboarding_contact_details SET
    //         niNumber = '" . $nationalInsuranceNumber . "'
    //         WHERE leadID = '" . $leadID . "'");
    // }


    $next = redirectToOnlineURL($next, $id);
    //var_dump($next);
    header("Location: " . $next);
}

//include the header maybe replace with a function later on
include "../templates/global/online-form-header.php";
include "../templates/global/online-form-topbar.php"
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->

<body class="horizontal-nav skin-megna fixed-layout employment-details-page">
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
                            <div class="form-group row mt-2">
                                <div class="col-sm-12">
                                    <label for="employmentStatus" class="col-sm-12 control-label">What is your employment status?</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <select class="form-control" name="employmentStatus" id="employmentStatus" required>
                                            <option value="" <?php echo ($employment->employmentCode == '') ? 'selected' : ''; ?>>--- Please Select ---</option>
                                            <option value="10" <?php echo ($employment->employmentCode == '10') ? 'selected' : ''; ?>>I am in paid employment</option>
                                            <option value="11" <?php echo ($employment->employmentCode == '11') ? 'selected' : ''; ?>>I am not in paid employment but looking for work and available to start work</option>
                                            <option value="12" <?php echo ($employment->employmentCode == '12') ? 'selected' : ''; ?>>I am not in paid employment, not looking for work and/or not available to start work</option>
                                            <option value="80" <?php echo ($employment->employmentCode == '80') ? 'selected' : ''; ?>>I am retired</option>
                                            <option value="13" <?php echo ($employment->employmentCode == '13') ? 'selected' : ''; ?>>I am in full-time education or training</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div id="paidEmploymentSection" class="hidden-section mt-4">
                                <div class="form-group row mt-2">
                                    <div class="col-sm-6">
                                        <label for="workHours" class="col-sm-12 control-label"><strong>How many hours per week?</strong></label>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick" type="radio" name="workHours" id="work0to10" value="5" <?php echo ($employed && $employed->hoursWorked == '5') ? 'checked' : ''; ?> required>
                                            <label class="form-check-label" for="work0to10">0 to 10 hours per week</label>
                                        </div>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick" type="radio" name="workHours" id="work11to20" value="6" <?php echo ($employed && $employed->hoursWorked == '6') ? 'checked' : ''; ?> required>
                                            <label class="form-check-label" for="work11to20">11 to 20 hours per week</label>
                                        </div>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick" type="radio" name="workHours" id="work21to30" value="7" <?php echo ($employed && $employed->hoursWorked == '7') ? 'checked' : ''; ?> required>
                                            <label class="form-check-label" for="work21to30">21 to 30 hours per week</label>
                                        </div>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick" type="radio" name="workHours" id="work31plus" value="8" <?php echo ($employed && $employed->hoursWorked == '8') ? 'checked' : ''; ?> required>
                                            <label class="form-check-label" for="work31plus">31 hours per week or more</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="selfEmployed" class="col-sm-12 control-label"><strong>Are you Self-employed?</strong></label>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick" type="checkbox" name="selfEmployed" id="selfEmployed" value="1" <?php echo ($employment && $employment->selfEmployed == '1') ? 'checked' : ''; ?> required>
                                            <label class="form-check-label" for="selfEmployed">I am self-employed</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="unemployedSection" class="hidden-section mt-4">
                                <div class="form-group row mt-2">
                                    <div class="col-sm-6">
                                        <label for="unemploymentDuration" class="col-sm-12 control-label"><strong>I have been unemployed for:</strong></label>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick" type="radio" name="unemploymentDuration" id="unemployedLess6" value="1" <?php echo ($unemployment && $unemployment->unemploymentLength == '1') ? 'checked' : ''; ?> required>
                                            <label class="form-check-label" for="unemployedLess6">Less than 6 months</label>
                                        </div>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick" type="radio" name="unemploymentDuration" id="unemployed6to11" value="2" <?php echo ($unemployment && $unemployment->unemploymentLength == '2') ? 'checked' : ''; ?> required>
                                            <label class="form-check-label" for="unemployed6to11">6 – 11 months</label>
                                        </div>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick" type="radio" name="unemploymentDuration" id="unemployed12to23" value="3" <?php echo ($unemployment && $unemployment->unemploymentLength == '3') ? 'checked' : ''; ?> required>
                                            <label class="form-check-label" for="unemployed12to23">12 – 23 months</label>
                                        </div>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick" type="radio" name="unemploymentDuration" id="unemployed24to35" value="4" <?php echo ($unemployment && $unemployment->unemploymentLength == '4') ? 'checked' : ''; ?> required>
                                            <label class="form-check-label" for="unemployed24to35">24 – 35 months</label>
                                        </div>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick" type="radio" name="unemploymentDuration" id="unemployed36plus" value="5" <?php echo ($unemployment && $unemployment->unemploymentLength == '5') ? 'checked' : ''; ?> required>
                                            <label class="form-check-label" for="unemployed36plus">36 months or more</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="redundant" class="col-sm-12 control-label"><strong>Have you been made redundant?</strong></label>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick" type="checkbox" name="redundant" id="redundant" value="1" <?php echo ($unemployment && $unemployment->redundancy == '1') ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="redundant">I have been made redundant</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div id="benefit-section">
                                <h5 class="mt-2">Please indicate if you are currently in receipt of one of the following benefits:</h5>
                                <div class="form-group row mt-2">
                                    <div class="col-sm-6">
                                        <div class="form-check d-flex">
                                            <input class="jp-tick benefit-checkbox" type="radio" name="benefit" id="jobSeekersAllowance" value="1" <?php echo ($benefits == '1') ? 'checked' : ''; ?> required>
                                            <label class="form-check d-flex-label" for="jobSeekersAllowance">Job seekers allowance BSI1</label>
                                        </div>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick benefit-checkbox" type="radio" name="benefit" id="employmentSupportAllowance" value="5" <?php echo ($benefits == '5') ? 'checked' : ''; ?> required>
                                            <label class="form-check d-flex-label" for="employmentSupportAllowance">Employment & Support Allowance (ESA) BSI5</label>
                                        </div>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick benefit-checkbox" type="radio" name="benefit" id="universalCredit" value="4" <?php echo ($benefits == '4') ? 'checked' : ''; ?> required>
                                            <label class="form-check d-flex-label" for="universalCredit">Universal credit BSI4</label>
                                        </div>
                                        <div class="form-check d-flex">
                                            <input class="jp-tick benefit-checkbox" type="radio" name="benefit" id="otherStateBenefit" value="6" <?php echo ($benefits == '6') ? 'checked' : ''; ?> required>
                                            <label class="form-check d-flex-label" for="otherStateBenefit">Other state benefit BSI6</label>
                                        </div>
                                    </div>

                                </div>
                                <div class="form-group row mt-2">
                                    <div class="col-sm-12" id="clearButtonSection">
                                        <button type="button" class="btn btn-danger clear-selection">Clear Selection</button>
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


            function handleEmploymentSectionVisibility() {
                var selectedValue = $('#employmentStatus').val();
                var paidEmploymentSection = $('#paidEmploymentSection');
                var unemployedSection = $('#unemployedSection');
                var workHoursInputs = $('input[name="workHours"]');
                var unemploymentDurationInputs = $('input[name="unemploymentDuration"]');

                var selfEmployedInput = $('#selfEmployed');

                paidEmploymentSection.hide();
                unemployedSection.hide();

                workHoursInputs.prop('required', false);
                unemploymentDurationInputs.prop('required', false);
                selfEmployedInput.prop('required', false);

                if (selectedValue == '10') {
                    paidEmploymentSection.show();
                    workHoursInputs.prop('required', true);
                    selfEmployedInput.prop('required', true);

                } else if (selectedValue == '11') {
                    unemployedSection.show();
                    unemploymentDurationInputs.prop('required', true);

                } else {

                    selfEmployedInput.prop('required', false);
                }
            }

            $('#employmentStatus').change(handleEmploymentSectionVisibility);

            // // Handle visibility of National Insurance section based on benefit selection



            // Clear benefit selection and hide NI section
            $('.clear-selection').click(function() {
                $('input[name="benefit"]:checked').prop('checked', false);
            });



            // handleNISectionVisibility();
            handleEmploymentSectionVisibility();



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