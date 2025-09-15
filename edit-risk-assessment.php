<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$id = isset($_GET['id']) ? $_GET['id'] : '';
$cid = isset($_GET['cid']) ? $_GET['cid'] : '';
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : '';
$pid = isset($_GET['pid']) ? $_GET['pid'] : '';

$shortTitle = img_prefix();
$companyName = company_name();
$phoneNumber = phone_number();
//$email = from_email();

$learner = $scdb->get_row("SELECT * FROM ap_risk_assessments WHERE hmpLeadID = " . $id);
$multipleChoiceUS = unserialize($learner->multipleChoice);
$commentsUS = unserialize($learner->comments);
$multipleChoice = explode("|", $multipleChoiceUS);
$comments = explode("|", $commentsUS);

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['editRA'] == 'editRA') {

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

    $inserted = $scdb->query("UPDATE ap_risk_assessments SET
        weaponPossession = '" . $weaponPossession . "',
        multipleChoice = '" . serialize($multipleChoiceData) . "',
        comments = '" . serialize($commentData) . "'
        WHERE hmpLeadID = '" . $id . "';
    ");

    header("Location: edit-risk-assessment.php?id=" . $id);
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
            <p class="loader__label">Edit HMP Learner</p>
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
                    if ($ccid != "")
                    {
                        $crumbs = array("Home=index.php", "HMP Courses=prison-courses.php", "View Course=view-prison-course.php?ccid=" . $cid, "View Cohort=view-prison-cohort.php?cid=" . $cid . "&ccid=" . $ccid, "View Learner=view-hmp-learner.php?ccid=" . $ccid . "&id=" . $id, "Edit Learner=edit-hmp-learner.php?ccid=" . $ccid . "&id=" . $id, "Edit Learner Risk Assessment");
                    }
                    else if ($pid != "")
                    {
                        $crumbs = array("Home=index.php", "Prisons=prisons.php", "View Prison=view-prison.php?pid=" . $pid, "View Learner=view-hmp-learner.php?pid=" . $pid . "&id=" . $id, "Edit Learner=edit-hmp-learner.php?pid" . $pid . "&id=" . $id, "Edit Learner Risk Assessment");
                    }
                    else
                    {
                        $crumbs = array("Home=index.php", "View HMP Learners=prison-learners.php", "View Learner=view-hmp-learner.php?id=" . $id, "Edit Learner=edit-hmp-learner.php?id=" .$id, "Edit Learner Risk Assessment");
                    }
                    echo get_breadcrumbs($learner->firstName . " " . $learner->lastName, $crumbs);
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
                                                <textarea name="weaponPossession" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $learner->weaponPossession; ?></textarea>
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
                                            <input type="checkbox" class="jp-tick q1" name="pupilAssault" value="No" <?php echo $multipleChoice[0] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q1" name="pupilAssault" value="Low Risk" <?php echo $multipleChoice[0] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q1" name="pupilAssault" value="High Risk" <?php echo $multipleChoice[0] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="pupilAssaultComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[0]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to assault an adult</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q2" name="adultAssault" value="No" <?php echo $multipleChoice[1] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q2" name="adultAssault" value="Low Risk" <?php echo $multipleChoice[1] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q2" name="adultAssault" value="High Risk" <?php echo $multipleChoice[1] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="adultAssaultComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[1]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Assault led to Actual Bodily Harm</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q3" name="ABH" value="No" <?php echo $multipleChoice[2] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q3" name="ABH" value="Low Risk" <?php echo $multipleChoice[2] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q3" name="ABH" value="High Risk" <?php echo $multipleChoice[2] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="ABHComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[2]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Assault involved weapons/objects</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q4" name="weaponsInvolved" value="No" <?php echo $multipleChoice[3] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q4" name="weaponsInvolved" value="Low Risk" <?php echo $multipleChoice[3] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q4" name="weaponsInvolved" value="High Risk" <?php echo $multipleChoice[3] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="weaponsInvolvedComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[3]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Assault led to medical treatment</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q5" name="medicalTreatment" value="No" <?php echo $multipleChoice[4] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q5" name="medicalTreatment" value="Low Risk" <?php echo $multipleChoice[4] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q5" name="medicalTreatment" value="High Risk" <?php echo $multipleChoice[4] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="medicalTreatmentComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[4]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to threaten other children</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q6" name="childrenThreat" value="No" <?php echo $multipleChoice[5] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q6" name="childrenThreat" value="Low Risk" <?php echo $multipleChoice[5] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q6" name="childrenThreat" value="High Risk" <?php echo $multipleChoice[5] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="childrenThreatComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[5]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to threaten adults</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q7" name="adultThreat" value="No" <?php echo $multipleChoice[6] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q7" name="adultThreat" value="Low Risk" <?php echo $multipleChoice[6] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q7" name="adultThreat" value="High Risk" <?php echo $multipleChoice[6] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="adultThreatComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[6]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Children have had time off school as a result of assaults</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q8" name="childTimeOff" value="No" <?php echo $multipleChoice[7] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q8" name="childTimeOff" value="Low Risk" <?php echo $multipleChoice[7] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q8" name="childTimeOff" value="High Risk" <?php echo $multipleChoice[7] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="childTimeOffComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[7]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Adults have had time off as a result of assaults</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q9" name="adultTimeOff" value="No" <?php echo $multipleChoice[8] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q9" name="adultTimeOff" value="Low Risk" <?php echo $multipleChoice[8] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q9" name="adultTimeOff" value="High Risk" <?php echo $multipleChoice[8] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="adultTimeOffComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[8]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to use offensive language</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q10" name="offensiveLanguage" value="No" <?php echo $multipleChoice[9] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q10" name="offensiveLanguage" value="Low Risk" <?php echo $multipleChoice[9] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q10" name="offensiveLanguage" value="High Risk" <?php echo $multipleChoice[9] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="offensiveLanguageComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[9]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has committed criminal offence</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q11" name="criminalOffence" value="No" <?php echo $multipleChoice[10] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q11" name="criminalOffence" value="Low Risk" <?php echo $multipleChoice[10] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q11" name="criminalOffence" value="High Risk" <?php echo $multipleChoice[10] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="criminalOffenceComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[10]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>There has been police involvement in previous incidents</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q12" name="policeInvolvement" value="No" <?php echo $multipleChoice[11] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q12" name="policeInvolvement" value="Low Risk" <?php echo $multipleChoice[11] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q12" name="policeInvolvement" value="High Risk" <?php echo $multipleChoice[11] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="policeInvolvementComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[11]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to self harm</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q13" name="selfHarm" value="No" <?php echo $multipleChoice[12] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q13" name="selfHarm" value="Low Risk" <?php echo $multipleChoice[12] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q13" name="selfHarm" value="High Risk" <?php echo $multipleChoice[12] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="selfHarmComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[12]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to damage property</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q14" name="damageProperty" value="No" <?php echo $multipleChoice[13] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q14" name="damageProperty" value="Low Risk" <?php echo $multipleChoice[13] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q14" name="damageProperty" value="High Risk" <?php echo $multipleChoice[13] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="damagePropertyComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[13]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been restrained (using known PI)</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q15" name="restrainedPI" value="No" <?php echo $multipleChoice[14] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q15" name="restrainedPI" value="Low Risk" <?php echo $multipleChoice[14] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q15" name="restrainedPI" value="High Risk" <?php echo $multipleChoice[14] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="restrainedPIComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[14]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Evidence child is unaware that their actions are unacceptable</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q16" name="unacceptableEvidence" value="No" <?php echo $multipleChoice[15] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q16" name="unacceptableEvidence" value="Low Risk" <?php echo $multipleChoice[15] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q16" name="unacceptableEvidence" value="High Risk" <?php echo $multipleChoice[15] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="unacceptableEvidenceComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[15]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Evidence to suggest previous unacceptable behaviour is likely to reoccur</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q17" name="unacceptableReoccur" value="No" <?php echo $multipleChoice[16] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q17" name="unacceptableReoccur" value="Low Risk" <?php echo $multipleChoice[16] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q17" name="unacceptableReoccur" value="High Risk" <?php echo $multipleChoice[16] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="unacceptableReoccurComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[16]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Professionals report details of risk of physical violence</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q18" name="physicalViolenceRisk" value="No" <?php echo $multipleChoice[17] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q18" name="physicalViolenceRisk" value="Low Risk" <?php echo $multipleChoice[17] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q18" name="physicalViolenceRisk" value="High Risk" <?php echo $multipleChoice[17] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="physicalViolenceRiskComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[17]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has made allegations against a member of staff</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q19" name="staffAllegations" value="No" <?php echo $multipleChoice[18] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q19" name="staffAllegations" value="Low Risk" <?php echo $multipleChoice[18] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q19" name="staffAllegations" value="High Risk" <?php echo $multipleChoice[18] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="staffAllegationsComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[18]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Parent/guardian has made allegations against a member of staff</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q20" name="parentStaffAllegations" value="No" <?php echo $multipleChoice[19] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q20" name="parentStaffAllegations" value="Low Risk" <?php echo $multipleChoice[19] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q20" name="parentStaffAllegations" value="High Risk" <?php echo $multipleChoice[19] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="parentStaffAllegationsComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[19]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Parent/guardian has been known to be aggressive/abusive towards staff</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q21" name="parentAbusive" value="No" <?php echo $multipleChoice[20] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q21" name="parentAbusive" value="Low Risk" <?php echo $multipleChoice[20] == "Low Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q21" name="parentAbusive" value="High Risk" <?php echo $multipleChoice[20] == "High Risk" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="parentAbusiveComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[20]; ?></textarea>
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
                                            <input type="checkbox" class="jp-tick q22" name="otherCSE" value="No"  <?php echo $multipleChoice[21] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q22" name="otherCSE" value="Maybe"  <?php echo $multipleChoice[21] == "Maybe" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q22" name="otherCSE" value="Yes"  <?php echo $multipleChoice[21] == "Yes" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="otherCSEComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[21]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been victim of CSE</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q23" name="victimCSE" value="No"  <?php echo $multipleChoice[22] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q23" name="victimCSE" value="Maybe"  <?php echo $multipleChoice[22] == "Maybe" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q23" name="victimCSE" value="Yes"  <?php echo $multipleChoice[22] == "Yes" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="victimCSEComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[22]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been involved with County Lines</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q24" name="countyLines" value="No" <?php echo $multipleChoice[23] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q24" name="countyLines" value="Maybe" <?php echo $multipleChoice[23] == "Maybe" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q24" name="countyLines" value="Yes" <?php echo $multipleChoice[23] == "Yes" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="countyLinesComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[23]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child has been known to pull hair, kick, bite</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q25" name="hkb" value="No" <?php echo $multipleChoice[24] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q25" name="hkb" value="Maybe" <?php echo $multipleChoice[24] == "Maybe" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q25" name="hkb" value="Yes" <?php echo $multipleChoice[24] == "Yes" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="hkbComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[24]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child can be encouraged to leave area of conflict</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q26" name="leaveAOC" value="No" <?php echo $multipleChoice[25] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q26" name="leaveAOC" value="Maybe" <?php echo $multipleChoice[25] == "Maybe" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q26" name="leaveAOC" value="Yes" <?php echo $multipleChoice[25] == "Yes" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="leaveAOCComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[25]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child requires medication during the day</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q27" name="dayMeds" value="No" <?php echo $multipleChoice[26] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q27" name="dayMeds" value="Maybe" <?php echo $multipleChoice[26] == "Maybe" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q27" name="dayMeds" value="Yes" <?php echo $multipleChoice[26] == "Yes" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="dayMedsComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[26]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Child presents known health risk</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q28" name="healthRisk" value="No" <?php echo $multipleChoice[27] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q28" name="healthRisk" value="Maybe" <?php echo $multipleChoice[27] == "Maybe" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q28" name="healthRisk" value="Yes" <?php echo $multipleChoice[27] == "Yes" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="healthRiskComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[27]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Inoculation is required</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q29" name="inoculation" value="No" <?php echo $multipleChoice[28] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q29" name="inoculation" value="Maybe" <?php echo $multipleChoice[28] == "Maybe" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q29" name="inoculation" value="Yes" <?php echo $multipleChoice[28] == "Yes" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="inoculationComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[28]; ?></textarea>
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
                                            <input type="checkbox" class="jp-tick q30" name="support" value="No" <?php echo $multipleChoice[29] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q30" name="support" value="May Be Needed" <?php echo $multipleChoice[29] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q30" name="support" value="Essential" <?php echo $multipleChoice[29] == "Essential" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="supportComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[29]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Availability of suitable staff to meet child's medical needs</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q31" name="medNeeds" value="No" <?php echo $multipleChoice[30] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q31" name="medNeeds" value="May Be Needed" <?php echo $multipleChoice[30] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q31" name="medNeeds" value="Essential" <?php echo $multipleChoice[30] == "Essential" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="medNeedsComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[30]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Training for all relevant staff on dealing with forms of challenging behaviour identified by Risk Assessment</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q32" name="staffTraining" value="No" <?php echo $multipleChoice[31] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q32" name="staffTraining" value="May Be Needed" <?php echo $multipleChoice[31] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q32" name="staffTraining" value="Essential" <?php echo $multipleChoice[31] == "Essential" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="staffTrainingComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[31]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Reduced class size</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q33" name="reducedClassSize" value="No" <?php echo $multipleChoice[32] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q33" name="reducedClassSize" value="May Be Needed" <?php echo $multipleChoice[32] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q33" name="reducedClassSize" value="Essential" <?php echo $multipleChoice[32] == "Essential" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="reducedClassSizeComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[32]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Supervision during unstructured time</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q34" name="unstructuredSupervision" value="No" <?php echo $multipleChoice[33] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q34" name="unstructuredSupervision" value="May Be Needed" <?php echo $multipleChoice[33] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q34" name="unstructuredSupervision" value="Essential" <?php echo $multipleChoice[33] == "Essential" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="unstructuredSupervisionComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[33]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Specialist training for Physical Intervention</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q35" name="physicalIntervention" value="No" <?php echo $multipleChoice[34] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q35" name="physicalIntervention" value="May Be Needed" <?php echo $multipleChoice[34] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q35" name="physicalIntervention" value="Essential" <?php echo $multipleChoice[34] == "Essential" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="physicalInterventionComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[34]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Specific teaching materials and resources</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q36" name="specificResources" value="No" <?php echo $multipleChoice[35] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q36" name="specificResources" value="May Be Needed" <?php echo $multipleChoice[35] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q36" name="specificResources" value="Essential" <?php echo $multipleChoice[35] == "Essential" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="specificResourcesComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[35]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Sufficient extra staff for effective early intervention (mentors or other professionals specifically employed to 'include' pupils whose behaviour may challeng)</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q37" name="extraStaff" value="No" <?php echo $multipleChoice[36] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q37" name="extraStaff" value="May Be Needed" <?php echo $multipleChoice[36] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q37" name="extraStaff" value="Essential" <?php echo $multipleChoice[36] == "Essential" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="extraStaffComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[36]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>YOT referral</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q38" name="referralYOT" value="No" <?php echo $multipleChoice[37] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q38" name="referralYOT" value="May Be Needed" <?php echo $multipleChoice[37] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q38" name="referralYOT" value="Essential" <?php echo $multipleChoice[37] == "Essential" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="referralYOTComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[37]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Support from Social Care</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q39" name="socialCare" value="No" <?php echo $multipleChoice[38] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q39" name="socialCare" value="May Be Needed" <?php echo $multipleChoice[38] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q39" name="socialCare" value="Essential" <?php echo $multipleChoice[38] == "Essentail" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="socialCareComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[38]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Support from CAMHS</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q40" name="CAMHS" value="No" <?php echo $multipleChoice[39] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q40" name="CAMHS" value="May Be Needed" <?php echo $multipleChoice[39] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q40" name="CAMHS" value="Essential" <?php echo $multipleChoice[39] == "Essentail" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="CAMHSComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[39]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Multi-agency support/outreach</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q41" name="multiAgency" value="No" <?php echo $multipleChoice[40] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q41" name="multiAgency" value="May Be Needed" <?php echo $multipleChoice[40] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q41" name="multiAgency" value="Essential" <?php echo $multipleChoice[40] == "Essential" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="multiAgencyComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[40]; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-4 d-flex flex-column justify-content-center"><strong>Other - please state:</strong></div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q42" name="otherRiskAssessment" value="No" <?php echo $multipleChoice[41] == "No" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q42" name="otherRiskAssessment" value="May Be Needed" <?php echo $multipleChoice[41] == "May Be Needed" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                            <input type="checkbox" class="jp-tick q42" name="otherRiskAssessment" value="Essential" <?php echo $multipleChoice[41] == "Essential" ? 'checked' : null; ?>/>
                                        </div>
                                        <div class="input-group col-sm-5">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                            <textarea name="otherRiskAssessmentComments" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $comments[41]; ?></textarea>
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
                            <button type="submit" name="editRA" value="editRA" class="btn btn-md btn-success mb-4">Edit Risk Assessment</button>
                            <a href="edit-hmp-learner.php?id=<?php echo $id; ?>">
                                <button type="button" name="editLearner" value="editLearner" class="btn btn-md btn-secondary mb-4">Edit Learner</button>
                            </a>
                            <a href="view-hmp-learner.php?id=<?php echo $id; ?>">
                                <button type="button" name="cancelEdit" value="cancelEdit" class="btn btn-md btn-danger mb-4">Cancel</button>
                            </a>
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