<?php
include 'load.php';


$s = getStatus();
$cus = getCustomer();

function logToLukesLog(...$values)
{
    //define the path to the log file in the root directory
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/lukeTesting.log';

    //open the file for appending. If it doesn't exist, it will be created.
    $fileHandle = fopen($logFile, 'a');

    if ($fileHandle) {
        //loop through each variable and write to the log file
        foreach ($values as $value) {
            //convert the variable to a readable string (for arrays/objects)
            $output = print_r($value, true);
            //write the output to the file, followed by a newline for separation
            fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
        }

        //close the file after writing
        fclose($fileHandle);
    } else {
        //if the file can't be opened, log an error to the default error log
        error_log("Failed to open lukeTesting.log for writing.");
    }
}






if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addILR'] == 'addILR') {
    $employmentStatus = isset($_POST['employmentStatus']) ? $_POST['employmentStatus'] : '';
    if ($employmentStatus == 10) {
        $lengthEmployment = $_POST['lengthEmployment'];
        $employmentIntensityIndicator = $_POST['employmentIntensityIndicator'];
        $lengthUnemployment = '';
        $benefitsStatusIndicator = '';
    } elseif ($employmentStatus == 11 || $employmentStatus == 12) {
        $lengthEmployment = '';
        $employmentIntensityIndicator = '';
        $lengthUnemployment = $_POST['lengthUnemployment'];
        $benefitsStatusIndicator = $_POST['benefitsStatusIndicator'];
    } else {
        $lengthEmployment = '';
        $employmentIntensityIndicator = '';
        $lengthUnemployment = '';
        $benefitsStatusIndicator = '';
    }
    if ($cus['picsID'] == '') {
        $picsID = $cus['ID'];
    } else {
        $picsID = $cus['picsID'];
    }
    $month = date("F Y");
    $ilrNum = $demodb->get_row("SELECT ilr FROM tracker WHERE client = 'Netcom' AND `Month` = '" . $month . "';")->ilr;
    if (!isset($ilrNum)) {
        $inserted = $demodb->insert(
            "tracker",
            [
                'client' => "Netcom",
                'ilr' => 1,
                'Month' => $month
            ]
        );
    } else {
        $ilrNum += 1;
        $updated = $demodb->query("UPDATE tracker SET ilr = " . $ilrNum . " WHERE client = 'Netcom' AND Month = '" . $month . "';");
    }

    $inserted = $scdb->insert('on_ilr', ['learnerID' => $cus['ID'], 'picsID' => $picsID, 'uln' => $_POST['uln'], 'familyName' => $cus['lastName'], 'givenName' => $cus['firstName'], 'dob' => $cus['dob'], 'ethnicity' => $_POST['ethnicity'], 'gender' => $_POST['gender'], 'priorAttainment' => $_POST['priorAttainment'], 'lldd' => $_POST['lldd'], 'postcodePrior' => $_POST['postcodePrior'], 'postcode' => $_POST['postcode'], 'AddLine1' => $_POST['AddLine1'], 'employmentStatus' => $employmentStatus, 'lengthEmployment' => $lengthEmployment, 'employmentIntensityIndicator' => $employmentIntensityIndicator, 'lengthUnemployment' => $lengthUnemployment, 'benefitsStatusIndicator' => $benefitsStatusIndicator]);
    $oiID = $scdb->getInsert_Id();
    $getID = $scdb->get_results("SELECT * FROM on_ilr WHERE learnerID = '" . $cus['ID'] . "' ORDER BY ID DESC", ARRAY_A)[0];
    $onIlrID = $getID['ID'];

    $cohorts = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '" . $cus['ID'] . "'");
    foreach ($cohorts as $cohort) {

        $contractRef = $scdb->get_var("SELECT funderConRef FROM courses WHERE ID = '" . $cohort->courseID . "'");
        if (!$contractRef) {
            $contractRef = '';
        }

        $aims = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $cohort->cohortID . "' ORDER BY start_date ASC");
        $i = 1;
        $j = 1;
        foreach ($aims as $aim) {
            $onILR = isset($_POST['onqual_' . $aim->aimID]) ? $_POST['onqual_' . $aim->aimID] : 'Y';
            $completionStatus = isset($_POST['completionStatus_' . $aim->aimID]) ? $_POST['completionStatus_' . $aim->aimID] : 0;
            $ffi = isset($_POST['ffi_' . $aim->aimID]) ? $_POST['ffi_' . $aim->aimID] : '';
            $sof = isset($_POST['sof_' . $aim->aimID]) ? $_POST['sof_' . $aim->aimID] : '';
            $dam = isset($_POST['dam_' . $aim->aimID]) ? $_POST['dam_' . $aim->aimID] : '';
            $ldm = isset($_POST['ldm_' . $aim->aimID]) ? $_POST['ldm_' . $aim->aimID] : '';


            //initialize variables with default values
            $outcome = 0;
            $dateAcheived = '';
            $withdrawalReason = 0;
            $LearnActEndDate = '';
            $AchDate = '';

            //set variables based on the completion status
            if ($completionStatus == 1) {
                //for completion status 1, get outcome from the slim version
                $outcome = isset($_POST['outcome_slim_' . $aim->aimID]) ? $_POST['outcome_slim_' . $aim->aimID] : 0;
            } elseif ($completionStatus == 2) {
                //for completion status 2, get outcome from the full outcome container
                $outcome = isset($_POST['outcome_full_' . $aim->aimID]) ? $_POST['outcome_full_' . $aim->aimID] : 0;

                //handle the special case for AchDate when aim type is 1 and outcome is 1
                if ($_POST['aimType_' . $aim->aimID] == 1 && $outcome == 1) {
                    $AchDate = isset($_POST['achDate_' . $aim->aimID]) ? $_POST['achDate_' . $aim->aimID] : '';
                } else {
                    $dateAcheived = isset($_POST['dateAcheived_' . $aim->aimID]) ? $_POST['dateAcheived_' . $aim->aimID] : '';
                    $LearnActEndDate = $dateAcheived;
                }
            } elseif ($completionStatus == 3) {
                $withdrawalReason = isset($_POST['withdrawalReason_' . $aim->aimID]) ? $_POST['withdrawalReason_' . $aim->aimID] : 0;
                $dateWithdrawn = isset($_POST['dateWithdrawn_' . $aim->aimID]) ? $_POST['dateWithdrawn_' . $aim->aimID] : '';
                $LearnActEndDate = $dateWithdrawn;
            }

            // Add debug logging to see exact values being processed
            logToLukesLog("Processing aim " . $aim->aimID . ":", [
                'completionStatus' => $completionStatus,
                'slim_outcome' => isset($_POST['outcome_slim_' . $aim->aimID]) ? $_POST['outcome_slim_' . $aim->aimID] : 'not set',
                'full_outcome' => isset($_POST['outcome_full_' . $aim->aimID]) ? $_POST['outcome_full_' . $aim->aimID] : 'not set',
                'final_outcome' => $outcome,
                'AchDate' => $AchDate,
                'LearnActEndDate' => $LearnActEndDate
            ]);

            if ($onILR == 'Y') {
                $apmFields = $scdb->get_var("SELECT apmFields FROM our_aims WHERE ID = '" . $aim->aimID . "';");
                $apmFields = isset($apmFields) ? $apmFields : "";
                $apmA = isset($_POST['apmA_' . $aim->aimID]) ? $_POST['apmA_' . $aim->aimID] : "";
                $apmB = isset($_POST['apmB_' . $aim->aimID]) ? $_POST['apmB_' . $aim->aimID] : "";
                $apmC = isset($_POST['apmC_' . $aim->aimID]) ? $_POST['apmC_' . $aim->aimID] : "";
                $apmD = isset($_POST['apmD_' . $aim->aimID]) ? $_POST['apmD_' . $aim->aimID] : "";
                $cohortID =  $cohort->cohortID;
                $aimID = $aim->aimID;
                $startDate =  $_POST['startDate_' . $aim->aimID];
                $endDate = $_POST['endDate_' . $aim->aimID];


                //update cohort aim results table
                $check = $scdb->get_var("SELECT COUNT(*) FROM cohort_aims_results WHERE learnerID = '" . $cus['ID'] . "' AND aimID = '" . $aimID . "' AND cohortID = '" . $cohortID . "'");
                if (!$check) {
                    $inserted = $scdb->insert('cohort_aims_results', [
                        'cohortID' => $cohortID,
                        'aimID' => $aimID,
                        'learnerID' => $cus['ID'],
                        'compStatus' => $completionStatus,
                        'outcome' => $outcome,
                        'dateAcheived' => $LearnActEndDate,
                        'withdrawalReason' => $withdrawalReason,
                        'startDate' => strtotime($startDate),
                        'endDate' => strtotime($endDate),
                        'dateWithdrawn' => $dateWithdrawn
                    ]);
                } else {
                    $updated = $scdb->query("UPDATE cohort_aims_results SET 
                    compStatus = '" . $completionStatus . "',
                    outcome = '" . $outcome . "',
                    dateAcheived = '" . $LearnActEndDate . "',
                    withdrawalReason = '" . $withdrawalReason . "',
                    dateWithdrawn = '" . $dateWithdrawn . "',
                    startDate = '" . strtotime($startDate) . "',
                    endDate = '" . strtotime($endDate) . "'
                    WHERE learnerID = '" . $cus['ID'] . "' AND
                    aimID = '" . $aimID . "' AND
                    cohortID = '" . $cohortID . "'");
                }


                $inserted = $scdb->insert(
                    'on_ilr_aims',
                    [
                        'onIlrID' => $onIlrID,
                        'learnerID' => $cus['ID'],
                        'LearnAimRef' => $_POST['LearnAimRef_' . $aim->aimID],
                        'aimSeqNumber' => $j,
                        'aimType' => $_POST['aimType_' . $aim->aimID],
                        'deliveryPostcode' => $_POST['deliveryPostcode_' . $aim->aimID],
                        'startDate' => $startDate,
                        'endDate' => $endDate,
                        'fundingModel' => $_POST['fundingModel_' . $aim->aimID],
                        'programmeType' => $_POST['programmeType_' . $aim->aimID],
                        'ffi' => $ffi,
                        'sof' => $sof,
                        'completionStatus' => $completionStatus,
                        'outcome' => $outcome,
                        'AchDate' => $AchDate,
                        'withdrawalReason' => $withdrawalReason,
                        'LearnActEndDate' => $LearnActEndDate,
                        'contractRef' => $contractRef,
                        'apmFields' => $apmFields,
                        'apmA' => $apmA,
                        'apmB' => $apmB,
                        'apmC' => $apmC,
                        'apmD' => $apmD
                    ]
                );

                $oiaID = $scdb->getInsert_Id();

                //Process DAM codes
                //get DAM codes from the POST data and filter out empty values
                $damCodesArray = isset($_POST['dam_' . $aim->aimID]) ? array_filter($_POST['dam_' . $aim->aimID], function ($value) {
                    return !empty($value);
                }) : array();


                if (!empty($damCodesArray)) {
                    foreach ($damCodesArray as $damCode) {
                        if (!empty($damCode)) {
                            $scdb->insert(
                                'on_ilr_dam',
                                [
                                    'onIlrID' => $oiID,
                                    'ilrAimID' => $oiaID,
                                    'damCode' => $damCode
                                ]
                            );

                            $scdb->insert(
                                'on_ilr_learningDeliveryFAM',
                                [
                                    'onIlrID' => $oiID,
                                    'ilrAimID' => $oiaID,
                                    'famType' => 'DAM',
                                    'famCode' => $damCode
                                ]
                            );
                        }
                    }
                }

                //Process LDM codes


                // Get LDM codes from the POST data and filter out empty values
                $ldmCodesArray = isset($_POST['ldm_' . $aim->aimID]) ? array_filter($_POST['ldm_' . $aim->aimID], function ($value) {
                    return !empty($value);
                }) : array();

                if (!empty($ldmCodesArray)) {
                    foreach ($ldmCodesArray as $ldmCode) {
                        if (!empty($ldmCode)) {
                            $scdb->insert(
                                'on_ilr_ldm',
                                [
                                    'onIlrID' => $oiID,
                                    'ilrAimID' => $oiaID,
                                    'ldmCode' => $ldmCode
                                ]
                            );
                            $scdb->insert(
                                'on_ilr_learningDeliveryFAM',
                                [
                                    'onIlrID' => $oiID,
                                    'ilrAimID' => $oiaID,
                                    'famType' => 'LDM',
                                    'famCode' => $ldmCode
                                ]
                            );
                        }
                    }
                }




                $j++;
            }
            $i++;
        }
    }

    $updated = $scdb->query("UPDATE leads SET status = '19', statusUpdate = '" . date('Y-m-d') . "' WHERE ID = '" . $cus['ID'] . "'");
    $inserted = $scdb->insert('status_history', ['leadID' => $cus['ID'], 'status' => '19', 'userID' => $auid]);
    $inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => 'Added to the ILR', 'userID' => $auid]);
    header('Location: learners-on-ilr.php');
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
            <p class="loader__label">Prepare ILR</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <!--- BREADCUMBS --->
                    <div class="col-md-7 align-self-center">
                        <h2 class="text-themecolor w600"><b>ILR Details: <?php echo $cus['firstName'] . " " . $cus['lastName']; ?></b></h2>
                    </div>
                    <div class="col-md-5 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="prepare-for-ilr.php">Prepare for ILR</a></li>
                                <li class="breadcrumb-item active">Prepare ILR</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <form method="post">
                    <div class="row">
                        <div class="col-12 col-md-12">
                            <div class="row mt-2">
                                <div class="col-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="card-title section_title">Learner Details</h4>
                                            <p class="mt-3 mb-3 text-info">All the below learner details can be edited from the learner view <a href="view-learner.php"><u>here</u></a>.</p>
                                            <input type="hidden" name="familyName" value="<?php echo $cus['lastName']; ?>">
                                            <input type="hidden" name="givenName" value="<?php echo $cus['firstName']; ?>">
                                            <input type="hidden" name="dob" value="<?php echo $cus['dob']; ?>">

                                            <?php
                                            $contact = $scdb->get_results("SELECT * FROM onboarding_contact_details WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                                            $eo = $scdb->get_results("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                                            $lldd = $scdb->get_results("SELECT * FROM onboarding_lldd_health WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                                            $address = $scdb->get_results("SELECT * FROM onboarding_address WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                                            $pa = $scdb->get_results("SELECT * FROM onboarding_prior_attainments WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                                            $eth = $scdb->get_results("SELECT * FROM ilr_ethnicity WHERE code = '" . $eo['ethnicity'] . "'", ARRAY_A)[0];
                                            $gen = $scdb->get_results("SELECT * FROM ilr_sex WHERE code = '" . $contact['gender'] . "'", ARRAY_A)[0];

                                            if ($cus['dob'] < '1900-01-01') {
                                                $dob = '';
                                            } else {
                                                $dob = $cus['dob'];
                                            }

                                            if ($pa['level'] == 'Entry level (QCF Award/Certificate at Entry Level, Certificate in Adult Literacy/Numeracy, ESOL at Entry Level)') {
                                                $pal = 1;
                                            } elseif ($pa['level'] == 'Level 1') {
                                                $pal = 2;
                                            } elseif ($pa['level'] == 'Level 2') {
                                                $pal = 3;
                                            } elseif ($pa['level'] == 'Level 3') {
                                                $pal = 5;
                                            } elseif ($pa['level'] == 'Level 4') {
                                                $pal = 7;
                                            } elseif ($pa['level'] == 'No Prior Qualifications') {
                                                $pal = 99;
                                            }

                                            $pln = $scdb->get_results("SELECT * FROM ilr_PriorLevel WHERE code = '" . $pa['maxLevel'] . "'", ARRAY_A)[0];
                                            $llddc = $scdb->get_results("SELECT * FROM ilr_LLDDHealthProb WHERE code = '" . $lldd['lldd'] . "'", ARRAY_A)[0];

                                            //var_dump($llddc);

                                            ?>
                                            <p class="mt-4" style="border-bottom:1px dashed"><strong>Ethnicity: </strong> <span class="ml-4"><?php echo $eth['be_display']; ?></span></p>
                                            <input type="hidden" name="ethnicity" value="<?php echo $eo['ethnicity']; ?>">
                                            <p class="mt-3" style="border-bottom:1px dashed"><strong>Gender: </strong> <span class="ml-4"><?php echo $gen['be_display']; ?></span></p>
                                            <input type="hidden" name="gender" value="<?php echo $contact['gender']; ?>">
                                            <p class="mt-3" style="border-bottom:1px dashed"><strong>Prior Attainment: </strong> <span class="ml-4"><?php echo $pln['be_display']; ?></span></p>
                                            <input type="hidden" name="priorAttainment" value="<?php echo $pa['maxLevel']; ?>">
                                            <p class="mt-3" style="border-bottom:1px dashed"><strong>LLDD: </strong> <span class="ml-4"><?php echo $llddc['be_display']; ?></span></p>
                                            <input type="hidden" name="lldd" value="<?php echo $llddc['code']; ?>">
                                            <?php
                                            $hps = $scdb->get_results("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $cus['ID'] . "'");
                                            $i = 1;
                                            foreach ($hps as $hp) {
                                                $lcat = $scdb->get_results("SELECT * FROM ilr_LDDCat WHERE code = '" . $hp->healthProblemID . "'", ARRAY_A)[0]; ?>
                                                <p class="mt-3" style="border-bottom:1px dashed"><strong>Health Problem (<?php echo $i; ?>): </strong> <span class="ml-4"><?php echo $lcat['be_display']; ?> <?php if ($hp->isPrimary == 1) {
                                                                                                                                                                                                                    echo " (Primary)";
                                                                                                                                                                                                                } ?></span></p>
                                            <?php $i++;
                                            } ?>
                                            <p class="mt-3" style="border-bottom:1px dashed"><strong>Postcode: </strong> <span class="ml-4"><?php echo $address['postcode']; ?></span></p>
                                            <input type="hidden" name="postcode" value="<?php echo $address['postcode']; ?>">
                                            <input type="hidden" name="AddLine1" value="<?php echo $address['line1']; ?>">
                                            <input type="hidden" name="postcodePrior" value="<?php echo $address['postcode']; ?>">
                                            <p class="mt-3" style="border-bottom:1px dashed"><strong>ULN: </strong> <span class="ml-4"><?php echo $contact['ulNumber']; ?></span></p>
                                            <input type="hidden" name="uln" value="<?php echo $contact['ulNumber']; ?>">
                                            <p class="mt-3" style="border-bottom:1px dashed"><strong>Date of Birth: </strong> <span class="ml-4"><?php echo date('d/m/Y', strtotime($dob)); ?></span></p>
                                            <input type="hidden" name="dob" value="<?php echo $dob; ?>">
                                        </div>
                                    </div>


                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="card-title section_title">Employment &amp; Monitoring</h4>
                                            <p class="mt-3 mb-3 text-info">All the below learner details can be edited from the learner view <a href="view-learner.php"><u>here</u></a>.</p>
                                            <?php
                                            $emp = $scdb->get_results("SELECT * FROM onboarding_employment WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                                            $emps = $scdb->get_results("SELECT * FROM ilr_EmpStat WHERE code = '" . $emp['employmentCode'] . "'", ARRAY_A)[0];

                                            ?>
                                            <p class="mt-4" style="border-bottom:1px dashed"><strong>Employment Status: </strong> <span class="ml-4"><?php echo $emps['be_display']; ?></span></p>
                                            <input type="hidden" name="employmentStatus" value="<?php echo $emp['employmentCode']; ?>">

                                            <?php
                                            if ($emp['employmentCode'] == 10) {
                                                $employed = $scdb->get_results("SELECT * FROM onboarding_employed WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                                                $empLength = $scdb->get_results("SELECT * FROM ilr_ESMType_LOE WHERE code = '" . $employed['employmentLength'] . "'", ARRAY_A)[0];
                                                $eii = $scdb->get_results("SELECT * FROM ilr_ESMType_EII WHERE code = '" . $employed['hoursWorked'] . "'", ARRAY_A)[0];
                                            ?>
                                                <p class="mt-3" style="border-bottom:1px dashed"><strong>Length of Employment: </strong> <span class="ml-4"><?php echo $empLength['be_display']; ?></span></p>
                                                <input type="hidden" name="lengthEmployment" value="<?php echo $employed['employmentLength']; ?>">
                                                <p class="mt-3" style="border-bottom:1px dashed"><strong>Employment Intensity Indicator: </strong> <span class="ml-4"><?php echo $eii['be_display']; ?></span></p>
                                                <input type="hidden" name="employmentIntensityIndicator" value="<?php echo $employed['hoursWorked']; ?>">
                                            <?php } elseif ($emp['employmentCode'] == 11 || $emp['employmentCode'] == 12) {
                                                $unemployed = $scdb->get_results("SELECT * FROM onboarding_unemployed WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                                                $unempLength = $scdb->get_results("SELECT * FROM ilr_ESMType_LOU WHERE code = '" . $unemployed['unemploymentLength'] . "'", ARRAY_A)[0];
                                                $bsi = $scdb->get_results("SELECT * FROM ilr_ESMType_BSI WHERE code = '" . $unemployed['benefits'] . "'", ARRAY_A)[0];
                                            ?>
                                                <p class="mt-3" style="border-bottom:1px dashed"><strong>Length of Unemployment: </strong> <span class="ml-4"><?php echo $unempLength['be_display']; ?></span></p>
                                                <input name="lengthUnemployment" type="hidden" value="<?php echo $unemployed['unemploymentLength']; ?>">
                                                <p class="mt-3" style="border-bottom:1px dashed"><strong>Benefit Status Indicator: </strong> <span class="ml-4"><?php echo $bsi['be_display']; ?></span></p>
                                                <input type="hidden" name="benefitsStatusIndicator" value="<?php echo $unemployed['benefits']; ?>">
                                            <?php }    ?>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="card-title section_title">Learning Delivery</h4>
                                            <?php
                                            //initialize associative arrays to store counts
                                            $aimDamCodesCounts = array();
                                            $aimLdmCodesCounts = array();
                                            ?>

                                            <?php
                                            //fetch statuses once before the loop
                                            $damStatuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_DAM ORDER BY code ASC");
                                            if (!$damStatuses) {
                                                $damStatuses = array();
                                            }

                                            $ldmStatuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_LDM ORDER BY code ASC");
                                            if (!$ldmStatuses) {
                                                $ldmStatuses = array();
                                            }
                                            ?>


                                            <?php
                                            $cohort = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '" . $cus['ID'] . "'");
                                            foreach ($cohort as $ch) {
                                                $cn = $scdb->get_results("SELECT * FROM courses WHERE ID = '" . $ch->courseID . "'", ARRAY_A)[0];
                                            ?>

                                                <p class="mt-3" style="border-bottom:1px dashed"><strong>Course Name: </strong> <span class="ml-4"><?php echo $cn['courseName']; ?></span></p>
                                                <p class="mt-3" style="border-bottom:1px dashed"><strong>Cohort Number: </strong> <span class="ml-4"><?php echo $ch->cohortID; ?></span></p>




                                                <?php
                                                $aims = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $ch->cohortID . "'");
                                                foreach ($aims as $aim) {

                                                    $am = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $aim->aimID . "'", ARRAY_A)[0];
                                                    $ven = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $ch->cohortID . "' AND aimID = '" . $aim->aimID . "'", ARRAY_A)[0];
                                                    $cohortAimResults = $scdb->get_row("SELECT * FROM cohort_aims_results WHERE cohortID = '" . $ch->cohortID . "' AND aimID = '" . $aim->aimID . "' AND learnerID = '" . $cus['ID'] . "'");
                                                    $delPostcode = $scdb->get_results("SELECT * FROM venues WHERE ID = '" . $ven['deliveryPostcode'] . "'", ARRAY_A)[0];
                                                ?>
                                                    <div class="ilr_aim_bg mb-4">
                                                        <div class="col-12">
                                                            <p style="border-bottom:1px dashed">
                                                            <h3>Aim Details: </h3> <span class="ml-4"><?php echo $am['aimRef']; ?> - <?php echo $am['aimName']; ?></span></p>

                                                            <input type="hidden" name="LearnAimRef_<?php echo $aim->aimID; ?>" value="<?php echo $am['aimRef']; ?>">
                                                        </div>

                                                        <div class="col-12">
                                                            <strong>Was <?php echo $cus['firstName']; ?> enrolled on this on this Qual?</strong>
                                                            <select class="form-control" name="onqual_<?php echo $aim->aimID; ?>" id="onqual_<?php echo $aim->aimID; ?>">
                                                                <option value="">--- please select ---</option>
                                                                <option value="Y" selected>Yes</option>
                                                                <option value="N">No</option>
                                                            </select>
                                                            <script>
                                                                $("#onqual_<?php echo $aim->aimID; ?>").change(function() {
                                                                    if ($(this).val() == 'Y') {
                                                                        $("#qual_<?php echo $aim->aimID; ?>").removeClass('hidden');
                                                                    } else {
                                                                        $("#qual_<?php echo $aim->aimID; ?>").addClass('hidden');
                                                                    }
                                                                });
                                                            </script>
                                                        </div>
                                                        <div id="qual_<?php echo $aim->aimID; ?>">
                                                            <div class="col-12 mt-3">
                                                                <strong>Delivery Postcode: </strong>
                                                                <input type="text" class="form-control" name="deliveryPostcode_<?php echo $aim->aimID; ?>" value="<?php echo $delPostcode['postcode']; ?>" placeholder="Delivery Postcode...">
                                                            </div>
                                                            <div class="col-12 mt-3">
                                                                <strong>Start Date: </strong>
                                                                <input type="date" class="form-control" name="startDate_<?php echo $aim->aimID; ?>"
                                                                    value="<?php echo date('Y-m-d', $cohortAimResults->startDate); ?>"
                                                                    placeholder="Start Date...">
                                                            </div>

                                                            <div class="col-12 mt-3">
                                                                <strong>End Date: </strong>
                                                                <input type="date" class="form-control" name="endDate_<?php echo $aim->aimID; ?>"
                                                                    value="<?php echo date('Y-m-d', $cohortAimResults->endDate); ?>"
                                                                    placeholder="End Date...">
                                                            </div>


                                                            <div class="col-12 mt-3">
                                                                <strong>Aim Type: </strong>
                                                                <select class="form-control aimType" name="aimType_<?php echo $aim->aimID; ?>" id="aimType_<?php echo $aim->aimID; ?>" data-aim-id="<?php echo $aim->aimID; ?>">
                                                                    <option value="" selected>--- please select ---</option>
                                                                    <?php
                                                                    $statuses = $scdb->get_results("SELECT * FROM ilr_AimType ORDER BY code ASC");
                                                                    foreach ($statuses as $stat) {
                                                                    ?>
                                                                        <option value="<?php echo $stat->code; ?>" <?php echo $stat->code == $am['aimType'] ? "selected" : null; ?>><?php echo $stat->be_display; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>

                                                            <div class="col-12 mt-3">
                                                                <strong>Funding Model:</strong>
                                                                <select class="form-control" name="fundingModel_<?php echo $aim->aimID; ?>">
                                                                    <option value="" selected>--- please select ---</option>
                                                                    <?php
                                                                    $statuses = $scdb->get_results("SELECT * FROM ilr_FundModel ORDER BY code ASC");
                                                                    foreach ($statuses as $stat) {
                                                                    ?>
                                                                        <option value="<?php echo $stat->code; ?>" <?php echo $stat->code == $am['fundModel'] ? "selected" : null; ?>><?php echo $stat->be_display; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>

                                                            <div class="col-12 mt-3">
                                                                <strong>Programme Type:</strong>
                                                                <select class="form-control" name="programmeType_<?php echo $aim->aimID; ?>">
                                                                    <option value="" selected>--- please select ---</option>
                                                                    <?php
                                                                    $statuses = $scdb->get_results("SELECT * FROM ilr_ProgType ORDER BY code ASC");
                                                                    foreach ($statuses as $stat) {
                                                                    ?>
                                                                        <option value="<?php echo $stat->code; ?>" <?php echo $stat->code == $am['progType'] ? "selected" : null; ?>><?php echo $stat->be_display; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>

                                                            <div class="col-12 mt-3">
                                                                <strong>Full or Co Funded Indicator:</strong>
                                                                <select class="form-control" name="ffi_<?php echo $aim->aimID; ?>">
                                                                    <option value="" selected>--- please select ---</option>
                                                                    <?php
                                                                    $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_FFI ORDER BY code ASC");
                                                                    foreach ($statuses as $stat) {
                                                                    ?>
                                                                        <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == 1) { ?>selected<?php } ?>><?php echo $stat->be_display; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>

                                                            <?php
                                                            $course = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                                                            $sf = $scdb->get_results("SELECT * FROM course_cohorts WHERE ID = '" . $course['cohortID'] . "'", ARRAY_A)[0];
                                                            $sof = $scdb->get_results("SELECT * FROM funders WHERE ID = '" . $sf['sof'] . "'", ARRAY_A)[0];
                                                            ?>

                                                            <div class="col-12 mt-3">
                                                                <strong>Source of Funding:</strong>
                                                                <select class="form-control" name="sof_<?php echo $aim->aimID; ?>">
                                                                    <option value="" selected>--- please select ---</option>
                                                                    <?php
                                                                    $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF ORDER BY code ASC");
                                                                    foreach ($statuses as $stat) {
                                                                    ?>
                                                                        <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $sof['sofCode']) { ?>selected<?php } ?>><?php echo $stat->be_display; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>

                                                            <!-- DAM Codes Section -->
                                                            <div class="col-12 mt-3">
                                                                <!-- Aim DAM Codes -->
                                                                <p><strong>Aim DAM Codes</strong></p>
                                                                <div class="form-group row">
                                                                    <div class="col-sm-12">
                                                                        <?php
                                                                        // Fetch aim DAM codes (These come from aim_dam_codes table)
                                                                        $conditions = ['aimID' => $aim->aimID];
                                                                        $aimDamCodes = simpleResults('aim_dam_codes', $conditions);
                                                                        if (!$aimDamCodes) {
                                                                            $aimDamCodes = array();
                                                                        }

                                                                        // Store the count in the associative array
                                                                        $aimDamCodesCounts[$aim->aimID] = count($aimDamCodes);

                                                                        if (count($aimDamCodes) > 0) {
                                                                            $index = 0; // Start index for preloaded codes
                                                                            foreach ($aimDamCodes as $damCode) {
                                                                                $damCodeValue = $damCode->damCode;
                                                                                // Fetch the display text for this code
                                                                                $damDisplay = $scdb->get_var("SELECT be_display FROM ilr_LearnDelFAMType_DAM WHERE code = '$damCodeValue'");
                                                                        ?>
                                                                                <div class="dchoice">
                                                                                    <div class="row align-items-center mb-2">
                                                                                        <div class="col-sm-10">
                                                                                            <!-- Display the preloaded code -->
                                                                                            <input type="text" class="form-control" value="<?php echo $damCodeValue . ' - ' . $damDisplay; ?>" readonly>
                                                                                            <!-- Hidden input to include in form submission -->
                                                                                            <input type="hidden" name="dam_<?php echo $aim->aimID; ?>[<?php echo $index; ?>]" value="<?php echo $damCodeValue; ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                        <?php
                                                                                $index++;
                                                                            }
                                                                        } else {
                                                                            echo "<p>No Aim DAM Codes.</p>";
                                                                            $index = 0; // Start index at 0 if no preloaded codes
                                                                        }
                                                                        ?>
                                                                    </div>
                                                                </div>
                                                                <!-- Additional DAM Codes -->
                                                                <p><strong>Additional DAM Codes</strong></p>
                                                                <div class="form-group row">
                                                                    <div class="col-sm-12">
                                                                        <div id="dam_choices_<?php echo $aim->aimID; ?>">
                                                                            <?php


                                                                            //fetch additional DAM codes (from learner_aim_dam_codes)
                                                                            $conditions = [
                                                                                'learnerID' => $cus['ID'],
                                                                                'aimID' => $aim->aimID
                                                                            ];

                                                                            //fetch additional DAM codes (from learner_aim_dam_codes)
                                                                            $conditions = [
                                                                                'learnerID' => $cus['ID'],
                                                                                'aimID' => $aim->aimID
                                                                            ];

                                                                            //var_dump($conditions);

                                                                            $damCodes = simpleResults('learner_aim_dam_codes', $conditions);
                                                                            if (!$damCodes) {
                                                                                $damCodes = array();
                                                                            }

                                                                            //filter out entries with empty damCode
                                                                            $damCodes = array_filter($damCodes, function ($code) {
                                                                                return !empty($code->damCode);
                                                                            });

                                                                            //var_dump(count($damCodes));



                                                                            //calculate total codes
                                                                            $totalDamCodes = count($aimDamCodes) + count($damCodes);
                                                                            $maxDamCodes = 6;

                                                                            //debugging: Check total codes
                                                                            // echo 'Total DAM Codes: ' . $totalDamCodes . '<br>';
                                                                            // echo 'Max DAM Codes: ' . $maxDamCodes . '<br>';

                                                                            //ensure $index is set correctly
                                                                            if (!isset($index)) {
                                                                                $index = 0;
                                                                            }

                                                                            //display existing additional DAM codes
                                                                            if (count($damCodes) > 0) {
                                                                                $totalPreloadedDamCodes = count($damCodes);
                                                                                $currentPreloadedIndex = 0;
                                                                                foreach ($damCodes as $damCode) {
                                                                                    $damCodeValue = isset($damCode->damCode) ? $damCode->damCode : '';
                                                                                    // Only display if damCodeValue is not empty
                                                                                    if (!empty($damCodeValue)) {
                                                                            ?>
                                                                                        <div class="dchoice">
                                                                                            <div class="row align-items-center mb-2">
                                                                                                <div class="col-sm-10">
                                                                                                    <select class="form-control dam-select" name="dam_<?php echo $aim->aimID; ?>[<?php echo $index; ?>]" data-aim-id="<?php echo $aim->aimID; ?>" data-index="<?php echo $index; ?>">
                                                                                                        <option value="" selected>--- please select ---</option>
                                                                                                        <?php
                                                                                                        foreach ($damStatuses as $stat) {
                                                                                                            $selected = ($stat->code == $damCodeValue) ? 'selected' : '';
                                                                                                            echo '<option value="' . $stat->code . '" ' . $selected . '>' . $stat->code . ' - ' . $stat->be_display . '</option>';
                                                                                                        }
                                                                                                        ?>
                                                                                                    </select>
                                                                                                </div>

                                                                                                <div class="col-sm-2 text-center">
                                                                                                    <a href="#" class="dam-remove" data-aim-id="<?php echo $aim->aimID; ?>" data-index="<?php echo $index; ?>">
                                                                                                        <i class="fas fa-trash-alt fa-lg" style="color:red;"></i>
                                                                                                    </a>
                                                                                                </div>

                                                                                            </div>
                                                                                        </div>
                                                                                    <?php
                                                                                        $index++;
                                                                                        $currentPreloadedIndex++;
                                                                                    }
                                                                                }
                                                                            }
                                                                            // If total codes less than max, display an empty select for adding new codes
                                                                            if ($totalDamCodes < $maxDamCodes) {
                                                                                // Check if damStatuses have options
                                                                                if (count($damStatuses) > 0) {
                                                                                    ?>
                                                                                    <div class="dchoice">
                                                                                        <div class="row align-items-center mb-2">
                                                                                            <div class="col-sm-10">
                                                                                                <select class="form-control dam-select" name="dam_<?php echo $aim->aimID; ?>[<?php echo $index; ?>]" data-aim-id="<?php echo $aim->aimID; ?>" data-index="<?php echo $index; ?>">
                                                                                                    <option value="" selected>--- please select ---</option>
                                                                                                    <?php
                                                                                                    foreach ($damStatuses as $stat) {
                                                                                                        echo '<option value="' . $stat->code . '">' . $stat->code . ' - ' . $stat->be_display . '</option>';
                                                                                                    }
                                                                                                    ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                            <?php
                                                                                } else {
                                                                                    echo '<p>No DAM codes available to select.</p>';
                                                                                }
                                                                            } else {
                                                                                echo "<p>Maximum number of DAM codes reached.</p>";
                                                                            }

                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                </div>





                                                                <!-- LDM Codes Section -->
                                                                <div class="col-12 mt-3">
                                                                    <!-- Aim LDM Codes -->
                                                                    <p><strong>Aim LDM Codes</strong></p>
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <?php
                                                                            // Fetch aim LDM codes (from aim_ldm_codes)
                                                                            $conditions = ['aimID' => $aim->aimID];
                                                                            $aimLdmCodes = simpleResults('aim_ldm_codes', $conditions);
                                                                            if (!$aimLdmCodes) {
                                                                                $aimLdmCodes = array();
                                                                            }

                                                                            // Store the count in the associative array
                                                                            $aimLdmCodesCounts[$aim->aimID] = count($aimLdmCodes);


                                                                            if (count($aimLdmCodes) > 0) {
                                                                                $index = 0;
                                                                                foreach ($aimLdmCodes as $ldmCode) {
                                                                                    $ldmCodeValue = $ldmCode->ldmCode;
                                                                                    $ldmDisplay = $scdb->get_var("SELECT be_display FROM ilr_LearnDelFAMType_LDM WHERE code = '$ldmCodeValue'");
                                                                            ?>
                                                                                    <div class="dchoice">
                                                                                        <div class="row align-items-center mb-2">
                                                                                            <div class="col-sm-10">
                                                                                                <input type="text" class="form-control" value="<?php echo $ldmCodeValue . ' - ' . $ldmDisplay; ?>" readonly>
                                                                                                <input type="hidden" name="ldm_<?php echo $aim->aimID; ?>[<?php echo $index; ?>]" value="<?php echo $ldmCodeValue; ?>">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                            <?php
                                                                                    $index++;
                                                                                }
                                                                            } else {
                                                                                echo "<p>No Aim LDM Codes.</p>";
                                                                                $index = 0; // Start index at 0 if no preloaded codes
                                                                            }
                                                                            ?>

                                                                        </div>
                                                                    </div>

                                                                    <!-- Additional LDM Codes -->
                                                                    <p><strong>Additional LDM Codes</strong></p>
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <div id="ldm_choices_<?php echo $aim->aimID; ?>">
                                                                                <?php

                                                                                // Fetch additional LDM codes (from learner_aim_ldm_codes)
                                                                                $conditions = [
                                                                                    'learnerID' => $cus['ID'],
                                                                                    'aimID' => $aim->aimID
                                                                                ];
                                                                                // Fetch additional LDM codes (from learner_aim_ldm_codes)
                                                                                $conditions = [
                                                                                    'learnerID' => $cus['ID'],
                                                                                    'aimID' => $aim->aimID
                                                                                ];
                                                                                $ldmCodes = simpleResults('learner_aim_ldm_codes', $conditions);
                                                                                if (!$ldmCodes) {
                                                                                    $ldmCodes = array();
                                                                                }

                                                                                // Filter out entries with empty ldmCode
                                                                                $ldmCodes = array_filter($ldmCodes, function ($code) {
                                                                                    return !empty($code->ldmCode);
                                                                                });


                                                                                // Calculate total codes
                                                                                $totalLdmCodes = count($aimLdmCodes) + count($ldmCodes);
                                                                                $maxLdmCodes = 6;

                                                                                // Initialize index
                                                                                $index = 0;

                                                                                // Display existing additional LDM codes
                                                                                if (count($ldmCodes) > 0) {
                                                                                    $totalPreloadedLdmCodes = count($damCodes);
                                                                                    $currentPreloadedIndex = 0;
                                                                                    foreach ($ldmCodes as $ldmCode) {
                                                                                        $ldmCodeValue = isset($ldmCode->ldmCode) ? $ldmCode->ldmCode : '';
                                                                                        // Only display if ldmCodeValue is not empty
                                                                                        if (!empty($ldmCodeValue)) {
                                                                                ?>
                                                                                            <div class="dchoice">
                                                                                                <div class="row align-items-center mb-2">
                                                                                                    <div class="col-sm-10">
                                                                                                        <select class="form-control ldm-select" name="ldm_<?php echo $aim->aimID; ?>[<?php echo $index; ?>]" data-aim-id="<?php echo $aim->aimID; ?>" data-index="<?php echo $index; ?>">
                                                                                                            <option value="" selected>--- please select ---</option>
                                                                                                            <?php
                                                                                                            foreach ($ldmStatuses as $stat) {
                                                                                                                $selected = ($stat->code == $ldmCodeValue) ? 'selected' : '';
                                                                                                                echo '<option value="' . $stat->code . '" ' . $selected . '>' . $stat->code . ' - ' . $stat->be_display . '</option>';
                                                                                                            }
                                                                                                            ?>
                                                                                                        </select>
                                                                                                    </div>

                                                                                                    <div class="col-sm-2 text-center">
                                                                                                        <a href="#" class="ldm-remove" data-aim-id="<?php echo $aim->aimID; ?>" data-index="<?php echo $index; ?>"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a>
                                                                                                    </div>

                                                                                                </div>
                                                                                            </div>
                                                                                        <?php
                                                                                            $index++;
                                                                                            $currentPreloadedIndex++;
                                                                                        }
                                                                                    }
                                                                                }


                                                                                if ($totalLdmCodes < $maxLdmCodes) {
                                                                                    // Check if ldmStatuses have options
                                                                                    if (count($ldmStatuses) > 0) {
                                                                                        ?>
                                                                                        <div class="dchoice">
                                                                                            <div class="row align-items-center mb-2">
                                                                                                <div class="col-sm-10">
                                                                                                    <select class="form-control ldm-select" name="ldm_<?php echo $aim->aimID; ?>[<?php echo $index; ?>]" data-aim-id="<?php echo $aim->aimID; ?>" data-index="<?php echo $index; ?>">
                                                                                                        <option value="" selected>--- please select ---</option>
                                                                                                        <?php
                                                                                                        foreach ($ldmStatuses as $stat) {
                                                                                                            echo '<option value="' . $stat->code . '">' . $stat->code . ' - ' . $stat->be_display . '</option>';
                                                                                                        }
                                                                                                        ?>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                <?php
                                                                                    } else {
                                                                                        echo '<p>No LDM codes available to select.</p>';
                                                                                    }
                                                                                } else {
                                                                                    echo "<p>Maximum number of LDM codes reached.</p>";
                                                                                }
                                                                                ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>


                                                                <?php
                                                                if ($am['apmFields'] == "Y") {
                                                                ?>
                                                                    <div><strong>Aim Provider Monitoring Fields:</strong></div>
                                                                    <div id="apmFieldContainer" class="col-6">
                                                                        <hr class="my-0">
                                                                        <div class="row my-2">
                                                                            <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                                <strong>A</strong>
                                                                            </div>
                                                                            <div class="col-sm-10">
                                                                                <input type="text" class="form-control" name="apmA_<?php echo $aim->aimID; ?>" placeholder="Value...">
                                                                            </div>
                                                                        </div>
                                                                        <hr class="my-0">
                                                                        <div class="row my-2">
                                                                            <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                                <strong>B</strong>
                                                                            </div>
                                                                            <div class="col-sm-10">
                                                                                <input type="text" class="form-control" name="apmB_<?php echo $aim->aimID; ?>" placeholder="Value...">
                                                                            </div>
                                                                        </div>
                                                                        <hr class="my-0">
                                                                        <div class="row my-2">
                                                                            <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                                <strong>C</strong>
                                                                            </div>
                                                                            <div class="col-sm-10">
                                                                                <input type="text" class="form-control" name="apmC_<?php echo $aim->aimID; ?>" placeholder="Value...">
                                                                            </div>
                                                                        </div>
                                                                        <hr class="my-0">
                                                                        <div class="row my-2">
                                                                            <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                                <strong>D</strong>
                                                                            </div>
                                                                            <div class="col-sm-10">
                                                                                <input type="text" class="form-control" name="apmD_<?php echo $aim->aimID; ?>" placeholder="Value...">
                                                                            </div>
                                                                        </div>
                                                                        <hr class="my-2">
                                                                    </div>
                                                                <?php
                                                                }
                                                                ?>

                                                                <?php
                                                                $aimRes = $scdb->get_results("SELECT * FROM cohort_aims_results WHERE learnerID = '" . $cus['ID'] . "' AND cohortID = '" . $course['cohortID'] . "' AND aimID = '" . $aim->aimID . "'", ARRAY_A)[0];
                                                                $currentAimType = $scdb->get_var("SELECT aimType FROM our_aims WHERE ID = '" . $aim->aimID . "'");



                                                                //debugging statements
                                                                // echo '<pre>';
                                                                // echo 'Aim Result: ';
                                                                // var_dump($aimRes);
                                                                // echo 'Current Aim Type: ';
                                                                // var_dump($currentAimType);
                                                                // echo '</pre>';
                                                                ?>




                                                                <div class="col-12 mt-3">
                                                                    <strong>Completion Status:</strong>
                                                                    <select class="form-control completionStatus" name="completionStatus_<?php echo $aim->aimID; ?>" id="cs_<?php echo $aim->aimID; ?>" data-aim-id="<?php echo $aim->aimID; ?>" data-aim-type="<?php echo $currentAimType; ?>">
                                                                        <option value="" selected>--- please select ---</option>
                                                                        <?php
                                                                        $statuses = $scdb->get_results("SELECT * FROM ilr_CompStatus ORDER BY code ASC");
                                                                        foreach ($statuses as $stat) {
                                                                            $selected = ($stat->code == $aimRes['compStatus']) ? 'selected' : '';
                                                                        ?>
                                                                            <option value="<?php echo $stat->code; ?>" <?php echo $selected; ?>>
                                                                                <?php echo $stat->be_display; ?>
                                                                            </option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>




                                                                <div id="csWithdrawn_<?php echo $aim->aimID; ?>" class="hidden">
                                                                    <div class="col-12 mt-3">
                                                                        <strong>Withdrawal Reason:</strong>
                                                                        <select class="form-control" name="withdrawalReason_<?php echo $aim->aimID; ?>">
                                                                            <option value="" selected>--- please select ---</option>
                                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_WithdrawReason ORDER BY code ASC");
                                                                            foreach ($statuses as $stat) { ?>
                                                                                <option value="<?php echo $stat->code; ?>" <?php if ($stat->code ==  $cohortAimResults->withdrawalReason) { ?> selected <?php } ?>><?php echo $stat->be_display; ?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                        <input type="hidden" name="dateWithdrawn_<?php echo $aim->aimID; ?>">
                                                                    </div>
                                                                    <div class="col-12 mt-3">
                                                                        <strong>Withdrawal Date:</strong>
                                                                        <input type="date" class="form-control" name="dateWithdrawn_<?php echo $aim->aimID; ?>"
                                                                            value="<?php echo isset($cohortAimResults->dateWithdrawn) ? $cohortAimResults->dateWithdrawn : ''; ?>">
                                                                    </div>
                                                                </div>




                                                                <!-- Outcome select and Date Achieved input -->
                                                                <div id="outcomeContainer_<?php echo $aim->aimID; ?>" class="hidden">
                                                                    <div class="col-12 mt-3">
                                                                        <strong>Outcome:</strong>
                                                                        <select class="form-control outcome" name="outcome_full_<?php echo $aim->aimID; ?>" id="outcome_<?php echo $aim->aimID; ?>">
                                                                            <option value="" selected>--- please select ---</option>
                                                                            <?php
                                                                            $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                                            foreach ($statuses as $stat) {
                                                                            ?>
                                                                                <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $aimRes['outcome']) { ?>selected<?php } ?>>
                                                                                    <?php echo $stat->be_display; ?>
                                                                                </option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-12 mt-3 dateAcheived" id="dateAcheived_<?php echo $aim->aimID; ?>">
                                                                        <strong>Date Achieved:</strong>
                                                                        <input type="date" class="form-control" name="dateAcheived_<?php echo $aim->aimID; ?>" value="<?php echo isset($cohortAimResults->dateAcheived) ? $cohortAimResults->dateAcheived : ''; ?>">

                                                                    </div>
                                                                    <div class="col-12 mt-3 hidden" id="achDate_<?php echo $aim->aimID; ?>">
                                                                        <strong>Achieved date:</strong>
                                                                        <input type="date" class="form-control" name="achDate_<?php echo $aim->aimID; ?>"
                                                                            value="<?php echo isset($cohortAimResults->achDate) ? $cohortAimResults->achDate : ''; ?>">
                                                                    </div>
                                                                </div>



                                                                <div id="csAcheivedSlim_<?php echo $aim->aimID; ?>" class="<?php if ($currentAimType != 1 || $aimRes['compStatus'] != 1) { ?>hidden<?php } ?>">
                                                                    <div class="col-12 mt-3">
                                                                        <strong>Outcome</strong>
                                                                        <select class="form-control" name="outcome_slim_<?php echo $aim->aimID ?>">
                                                                            <option value="" selected>--- please select ---</option>
                                                                            <?php
                                                                            $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                                            foreach ($statuses as $stat) {
                                                                                //only show option 8 if currentAimType == 1
                                                                                if ($stat->code == 8) {
                                                                            ?>
                                                                                    <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $aimRes['outcome']) { ?>selected<?php } ?>>
                                                                                        <?php echo $stat->be_display; ?>
                                                                                    </option>
                                                                            <?php
                                                                                }
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </div>
                                                                </div>




                                                            </div>
                                                        </div>
                                                <?php
                                                }
                                            }
                                                ?>

                                                <button type="submit" class="btn btn-success btn-lg mt-4" value="addILR" name="addILR">Add to ILR</button>
                                                    </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                </form>
            </div>
        </div>


        <script>

        </script>







        <style>
            .hidden {
                display: none;
            }
        </style>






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
        $(function() {
            // For select 2
            $(".select2").select2();
            $('.dropify').dropify();

        });
    </script>
    <script>
        $(function() {
            $('#example').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>

    <script>
        //passing jQuery as $: By passing jQuery as $, you ensure that $ refers to jQuery within this scope, even if $ is used by other libraries elsewhere.
        //just to help someone understand whats happening here. 
        (function($) {
            $(document).ready(function() {
                function updateDisplay(aimID) {
                    var completionStatus = $("#cs_" + aimID).val();
                    var aimType = $("#aimType_" + aimID).val();
                    var outcome = $("#outcome_" + aimID).val();

                    // Hide all conditional elements first
                    $("#csAcheivedSlim_" + aimID).addClass('hidden');
                    $("#outcomeContainer_" + aimID).addClass('hidden');
                    $("#dateAcheived_" + aimID).addClass('hidden');
                    $("#achDate_" + aimID).addClass('hidden');
                    $("#csWithdrawn_" + aimID).addClass('hidden');

                    if (completionStatus == "1") {
                        if (aimType == "1") {
                            // Rule 1a: Show slimmed down outcome
                            $("#csAcheivedSlim_" + aimID).removeClass('hidden');
                        }
                    } else if (completionStatus == "2") {
                        // Rule 2: Show full outcome container
                        $("#outcomeContainer_" + aimID).removeClass('hidden');

                        // Special case: aimType = 1, completionStatus = 2, outcome = 1
                        if (aimType == "1" && outcome == "1") {
                            $("#dateAcheived_" + aimID).addClass('hidden');
                            $("#achDate_" + aimID).removeClass('hidden');
                        } else {
                            $("#dateAcheived_" + aimID).removeClass('hidden');
                            $("#achDate_" + aimID).addClass('hidden');
                        }
                    } else if (completionStatus == "3") {
                        // Rule 3: Show withdrawal reason and date
                        $("#csWithdrawn_" + aimID).removeClass('hidden');
                    }
                }

                // Initial setup for all aims
                $('.completionStatus').each(function() {
                    var aimID = $(this).data('aim-id');
                    updateDisplay(aimID);
                });

                // Event handlers
                $(document).on('change', '.completionStatus', function() {
                    var aimID = $(this).data('aim-id');
                    updateDisplay(aimID);
                });

                $(document).on('change', '.aimType', function() {
                    var aimID = $(this).data('aim-id');
                    updateDisplay(aimID);
                });

                $(document).on('change', '.outcome', function() {
                    var aimID = $(this).closest('select').attr('id').replace('outcome_', '');
                    updateDisplay(aimID);
                });
            });
        })(jQuery);


        (function($) {
            $(document).ready(function() {
                //pass all the statuses and counts to javascript
                var damStatuses = <?php echo json_encode($damStatuses); ?>;
                var ldmStatuses = <?php echo json_encode($ldmStatuses); ?>;
                var preloadedDamCodesCounts = <?php echo json_encode($aimDamCodesCounts); ?>;
                var preloadedLdmCodesCounts = <?php echo json_encode($aimLdmCodesCounts); ?>;

                //this function handles the change event for dam selects based on aimID
                function handleDamSelectChange(aimID) {
                    var damChoices = $("#dam_choices_" + aimID);
                    var selects = damChoices.find('.dam-select');
                    var maxDamCodes = 6; //total limit including aim codes

                    //get the number of aim dam codes for this aimID
                    var aimDamCodesCount = parseInt(preloadedDamCodesCounts[aimID]) || 0;

                    //remove empty selects beyond the last non-empty select
                    var lastNonEmptyIndex = -1;
                    selects.each(function(index) {
                        if ($(this).val()) {
                            lastNonEmptyIndex = index;
                        }
                    });
                    selects.each(function(index) {
                        if (lastNonEmptyIndex !== -1 && index > lastNonEmptyIndex) {
                            $(this).closest('.dchoice').remove();
                        }
                    });

                    //recalculate selects after removing empty ones
                    selects = damChoices.find('.dam-select');
                    var totalSelects = selects.length;
                    var totalDamCodes = totalSelects + aimDamCodesCount;
                    var lastSelect = selects.last();

                    //do not add more selects if the total exceeds maxDamCodes
                    if (totalDamCodes >= maxDamCodes) {
                        return;
                    }
                    //add a new select if the last select is not empty
                    if (lastSelect.val()) {
                        var newIndex = aimDamCodesCount + totalSelects; //adjusted index
                        var optionsHtml = '<option value="" selected>--- please select ---</option>';
                        for (var i = 0; i < damStatuses.length; i++) {
                            optionsHtml += '<option value="' + damStatuses[i].code + '">' + damStatuses[i].code + ' - ' + damStatuses[i].be_display + '</option>';
                        }

                        var newSelectHtml = '<div class="dchoice">' +
                            '<div class="row align-items-center mb-2">' +
                            '<div class="col-sm-10">' +
                            '<select class="form-control dam-select" name="dam_' + aimID + '[' + newIndex + ']" ' +
                            'data-aim-id="' + aimID + '" data-index="' + newIndex + '">' + optionsHtml + '</select>' +
                            '</div>' +
                            '<div class="col-sm-2 text-center">' +
                            '<a href="#" class="dam-remove" data-aim-id="' + aimID + '" data-index="' + newIndex + '">' +
                            '<i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a>' +
                            '</div>' +
                            '</div>' +
                            '</div>';

                        damChoices.append(newSelectHtml);
                    }

                    updateDamDeleteButtons(aimID);
                }

                //this function updates the visibility of dam delete buttons based on the number of selects
                function updateDamDeleteButtons(aimID) {
                    var damChoices = $("#dam_choices_" + aimID);
                    var selects = damChoices.find('.dam-select');

                    //hide all delete buttons if there's only one select
                    if (selects.length <= 1) {
                        damChoices.find('.dam-remove').hide();
                    } else {
                        //show all delete buttons if there are multiple selects
                        damChoices.find('.dam-remove').show();
                    }
                }

                //this function handles the change event for ldm selects based on aimID
                function handleLdmSelectChange(aimID) {
                    var ldmChoices = $("#ldm_choices_" + aimID);
                    var selects = ldmChoices.find('.ldm-select');
                    var maxLdmCodes = 6; //total limit including aim codes

                    //get the number of aim ldm codes for this aimID
                    var aimLdmCodesCount = parseInt(preloadedLdmCodesCounts[aimID]) || 0;

                    //remove empty selects beyond the last non-empty select
                    var lastNonEmptyIndex = -1;
                    selects.each(function(index) {
                        if ($(this).val()) {
                            lastNonEmptyIndex = index;
                        }
                    });
                    selects.each(function(index) {
                        if (lastNonEmptyIndex !== -1 && index > lastNonEmptyIndex) {
                            $(this).closest('.dchoice').remove();
                        }
                    });

                    //recalculate selects after removing empty ones
                    selects = ldmChoices.find('.ldm-select');
                    var totalSelects = selects.length;
                    var totalLdmCodes = totalSelects + aimLdmCodesCount;
                    var lastSelect = selects.last();

                    //do not add more selects if the total exceeds maxLdmCodes
                    if (totalLdmCodes >= maxLdmCodes) {
                        return;
                    }

                    //add a new select if the last select is not empty
                    if (lastSelect.val()) {
                        var newIndex = aimLdmCodesCount + totalSelects; //adjusted index
                        var optionsHtml = '<option value="" selected>--- please select ---</option>';
                        for (var i = 0; i < ldmStatuses.length; i++) {
                            optionsHtml += '<option value="' + ldmStatuses[i].code + '">' + ldmStatuses[i].code + ' - ' + ldmStatuses[i].be_display + '</option>';
                        }

                        var newSelectHtml = '<div class="dchoice">' +
                            '<div class="row align-items-center mb-2">' +
                            '<div class="col-sm-10">' +
                            '<select class="form-control ldm-select" name="ldm_' + aimID + '[' + newIndex + ']" ' +
                            'data-aim-id="' + aimID + '" data-index="' + newIndex + '">' + optionsHtml + '</select>' +
                            '</div>' +
                            '<div class="col-sm-2 text-center">' +
                            '<a href="#" class="ldm-remove" data-aim-id="' + aimID + '" data-index="' + newIndex + '">' +
                            '<i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a>' +
                            '</div>' +
                            '</div>' +
                            '</div>';

                        ldmChoices.append(newSelectHtml);
                    }

                    updateLdmDeleteButtons(aimID);
                }

                //this function updates the visibility of ldm delete buttons based on the number of selects
                function updateLdmDeleteButtons(aimID) {
                    var ldmChoices = $("#ldm_choices_" + aimID);
                    var selects = ldmChoices.find('.ldm-select');

                    //hide all delete buttons if there's only one select
                    if (selects.length <= 1) {
                        ldmChoices.find('.ldm-remove').hide();
                    } else {
                        //show all delete buttons if there are multiple selects
                        ldmChoices.find('.ldm-remove').show();
                    }
                }

                //initialize the selects for each aim
                var aimIDs = [];
                //collect aimIDs from preloaded dam and ldm counts
                Object.keys(preloadedDamCodesCounts).forEach(function(aimID) {
                    if (aimIDs.indexOf(aimID) === -1) {
                        aimIDs.push(aimID);
                    }
                });
                Object.keys(preloadedLdmCodesCounts).forEach(function(aimID) {
                    if (aimIDs.indexOf(aimID) === -1) {
                        aimIDs.push(aimID);
                    }
                });

                //initialize select handling and delete button updates for each aimID
                aimIDs.forEach(function(aimID) {
                    handleDamSelectChange(aimID);
                    handleLdmSelectChange(aimID);
                    updateDamDeleteButtons(aimID);
                    updateLdmDeleteButtons(aimID);
                });

                //bind change event to dam-select elements
                $(document).on('change', '.dam-select', function() {
                    var aimID = $(this).data('aim-id');
                    handleDamSelectChange(aimID);
                });

                //bind click event to dam-remove elements
                $(document).on('click', '.dam-remove', function(e) {
                    e.preventDefault();
                    $(this).closest('.dchoice').remove();

                    var aimID = $(this).data('aim-id');
                    var damChoices = $("#dam_choices_" + aimID);
                    var selects = damChoices.find('.dam-select');
                    var aimDamCodesCount = parseInt(preloadedDamCodesCounts[aimID]) || 0;

                    //renumber the remaining selects after removal
                    selects.each(function(i) {
                        var newIndex = aimDamCodesCount + i;
                        $(this).attr('name', 'dam_' + aimID + '[' + newIndex + ']');
                        $(this).data('index', newIndex);
                    });

                    //adjust the selects and update delete buttons
                    handleDamSelectChange(aimID);
                    updateDamDeleteButtons(aimID);
                });

                //bind change event to ldm-select elements
                $(document).on('change', '.ldm-select', function() {
                    var aimID = $(this).data('aim-id');
                    handleLdmSelectChange(aimID);
                });

                //bind click event to ldm-remove elements
                $(document).on('click', '.ldm-remove', function(e) {
                    e.preventDefault();
                    $(this).closest('.dchoice').remove();

                    var aimID = $(this).data('aim-id');
                    var ldmChoices = $("#ldm_choices_" + aimID);
                    var selects = ldmChoices.find('.ldm-select');
                    var aimLdmCodesCount = parseInt(preloadedLdmCodesCounts[aimID]) || 0;

                    //renumber the remaining selects after removal
                    selects.each(function(i) {
                        var newIndex = aimLdmCodesCount + i;
                        $(this).attr('name', 'ldm_' + aimID + '[' + newIndex + ']');
                        $(this).data('index', newIndex);
                    });

                    //adjust the selects and update delete buttons
                    handleLdmSelectChange(aimID);
                    updateLdmDeleteButtons(aimID);
                });
            });
        })(jQuery);
    </script>


</body>

</html>