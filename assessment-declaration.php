<?php
include 'load.php';
include 'load-assessment.php';
$cus = getCustomer();
if (!$cus) {
    $_SESSION['onboardingID'] = "New";
    header('Location: assessment-contact-details.php?addlearner=1');
}

$conditions =
    [
        'ID' => $_SESSION['onboardingID']
    ];

$learner = simpleRow('leads', $conditions);

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-declaration.php';");
$step = $page->step;
$ssa_values = [];
$pageTitle = $_SESSION['onboardingID'] == "New" ? "Onboarding Form" : "Edit " . $learner->firstName . " " . $learner->lastName;
$companyName = company_name();
$declaration = $scdb->get_row("SELECT * FROM onboarding_declaration WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);
$media = $scdb->get_row("SELECT * FROM onboarding_media_consent WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //var_dump($_POST['courseOptionHeard']);
    $courseOptionHeard = isset($_POST['courseOptionHeard']) ? ($_POST['courseOptionHeard']) : 0;
    $qualitativeInterview = isset($_POST['qualitativeInterview']) ? addslashes($_POST['qualitativeInterview']) : "";
    $contactByPost = (int)isset($_POST['byPost']);
    $contactByPhone = (int)isset($_POST['byPhone']);
    $contactByText = (int)isset($_POST['bySMS']);
    $contactByEmail = (int)isset($_POST['byEmail']);
    $consentVideo = (int)isset($_POST['consentVideo']);
    $consentWebcam = (int)isset($_POST['consentWebcam']);
    $sharePLR = isset($_POST['sharePLR']) ? (int)$_POST['sharePLR'] : 0;
    $preferredMethod = isset($_POST['preferredMethod']) ? $_POST['preferredMethod'] : 0;
    $consent_1 = isset($_POST['consent_1']) ? 1 : 0;
    $consent_2 = isset($_POST['consent_2']) ? 1 : 0;
    $consent_3 = isset($_POST['consent_3']) ? 1 : 0;
    $consent_4 = isset($_POST['consent_4']) ? 1 : 0;
    $consent_5 = isset($_POST['consent_5']) ? 1 : 0;
    $consent_6 = isset($_POST['consent_6']) ? 1 : 0;
    $consent_7 = isset($_POST['consent_7']) ? 1 : 0;
    $consent_8 = isset($_POST['consent_8']) ? 1 : 0;
    $consent_9 = isset($_POST['consent_9']) ? 1 : 0;

    if ($declaration) {
        $scdb->query("UPDATE onboarding_declaration SET 
            post = '" . $contactByPost . "', 
            phone = '" . $contactByPhone . "', 
            email = '" . $contactByEmail . "', 
            text = '" . $contactByText . "', 
            qualitativeInterview = '" . $qualitativeInterview . "', 
            courseOptionHeard = '" . $courseOptionHeard . "',
            consentVideo = '" . $consentVideo . "', 
            consentWebcam = '" . $consentWebcam . "', 
            sharePLR = '" . $sharePLR . "',
    		preferredMethod = '" . $preferredMethod . "'
            WHERE leadID = '" . $_POST['leadID'] . "'");
    } else {
        $scdb->insert(
            'onboarding_declaration',
            [
                'leadID' => $_POST['leadID'],
                'post' => $contactByPost,
                'phone' => $contactByPhone,
                'email' => $contactByEmail,
                'qualitativeInterview' => $qualitativeInterview,
                'courseOptionHeard' => $courseOptionHeard,
                'text' => $contactByText,
                'consentVideo' => $consentVideo,
                'consentWebcam' => $consentWebcam,
                'sharePLR' => $sharePLR,
                'preferredMethod' => $preferredMethod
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
            WHERE leadID = '" . $_POST['leadID'] . "'");
    } else {
        $scdb->insert(
            'onboarding_media_consent',
            [
                'leadID' => $_POST['leadID'],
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

    $_SESSION['onboardingID'] = $_POST['leadID'];

    header("Location: get-learner.php?id=" . $_SESSION['onboardingID']);
}
?>
<div id="main-wrapper">
    <?php
    get_header_top();
    ?>

    <link rel="stylesheet" href="dist/css/assessment-modern.css">

    <?php
    get_header_end('assessment');


    ?>



    <?php

    echo '<div class="page-header-container mt-2">
        <h2 class="text-themecolor w600"><b>' . $pageTitle . '</b></h2>
        <a href="get-learner.php?id=' . $learner->ID . '">
            <button type="button" class="btn btn-info back-to-learner-btn">
                <i class="fas fa-user mr-2"></i> Back To Learner
            </button>
        </a>
    </div>';
    ?>



    <div class="row mt-2" id="assessment">
        <div class="assessment-nav">
            <?php include 'templates/partial/process.php'; ?>
        </div>
        <div class="col-12 col-md-6">
            <form class="form-horizontal" method="post">
                <input type="hidden" name="leadID" value="<?php echo $_SESSION['onboardingID'] ?>">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title"><?php echo $page->title ?></h2>
                        <hr>
                        <h3 class="font-weight-bold mt-2">Marketing Policy</h3>

                        <p class="m-t-10">From time to time, we would like to contact you with course information, news and offers which we think you might find useful. Please tick any of the following boxes if you want to be contacted:</p>

                        <div class="row mt-3">
                            <label class="flex col-md-3">
                                <input type="checkbox" class="jp-tick" value="1" name="byPost" <?php echo $declaration['post'] ? 'checked' : ''; ?>>
                                <span class="control-label m-l-5">By post</span>
                            </label>
                            <label class="flex col-md-3">
                                <input type="checkbox" class="jp-tick" value="1" name="byPhone" <?php echo $declaration['phone'] ? 'checked' : ''; ?>>
                                <span class="control-label m-l-5">By phone</span>
                            </label>
                            <label class="flex col-md-3">
                                <input type="checkbox" class="jp-tick" value="1" name="byEmail" <?php echo $declaration['email'] ? 'checked' : ''; ?>>
                                <span class="control-label m-l-5">By e-mail</span>
                            </label>
                            <label class="flex col-md-3">
                                <input type="checkbox" class="jp-tick" value="1" name="bySMS" <?php echo $declaration['text'] ? 'checked' : ''; ?>>
                                <span class="control-label m-l-5">By SMS/text</span>
                            </label>

                        </div>

                        <div class="form-group mt-4">
                            <label for="preferredMethod" class="col-sm-12 control-label"><strong>What is your preferred method of contact?</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                <select class="form-control" name="preferredMethod">
                                    <option value="" selected>--- please select ---</option>
                                    <option value="1" <?php echo $declaration['preferredMethod'] == 1 ? 'selected' : ''; ?>>Post</option>
                                    <option value="2" <?php echo $declaration['preferredMethod'] == 2 ? 'selected' : ''; ?>>SMS</option>
                                    <option value="3" <?php echo $declaration['preferredMethod'] == 3 ? 'selected' : ''; ?>>Phone</option>
                                    <option value="4" <?php echo $declaration['preferredMethod'] == 4 ? 'selected' : ''; ?>>Email</option>
                                </select>
                            </div>
                        </div>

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


                        <div class="mt-3 skills-bootcamp">
                            <h3 class="font-weight-bold ">Skills-Bootcamp Extra Records</h3>
                            <div class="col-sm-12">
                                <label for="courseOptionHeard" class="col-sm-12 control-label">Where did you hear about the course?</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                    <select name="courseOptionHeard" class="form-control">
                                        <option value="0" selected>--- Please Select ---</option>
                                        <?php
                                        $courseOptions = $scdb->get_results("SELECT * FROM heard_about_course_options WHERE active = 1;");
                                        foreach ($courseOptions as $option) {
                                            $selected = ($declaration['courseOptionHeard'] == $option->ID) ? 'selected' : '';
                                        ?>
                                            <option value="<?php echo $option->ID; ?>" <?php echo $selected; ?>><?php echo $option->options; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 mt-2">
                                <label for="qualitativeInterview" class="col-sm-12 control-label">All applicants/learners may be asked to take part in a qualitative interview and or surveys to understand their experience of participating in Skills Bootcamps. This is optional. Do you opt out of being contacted for this purpose?</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                    <select name="qualitativeInterview" class="form-control">
                                        <option value="" selected>--- Please Select ---</option>
                                        <option value="No" <?php echo $declaration['qualitativeInterview'] == "No" ? "selected" : "" ?>>No - learner consents to contact</option>
                                        <option value="Yes" <?php echo $declaration['qualitativeInterview'] == "Yes" ? "selected" : "" ?>>Yes - learner opted out</option>
                                    </select>
                                </div>
                            </div>
                        </div>






                        <h3 class="font-weight-bold mt-4">Personal Learner Record</h3>

                        <p>The information you supply will be used by the Greater London Authority, an executive agency of the Department for Education (DfE), to issue you with a Unique Learner Number (ULN), and to create your Personal Learning Record. For more information about how your information is processed and shared refer to the Extended Privacy Notice available <a href="www.gov.uk/government/publications/learning-records-service-the-plr-for-learners-and-parents">here.</a></p>

                        <label class="row col-md-12 m-t-10">
                            <input type="radio" class="jp-tick" value="1" name="sharePLR" <?php echo isset($declaration['sharePLR']) ? ($declaration['sharePLR'] ? 'checked' : '') : 'checked'; ?> required>
                            <span class="control-label m-l-5">I wish for my PLR to be shared</span>
                        </label>

                        <label class="row col-md-12 m-t-10">
                            <input type="radio" class="jp-tick" value="0" name="sharePLR" <?php echo isset($declaration['sharePLR']) ? (!$declaration['sharePLR'] ? 'checked' : '') : ''; ?> required>
                            <span class="control-label m-l-5">I wish for my PLR not to be shared</span>
                        </label>

                    </div>
                </div>
                <button class="btn btn-md btn-auto bg-blue text-white block mt-4">Confirm</button>
            </form>
        </div>
        <div class="assessment-detail">
            <h3>Information</h3>
            <p>Fill in all fields possible. Pressing submit will move you onto the next section.</p>
            <p>All fields marked with a * are mandatory</p>
            <p class="skills-bootcamp mt-2">Anything Highlighted in blue like this are questions specifically for Skills-Bootcamps.</p>
        </div>
    </div>
</div>

<?php get_footer(); ?>



<style>
    .skills-bootcamp {
        background-color: #e0f7fa;
        border-left: 4px solid #00acc1;
        padding: 15px;
        margin-bottom: 15px;
    }
</style>