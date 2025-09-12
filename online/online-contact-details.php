<?php
//validate whether the customer has a securitykey
include "validate-online.php";


//get the customer
$cus = getCustomer($_SESSION['onboardingID']);



$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-contact-details.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$contact = [];
if ($_SESSION['onboardingID']) {
    $contact = $scdb->get_row("SELECT * FROM onboarding_contact_details WHERE leadID = '" . $_SESSION['onboardingID'] . "';", ARRAY_A);
}


$eoiInfo = $scdb->get_row("SELECT * FROM leads WHERE ID = " . $_SESSION['onboardingID']);


if ($eoiInfo) {
    //update the suers status to say they have started the online form 
    $currentDateTime = date('Y-m-d H:i:s');
    $updateStatus = $scdb->query("UPDATE leads SET status = 98, statusUpdate = '" . $currentDateTime . "' WHERE ID = '" . $_SESSION['onboardingID'] . "'");

    if ($updateStatus) {
        insertLearnerHistory($_SESSION['onboardingID'], "Updated Learner Status - Started Online Form");
    }
}



function redirectToOnlineURL($url, $secKey)
{
    //swap 'assessment' with 'online' in the URL
    $newURL = str_replace("assessment", "online", $url);

    //append the security key as a query parameter
    $newURL .= "?id=" . $secKey;
    return $newURL;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    //variables
    $title = isset($_POST['title']) ? addslashes($_POST['title']) : "";
    $other_title = isset($_POST['other_title']) ? addslashes($_POST['other_title']) : "";
    $first_name = isset($_POST['first_name']) ? addslashes($_POST['first_name']) : "";
    $last_name = isset($_POST['last_name']) ? addslashes($_POST['last_name']) : "";
    $home_tel = isset($_POST['home_tel']) ? addslashes($_POST['home_tel']) : "";
    $mobile = isset($_POST['mobile']) ? addslashes($_POST['mobile']) : "";
    $email_address = isset($_POST['email_address']) ? addslashes($_POST['email_address']) : "";
    $em_type = isset($_POST['em_type']) ? addslashes($_POST['em_type']) : "0";
    $email_type = isset($_POST['email_type']) ? addslashes($_POST['email_type']) : "";
    $gender = isset($_POST['gender']) ? addslashes($_POST['gender']) : "";
    $dob = isset($_POST['dob']) ? addslashes($_POST['dob']) : "";

    $ni = isset($_POST['ni']) ? addslashes($_POST['ni']) : "";


    if ($contact) {
        $scdb->query(
            "UPDATE
    			onboarding_contact_details
			SET
            titleID = '" . $title . "',
            titleOther = '" . $other_title . "',
            firstName = '" . $first_name . "',
            lastName = '" . $last_name . "',
            homeTel = '" . $home_tel . "',
            mobileTel = '" . $mobile . "',
            email = '" . $email_address . "',
            emailType = '" . $em_type . "',
            emailTypeOther = '" . $email_type . "',
            gender = '" . $gender . "',
            dob = '" . $dob . "',
            niNumber = '" . $ni . "'
			WHERE ID = '" . $contact['ID'] . "'"
        );

        $scdb->query(
            "UPDATE
    			leads
			SET
			firstName = '" . $first_name . "',
            lastName = '" . $last_name . "',
            tel = '" . $mobile . "',
            emailAddress = '" . $email_address . "',
			dob = '" . $dob . "'
			WHERE ID = '" . $_SESSION['onboardingID'] . "'"
        );

        $inserted = $scdb->insert(
            'learner_history',
            [
                'leadID' => $_SESSION['onboardingID'],
                'action' => "Updated Contact Details",
                'isLearner' => 1

            ]
        );
    } else {

        $scdb->query(
            "UPDATE
    			leads
			SET
			firstName = '" . $first_name . "',
            lastName = '" . $last_name . "',
            tel = '" . $mobile . "',
            emailAddress = '" . $email_address . "',
			dob = '" . $dob . "'
			WHERE ID = '" . $_SESSION['onboardingID'] . "'"
        );

        $scdb->insert(
            'onboarding_contact_details',
            [
                'leadID' => $_SESSION['onboardingID'],
                'titleID' => $title,
                'titleOther' => $other_title,
                'firstName' => $first_name,
                'lastName' => $last_name,
                'homeTel' => $home_tel,
                'mobileTel' => $mobile,
                'email' => $email_address,
                'emailType' => $em_type,
                'emailTypeOther' => $email_type,
                'gender' => $gender,
                'dob' => $dob,
                'niNumber' => $ni
            ]
        );
    }

    //set up tracking
    $month = date("F Y");
    $learners = $demodb->get_row("SELECT learners FROM tracker WHERE client = 'Launch' AND `Month` = '" . $month . "';")->learners;
    if (!isset($learners)) {
        $inserted = $demodb->insert("tracker", [
            'client' => "Launch",
            'learners' => 1,
            'Month' => $month
        ]);
    } else {
        $learners += 1;
        $updated = $demodb->query("UPDATE tracker SET learners = " . $learners . " WHERE client = 'Launch' AND Month = '" . $month . "';");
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
                            <h2 class="card-title" id="card-title-top"><?php echo $page->title ?></h2>
                            <hr>
                            <div class="form-group row ">
                                <div class="col-sm-6 col-adjustment">
                                    <label for="first_name" class="col-sm-12 control-label">Title</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <select class="form-control" name="title" id="title" required>
                                            <option value="" selected>--- please select ---</option>
                                            <?php $titles = $scdb->get_results("SELECT * FROM titles ORDER BY ID ASC");
                                            foreach ($titles as $title) {
                                            ?>
                                                <option value="<?php echo $title->ID; ?>" <?php echo $contact['titleID'] == $title->ID ? 'selected' : ''; ?>><?php echo $title->title; ?></option>
                                            <?php } ?>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-sm-6 col-adjustment">
                                    <div id="other" class="<?php echo $contact['titleID'] == 5 ? null : "hidden"; ?>">
                                        <label for="other_title" class="col-sm-12 control-label">Your title</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                            <input type="text" name="other_title" class="form-control" id="other_title" placeholder="what is your title?" value="<?php echo $contact['titleOther']; ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-6 col-adjustment">
                                    <label for="first_name" class="col-sm-12 control-label">First Name*</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <input type="text" name="first_name" class="form-control" id="first_name" value="<?php echo isset($contact['firstName']) ? $contact['firstName'] : $eoiInfo->firstName; ?>" placeholder="First Name" required>

                                    </div>
                                </div>
                                <div class="col-sm-6 col-adjustment">
                                    <label for="last_name" class="col-sm-12 control-label">Last Name*</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <input type="text" name="last_name" class="form-control" id="last_name" value="<?php echo isset($contact['lastName']) ? $contact['lastName'] : $eoiInfo->lastName; ?>" placeholder="Last Name" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mt-3 mobile-responsive-form-group">
                                <div class="col-sm-6 col-adjustment">
                                    <label for="home_tel" class="col-sm-12 control-label">Home Tel</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                        <input type="tel" name="home_tel" class="form-control" id="home_tel" value="<?php echo $contact['homeTel'] ?? $learner->tel; ?>" placeholder="Home telephone number">
                                    </div>
                                </div>
                                <div class="col-sm-6 col-adjustment">
                                    <label for="tel" class="col-sm-12 control-label">Mobile</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                        <input type="text" name="mobile" class="form-control" id="tel" value="<?php echo isset($contact['mobileTel']) ? $contact['mobileTel'] : $eoiInfo->tel; ?>" placeholder="Telephone Number" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-6 col-adjustment">
                                    <label for="email_address" class="col-sm-12 control-label">Email</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                        <input type="email" name="email_address" class="form-control" id="Email Address" value="<?php echo isset($contact['email']) ? $contact['email'] : $eoiInfo->emailAddress; ?>" placeholder="Email Address" required>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-adjustment">
                                    <label for="userlevel" class="col-sm-12 control-label">Email Type</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                        <select class="form-control" name="em_type" id="em_type" required>
                                            <option value="" selected>--- please select ---</option>
                                            <?php $em_types = $scdb->get_results("SELECT * FROM learner_email_types ORDER BY ID ASC");
                                            foreach ($em_types as $type) {
                                            ?>
                                                <option value="<?php echo $type->ID; ?>" <?php echo $contact['emailType'] == $type->ID ? 'selected' : ''; ?>><?php echo $type->type; ?></option>
                                            <?php } ?>
                                        </select>

                                    </div>

                                </div>
                            </div>

                            <div class="form-group row mt-3 mobile-responsive-form-group">
                                <div class="col-sm-6 col-adjustment">
                                    <label for="userlevel" class="col-sm-12 control-label">Gender</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <select class="form-control" name="gender" required>
                                            <option value="" selected>--- please select ---</option>
                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_sex ORDER BY code ASC");
                                            foreach ($statuses as $stat) {
                                            ?>
                                                <option value="<?php echo $stat->code; ?>" <?php echo $contact['gender'] == $stat->code ? 'selected' : ''; ?>><?php echo $stat->be_display; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-adjustment">
                                    <label for="dob" class="col-sm-12 control-label">Date of Birth</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                        <input type="date" name="dob" class="form-control text-left" id="Date or Birth" value="<?php echo isset($contact['dob']) ? $contact['dob'] :  $eoiInfo->dob; ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mt-3 mobile-responsive-form-group">
                                <div class="col-sm-6 col-adjustment">
                                    <label for="ni" class="col-sm-12 control-label">National Insurance Number</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                        <input type="text" name="ni" class="form-control" id="ni" placeholder="AB123456C" value="<?php echo $contact['niNumber']; ?>" required>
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

        });
    </script>


</body>



</html>