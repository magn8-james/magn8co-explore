<?php

//validate whether the customer has a securitykey
include "validate-online.php";

//get the customer
$cus = getCustomer($_SESSION['onboardingID']);

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-residence-eligibility.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$eligibility = $scdb->get_row("SELECT * FROM onboarding_residence_eligibility WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

function redirectToOnlineURL($url, $secKey)
{
    //swap 'assessment' with 'online' in the URL
    $newURL = str_replace("assessment", "online", $url);

    //append the security key as a query parameter
    $newURL .= "?id=" . $secKey;


    return $newURL;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $ukNational = isset($_POST['ukNational']) ? addslashes($_POST['ukNational']) : "";
    $immigrationStatus = isset($_POST['immigrationStatus']) ? addslashes($_POST['immigrationStatus']) : 0;
    $immigrationOther = isset($_POST['immigrationOther']) ? addslashes($_POST['immigrationOther']) : "";
    $nationality = isset($_POST['nationality']) ? addslashes($_POST['nationality']) : "";
    $ukResidentLength = isset($_POST['ukResidentLength']) ? addslashes($_POST['ukResidentLength']) : "";
    $rightToWork = isset($_POST['rightToWork']) ? addslashes($_POST['rightToWork']) : "";

    if ($ukNational == 1) {
        $immigrationOther = '';
        $immigrationStatus = 0;
    }

    $isDifferent = $eligibility['ukNational'] != $ukNational || $eligibility['londonResident'] != $londonResident || $eligibility['nationality'] != $nationality || $eligibility['residentLength'] != $ukResidentLength;

    if ($isDifferent) {
        $inserted = $scdb->insert(
            'learner_history',
            [
                'leadID' => $_SESSION['onboardingID'],
                'action' => "Updated Residence Eligibility",
                'isLearner' => 1
            ]
        );
    }

    if ($eligibility) {
        $scdb->query(
            "UPDATE onboarding_residence_eligibility SET 
			ukNational = '" . $ukNational . "', 
			nationality = '" . ucwords($nationality) . "', 
			residentLength = '" . $ukResidentLength . "' ,
			immigrationStatus = '" . $immigrationStatus . "',
			immigrationOther = '" . $immigrationOther . "',
			rightToWork = '" . $rightToWork . "'
			WHERE leadID = '" . $_SESSION['onboardingID'] . "'"
        );
    } else {
        $scdb->insert(
            'onboarding_residence_eligibility',
            [
                'leadID' => $_SESSION['onboardingID'],
                'ukNational' => $ukNational,
                'rightToWork' => $rightToWork,
                'nationality' => ucwords($nationality),
                'residentLength' => $ukResidentLength,
                'immigrationStatus' => $immigrationStatus,
                'immigrationOther' => $immigrationOther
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
                            <div class="form-group row mt-2">
                                <label class="mt-3">Are you a British or EEA citizen?</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                    <select class="form-control" name="ukNational" id="ukNational">
                                        <option value="">-- please select --</option>
                                        <option value="1" <?php if ($eligibility['ukNational'] == 1) { ?>selected<?php } ?>>Yes</option>
                                        <option value="2" <?php if ($eligibility['ukNational'] == 2) { ?>selected<?php } ?>>No</option>
                                    </select>
                                    <script>
                                        $("#ukNational").change(function() {
                                            if ($(this).val() == 2) {
                                                $("#immigration").removeClass('hidden');
                                            } else {
                                                $("#immigration").addClass('hidden');
                                                $("#immigrationOther").addClass('hidden');
                                            }
                                        });
                                    </script>
                                </div>
                            </div>


                            <div class="form-group row <?php if ($eligibility['ukNational'] != 2) { ?>hidden<?php } ?>" id="immigration">
                                <div class="col-sm-12">
                                    <label class="mt-3">What is your immigration status?</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <select class="form-control" name="immigrationStatus" id="immigrationStatus">
                                            <option value="">-- please select --</option>
                                            <?php $iss = $scdb->get_results("SELECT * FROM immigration_statuses ORDER BY ID ASC");
                                            foreach ($iss as $is) { ?>
                                                <option value="<?php echo $is->ID; ?>" <?php if ($eligibility['immigrationStatus'] == $is->ID) { ?>selected<?php } ?>><?php echo $is->immigration_status; ?></option>
                                            <?php } ?>
                                        </select>
                                        <script>
                                            $("#immigrationStatus").change(function() {
                                                if ($(this).val() == 17) {
                                                    $("#immigrationOther").removeClass('hidden');
                                                } else {
                                                    $("#immigrationOther").addClass('hidden');
                                                }
                                            });
                                        </script>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row <?php if ($eligibility['immigrationStatus'] != 17) { ?>hidden<?php } ?>" id="immigrationOther">
                                <div class="col-sm-6">
                                    <label for="first_name" class="col-sm-12 control-label">Enter your immigration status:</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <input type="text" name="immigrationOther" class="form-control" id="first_name" value="<?php echo $eligibility['immigrationOther']; ?>" placeholder="What is you Immigration Status?">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <label class="mt-3">Have you been resident in the UK/EU/EEA for the past 3 years?</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <select class="form-control" name="ukResidentLength">
                                            <option value="">-- please select --</option>
                                            <option value="Y" <?php if ($eligibility['residentLength'] == 'Y') { ?>selected<?php } ?>>Yes</option>
                                            <option value="N" <?php if ($eligibility['residentLength'] == 'N') { ?>selected<?php } ?>>No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <label class="mt-3">Do you have the right to work in the UK?</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <select class="form-control" name="rightToWork">
                                            <option value="">-- please select --</option>
                                            <option value="Yes" <?php if ($eligibility['rightToWork'] == 'Yes') { ?>selected<?php } ?>>Yes</option>
                                            <option value="No" <?php if ($eligibility['rightToWork'] == 'No') { ?>selected<?php } ?>>No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <label for="first_name mt-3" class="col-sm-12 control-label">What is your nationality?</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <select class="form-control" name="nationality">
                                            <option value="">-- please select --</option>
                                            <?php nationality_select(strtolower($eligibility['nationality'])); ?>
                                        </select>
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
                <p>All fields are mandatory</p>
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


            //address auto complete
            document.addEventListener("getaddress-autocomplete-address-selected", function(e) {
                $("#findAddress").val("");
            })
            getAddress.autocomplete(
                'findAddress',
                'dtoken_hEDzcyiWMr10upUnneq6u8TdVbjhcjXFa6eqNECF0mWMiIVFSCaxbY1eyhADhPZyhn4J_DUwC8p3E0Sa4ZEGn4ra2ZWtLwk9sL_kAdBlERCcAcOwLh9HdJC7lXMr-kmwuNDmScS5mnoKJwAUGooTCfT63avurJC5FVsgwiLCQawp4jaJ3AUCUPRHIFReWcJoAS7rcQ61dgIvMetEJarCYg',
                /*options*/
                {
                    output_fields: {
                        line_1: 'formatted_address_0',
                        line_2: 'formatted_address_1',
                        town_or_city: 'formatted_address_2',
                        postcode: 'postcode'
                    },
                    minimum_characters: 4
                }
            );
            $("#getAddress-autocomplete-container").width("80%")



        });
    </script>


</body>



</html>