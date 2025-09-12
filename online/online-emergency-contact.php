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

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-emergency-contact.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$contact = $scdb->get_row("SELECT * FROM onboarding_emergency_contact WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);



if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $contact2 = $scdb->get_row("SELECT * FROM onboarding_emergency_contact WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

    if ($_POST['useAddress'] == "Same") {
        $addressResult = $scdb->get_row("SELECT * FROM onboarding_address WHERE leadID = " . $_SESSION['onboardingID']);
        $address1 = isset($addressResult->line1) ? $addressResult->line1 : "";
        $address2 = isset($addressResult->line2) ? $addressResult->line2 : "";
        $address3 = isset($addressResult->line3) ? $addressResult->line3 : "";
        $addressPostcode = isset($addressResult->postcode) ? $addressResult->postcode : "";
    } else {
        $address1 = isset($_POST['address1_3']) ? addslashes($_POST['address1_3']) : "";
        $address2 = isset($_POST['address2_3']) ? addslashes($_POST['address2_3']) : "";
        $address3 = isset($_POST['address3_3']) ? addslashes($_POST['address3_3']) : "";
        $addressPostcode = isset($_POST['postcode_3']) ? addslashes($_POST['postcode_3']) : "";
    }

    $ec_first_name = isset($_POST['ec_first_name']) ? addslashes($_POST['ec_first_name']) : "";
    $ec_last_name = isset($_POST['ec_last_name']) ? addslashes($_POST['ec_last_name']) : "";
    $ec_tel = isset($_POST['ec_tel']) ? addslashes($_POST['ec_tel']) : "";
    $ec_status = isset($_POST['ec_status']) ? addslashes($_POST['ec_status']) : "";



    if (isset($contact2)) {
        $scdb->query(
            "UPDATE onboarding_emergency_contact SET 
			firstName = '" . $ec_first_name . "', 
			lastName = '" . $ec_last_name . "', 
			line1 = '" . $address1 . "', 
			line2 = '" . $address2 . "', 
			line3 = '" . $address3 . "', 
			postcode = '" . $addressPostcode . "', 
			tel = '" . $ec_tel . "', 
			relationship = '" . $ec_status . "' 
			WHERE leadID = '" . $_SESSION['onboardingID'] . "';"
        );
    } else {
        $scdb->insert(
            'onboarding_emergency_contact',
            [
                'leadID' => $_SESSION['onboardingID'],
                'firstName' => $ec_first_name,
                'lastName' => $ec_last_name,
                'line1' => $address1,
                'line2' => $address2,
                'line3' => $address3,
                'postcode' => $addressPostcode,
                'tel' => $ec_tel,
                'relationship' => $ec_status
            ]
        );
    }


    $inserted = $scdb->insert(
        'learner_history',
        [
            'leadID' =>  $_SESSION['onboardingID'],
            'action' => "Updated Emergency Contact Details",
            'isLearner' => 1
        ]
    );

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
                                <div class="col-sm-6">
                                    <label for="first_name" class="col-sm-12 control-label">First Name*</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <input type="text" name="ec_first_name" class="form-control" id="ec_first_name" value="<?php echo $contact['firstName']; ?>" placeholder="First Name" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label for="last_name" class="col-sm-12 control-label">Last Name*</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <input type="text" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $contact['lastName']; ?>" placeholder="Last Name" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label for="useAddress" class="col-sm-12 control-label">Which address do you want to use?</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <select class="form-control" name="useAddress" id="useAddress">
                                            <option value="Same" selected>Use Same Address</option>
                                            <option value="Different">Use Different Address</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <script>
                                $('[name=useAddress]').on('change', function() {
                                    if ($(this).val() == "Same") {
                                        $('#addressArea').addClass('hidden');
                                    } else {
                                        $('#addressArea').removeClass('hidden');
                                    }
                                });
                            </script>

                            <div id="addressArea" class="hidden">
                                <div class="form-group mt-4">
                                    <label for="tel" class="control-label"><strong>Address Search</strong></label>
                                    <p>Please type in your current address or current postcode in the field below to find your address details.</p>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                        <input type="text" class="form-control" id="txtAddressSearchSeparateField_3" class="finder-field" onfocus="hideHintSeparateField();" onblur="showHintSeparateField()" autocomplete="off" placeholder="Search Address Here...">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="tel" class="control-label">Address Line 1</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                            <input type="text" class="form-control" name="address1_3" value="<?php echo $contact['line1']; ?>" id="txtLine1SeparateField_3" placeholder="Address Line 1">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="tel" class="control-label">Address Line 2</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                            <input type="text" class="form-control" name="address2_3" value="<?php echo $contact['line2']; ?>" id="txtTownSeparateField_3" placeholder="Address Line 2">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="tel" class="control-label">Address Line 3</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                            <input type="text" class="form-control" name="address3_3" value="<?php echo $contact['line3']; ?>" id="txtCountySeparateField_3" placeholder="Address Line 3">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="tel" class="control-label">Postcode *</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                            <input type="text" class="form-control" name="postcode_3" value="<?php echo $contact['postcode']; ?>" id="txtPostcodeSeparateField_3" placeholder="Postcode">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label for="email_address" class="col-sm-12 control-label">Contact Tel</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                        <input type="tel" name="ec_tel" class="form-control" id="ec_tel" value="<?php echo $contact['tel']; ?>" placeholder="Contact Tel">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="col-sm-12 p-0">
                                        <label for="userlevel" class="col-sm-12 control-label">Relationship to you</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                            <select class="form-control" name="ec_status" id="ec_status">
                                                <option value="" selected>--- please select ---</option>
                                                <?php $ec_statuses = $scdb->get_results("SELECT * FROM relationship_statuses ORDER BY ID ASC");
                                                foreach ($ec_statuses as $ec_status) {
                                                ?>
                                                    <option value="<?php echo $ec_status->ID; ?>" <?php echo $ec_status->ID == $contact['relationship'] ? 'selected' : ''; ?>><?php echo $ec_status->status; ?></option>
                                                <?php } ?>
                                            </select>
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