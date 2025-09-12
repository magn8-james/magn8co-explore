<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$leadID = isset($_GET['lid']) ? $_GET['lid'] : 0;

$shortTitle = img_prefix();
$companyName = company_name();
$phoneNumber = phone_number();
//$email = from_email();

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitForm'] == 'submitForm') {

    $weaponPossession = isset($_POST['weaponPossession']) ? addslashes($_POST['weaponPossession']) : '';

    $pupilAssault = isset($_POST['pupilAssault']) ? addslashes($_POST['pupilAssault']) : '';
    $adultAssault = isset($_POST['adultAssault']) ? addslashes($_POST['adultAssault']) : '';
    $ABH = isset($_POST['ABH']) ? addslashes($_POST['ABH']) : '';
    $weaponsInvolved = isset($_POST['weaponsInvolved']) ? addslashes($_POST['weaponsInvolved']) : '';
    $medicalTreatment = isset($_POST['medicalTreatment']) ? addslashes($_POST['medicalTreatment']) : '';
    $childrenThreat = isset($_POST['childrenThreat']) ? addslashes($_POST['childrenThreat']) : '';
    $adultThreat = isset($_POST['adultThreat']) ? addslashes($_POST['adultThreat']) : '';
    $childTimeOff = isset($_POST['childTimeOff']) ? addslashes($_POST['childTimeOff']) : '';
    $adultTimeOff = isset($_POST['adultTimeOff']) ? addslashes($_POST['adultTimeOff']) : '';
    $offensiveLanguage = isset($_POST['offensiveLanguage']) ? addslashes($_POST['offensiveLanguage']) : '';
    $criminalOffence = isset($_POST['criminalOffence']) ? addslashes($_POST['criminalOffence']) : '';
    $policeInvolvement = isset($_POST['policeInvolvement']) ? addslashes($_POST['policeInvolvement']) : '';
    $selfHarm = isset($_POST['selfHarm']) ? addslashes($_POST['selfHarm']) : '';
    $damageProperty = isset($_POST['damageProperty']) ? addslashes($_POST['damageProperty']) : '';
    $restrainedPI = isset($_POST['restrainedPI']) ? addslashes($_POST['restrainedPI']) : '';
    $unacceptableEvidence = isset($_POST['unacceptableEvidence']) ? addslashes($_POST['unacceptableEvidence']) : '';
    $unacceptableReoccur = isset($_POST['unacceptableReoccur']) ? addslashes($_POST['unacceptableReoccur']) : '';
    $physicalViolenceRisk = isset($_POST['physicalViolenceRisk']) ? addslashes($_POST['physicalViolenceRisk']) : '';
    $staffAllegations = isset($_POST['staffAllegations']) ? addslashes($_POST['staffAllegations']) : '';
    $parentStaffAllegations = isset($_POST['parentStaffAllegations']) ? addslashes($_POST['parentStaffAllegations']) : '';
    $parentAbusive = isset($_POST['parentAbusive']) ? addslashes($_POST['parentAbusive']) : '';
    $otherCSE = isset($_POST['otherCSE']) ? addslashes($_POST['otherCSE']) : '';
    $victimCSE = isset($_POST['victimCSE']) ? addslashes($_POST['victimCSE']) : '';
    $countyLines = isset($_POST['countyLines']) ? addslashes($_POST['countyLines']) : '';
    $hkb = isset($_POST['hkb']) ? addslashes($_POST['hkb']) : '';
    $leaveAOC = isset($_POST['leaveAOC']) ? addslashes($_POST['leaveAOC']) : '';
    $dayMeds = isset($_POST['dayMeds']) ? addslashes($_POST['dayMeds']) : '';
    $healthRisk = isset($_POST['healthRisk']) ? addslashes($_POST['healthRisk']) : '';
    $inoculation = isset($_POST['inoculation']) ? addslashes($_POST['inoculation']) : '';
    $support = isset($_POST['support']) ? addslashes($_POST['support']) : '';
    $medNeeds = isset($_POST['medNeeds']) ? addslashes($_POST['medNeeds']) : '';
    $staffTraining = isset($_POST['staffTraining']) ? addslashes($_POST['staffTraining']) : '';
    $reducedClassSize = isset($_POST['reducedClassSize']) ? addslashes($_POST['reducedClassSize']) : '';
    $unstructuredSupervision = isset($_POST['unstructuredSupervision']) ? addslashes($_POST['unstructuredSupervision']) : '';
    $physicalIntervention = isset($_POST['physicalIntervention']) ? addslashes($_POST['physicalIntervention']) : '';
    $specificResources = isset($_POST['specificResources']) ? addslashes($_POST['specificResources']) : '';
    $extraStaff = isset($_POST['extraStaff']) ? addslashes($_POST['extraStaff']) : '';
    $referralYOT = isset($_POST['referralYOT']) ? addslashes($_POST['referralYOT']) : '';
    $socialCare = isset($_POST['socialCare']) ? addslashes($_POST['socialCare']) : '';
    $CAMHS = isset($_POST['CAMHS']) ? addslashes($_POST['CAMHS']) : '';
    $multiAgency = isset($_POST['multiAgency']) ? addslashes($_POST['multiAgency']) : '';
    $otherRiskAssessment = isset($_POST['otherRiskAssessment']) ? addslashes($_POST['otherRiskAssessment']) : '';

    $multipleChoiceData = $pupilAssault . '|' . $adultAssault . '|' . $ABH . '|' . $weaponsInvolved . '|' . $medicalTreatment . '|' . $childrenThreat . '|'
                         . $adultThreat . '|' . $childTimeOff . '|' . $adultTimeOff . '|' . $offensiveLanguage . '|' . $criminalOffence . '|' . $policeInvolvement . '|' 
                         . $selfHarm . '|' . $damageProperty . '|' . $restrainedPI . '|' . $unacceptableEvidence . '|' . $unacceptableReoccur . '|' . $physicalViolenceRisk . '|' 
                         . $staffAllegations . '|' . $parentStaffAllegations . '|' . $parentAbusive . '|' . $otherCSE . '|' . $victimCSE . '|' . $countyLines . '|' . $hkb . '|' 
                         . $leaveAOC . '|' . $dayMeds . '|' . $healthRisk . '|' . $inoculation . '|' . $support . '|' . $medNeeds . '|' . $staffTraining . '|' 
                         . $reducedClassSize . '|' . $unstructuredSupervision . '|' . $physicalIntervention . '|' . $specificResources . '|' . $extraStaff . '|' 
                         . $referralYOT . '|' . $socialCare . '|' . $CAMHS . '|' . $multiAgency . '|' . $otherRiskAssessment;
    
    $pupilAssaultComments = isset($_POST['pupilAssaultComments']) ? addslashes($_POST['pupilAssaultComments']) : '';
    $adultAssaultComments = isset($_POST['adultAssaultComments']) ? addslashes($_POST['adultAssaultComments']) : '';
    $ABHComments = isset($_POST['ABHComments']) ? addslashes($_POST['ABHComments']) : '';
    $weaponsInvolvedComments = isset($_POST['weaponsInvolvedComments']) ? addslashes($_POST['weaponsInvolvedComments']) : '';
    $medicalTreatmentComments = isset($_POST['medicalTreatmentComments']) ? addslashes($_POST['medicalTreatmentComments']) : '';
    $childrenThreatComments = isset($_POST['childrenThreatComments']) ? addslashes($_POST['childrenThreatComments']) : '';
    $adultThreatComments = isset($_POST['adultThreatComments']) ? addslashes($_POST['adultThreatComments']) : '';
    $childTimeOffComments = isset($_POST['childTimeOffComments']) ? addslashes($_POST['childTimeOffComments']) : '';
    $adultTimeOffComments = isset($_POST['adultTimeOffComments']) ? addslashes($_POST['adultTimeOffComments']) : '';
    $offensiveLanguageComments = isset($_POST['offensiveLanguageComments']) ? addslashes($_POST['offensiveLanguageComments']) : '';
    $criminalOffenceComments = isset($_POST['criminalOffenceComments']) ? addslashes($_POST['criminalOffenceComments']) : '';
    $policeInvolvementComments = isset($_POST['policeInvolvementComments']) ? addslashes($_POST['policeInvolvementComments']) : '';
    $selfHarmComments = isset($_POST['selfHarmComments']) ? addslashes($_POST['selfHarmComments']) : '';
    $damagePropertyComments = isset($_POST['damagePropertyComments']) ? addslashes($_POST['damagePropertyComments']) : '';
    $restrainedPIComments = isset($_POST['restrainedPIComments']) ? addslashes($_POST['restrainedPIComments']) : '';
    $unacceptableEvidenceComments = isset($_POST['unacceptableEvidenceComments']) ? addslashes($_POST['unacceptableEvidenceComments']) : '';
    $unacceptableReoccurComments = isset($_POST['unacceptableReoccurComments']) ? addslashes($_POST['unacceptableReoccurComments']) : '';
    $physicalViolenceRiskComments = isset($_POST['physicalViolenceRiskComments']) ? addslashes($_POST['physicalViolenceRiskComments']) : '';
    $staffAllegationsComments = isset($_POST['staffAllegationsComments']) ? addslashes($_POST['staffAllegationsComments']) : '';
    $parentStaffAllegationsComments = isset($_POST['parentStaffAllegationsComments']) ? addslashes($_POST['parentStaffAllegationsComments']) : '';
    $parentAbusiveComments = isset($_POST['parentAbusiveComments']) ? addslashes($_POST['parentAbusiveComments']) : '';
    $otherCSEComments = isset($_POST['otherCSEComments']) ? addslashes($_POST['otherCSEComments']) : '';
    $victimCSEComments = isset($_POST['victimCSEComments']) ? addslashes($_POST['victimCSEComments']) : '';
    $countyLinesComments = isset($_POST['countyLinesComments']) ? addslashes($_POST['countyLinesComments']) : '';
    $hkbComments = isset($_POST['hkbComments']) ? addslashes($_POST['hkbComments']) : '';
    $leaveAOCComments = isset($_POST['leaveAOCComments']) ? addslashes($_POST['leaveAOCComments']) : '';
    $dayMedsComments = isset($_POST['dayMedsComments']) ? addslashes($_POST['dayMedsComments']) : '';
    $healthRiskComments = isset($_POST['healthRiskComments']) ? addslashes($_POST['healthRiskComments']) : '';
    $inoculationComments = isset($_POST['inoculationComments']) ? addslashes($_POST['inoculationComments']) : '';
    $supportComments = isset($_POST['supportComments']) ? addslashes($_POST['supportComments']) : '';
    $medNeedsComments = isset($_POST['medNeedsComments']) ? addslashes($_POST['medNeedsComments']) : '';
    $staffTrainingComments = isset($_POST['staffTrainingComments']) ? addslashes($_POST['staffTrainingComments']) : '';
    $reducedClassSizeComments = isset($_POST['reducedClassSizeComments']) ? addslashes($_POST['reducedClassSizeComments']) : '';
    $unstructuredSupervisionComments = isset($_POST['unstructuredSupervisionComments']) ? addslashes($_POST['unstructuredSupervisionComments']) : '';
    $physicalInterventionComments = isset($_POST['physicalInterventionComments']) ? addslashes($_POST['physicalInterventionComments']) : '';
    $specificResourcesComments = isset($_POST['specificResourcesComments']) ? addslashes($_POST['specificResourcesComments']) : '';
    $extraStaffComments = isset($_POST['extraStaffComments']) ? addslashes($_POST['extraStaffComments']) : '';
    $referralYOTComments = isset($_POST['referralYOTComments']) ? addslashes($_POST['referralYOTComments']) : '';
    $socialCareComments = isset($_POST['socialCareComments']) ? addslashes($_POST['socialCareComments']) : '';
    $CAMHSComments = isset($_POST['CAMHSComments']) ? addslashes($_POST['CAMHSComments']) : '';
    $multiAgencyComments = isset($_POST['multiAgencyComments']) ? addslashes($_POST['multiAgencyComments']) : '';
    $otherRiskAssessmentComments = isset($_POST['otherRiskAssessmentComments']) ? addslashes($_POST['otherRiskAssessmentComments']) : '';

    $commentData = $pupilAssaultComments . '|' . $adultAssaultComments . '|' . $ABHComments . '|' . $weaponsInvolvedComments . '|' . $medicalTreatmentComments . '|' 
                    . $childrenThreatComments . '|' . $adultThreatComments . '|' . $childTimeOffComments . '|' . $adultTimeOffComments . '|' . $offensiveLanguageComments . '|' 
                    . $criminalOffenceComments . '|' . $policeInvolvementComments . '|' . $selfHarmComments . '|' . $damagePropertyComments . '|' . $restrainedPIComments . '|' 
                    . $unacceptableEvidenceComments . '|' . $unacceptableReoccurComments . '|' . $physicalViolenceRiskComments . '|' . $staffAllegationsComments . '|' 
                    . $parentStaffAllegationsComments . '|' . $parentAbusiveComments . '|' . $otherCSEComments . '|' . $victimCSEComments . '|' . $countyLinesComments . '|' 
                    . $hkbComments . '|' . $leaveAOCComments . '|' . $dayMedsComments . '|' . $healthRiskComments . '|' . $inoculationComments . '|' . $supportComments . '|' 
                    . $medNeedsComments . '|' . $staffTrainingComments . '|' . $reducedClassSizeComments . '|' . $unstructuredSupervisionComments . '|' 
                    . $physicalInterventionComments . '|' . $specificResourcesComments . '|' . $extraStaffComments . '|' . $referralYOTComments . '|' . $socialCareComments . '|' 
                    . $CAMHSComments . '|' . $multiAgencyComments . '|' . $otherRiskAssessmentComments;

    $inserted = $scdb->insert('ap_risk_assessments', [
        'weaponPossession' => $weaponPossession,
        'hmpLeadID' => $leadID,
        'multipleChoice' => serialize($multipleChoiceData),
        'comments' => serialize($commentData)
    ]);

    //wp_mail($_POST['email_address'], "Welcome to VSS", $msg_customer);
    
    $mail = new PHPMailer(true);
    try {        

            //Server settings
            //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
            $mail->isSMTP();      
        //$mail->SMTPDebug  = 3;// Send using SMTP
            $mail->Host       = 'smtp.office365.com';                    // Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
            $mail->Username   = 'jon@magn8.co.uk';                     // SMTP username
            $mail->Password   = 'Mdp120113!';                               // SMTP password
            $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
            $mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above



            //Recipients
            $mail->setFrom('jon@magn8.co.uk', strtoupper($companyName));
            $mail->addAddress($contactEmail);     // Add a recipient             // Name is optional
            $mail->addReplyTo('jon@magn8.co.uk', strtoupper($companyName));

            // WELCOME LETTER


            // Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject = "Application Submitted";
            $mail->Body    = "
            <p>Hi ".$firstName.",</p>
            <p>Thank you for submitting an application for Alternative Provision with ".$companyName.".</p>
            <p>We appreciate your interest and a member of our team will be in contact with you soon from our home office number (".$phoneNumber.") soon to update you on the next steps.</p>
            <p>If you need anything in the meantime, you can contact head office on the number below.</p>
            <br><br>
            Kind regards,<br><br>Team " . $companyName . "<br><br><b>Landline:</b>&nbsp;&nbsp;&nbsp;" . $phoneNumber . "<br>
            <p><img src='https://" . $shortTitle . ".magn8.co.uk/assets/images/" . $shortTitle . "-logo.png' alt='" . $companyName . " Logo'></p>
            <br>
            <span style='font-size:0.8em;'>The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer. Copyright in this e-mail and any attachments created by " . $companyName . " Ltd and belong to " . $companyName . " Ltd. Should you communicate with " . $companyName . " Ltd by e-mail, you consent to " . $companyName . " Ltd to read any such correspondence. Although the sender has taken steps to ensure that this email and attachments are free from any virus, the sender accepts no responsibility for any viruses. Before opening any attachments, recipients are responsible for checking for viruses or incompatibilities with their systems.</span></span>";

            $mail->send();

        } catch (Exception $e) {

        }

    $text_message = "Hi ".$firstName.", thank you for trusting " . $companyName . " with your training needs. A member of our team will call you from our head office number (" . $phoneNumber . ") soon to discuss the next steps.";

    // Configure HTTP basic authorization: BasicAuth
    $config = ClickSend\Configuration::getDefaultConfiguration()
        ->setUsername('jonpenn75')
        ->setPassword('2543E303-52A0-01B9-B1CB-41130A438158');

    $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(),$config);
    $msg = new \ClickSend\Model\SmsMessage();
    $msg->setBody($text_message); 
    $msg->setTo($contactTel);
    $msg->setFrom(strtoupper($shortTitle));
    $msg->setSource("sdk");

    // \ClickSend\Model\SmsMessageCollection | SmsMessageCollection model
    $sms_messages = new \ClickSend\Model\SmsMessageCollection(); 
    $sms_messages->setMessages([$msg]);
    $result = $apiInstance->smsSendPost($sms_messages);

    $msg = "<p>Hi Guys</p><p>The there has been an Alternative Provision Expression of Interest form completed online by ".$firstName." ".$lastName.".</p><p>Log into the system below to view the application and contact the potential learner.</p><p><a href='https://dragon.magn8.co.uk/'>https://dragon.magn8.co.uk/</a></p><p>Many Thanks</p><p>The website</p>";
    //wp_mail('eoi@vocationalsolutions.co.uk', "New Expression of Interest", $msg);
    header('Location: prison-learners.php');
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add AP Learner</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                $crumbs = array("Home=index.php", "Add AP Learner");
                echo get_breadcrumbs("Add AP Learner", $crumbs);
                ?>

                <!--- PAGE CONTENT --->

                <div class="row mt-2">
                    <div class="col-12 col-md-8">
                        <form method="POST">
                            <div class="card mb-2">
                                <div class="card-body">
                                    <h3><strong>Risk Assessment</strong></h3>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="weaponPossession" class="control-label mb-0"><strong>Has the student ever been known to be in possession of a weapon either in school or in the community? If YES please give details</strong></label>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                                <textarea name="weaponPossession" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4"><strong>Assessing Risk to Health and Safety</strong></div>
                                        <div class="col-1 text-center"><strong>No</strong></div>
                                        <div class="col-1 text-center"><strong>Low Risk</strong></div>
                                        <div class="col-1 text-center"><strong>High Risk</strong></div>
                                        <div class="col-sm-5"><strong>Comments</strong></div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to assault another pupil</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q1" name="pupilAssault" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q1" name="pupilAssault" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q1" name="pupilAssault" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="pupilAssaultComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to assault an adult</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q2" name="adultAssault" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q2" name="adultAssault" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q2" name="adultAssault" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="adultAssaultComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Assault led to Actual Bodily Harm</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q3" name="ABH" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q3" name="ABH" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q3" name="ABH" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="ABHComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Assault involved weapons/objects</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q4" name="weaponsInvolved" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q4" name="weaponsInvolved" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q4" name="weaponsInvolved" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="weaponsInvolvedComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Assault led to medical treatment</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q5" name="medicalTreatment" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q5" name="medicalTreatment" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q5" name="medicalTreatment" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="medicalTreatmentComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to threaten other children</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q6" name="childrenThreat" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q6" name="childrenThreat" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q6" name="childrenThreat" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="childrenThreatComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to threaten adults</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q7" name="adultThreat" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q7" name="adultThreat" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q7" name="adultThreat" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="adultThreatComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Children have had time off school as a result of assaults</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q8" name="childTimeOff" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q8" name="childTimeOff" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q8" name="childTimeOff" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="childTimeOffComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Adults have had time off as a result of assaults</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q9" name="adultTimeOff" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q9" name="adultTimeOff" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q9" name="adultTimeOff" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="adultTimeOffComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to use offensive language</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q10" name="offensiveLanguage" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q10" name="offensiveLanguage" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q10" name="offensiveLanguage" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="offensiveLanguageComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has committed criminal offence</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q11" name="criminalOffence" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q11" name="criminalOffence" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q11" name="criminalOffence" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="criminalOffenceComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>There has been police involvement in previous incidents</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q12" name="policeInvolvement" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q12" name="policeInvolvement" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q12" name="policeInvolvement" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="policeInvolvementComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to self harm</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q13" name="selfHarm" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q13" name="selfHarm" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q13" name="selfHarm" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="selfHarmComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to damage property</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q14" name="damageProperty" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q14" name="damageProperty" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q14" name="damageProperty" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="damagePropertyComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been restrained (using known PI)</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q15" name="restrainedPI" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q15" name="restrainedPI" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q15" name="restrainedPI" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="restrainedPIComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Evidence child is unaware that their actions are unacceptable</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q16" name="unacceptableEvidence" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q16" name="unacceptableEvidence" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q16" name="unacceptableEvidence" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="unacceptableEvidenceComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Evidence to suggest previous unacceptable behaviour is likely to reoccur</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q17" name="unacceptableReoccur" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q17" name="unacceptableReoccur" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q17" name="unacceptableReoccur" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="unacceptableReoccurComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Professionals report details of risk of physical violence</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q18" name="physicalViolenceRisk" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q18" name="physicalViolenceRisk" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q18" name="physicalViolenceRisk" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="physicalViolenceRiskComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has made allegations against a member of staff</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q19" name="staffAllegations" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q19" name="staffAllegations" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q19" name="staffAllegations" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="staffAllegationsComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Parent/guardian has made allegations against a member of staff</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q20" name="parentStaffAllegations" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q20" name="parentStaffAllegations" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q20" name="parentStaffAllegations" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="parentStaffAllegationsComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Parent/guardian has been known to be aggressive/abusive towards staff</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q21" name="parentAbusive" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q21" name="parentAbusive" value="Low Risk" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q21" name="parentAbusive" value="High Risk" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="parentAbusiveComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>

                                    <script>
                                        $(".q1").change(function ()
                                        {
                                            $(".q1").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q2").change(function ()
                                        {
                                            $(".q2").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q3").change(function ()
                                        {
                                            $(".q3").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q4").change(function ()
                                        {
                                            $(".q4").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q5").change(function ()
                                        {
                                            $(".q5").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q6").change(function ()
                                        {
                                            $(".q6").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q7").change(function ()
                                        {
                                            $(".q7").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q8").change(function ()
                                        {
                                            $(".q8").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q9").change(function ()
                                        {
                                            $(".q9").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q10").change(function ()
                                        {
                                            $(".q10").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q11").change(function ()
                                        {
                                            $(".q11").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q12").change(function ()
                                        {
                                            $(".q12").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q13").change(function ()
                                        {
                                            $(".q13").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q14").change(function ()
                                        {
                                            $(".q14").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q15").change(function ()
                                        {
                                            $(".q15").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q16").change(function ()
                                        {
                                            $(".q16").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q17").change(function ()
                                        {
                                            $(".q17").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q18").change(function ()
                                        {
                                            $(".q18").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q19").change(function ()
                                        {
                                            $(".q19").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q20").change(function ()
                                        {
                                            $(".q20").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q21").change(function ()
                                        {
                                            $(".q21").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                    </script>

                                    <hr class="mt-2 mb-2">
                                    <div class="form-group row">
                                        <div class="col-sm-4"><strong>STAGE 1: Asessing Risk to Health and Safety</strong></div>
                                        <div class="col-1 text-center"><strong>No</strong></div>
                                        <div class="col-1 text-center"><strong>Maybe</strong></div>
                                        <div class="col-1 text-center"><strong>Yes</strong></div>
                                        <div class="col-sm-5"><strong>Comments</strong></div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has involved others in CSE</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q22" name="otherCSE" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q22" name="otherCSE" value="Maybe" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q22" name="otherCSE" value="Yes" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="otherCSEComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been victim of CSE</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q23" name="victimCSE" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q23" name="victimCSE" value="Maybe" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q23" name="victimCSE" value="Yes" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="victimCSEComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been involved with County Lines</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q24" name="countyLines" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q24" name="countyLines" value="Maybe" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q24" name="countyLines" value="Yes" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="countyLinesComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to pull hair, kick, bite</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q25" name="hkb" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q25" name="hkb" value="Maybe" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q25" name="hkb" value="Yes" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="hkbComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child can be encouraged to leave area of conflict</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q26" name="leaveAOC" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q26" name="leaveAOC" value="Maybe" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q26" name="leaveAOC" value="Yes" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="leaveAOCComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child requires medication during the day</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q27" name="dayMeds" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q27" name="dayMeds" value="Maybe" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q27" name="dayMeds" value="Yes" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="dayMedsComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child presents known health risk</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q28" name="healthRisk" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q28" name="healthRisk" value="Maybe" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q28" name="healthRisk" value="Yes" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="healthRiskComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Inoculation is required</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q29" name="inoculation" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q29" name="inoculation" value="Maybe" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q29" name="inoculation" value="Yes" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="inoculationComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>

                                    <script>
                                        $(".q22").change(function ()
                                        {
                                            $(".q22").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q23").change(function ()
                                        {
                                            $(".q23").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q24").change(function ()
                                        {
                                            $(".q24").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q25").change(function ()
                                        {
                                            $(".q25").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q26").change(function ()
                                        {
                                            $(".q26").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q27").change(function ()
                                        {
                                            $(".q27").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q28").change(function ()
                                        {
                                            $(".q28").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q29").change(function ()
                                        {
                                            $(".q29").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                    </script>

                                    <hr class="mt-2 mb-2">
                                    <div class="form-group row">
                                        <div class="col-sm-4"><strong>STAGE 2: Resource Requirements and Support</strong></div>
                                        <div class="col-1 text-center"><strong>Not Needed</strong></div>
                                        <div class="col-1 text-center"><strong>May Be Needed</strong></div>
                                        <div class="col-1 text-center"><strong>Essential</strong></div>
                                        <div class="col-sm-5"><strong>Comments</strong></div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Attendance of trained Support Assistant</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q30" name="support" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q30" name="support" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q30" name="support" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="supportComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Availability of suitable staff to meet child's medical needs</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q31" name="medNeeds" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q31" name="medNeeds" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q31" name="medNeeds" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="medNeedsComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Training for all relevant staff on dealing with forms of challenging behaviour identified by Risk Assessment</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q32" name="staffTraining" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q32" name="staffTraining" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q32" name="staffTraining" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="staffTrainingComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Reduced class size</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q33" name="reducedClassSize" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q33" name="reducedClassSize" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q33" name="reducedClassSize" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="reducedClassSizeComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Supervision during unstructured time</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q34" name="unstructuredSupervision" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q34" name="unstructuredSupervision" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q34" name="unstructuredSupervision" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="unstructuredSupervisionComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Specialist training for Physical Intervention</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q35" name="physicalIntervention" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q35" name="physicalIntervention" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q35" name="physicalIntervention" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="physicalInterventionComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Specific teaching materials and resources</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q36" name="specificResources" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q36" name="specificResources" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q36" name="specificResources" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="specificResourcesComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Sufficient extra staff for effective early intervention (mentors or other professionals specifically employed to 'include' pupils whose behaviour may challeng)</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q37" name="extraStaff" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q37" name="extraStaff" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q37" name="extraStaff" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="extraStaffComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>YOT referral</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q38" name="referralYOT" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q38" name="referralYOT" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q38" name="referralYOT" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="referralYOTComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Support from Social Care</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q39" name="socialCare" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q39" name="socialCare" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q39" name="socialCare" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="socialCareComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Support from CAMHS</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q40" name="CAMHS" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q40" name="CAMHS" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q40" name="CAMHS" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="CAMHSComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Multi-agency support/outreach</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q41" name="multiAgency" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q41" name="multiAgency" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q41" name="multiAgency" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="multiAgencyComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Other - please state:</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q42" name="otherRiskAssessment" value="No" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q42" name="otherRiskAssessment" value="May Be Needed" />
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q42" name="otherRiskAssessment" value="Essential" />
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="otherRiskAssessmentComments" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                        </div>
                                    </div>

                                    <script>
                                        $(".q30").change(function ()
                                        {
                                            $(".q30").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q31").change(function ()
                                        {
                                            $(".q31").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q32").change(function ()
                                        {
                                            $(".q32").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q33").change(function ()
                                        {
                                            $(".q33").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q34").change(function ()
                                        {
                                            $(".q34").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q35").change(function ()
                                        {
                                            $(".q35").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q36").change(function ()
                                        {
                                            $(".q36").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q37").change(function ()
                                        {
                                            $(".q37").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q38").change(function ()
                                        {
                                            $(".q38").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q39").change(function ()
                                        {
                                            $(".q39").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q40").change(function ()
                                        {
                                            $(".q40").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q41").change(function ()
                                        {
                                            $(".q41").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                        $(".q42").change(function ()
                                        {
                                            $(".q42").prop("checked", false);
                                            $(this).prop("checked", true);
                                        });
                                    </script>
                                </div>
                            </div>
                            <button type="submit" name="submitForm" value="submitForm" class="btn btn-md btn-success mb-4">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>



        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

    
    <script>
        window.addEventListener("load", function(){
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
            })});
    </script>

    <script>$("[data-toggle=tooltip").tooltip();</script>
</body>

</html>