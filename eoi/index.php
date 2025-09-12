<?php
session_start();
include '../load_api.php';
include '../send-email.php';

//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$sid = isset($_SESSION['ls']) && $_SESSION['ls'] ? $_SESSION['ls'] : 0;
$lu = isset($_SESSION['lu']) && $_SESSION['lu'] ? $_SESSION['lu'] : 0;
$ref = isset($_SESSION['ref']) && $_SESSION['ref'] ? $_SESSION['ref'] : 0;

$sid = $sid == 0 && isset($_GET['ls']) ? $_GET['ls'] : $sid;
$lu = $lu == 0 && isset($_GET['lu']) ? $_GET['lu'] : $lu;
$ref = $ref == 0 && isset($_GET['ref']) ? $_GET['ref'] : $ref;

$shortTitle = img_prefix();
$companyName = company_name();
$phoneNumber = phone_number();


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contactForm']) && $_POST['contactForm'] == 'contactForm') {
    $auid = $_POST['auid'];
    //checks if dob is above 19
    if (isset($_POST['dob'])) {
        $dob = new DateTime($_POST['dob']);
        $now = new DateTime();
        $interval = $now->diff($dob);
        if ($interval->y >= 19) {
            $older19 = "Yes";
        } else {
            $older19 = "No";
            header('Location: sorry.php');
            exit();
        }
    }

    $insertArguments =
        [
            'firstName' => trim($_POST['first_name']),
            'lastName' => trim($_POST['last_name']),
            'emailAddress' => $_POST['email_address'],
            'tel' => $_POST['contact_tel'],
            'interestedIn' => $_POST['roles'],
            'courseType' => $_POST['courses'],
            //            'address1' => $_POST['address1'],
            'address1' => '',
            'postcode' => $_POST['postcode'],
            'dob' => $_POST['dob'],
            'older19' => $older19,
            'event' => $_POST['event'],
            'status' => '1',
            'statusUpdate' => date('Y-m-d G:i:s'),
            'sourceID' => $sid,
            'sourceUser' => $lu,
            'referredBy' => $ref
        ];

    //insert user into lead table
    $inserted = simpleInsert("leads", $insertArguments);

    //associative array for learner fetch
    $learnerConditions = [
        'emailAddress' => $_POST['email_address'],
    ];

    //get the learner so we can pass in there id into the send email and text function
    //and insert them in status history as well as new eoi
    $learnerID = $inserted->ID;

    //associative array for status insert 
    $statusInsert =
        [
            'leadID' => $learnerID,
            'status' => "1"
        ];

    //simple insert for status insert 
    $inserted = simpleInsert("status_history", $statusInsert);

    $onboardingArguments =
        [
            'leadID' => $learnerID,
            'firstName' => trim($_POST['first_name']),
            'lastName' => trim($_POST['last_name']),
            'email' => $_POST['email_address'],
            'mobileTel' => $_POST['contact_tel'],
            'dob' => $_POST['dob']
        ];

    $addressArguments =
        [
            'leadID' => $learnerID,
            //            'line1' => $_POST['address1'],
            'line1' => '',
            'postcode' => $_POST['postcode']
        ];

    $insertedOnboarding = simpleInsert("onboarding_contact_details", $onboardingArguments);
    $insertedAddress = simpleInsert("onboarding_address", $addressArguments);

    //call function from send-email - bit deceiving also sends text
    $emailID = $scdb->get_var("SELECT ID FROM emails WHERE statusID = 1;");
    if (isset($emailID)) {
        sendEmail($learnerID, 0, $emailID);
    }

    $inserted = $scdb->insert(
        'learner_history',
        [
            'leadID' => $learnerID,
            'action' => "Learner Created",
            'userID' => $auid
        ]
    );

    header('Location: thank-you.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<?php
get_eoi_header_top();
get_header_end();
?>

<body class="eoi-body">
    <div id="eoi_nav">
        <div class="eoi-container-large">
            <div id="eoi-nav-wrapper">
                <div id="nav-logo" class="text-center text-md-left">
                    <a href="#eoi-hero">
                        <img src="../assets/images/netcom-logo.png" style="max-width:140px;" alt="homepage">
                    </a>
                </div>

                <div id="nav-nav">
                    &nbsp;
                </div>
            </div>
        </div>
    </div>
    <section id="eoi-hero" class="col-12 col-md-8 offset-md-2 row p-3 p-md-0">
        <div class="col-12 col-md-8 p-3 p-md-0">
            <p>Expression of Interest</p>
            <h1><strong>Are you interested in one of our courses?</strong> Then we would love to hear from you…</h1>
            <p>Simply complete the form below and start your journey today.</p>
        </div>
        <div class="col-12 col-md-4">
            <img src="../assets/images/masthead-contact.png" style="width:100%;" alt="netcom eoi image">
        </div>

    </section>

    <?php $q = $scdb->get_results("SELECT * FROM eoi_questions ORDER BY ID ASC", ARRAY_A)[0]; ?>
    <section id="contact_form">
        <h2 class="mt-4 text-center"><strong>Applicant</strong> Enquiry Form</h2>
        <div class="col-12 col-md-8 offset-md-2 col-lg-6 offset-lg-3 row p-3 p-md-0 mt-3">

            <p class="pl-3 pr-3 text-center text-md-left">Thank you for your interest in one of our programmes. So we can identify the most suitable programme for you, please complete all the fields in this form. This will help us understand what you are looking for and we can match you to one of the many opportunities we have.</p>
            <div class="mt-4 col-12">
                <form method="post">
                    <h3 class="mb-3 text-center"><strong>Contact</strong> Information</h3>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="first_name" class="col-sm-12 control-label">First Name*</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                <input type="text" name="first_name" class="form-control" id="first_name" placeholder="First Name" required>
                            </div>
                        </div>
                        <div class="col-sm-6 mt-3 mt-md-0">
                            <label for="last_name" class="col-sm-12 control-label">Last Name*</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                <input type="text" name="last_name" class="form-control" id="last_name" placeholder="Last Name" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="tel" class="col-sm-12 control-label">Mobile</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                <input type="text" name="contact_tel" class="form-control" id="tel" placeholder="Telephone Number" required>
                            </div>
                        </div>
                        <div class="col-sm-6 mt-3 mt-md-0">
                            <label for="email_address" class="col-sm-12 control-label">Email</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                <input type="email" name="email_address" class="form-control" id="Email Address" placeholder="Email Address" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="dob" class="col-sm-12 control-label">Date of Birth</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                <input type="date" name="dob" class="form-control" id="Date or Birth" required>
                            </div>
                        </div>
                    </div>
                    <h3 class="mt-5 mb-3 text-center"><strong>Address</strong> Details</h3>
                    <div class="form-group row">

                        <div class="col-sm-6">
                            <label for="address1" class="col-sm-12 control-label">Address Line 1*</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <input type="text" name="address1" class="form-control" id="address1" placeholder="First Line of Address">
                            </div>
                        </div>

                        <div class="col-sm-6 mt-3 mt-md-0">
                            <label for="postcode" class="col-sm-12 control-label">Postcode*</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <input type="text" name="postcode" class="form-control" id="postcode" placeholder="Postcode" required>
                            </div>
                        </div>
                    </div>

                    <h3 class="mt-5 mb-3 text-center"><strong>Role</strong> Type</h3>
                    <p class="text-center">Please tick any of the role types below that you are interested in pursuing, you can tick multiple options.</p>

                    <div class="d-md-flex flex-wrap">
                        <?php
                        $trades = $scdb->get_results("SELECT * FROM trades WHERE active = '1' ORDER BY trade ASC");
                        foreach ($trades as $trade) { ?>
                            <div class="col-12 col-md-6 col-lg-4 d-flex no-block align-items-center mt-3">
                                <input type="checkbox" value="<?php echo $trade->ID; ?>" name="roles[]" class="jp-tick">
                                <div class="ml-4"><?php echo $trade->trade; ?></div>
                            </div>

                        <?php } ?>
                    </div>

                    <h3 class="mt-5 mb-3 text-center"><strong>Course</strong> Type</h3>
                    <p class="text-center">Please tick any of the course types below that you are interested in pursuing, you can tick multiple options.</p>

                    <div class="d-md-flex flex-wrap">
                        <?php
                        $courses = $scdb->get_results("SELECT DISTINCT(displayName) FROM courses WHERE active = '1' AND displayName IS NOT NULL AND displayName <> '' ORDER BY displayName ASC");
                        foreach ($courses as $course) { ?>
                            <div class="col-12 col-md-6 col-lg-4 d-flex no-block align-items-center mt-3">
                                <input type="checkbox" value="<?php echo $course->displayName; ?>" name="courses[]" class="jp-tick">
                                <div class="ml-4"><?php echo $course->displayName; ?></div>
                            </div>

                        <?php } ?>
                    </div>

                    <h3 class="mt-5 mb-3 text-center"><strong>Event</strong> Attended</h3>

                    <label for="event" class="col-sm-6 control-label">Please select the particular event you found us at:</label>
                    <div class="input-group col-sm-6">
                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                        <select name="event" class="form-control" id="event">
                            <option value="" selected>--- Please Select ---</option>
                            <?php
                            $events = $scdb->get_results("SELECT ID, event FROM event_sources WHERE active = 1;");
                            foreach ($events as $event) {
                            ?>
                                <option value="<?php echo $event->ID; ?>"><?php echo $event->event; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>


                    <h3 class="mt-5 mb-3 text-center"><strong>Consent</strong></h3>
                    <div class="form-group row">
                        <div class="col-1 text-center">
                            <input type="checkbox" required class="jp-tick">
                        </div>
                        <div class="col-11">
                            <p>By checking the box, you acknowledge that you will be contacted by a member of Apprentify Group Ltd. You will also be automatically opted into email communications from Apprentify and Netcom Training. You will also be agreeing to the terms of our <a href="https://www.netcomtraining.co.uk/privacy-policy/" target="_blank">Privacy Policy</a>.</p>
                        </div>
                    </div>


                    <input type="hidden" name="contactForm" value="contactForm">
                    <input type="hidden" name="auid" value="<?php echo htmlspecialchars($auid); ?>">


                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-lg btn-info mt-4" style="background-color:<?php echo header_colour() ?>;border-color:<?php echo header_colour() ?>;color:<?php echo text_colour(); ?>">Submit Application</button>

                    </div>
                </form>
            </div>
        </div>
    </section>
    <?php get_eoi_footer(); ?>
    <script>
        AOS.init();
    </script>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.css" />
<script src="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.js" data-cfasync="false"></script>
<script>
    window.addEventListener("load", function() {
        window.cookieconsent.initialise({
            "palette": {
                "popup": {
                    "background": "#f5f5f5"
                },
                "button": {
                    "background": "#302e47",
                    "text": "#ffffff"
                }
            },
            "theme": "classic",
            "content": {
                "dismiss": "Accept",
                "link": "Privacy Policy",
                "href": "privacy-policy"
            }
        })
    });
</script>

<script>
    $("[data-toggle=tooltip").tooltip();
</script>

</html>