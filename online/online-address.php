<?php

//validate whether the customer has a securitykey
include "validate-online.php";

//get the customer
$cus = getCustomer($_SESSION['onboardingID']);

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-address.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;



if ($next == "assessment-qualification-plan.php") {
    $next = "assessment-residence-eligibility.php";
}



$add = $scdb->get_row("SELECT * FROM onboarding_address WHERE leadID = " . $_SESSION['onboardingID'], ARRAY_A);
$primary = $add;


$eoiInfo = $scdb->get_row("SELECT * FROM leads WHERE ID = " . $_SESSION['onboardingID']);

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

    $line_1 = isset($_POST['address1']) && !$_POST['homeless'] ? $_POST['address1'] : "";
    $line_2 = isset($_POST['address2']) && !$_POST['homeless'] ? $_POST['address2'] : "";
    $line_3 = isset($_POST['address3']) && !$_POST['homeless'] ? $_POST['address3'] : "";
    $postcode = isset($_POST['postcode']) && !$_POST['homeless'] ? $_POST['postcode'] : "";
    $lengthMonths = isset($_POST['lengthMonths']) && !$_POST['homeless'] ? $_POST['lengthMonths'] : "";
    $lengthYears = isset($_POST['lengthYears']) && !$_POST['homeless'] ? $_POST['lengthYears'] : "";
    $homeless = isset($_POST['homeless']) ? $_POST['homeless'] : 0;

    $isDifferent = $primary['line1'] != $line_1 || $primary['line2'] != $line_2 || $primary['line3'] != $line_3 || $primary['postcode'] != $postcode || $primary['month'] != $lengthMonths || $primary['year'] != $lengthYears || $primary['homeless'] != $homeless;

    if ($isDifferent) {
        $inserted = $scdb->insert(
            'learner_history',
            [
                'leadID' => $_SESSION['onboardingID'],
                'action' => "Updated contact address details",
                'isLearner' => "1"
            ]
        );
    }


    $updateConditions = [
        'address1' => $line_1,
        'postcode' =>  $postcode
    ];

    $updateWhere = [
        'ID' => $_SESSION['onboardingID']
    ];


    simpleUpdate("leads", $updateConditions, $updateWhere);

    if ($primary) {
        $scdb->query(
            "UPDATE onboarding_address SET 
            line1 = '" . $line_1 . "', 
            line2 = '" . $line_2 . "', 
            line3 = '" . $line_3 . "', 
            postcode = '" . $postcode . "', 
            month = '" . $lengthMonths . "', 
            year = '" . $lengthYears . "', 
            homeless = " . $homeless . "
            WHERE leadID = '" . $_SESSION['onboardingID'] . "'"
        );
    } else {
        $scdb->insert(
            "onboarding_address",
            [
                'leadID' => $_SESSION['onboardingID'],
                'line1' => $line_1,
                'line2' => $line_2,
                'line3' => $line_3,
                'postcode' => $postcode,
                'month' => $lengthMonths,
                'year' => $lengthYears,
                'homeless' => $homeless,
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
                            <div class="form-group row ">
                                <div class="col-sm-12 col-adjustment">
                                    <label for="tel" class="control-label"><strong>Address Search</strong></label>
                                    <p>Please type in your current address or current postcode in the field below to find your
                                        address details.</p>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <input type="text" class="form-control finder-field" id="findAddress" autocomplete="off" placeholder="Search Address Here...">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-6 col-adjustment">
                                    <label for="tel" class="control-label">Address Line 1 *</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <input type="text" class="form-control" name="address1" value="<?php if (isset($primary['line1'])) {
                                                                                                            echo $primary['line1'];
                                                                                                        } else {
                                                                                                            echo $eoiInfo->address1;
                                                                                                        };  ?>" id="formatted_address_0" placeholder="Address Line 1" required>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-adjustment">
                                    <label for="tel" class="control-label">Address Line 2</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <input type="text" class="form-control" name="address2" value="<?php echo $primary['line2']; ?>" id="formatted_address_1" placeholder="Address Line 2">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-6 col-adjustment">
                                    <label for="tel" class="control-label">Address Line 3</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <input type="text" class="form-control" name="address3" value="<?php echo $primary['line3']; ?>" id="formatted_address_2" placeholder="Address Line 3">
                                    </div>
                                </div>
                                <div class="col-sm-6 col-adjustment">
                                    <label for="tel" class="control-label">Postcode *</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <input type="text" class="form-control" name="postcode" value="<?php if (isset($primary['postcode'])) {
                                                                                                            echo $primary['postcode'];
                                                                                                        } else {
                                                                                                            echo $eoiInfo->postcode;
                                                                                                        } ?>" id="postcode" placeholder="Postcode" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-12 col-adjustment">
                                    <label class="control-label">When did you move into this address?</label>
                                </div>
                                <div class="col-sm-6 col-adjustment">
                                    <label for="tel" class="control-label">Month</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <select class="form-control" name="lengthMonths" id="lengthMonths" required>
                                            <option value="" selected>--- please select ---</option>
                                            <?php for ($i = 1; $i <= 12; $i++) { ?>
                                                <option value="<?php echo $i; ?>" <?php echo $i == $primary['month'] ? 'selected' : ''; ?>>
                                                    <?php echo date("F", strtotime("2023-$i-01")); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-adjustment">
                                    <label for="tel" class="control-label">Year</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <select class="form-control" name="lengthYears" id="lengthYears" required>
                                            <option value="" selected>--- please select ---</option>
                                            <?php for ($i = date("Y"); $i >= date("Y", strtotime("-80 years")); $i--) { ?>
                                                <option value="<?php echo $i; ?>" <?php echo $i == $primary['year'] ? 'selected' : ''; ?>><?php echo $i; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-12 col-adjustment">
                                    <label class="control-label">Do you consider yourself to be homeless or affected by housing
                                        exclusion?</label>
                                    <div class="row col-sm-12">
                                        <label class="row col-sm-6 mt-2">
                                            <input type="radio" class="jp-tick" value="1" name="homeless" <?php echo $primary['homeless'] ? 'checked' : ''; ?> required>
                                            <span class="ml-1 control-label">Yes</span>
                                        </label>
                                        <label class="row col-sm-6 mt-2">
                                            <input type="radio" class="jp-tick" value="0" name="homeless" <?php echo !$primary['homeless'] ? 'checked' : ''; ?> required>
                                            <span class="ml-1 control-label">No</span>
                                        </label>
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
    <script src="https://cdn.getaddress.io/scripts/getaddress-autocomplete-1.1.3.min.js"></script>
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
                'dtoken_hEDzcyiWMr10upUnneq6u8TdVbjhcjXFa6eqNECF0mWMiIVFSCaxbY1eyhADhPZy8Pbc27EzZFirkNSWgfXpdSiB4ZGDmffSXz8p8FHyAUgnUIQWxbkKCJjYutbTepuV0eeq5LjCZDSklRxhgBMtFFsJ40t2YT6TRMyqLVNQhxysUjtbLwfDnJzm0zrgAhrhCx-EzH7eJodO-OaGskg1jw',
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