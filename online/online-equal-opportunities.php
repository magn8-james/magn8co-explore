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

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-equal-opportunities.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$contact = $scdb->get_row("SELECT * FROM onboarding_equal_opportunities WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $ethnicity = isset($_POST['ethnicity']) ? addslashes($_POST['ethnicity']) : "";

    $isDifferent = !$contact || $contact['ethnicity'] != $ethnicity;

    if ($isDifferent) {
        $scdb->insert(
            'learner_history',
            [
                'leadID' => $_SESSION['onboardingID'],
                'action' => "Updated Equal Opportunities",
                'isLearner' => 1
            ]
        );
    }

    if ($contact) {
        $scdb->query(
            "UPDATE onboarding_equal_opportunities SET 
			ethnicity = '" . $ethnicity . "' 
			WHERE leadID = '" . $_SESSION['onboardingID'] . "'"
        );
    } else {
        $scdb->insert(
            'onboarding_equal_opportunities',
            [
                'leadID' => $_SESSION['onboardingID'],
                'ethnicity' => $ethnicity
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
                                <div class="col-sm-12">
                                    <label for="ethnicity" class="col-sm-12 control-label">Select your ethnicity</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <select class="form-control" name="ethnicity" required>
                                            <option value="" selected>--- please select ---</option>
                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_ethnicity ORDER BY code ASC");
                                            foreach ($statuses as $stat) {
                                            ?>
                                                <option value="<?php echo $stat->code; ?>" <?php echo $contact['ethnicity'] == $stat->code ? 'selected' : ''; ?>><?php echo $stat->be_display; ?></option>
                                            <?php } ?>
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
                <p>Here at <?php echo company_name(); ?> we have equality, diversity and inclusion at the core of everything we do and work towards.</p>
                <p>We have high expectations from our staff and service users and work with various internal and external groups to consult and develop how we can improve and maintain our approach to equality and diversity.</p>
                <p>It is our aim to ensure nobody receives less favourable treatment because of their gender, sexual orientation, marital status, disability, age, creed, religion, colour, race, nationality or ethnic origin.</p>
                <p>In order to assist us to monitor the effectiveness of our Equal Opportunities Policy, please complete the questions below. If you decline to answer the questions it will not affect your entitlement to participate on our programmes.</p>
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