<?php
//validate whether the customer has a securitykey
include "validate-online.php";


//get the customer
$cus = getCustomer($_SESSION['onboardingID']);


$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-qualification-plan.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$contact = [];
if ($_SESSION['onboardingID']) {
    $contact = $scdb->get_row("SELECT * FROM onboarding_contact_details WHERE leadID = '" . $_SESSION['onboardingID'] . "';", ARRAY_A);
}


$eoiInfo = $scdb->get_row("SELECT * FROM leads WHERE ID = " . $_SESSION['onboardingID']);


function redirectToOnlineURL($url, $secKey)
{
    //swap 'assessment' with 'online' in the URL
    $newURL = str_replace("assessment", "online", $url);

    //append the security key as a query parameter
    $newURL .= "?id=" . $secKey;
    return $newURL;
}


$learnerCourseDetailsData = simpleRow('onboarding_qualification_plan', $rdConditions);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $data = [
        'leadID' => $_SESSION['onboardingID'],
        'courseID' => $_POST['courseID'],
        'attendanceMode' => $_POST['attendanceMode'],
        'startDate' =>  strtotime($_POST['startDate']),
        'endDate' => strtotime($_POST['endDate'])
    ];

    if (!$learnerCourseDetailsData) {
        $result = simpleInsert('onboarding_qualification_plan', $data);
    } else {
        unset($data['leadID']);
        $conditions = [
            'leadID' => $_SESSION['onboardingID']
        ];
        $result = simpleUpdate('onboarding_qualification_plan', $data, $conditions);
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
                            <div class="form-group row">

                                <div class="col-sm-6 col-adjustment">
                                    <label for="courseID" class="col-sm-12 control-label">Select Course</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <select name="courseID" class="form-control">
                                            <option value="" selected>--- Please Select ---</option>
                                            <?php
                                            $courses = $scdb->get_results("SELECT * FROM courses;");
                                            foreach ($courses as $course) {
                                                if ($course->displayName != "") {
                                                    $selected = ($learnerCourseDetailsData && $learnerCourseDetailsData->courseID == $course->ID) ? 'selected' : '';
                                            ?>
                                                    <option value="<?php echo $course->ID; ?>" <?php echo $selected; ?>><?php echo $course->displayName; ?></option>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-sm-6 col-adjustment">
                                    <label for="attendanceMode" class="col-sm-12 control-label">Attendance Mode</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                        <select name="attendanceMode" class="form-control">
                                            <option value="" selected>--- Please Select ---</option>
                                            <option value="Morning" <?php echo ($learnerCourseDetailsData && $learnerCourseDetailsData->attendanceMode == 'Morning') ? 'selected' : ''; ?>>Morning</option>
                                            <option value="Afternoon" <?php echo ($learnerCourseDetailsData && $learnerCourseDetailsData->attendanceMode == 'Afternoon') ? 'selected' : ''; ?>>Afternoon</option>
                                            <option value="Evening" <?php echo ($learnerCourseDetailsData && $learnerCourseDetailsData->attendanceMode == 'Evening') ? 'selected' : ''; ?>>Evening</option>
                                            <option value="Day" <?php echo ($learnerCourseDetailsData && $learnerCourseDetailsData->attendanceMode == 'Day') ? 'selected' : ''; ?>>Day</option>
                                        </select>
                                    </div>
                                </div>


                            </div>

                            <div class="form-group row">

                                <div class="col-sm-6">
                                    <label for="startDate" class="col-sm-12 control-label">Start Date</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                        <input type="date" name="startDate" class="form-control" id="startDate" value="<?php echo $startDate; ?>">
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <label for="endDate" class="col-sm-12 control-label">Planned End Date</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                        <input type="date" name="endDate" class="form-control" id="endDate" value="<?php echo $endDate; ?>">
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