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

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-declaration.php';");
$step = $page->step;
$ssa_values = [];

$companyName = company_name();

$declaration = $scdb->get_row("SELECT * FROM onboarding_declaration WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);
$media = $scdb->get_row("SELECT * FROM onboarding_media_consent WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);



if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $contact_by = isset($_POST['contact_by']) ? $_POST['contact_by'] : [];
    $contactByPost = (int)in_array('post', $contact_by);
    $contactByPhone = (int)in_array('phone', $contact_by);
    $contactByText = (int)in_array('text', $contact_by);
    $contactByEmail = (int)in_array('email', $contact_by);
    $consentVideo = (int)isset($_POST['consentVideo']);
    $consentWebcam = (int)isset($_POST['consentWebcam']);
    $sharePLR = isset($_POST['sharePLR']) ? addslashes($_POST['sharePLR']) : "";


    $consent_1 = isset($_POST['consent_1']) ? 1 : 0;
    $consent_2 = isset($_POST['consent_2']) ? 1 : 0;
    $consent_3 = isset($_POST['consent_3']) ? 1 : 0;
    $consent_4 = isset($_POST['consent_4']) ? 1 : 0;
    $consent_5 = isset($_POST['consent_5']) ? 1 : 0;
    $consent_6 = isset($_POST['consent_6']) ? 1 : 0;
    $consent_7 = isset($_POST['consent_7']) ? 1 : 0;
    $consent_8 = isset($_POST['consent_8']) ? 1 : 0;
    $consent_9 = isset($_POST['consent_9']) ? 1 : 0;


    //dump these values to ensure they're correct
    // var_dump($contactByPost, $contactByPhone, $contactByText, $contactByEmail, $consentVideo, $consentWebcam, $sharePLR);
    // echo "<br>";


    if ($declaration) {
        $scdb->query("UPDATE onboarding_declaration SET 
            post = '" . $contactByPost . "', 
            phone = '" . $contactByPhone . "', 
            email = '" . $contactByEmail . "', 
            text = '" . $contactByText . "', 
            consentVideo = '" . $consentVideo . "', 
            consentWebcam = '" . $consentWebcam . "', 
            sharePLR = '" . $sharePLR . "'
            WHERE leadID = '" . $_SESSION['onboardingID'] . "'");
    } else {
        $scdb->insert(
            'onboarding_declaration',
            [
                'leadID' => $_SESSION['onboardingID'],
                'post' => $contactByPost,
                'phone' => $contactByPhone,
                'email' => $contactByEmail,
                'text' => $contactByText,
                'consentVideo' => $consentVideo,
                'consentWebcam' => $consentWebcam,
                'sharePLR' => $sharePLR,
            ]
        );
    }
    if ($media) {
        $scdb->query("UPDATE onboarding_media_consent SET 
            consent_1 = '" . $consent_1 . "', 
            consent_2 = '" . $consent_2 . "',
    		consent_3 = '" . $consent_3 . "',
    		consent_4 = '" . $consent_4 . "',
    		consent_5 = '" . $consent_5 . "',
    		consent_6 = '" . $consent_6 . "',
    		consent_7 = '" . $consent_7 . "',
    		consent_8 = '" . $consent_8 . "',
    		consent_9 = '" . $consent_9 . "'
            WHERE leadID = '" . $_SESSION['onboardingID'] . "'");
    } else {
        $scdb->insert(
            'onboarding_media_consent',
            [
                'leadID' => $_SESSION['onboardingID'],
                'consent_1' => $consent_1,
                'consent_2' => $consent_2,
                'consent_3' => $consent_3,
                'consent_4' => $consent_4,
                'consent_5' => $consent_5,
                'consent_6' => $consent_6,
                'consent_7' => $consent_7,
                'consent_8' => $consent_8,
                'consent_9' => $consent_9
            ]
        );
    }


    //update the users status to say they have finished the online form 
    $currentDateTime = date('Y-m-d H:i:s');
    $updateStatus = $scdb->query("UPDATE leads SET status = 99, statusUpdate = '" . $currentDateTime . "' WHERE ID = '" . $_SESSION['onboardingID'] . "'");

    if ($updateStatus) {
        insertLearnerHistory($_SESSION['onboardingID'], "Updated Learner Status - Completed Online Form");
    };

    header("Location: thank-you.php");
    // $next = redirectToOnlineURL($next, $id);
    // header("Location: " . $next);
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
                            <h3 class="font-weight-bold mt-2">Marketing Policy</h3>

                            <p class="m-t-10">From time to time, we would like to contact you with course information, news and offers which we think you might find useful. Please tick any of the following boxes if you want to be contacted:</p>

                            <div class="row mt-3">
                                <label class="flex col-md-3">
                                    <input type="checkbox" class="jp-tick" value="post" name="contact_by[]" <?php echo $declaration['post'] ? 'checked' : ''; ?>>
                                    <span class="control-label m-l-5">By post</span>
                                </label>
                                <label class="flex col-md-3">
                                    <input type="checkbox" class="jp-tick" value="phone" name="contact_by[]" <?php echo $declaration['phone'] ? 'checked' : ''; ?>>
                                    <span class="control-label m-l-5">By phone</span>
                                </label>
                                <label class="flex col-md-3">
                                    <input type="checkbox" class="jp-tick" value="email" name="contact_by[]" <?php echo $declaration['email'] ? 'checked' : ''; ?>>
                                    <span class="control-label m-l-5">By e-mail</span>
                                </label>
                                <label class="flex col-md-3">
                                    <input type="checkbox" class="jp-tick" value="text" name="contact_by[]" <?php echo $declaration['text'] ? 'checked' : ''; ?>>
                                    <span class="control-label m-l-5">By SMS/text</span>
                                </label>

                            </div>

                            <script>
                                $('form').on('submit', function(event) {
                                    if ($('input[type="checkbox"][name="contact_by[]"]:checked').length === 0) {
                                        event.preventDefault(); //prevent form submission
                                    }
                                });
                            </script>

                            <h3 class="font-weight-bold mt-4">Data Protection Act</h3>

                            <p><?php echo $companyName ?> will need to share your details, like your CV, with potential employers, qualification bodies and other associations that deliver training on our behalf. As a provider we have a duty to ensure that your health & safety requirements are addressed. In order for this to happen it may be necessary for some or all of the content of this document to be passed to authorised agencies. We will not pass your personal information or disclosures onto external agencies, without
                                your permission, unless we believe you or someone else is at risk.</p>

                            <h3 class="font-weight-bold mt-4">Audio/Video Consent</h3>

                            <p><?php echo $companyName ?> is registered under the Data Protection Act. <?php echo $companyName ?> processes and retains data in accordance with its registration and the current legislation. We need your consent to appear in audio/video recorded assessments, support visits and Progress Reviews carried out by <?php echo $companyName ?> for the purposes of assessment and training. Occasionally we may take photos of learners for promotional reasons, company communications or our website. We may also make videos or take
                                photos to help train learners. At no point do we want learner safety or privacy to be compromised so we will not take or use photographs or video of learners if we do not have prior consent.</p>

                            <div class="row flex-wrap">
                                <?php
                                $mcs = $scdb->get_results("SELECT * FROM media_consent ORDER BY ID ASC");
                                foreach ($mcs as $mc) { ?>
                                    <label class="col-md-6 mt-3 d-flex align-items-center">
                                        <input type="checkbox" class="jp-tick" value="Y" name="consent_<?php echo $mc->ID; ?>" <?php echo $media['consent_' . $mc->ID] ? 'checked' : ''; ?>>
                                        <span class="control-label ml-3"><?php echo $mc->consentType; ?></span>
                                    </label>
                                <?php } ?>
                            </div>





                            <h3 class="font-weight-bold mt-4">Personal Learner Record</h3>

                            <p>The information you supply will be used by the West Midlands Combined Authority, to issue you with a Unique Learner Number (ULN) and to create your Personal Learning Record. For more information about how your information is processed and shared refer to the Extended Privacy Notice available <a href="www.gov.uk/government/publications/learning-records-service-the-plr-for-learners-and-parents">here.</a></p>

                            <label class="row col-md-12 m-t-10">
                                <input type="radio" class="jp-tick" value="1" name="sharePLR" <?php echo $declaration['sharePLR'] ? 'checked' : ''; ?> required>
                                <span class="control-label m-l-5">I wish for my PLR to be shared</span>
                            </label>

                            <label class="row col-md-12 m-t-10">
                                <input type="radio" class="jp-tick" value="0" name="sharePLR" <?php echo !$declaration['sharePLR'] ? 'checked' : ''; ?> required>
                                <span class="control-label m-l-5">I wish for my PLR not to be shared</span>
                            </label>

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


        });
    </script>


</body>



</html>