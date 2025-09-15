<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$onILRID = isset($_GET['id']) ? $_GET['id'] : 0;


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



$conditions =
    [
        'ID' => $onILRID
    ];

$onILRRecord = simpleRow('on_ilr', $conditions);

$s = getStatus($onILRRecord->learnerID);
$cus = getCustomer($onILRRecord->learnerID);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateILR'] == 'updateILR') {

    //var_dump($_POST);
    $conditions =
        [
            'ID' => $onILRID
        ];

    $deleted = simpleDelete('on_ilr', $conditions);

    $conditions =
        [
            'onIlrID' => $onILRID
        ];

    $deleted = simpleDelete('on_ilr', $conditions);
    $deleted = simpleDelete('on_ilr_aims', $conditions);
    $deleted = simpleDelete('on_ilr_dam', $conditions);
    $deleted = simpleDelete('on_ilr_ldm', $conditions);
    $deleted = simpleDelete('on_ilr_learningDeliveryFAM', $conditions);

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


    $inserted = $scdb->insert(
        'on_ilr',
        [
            'learnerID' => $cus['ID'],
            'picsID' => $picsID,
            'uln' => $_POST['uln'],
            'familyName' => $cus['lastName'],
            'givenName' => $cus['firstName'],
            'dob' => $cus['dob'],
            'ethnicity' => $_POST['ethnicity'],
            'gender' => $_POST['gender'],
            'priorAttainment' => $_POST['priorAttainment'],
            'lldd' => $_POST['lldd'],
            'postcodePrior' => $_POST['postcodePrior'],
            'postcode' => $_POST['postcode'],
            'AddLine1' => $_POST['AddLine1'],
            'employmentStatus' => $employmentStatus,
            'lengthEmployment' => $lengthEmployment,
            'employmentIntensityIndicator' => $employmentIntensityIndicator,
            'lengthUnemployment' => $lengthUnemployment,
            'benefitsStatusIndicator' => $benefitsStatusIndicator
        ]
    );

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
            $dateWithdrawn = '';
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

            // Debug logging to check values
            // logToLukesLog("Processing aim " . $aim->aimID, [
            //     'completionStatus' => $completionStatus,
            //     'aimType' => $_POST['aimType_' . $aim->aimID],
            //     'outcome' => $outcome,
            //     'AchDate' => $AchDate,
            //     'LearnActEndDate' => $LearnActEndDate,
            //     'dateAcheived' => $dateAcheived,
            //     'dateWithdrawn' => $dateWithdrawn,
            // ]);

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
                        'dateAcheived' => $AchDate,
                        'learnActEndDate' => strtotime($dateAcheived),
                        'withdrawalReason' => $withdrawalReason,
                        'startDate' => strtotime($startDate),
                        'endDate' => strtotime($endDate),
                        'dateWithdrawn' => $dateWithdrawn
                    ]);
                } else {
                    $updated = $scdb->query("UPDATE cohort_aims_results SET 
                     compStatus = '" . $completionStatus . "',
                      outcome = '" . $outcome . "',
                       dateAcheived = '" . $AchDate . "',
                       withdrawalReason = '" . $withdrawalReason . "',
                       dateWithdrawn = '" . $dateWithdrawn . "',
                       startDate = '" . strtotime($startDate) . "',
                       learnActEndDate = '" . strtotime($dateAcheived) . "',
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
                        'AchDate' => $AchDate,
                        'ffi' => $ffi,
                        'sof' => $sof,
                        'completionStatus' => $completionStatus,
                        'outcome' => $outcome,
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
                if ($dam != "") {
                    foreach ($_POST['dam_' . $aim->aimID] as $dam) {
                        $scdb->insert(
                            'on_ilr_dam',
                            [
                                'onIlrID' => $oiID,
                                'ilrAimID' => $oiaID,
                                'damCode' => $dam
                            ]
                        );
                        $scdb->insert(
                            'on_ilr_learningDeliveryFAM',
                            [
                                'onIlrID' => $oiID,
                                'ilrAimID' => $oiaID,
                                'famType' => 'DAM',
                                'famCode' => $dam
                            ]
                        );
                    }
                }
                if ($ldm != "") {
                    foreach ($_POST['ldm_' . $aim->aimID] as $ldm) {
                        $scdb->insert(
                            'on_ilr_ldm',
                            [
                                'onIlrID' => $oiID,
                                'ilrAimID' => $oiaID,
                                'ldmCode' => $ldm
                            ]
                        );
                        $scdb->insert(
                            'on_ilr_learningDeliveryFAM',
                            [
                                'onIlrID' => $oiID,
                                'ilrAimID' => $oiaID,
                                'famType' => 'LDM',
                                'famCode' => $ldm
                            ]
                        );
                    }
                }
                $j++;
            }
            $i++;
        }
    }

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
    <script>
        $(document).ready(function() {
            $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
                localStorage.setItem('activeTab', $(e.target).attr('href'));
            });
            var activeTab = localStorage.getItem('activeTab');
            if (activeTab) {
                $('#myTab a[href="' + activeTab + '"]').tab('show');
            }
        });
    </script>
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
                                            <p class="mt-3 mb-3 text-info">All the below learner details can be edited from the learner view <a href="get-learner.php?id=<?php echo $cus['ID']; ?>"><u>here</u></a>.</p>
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
                                                $lcat = $scdb->get_results("SELECT * FROM ilr_LDDCat WHERE code = '" . $hp->healthProblemID . "'", ARRAY_A)[0];
                                            ?>
                                                <p class="mt-3" style="border-bottom:1px dashed"><strong>Health Problem (<?php echo $i; ?>): </strong> <span class="ml-4"><?php echo $lcat['be_display']; ?> <?php if ($hp->isPrimary == 1) {
                                                                                                                                                                                                                    echo " (Primary)";
                                                                                                                                                                                                                } ?></span></p>
                                            <?php
                                                $i++;
                                            }
                                            ?>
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
                                            <?php
                                            } else if ($emp['employmentCode'] == 11 || $emp['employmentCode'] == 12) {
                                                $unemployed = $scdb->get_results("SELECT * FROM onboarding_unemployed WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                                                $unempLength = $scdb->get_results("SELECT * FROM ilr_ESMType_LOU WHERE code = '" . $unemployed['unemploymentLength'] . "'", ARRAY_A)[0];
                                                $bsi = $scdb->get_results("SELECT * FROM ilr_ESMType_BSI WHERE code = '" . $unemployed['benefits'] . "'", ARRAY_A)[0];
                                            ?>
                                                <p class="mt-3" style="border-bottom:1px dashed"><strong>Length of Unemployment: </strong> <span class="ml-4"><?php echo $unempLength['be_display']; ?></span></p>
                                                <input name="lengthUnemployment" type="hidden" value="<?php echo $unemployed['unemploymentLength']; ?>">
                                                <p class="mt-3" style="border-bottom:1px dashed"><strong>Benefit Status Indicator: </strong> <span class="ml-4"><?php echo $bsi['be_display']; ?></span></p>
                                                <input type="hidden" name="benefitsStatusIndicator" value="<?php echo $unemployed['benefits']; ?>">
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="card-title section_title">Learning Delivery</h4>
                                            <?php
                                            $aims = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '" . $onILRID . "';");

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



                                            foreach ($aims as $aim) {



                                                $aimDetails = $scdb->get_row("SELECT * FROM our_aims WHERE aimRef = '" . $aim->LearnAimRef . "';");
                                                $cohortAimResults = $scdb->get_row("SELECT * FROM cohort_aims_results WHERE aimID = '" . $aimDetails->ID . "' AND learnerID = '" . $cus['ID'] . "'");


                                                //var_dump($aim);
                                                //var_dump($aimDetails->ID);
                                                //var_dump($aimDetails);
                                            ?>
                                                <div class="ilr_aim_bg mb-4">
                                                    <div class="col-12">

                                                        <p style="border-bottom:1px dashed"><strong>Aim Details: </strong> <span class="ml-4"><?php echo $aim->LearnAimRef; ?> - <?php echo $aimDetails->aimName; ?></span></p>
                                                        <input type="hidden" name="LearnAimRef_<?php echo $aimDetails->ID; ?>" value="<?php echo $aim->LearnAimRef; ?>">
                                                    </div>

                                                    <div class="col-12">
                                                        <strong>Was <?php echo $cus['firstName']; ?> enrolled on this on this Qual?</strong>
                                                        <select class="form-control" name="onqual_<?php echo $aimDetails->ID; ?>" id="onqual_<?php echo $aimDetails->ID; ?>">
                                                            <option value="">--- please select ---</option>
                                                            <option value="Y" selected>Yes</option>
                                                            <option value="N">No</option>
                                                        </select>
                                                        <script>
                                                            $("#onqual_<?php echo $aimDetails->ID; ?>").change(function() {
                                                                if ($(this).val() == 'Y') {
                                                                    $("#qual_<?php echo $aimDetails->ID; ?>").removeClass('hidden');
                                                                } else {
                                                                    $("#qual_<?php echo $aimDetails->ID; ?>").addClass('hidden');
                                                                }
                                                            });
                                                        </script>
                                                    </div>
                                                    <div id="qual_<?php echo $aimDetails->ID; ?>">
                                                        <div class="col-12 mt-3">
                                                            <strong>Delivery Postcode: </strong>
                                                            <input type="text" class="form-control" name="deliveryPostcode_<?php echo $aimDetails->ID; ?>" value="<?php echo $aim->deliveryPostcode; ?>" placeholder="Delivery Postcode...">
                                                        </div>

                                                        <div class="col-12 mt-3">
                                                            <strong>Start Date: </strong>
                                                            <input type="date" class="form-control" name="startDate_<?php echo $aimDetails->ID; ?>"
                                                                value="<?php echo $aim->startDate; ?>"
                                                                placeholder="Start Date...">
                                                        </div>

                                                        <div class="col-12 mt-3">
                                                            <strong>End Date: </strong>
                                                            <input type="date" class="form-control" name="endDate_<?php echo $aimDetails->ID; ?>"
                                                                value="<?php echo $aim->endDate; ?>"
                                                                placeholder="End Date...">
                                                        </div>
                                                        <div class="col-12 mt-3">
                                                            <strong>Aim Type: </strong>
                                                            <select class="form-control aimType" name="aimType_<?php echo $aimDetails->ID; ?>" id="aimType_<?php echo $aimDetails->ID; ?>" data-aim-id="<?php echo $aimDetails->ID; ?>">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM ilr_AimType ORDER BY code ASC");
                                                                foreach ($statuses as $stat) {
                                                                ?>
                                                                    <option value="<?php echo $stat->code; ?>" <?php echo $stat->code == $aim->aimType ? "selected" : null; ?>><?php echo $stat->be_display; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-12 mt-3">
                                                            <strong>Funding Model:</strong>
                                                            <select class="form-control" name="fundingModel_<?php echo $aimDetails->ID; ?>">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM ilr_FundModel ORDER BY code ASC");
                                                                foreach ($statuses as $stat) {
                                                                ?>
                                                                    <option value="<?php echo $stat->code; ?>" <?php echo $stat->code == $aim->fundingModel ? "selected" : null; ?>><?php echo $stat->be_display; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-12 mt-3">
                                                            <strong>Programme Type:</strong>
                                                            <select class="form-control" name="programmeType_<?php echo $aimDetails->ID; ?>">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM ilr_ProgType ORDER BY code ASC");
                                                                foreach ($statuses as $stat) {
                                                                ?>
                                                                    <option value="<?php echo $stat->code; ?>" <?php echo $stat->code == $aim->programmeType ? "selected" : null; ?>><?php echo $stat->be_display; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-12 mt-3">
                                                            <strong>Full or Co Funded Indicator:</strong>
                                                            <select class="form-control" name="ffi_<?php echo $aimDetails->ID; ?>">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_FFI ORDER BY code ASC");
                                                                foreach ($statuses as $stat) {
                                                                ?>
                                                                    <option value="<?php echo $stat->code; ?>" <?php echo $stat->code == $aim->ffi ? "selected" : null; ?>><?php echo $stat->be_display; ?></option>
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
                                                            <select class="form-control" name="sof_<?php echo $aimDetails->ID; ?>">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF ORDER BY code ASC");
                                                                foreach ($statuses as $stat) {
                                                                ?>
                                                                    <option value="<?php echo $stat->code; ?>" <?php echo $stat->code == $aim->sof ? "selected" : null; ?>><?php echo $stat->be_display; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>



                                                        <div class="col-12 mt-3">
                                                            <p><strong>Additional DAM Codes</strong></p>

                                                            <div class="form-group row">
                                                                <div class="col-sm-7">
                                                                    <div id="dam_choices_<?php echo $aimDetails->ID; ?>">
                                                                        <?php
                                                                        $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_DAM ORDER BY code ASC");

                                                                        $conditions =
                                                                            [
                                                                                'ilrAimID' => $aim->ID
                                                                            ];
                                                                        $damCodes = simpleResults('on_ilr_dam', $conditions);


                                                                        foreach ($damCodes as $key => $damCode) {
                                                                        ?>
                                                                            <div class="dchoice">
                                                                                <div class="row align-items-center mb-2">
                                                                                    <div class="col-sm-10">
                                                                                        <select class="form-control" name="dam_<?php echo $aimDetails->ID; ?>[<?php echo $key + 1; ?>]">
                                                                                            <option value="" selected>--- please select ---</option>
                                                                                            <?php
                                                                                            foreach ($statuses as $stat) {
                                                                                            ?>
                                                                                                <option value="<?php echo $stat->code; ?>" <?php echo $stat->code == $damCode->damCode ? "selected" : null; ?>><?php echo $stat->code . ' - ' . $stat->be_display; ?></option>
                                                                                            <?php
                                                                                            }
                                                                                            ?>
                                                                                        </select>
                                                                                    </div>
                                                                                    <?php
                                                                                    if ($key != 0) {
                                                                                    ?>
                                                                                        <div class="col-sm-2 text-center">
                                                                                            <a href="#repeater_<?php echo $aimDetails->ID; ?>" id="dam_remove_<?php echo $aimDetails->ID; ?>"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a>
                                                                                        </div>
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                </div>
                                                                            </div>
                                                                        <?php
                                                                        }

                                                                        if (count($damCodes) == 0) {
                                                                        ?>
                                                                            <div class="row align-items-center mb-2">
                                                                                <div class="col-sm-10">
                                                                                    <select class="form-control" name="dam_<?php echo $aimDetails->ID; ?>[0]">
                                                                                        <option value="" selected>--- please select ---</option>
                                                                                        <?php
                                                                                        foreach ($statuses as $stat) {
                                                                                        ?>
                                                                                            <option value="<?php echo $stat->code; ?>"><?php echo $stat->code . ' - ' . $stat->be_display; ?></option>
                                                                                        <?php
                                                                                        }
                                                                                        ?>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </div>
                                                                </div>

                                                                <div class="col-sm-5 d-flex justify-content-end">
                                                                    <a href="#dam_repeater_<?php echo $aimDetails->ID; ?>" style="height: fit-content;" id="dam_add_<?php echo $aimDetails->ID; ?>"><button type="button" class="btn btn-success btn-md waves-effect waves-light">Add Another DAM</button></a>
                                                                </div>
                                                            </div>

                                                        </div>

                                                        <div class="col-12 mt-3">
                                                            <p><strong>Additional LDM Codes</strong></p>
                                                            <div class="form-group row">
                                                                <div class="col-sm-7">
                                                                    <div id="ldm_choices_<?php echo $aimDetails->ID; ?>">
                                                                        <?php
                                                                        $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_LDM ORDER BY code ASC");

                                                                        $conditions =
                                                                            [
                                                                                'ilrAimID' => $aim->ID
                                                                            ];
                                                                        $ldmCodes = simpleResults('on_ilr_ldm', $conditions);

                                                                        foreach ($ldmCodes as $key => $ldmCode) {
                                                                        ?>
                                                                            <div class="dchoice">
                                                                                <div class="row align-items-center mb-2">
                                                                                    <div class="col-sm-10">
                                                                                        <select class="form-control" name="ldm_<?php echo $aimDetails->ID; ?>[<?php echo $key + 1; ?>]">
                                                                                            <option value="" selected>--- please select ---</option>
                                                                                            <?php
                                                                                            foreach ($statuses as $stat) {
                                                                                            ?>
                                                                                                <option value="<?php echo $stat->code; ?>" <?php echo $stat->code == $ldmCode->ldmCode ? "selected" : null; ?>><?php echo $stat->code . ' - ' . $stat->be_display; ?></option>
                                                                                            <?php
                                                                                            }
                                                                                            ?>
                                                                                        </select>
                                                                                    </div>
                                                                                    <?php
                                                                                    if ($key != 0) {
                                                                                    ?>
                                                                                        <div class="col-sm-2 text-center">
                                                                                            <a href="#repeater_<?php echo $aimDetails->ID; ?>" id="ldm_remove_<?php echo $aimDetails->ID; ?>"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a>
                                                                                        </div>
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                </div>
                                                                            </div>
                                                                        <?php
                                                                        }

                                                                        if (count($ldmCodes) == 0) {
                                                                        ?>
                                                                            <div class="row align-items-center mb-2">
                                                                                <div class="col-sm-10">
                                                                                    <select class="form-control" name="ldm_<?php echo $aimDetails->ID; ?>[0]">
                                                                                        <option value="" selected>--- please select ---</option>
                                                                                        <?php
                                                                                        foreach ($statuses as $stat) {
                                                                                        ?>
                                                                                            <option value="<?php echo $stat->code; ?>"><?php echo $stat->code . ' - ' . $stat->be_display; ?></option>
                                                                                        <?php
                                                                                        }
                                                                                        ?>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </div>
                                                                </div>

                                                                <div class="col-sm-5 d-flex justify-content-end">
                                                                    <a href="#ldm_repeater_<?php echo $aimDetails->ID; ?>" style="height: fit-content;" id="ldm_add_<?php echo $aimDetails->ID; ?>"><button type="button" class="btn btn-success btn-md waves-effect waves-light">Add Another LDM</button></a>
                                                                </div>
                                                            </div>
                                                            <script>
                                                                $("#ldm_add_<?php echo $aimDetails->ID; ?>").click(function() {
                                                                    var a = $("#ldm_choices_<?php echo $aimDetails->ID; ?>").children().length;
                                                                    if (a < 5) {
                                                                        var html = '<div class="dchoice"><div class="row align-items-center mt-3"><div class="col-sm-10"><select class="form-control" name="ldm_<?php echo $aimDetails->ID; ?>[' + a + ']"><option value="" selected>--- please select ---</option><?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_LDM ORDER BY code ASC");
                                                                                                                                                                                                                                                                                                                    foreach ($statuses as $stat) { ?><option value="<?php echo $stat->code; ?>"><?php echo $stat->code . ' - ' . $stat->be_display; ?></option><?php } ?></select></div><div class="col-sm-2 text-center"><a href="#repeater_<?php echo $aimDetails->ID; ?>" id="ldm_remove_<?php echo $aimDetails->ID; ?>"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a></div></div>';
                                                                        $("#ldm_choices_<?php echo $aimDetails->ID; ?>").append(html);
                                                                    }
                                                                });

                                                                //REMOVE
                                                                $("#ldm_choices_<?php echo $aimDetails->ID; ?>").on('click', '#ldm_remove_<?php echo $aimDetails->ID; ?>', function() {
                                                                    $(this).closest('.dchoice').remove();
                                                                });
                                                            </script>
                                                        </div>

                                                        <?php
                                                        if ($aim->apmFields == "Y") {
                                                        ?>
                                                            <div><strong>Aim Provider Monitoring Fields:</strong></div>
                                                            <div id="apmFieldContainer" class="col-6">
                                                                <hr class="my-0">
                                                                <div class="row my-2">
                                                                    <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                        <strong>A</strong>
                                                                    </div>
                                                                    <div class="col-sm-10">
                                                                        <input type="text" class="form-control" name="apmA_<?php echo $aimDetails->ID; ?>" placeholder="Value..." value="<?php echo $aim->apmA; ?>">
                                                                    </div>
                                                                </div>
                                                                <hr class="my-0">
                                                                <div class="row my-2">
                                                                    <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                        <strong>B</strong>
                                                                    </div>
                                                                    <div class="col-sm-10">
                                                                        <input type="text" class="form-control" name="apmB_<?php echo $aimDetails->ID; ?>" placeholder="Value..." value="<?php echo $aim->apmB; ?>">
                                                                    </div>
                                                                </div>
                                                                <hr class="my-0">
                                                                <div class="row my-2">
                                                                    <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                        <strong>C</strong>
                                                                    </div>
                                                                    <div class="col-sm-10">
                                                                        <input type="text" class="form-control" name="apmC_<?php echo $aimDetails->ID; ?>" placeholder="Value..." value="<?php echo $aim->apmC; ?>">
                                                                    </div>
                                                                </div>
                                                                <hr class="my-0">
                                                                <div class="row my-2">
                                                                    <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                        <strong>D</strong>
                                                                    </div>
                                                                    <div class="col-sm-10">
                                                                        <input type="text" class="form-control" name="apmD_<?php echo $aimDetails->ID; ?>" placeholder="Value..." value="<?php echo $aim->apmD; ?>">
                                                                    </div>
                                                                </div>
                                                                <hr class="my-2">
                                                            </div>
                                                        <?php
                                                        }
                                                        ?>

                                                        <?php
                                                        //var_dump("SELECT * FROM cohort_aims_results WHERE learnerID = '" . $cus['ID'] . "' AND cohortID = '" . $course['cohortID'] . "' AND aimID = '" . $aimDetails->ID . "'");
                                                        // $aimRes = $scdb->get_results("SELECT * FROM cohort_aims_results WHERE learnerID = '" . $cus['ID'] . "' AND cohortID = '" . $course['cohortID'] . "' AND aimID = '" . $aimDetails->ID . "'", ARRAY_A)[0];
                                                        $currentAimType = $aim->aimType
                                                        ?>


                                                        <div class="col-12 mt-3">
                                                            <strong>Completion Status:</strong>
                                                            <select class="form-control completionStatus" name="completionStatus_<?php echo $aimDetails->ID; ?>" id="cs_<?php echo $aimDetails->ID; ?>" data-aim-id="<?php echo $aimDetails->ID; ?>" data-aim-type="<?php echo $currentAimType; ?>">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM ilr_CompStatus ORDER BY code ASC");
                                                                foreach ($statuses as $stat) {
                                                                    $selected = ($stat->code == $aim->completionStatus) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?php echo $stat->code; ?>" <?php echo $selected; ?>>
                                                                        <?php echo $stat->be_display; ?>
                                                                    </option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>




                                                        <div id="csWithdrawn_<?php echo $aimDetails->ID; ?>" class="hidden">
                                                            <div class="col-12 mt-3">
                                                                <strong>Withdrawal Reason:</strong>
                                                                <select class="form-control" name="withdrawalReason_<?php echo $aimDetails->ID; ?>">
                                                                    <option value="" selected>--- please select ---</option>
                                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_WithdrawReason ORDER BY code ASC");
                                                                    foreach ($statuses as $stat) { ?>
                                                                        <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $aim->withdrawalReason) { ?> selected <?php } ?>><?php echo $stat->be_display; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-12 mt-3">
                                                                <strong>Withdrawal Date:</strong>
                                                                <input type="date" class="form-control" name="dateWithdrawn_<?php echo $aimDetails->ID; ?>"
                                                                    value="<?php echo isset($aim->LearnActEndDate) ? $aim->LearnActEndDate : ''; ?>">
                                                            </div>
                                                        </div>


                                                        <!-- Outcome select and Date Achieved input -->
                                                        <div id="outcomeContainer_<?php echo $aimDetails->ID; ?>" class="hidden">
                                                            <div class="col-12 mt-3">
                                                                <strong>Outcome:</strong>
                                                                <select class="form-control outcome" name="outcome_full_<?php echo $aimDetails->ID; ?>" id="outcome_<?php echo $aimDetails->ID; ?>">
                                                                    <option value="" selected>--- please select ---</option>
                                                                    <?php
                                                                    $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                                    foreach ($statuses as $stat) {
                                                                    ?>
                                                                        <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $aim->outcome) { ?>selected<?php } ?>>
                                                                            <?php echo $stat->be_display; ?>
                                                                        </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-12 mt-3 dateAcheived" id="dateAcheived_<?php echo $aimDetails->ID; ?>">
                                                                <strong>Date Achieved:</strong>
                                                                <input type="date" class="form-control" name="dateAcheived_<?php echo $aimDetails->ID; ?>" value="<?php echo isset($aim->ActLearnEndDate) ? $aim->ActLearnEndDate : ''; ?>">

                                                            </div>

                                                            <!-- Special AchDate field -->
                                                            <div class="col-12 mt-3 hidden" id="achDate_<?php echo $aimDetails->ID; ?>">
                                                                <strong>Achieved date:</strong>
                                                                <input type="date" class="form-control" name="achDate_<?php echo $aimDetails->ID; ?>"
                                                                    value="<?php echo isset($aim->AchDate) ? $aim->AchDate : ''; ?>">
                                                            </div>
                                                        </div>



                                                        <div id="csAcheivedSlim_<?php echo $aimDetails->ID; ?>" class="<?php if ($currentAimType != 1 || $aim->compStatus != 1) { ?>hidden<?php } ?>">
                                                            <div class="col-12 mt-3">
                                                                <strong>Outcome</strong>
                                                                <select class="form-control" name="outcome_slim_<?php echo $aimDetails->ID; ?>">
                                                                    <option value="" selected>--- please select ---</option>
                                                                    <?php
                                                                    $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                                    foreach ($statuses as $stat) {
                                                                        //only show option 8 if currentAimType == 1
                                                                        if ($stat->code == 8) {
                                                                    ?>
                                                                            <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $aim->outcome) { ?>selected<?php } ?>>
                                                                                <?php echo $stat->be_display; ?>
                                                                            </option>
                                                                    <?php
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        </div>


                                                        <!-- 
                                                        <div class="col-12 mt-3">
                                                            <strong>Actual Learn End Date:</strong>
                                                            <input type="date" class="form-control" name="dateAcheived_<?php //echo $aimDetails->ID; 
                                                                                                                        ?>" value="<?php //echo $aim->LearnActEndDate; 
                                                                                                                                    ?>">
                                                        </div> -->




                                                    </div>


                                                </div>


                                            <?php
                                            }
                                            ?>
                                            <div class="col-12 mt-3">
                                                <strong>Would you like to add a Milestone:</strong>
                                                <select class="form-control" name="milestone" id="add_ms">
                                                    <option value="" selected>--- please select ---</option>
                                                    <option value="Y">Yes</option>
                                                    <option value="N">No</option>
                                                </select>
                                                <script>
                                                    $("#add_ms").change(function() {
                                                        if ($(this).val() == 'Y') {
                                                            $("#milestone").removeClass('hidden');
                                                        } else {
                                                            $("#milestone").addClass('hidden');
                                                        }
                                                    });
                                                </script>
                                            </div>

                                            <div class="hidden" id="milestone">
                                                <h3 class="mt-3">Add a New Milestone</h3>
                                                <div class="ilr_aim_bg mb-4">
                                                    <div class="col-12">
                                                        <p style="border-bottom:1px dashed"><strong>Delivery Postcode: </strong> <span class="ml-4"><?php echo $aim->deliveryPostcode; ?></span></p>
                                                        <p style="border-bottom:1px dashed"><strong>Contract Reference: </strong> <span class="ml-4"><?php echo $aim->contractRef; ?></span></p>
                                                        <input type="hidden" name="contractRef_<?php echo $i; ?>" value="<?php echo $aim->contractRef; ?>">
                                                        <input type="hidden" name="deliveryPostcode_<?php echo $i; ?>" value="<?php echo $aim->deliveryPostcode; ?>">
                                                    </div>

                                                    <div class="col-12 mt-3">
                                                        <strong>Choose Milestone:</strong>
                                                        <select class="form-control" name="LearnAimRef_<?php echo $i; ?>">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM our_aims WHERE aimType = '3' AND aimRef NOT IN (" . $aim_array . ") ORDER BY aimRef ASC");
                                                            foreach ($statuses as $stat) { ?>
                                                                <option value="<?php echo $stat->aimRef; ?>"><?php echo $stat->aimRef . ' - ' . $stat->aimName; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-12 mt-3">
                                                        <strong>Start Date:</strong>
                                                        <input type="date" name="startDate_<?php echo $i; ?>" class="form-control">
                                                    </div>

                                                    <div class="col-12 mt-3">
                                                        <strong>End Date:</strong>
                                                        <input type="date" name="endDate_<?php echo $i; ?>" class="form-control">
                                                    </div>

                                                    <div class="col-12 mt-3">
                                                        <strong>Full or Co Funded Indicator:</strong>
                                                        <select class="form-control" name="ffi_<?php echo $i; ?>">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_FFI ORDER BY code ASC");
                                                            foreach ($statuses as $stat) { ?>
                                                                <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == 1) { ?>selected<?php } ?>><?php echo $stat->be_display; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>


                                                    <div class="col-12 mt-3">
                                                        <strong>Source of Funding:</strong>
                                                        <select class="form-control" name="sof_<?php echo $i; ?>">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php
                                                            $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF ORDER BY code ASC");
                                                            foreach ($statuses as $stat) { ?>
                                                                <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == 105) { ?>selected<?php } ?>><?php echo $stat->be_display; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-12 mt-3">
                                                        <strong>Aim Type:</strong>
                                                        <select class="form-control" name="aimType_<?php echo $i; ?>">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_AimType ORDER BY code ASC");
                                                            foreach ($statuses as $stat) { ?>
                                                                <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == 3) { ?>selected<?php } ?>><?php echo $stat->be_display; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>



                                                    <div class="col-12 mt-3">
                                                        <strong>Funding Model:</strong>
                                                        <select class="form-control" name="fundingModel_<?php echo $i; ?>">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_FundModel ORDER BY code ASC");
                                                            foreach ($statuses as $stat) { ?>
                                                                <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == 37) { ?>selected<?php } ?>><?php echo $stat->be_display; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>



                                                    <div class="col-12 mt-3">
                                                        <strong>Programme Type:</strong>
                                                        <select class="form-control" name="programmeType_<?php echo $i; ?>">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_ProgType ORDER BY code ASC");
                                                            foreach ($statuses as $stat) { ?>
                                                                <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == 32) { ?>selected<?php } ?>><?php echo $stat->be_display; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 mt-3">
                                                        <strong>Completion Status:</strong>
                                                        <select class="form-control" name="completionStatus_<?php echo $i; ?>" id="cs_<?php echo $i; ?>">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_CompStatus ORDER BY code ASC");
                                                            foreach ($statuses as $stat) { ?>
                                                                <option value="<?php echo $stat->code; ?>"><?php echo $stat->be_display; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    <script>
                                                        $("#cs_<?php echo $i; ?>").change(function() {
                                                            if ($(this).val() == 3) {
                                                                $("#csWithdrawn_<?php echo $i; ?>").removeClass('hidden');
                                                            } else {
                                                                $("#csWithdrawn_<?php echo $i; ?>").addClass('hidden');
                                                            }
                                                            if ($(this).val() == 2) {
                                                                $("#csAcheived_<?php echo $i; ?>").removeClass('hidden');
                                                            } else {
                                                                $("#csAcheived_<?php echo $i; ?>").addClass('hidden');
                                                            }

                                                        });
                                                    </script>

                                                    <div id="csWithdrawn_<?php echo $i; ?>" class="hidden">
                                                        <div class="col-12 mt-3">
                                                            <strong>Withdrawal Reason:</strong>
                                                            <select class="form-control" name="withdrawalReason_<?php echo $i; ?>">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php $statuses = $scdb->get_results("SELECT * FROM ilr_WithdrawReason ORDER BY code ASC");
                                                                foreach ($statuses as $stat) { ?>
                                                                    <option value="<?php echo $stat->code; ?>"><?php echo $stat->be_display; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                            <input type="hidden" name="dateWithdrawn_<?php echo $i; ?>">
                                                        </div>
                                                        <div class="col-12 mt-3">
                                                            <strong>Withdrawal Date:</strong>
                                                            <input type="date" class="form-control" name="dateWithdrawn_<?php echo $i; ?>">
                                                        </div>
                                                    </div>
                                                    <div id="csAcheived_<?php echo $i; ?>" class="hidden">
                                                        <div class="col-12 mt-3">
                                                            <strong>Outcome:</strong>
                                                            <select class="form-control" name="outcome_<?php echo $i; ?>">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                                foreach ($statuses as $stat) { ?>
                                                                    <option value="<?php echo $stat->code; ?>"><?php echo $stat->be_display; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-12 mt-3">
                                                            <strong>Date Acheived:</strong>
                                                            <input type="date" class="form-control" name="dateAcheived_<?php echo $i; ?>">
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-success btn-lg mt-4" value="updateILR" name="updateILR">Update ILR</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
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
</body>


<script>
    (function($) {
        $(document).ready(function() {
            function updateDisplay(aimID) {
                var completionStatus = $("#cs_" + aimID).val();
                var aimType = $("#aimType_" + aimID).val();
                var outcome = $("#outcome_" + aimID).val();

                //hide all conditional elements first
                $("#csAcheivedSlim_" + aimID).addClass('hidden');
                $("#outcomeContainer_" + aimID).addClass('hidden');
                $("#dateAcheived_" + aimID).addClass('hidden');
                $("#achDate_" + aimID).addClass('hidden');
                $("#csWithdrawn_" + aimID).addClass('hidden');

                if (completionStatus == "1") {
                    if (aimType == "1") {
                        //show slimmed down outcome
                        $("#csAcheivedSlim_" + aimID).removeClass('hidden');
                    }
                } else if (completionStatus == "2") {
                    //show full outcome container
                    $("#outcomeContainer_" + aimID).removeClass('hidden');

                    //special case: aimType = 1, completionStatus = 2, outcome = 1
                    if (aimType == "1" && outcome == "1") {
                        $("#dateAcheived_" + aimID).addClass('hidden');
                        $("#achDate_" + aimID).removeClass('hidden');
                    } else {
                        $("#dateAcheived_" + aimID).removeClass('hidden');
                        $("#achDate_" + aimID).addClass('hidden');
                    }
                } else if (completionStatus == "3") {
                    //show withdrawal reason and date
                    $("#csWithdrawn_" + aimID).removeClass('hidden');
                }
            }

            //initial setup for all aims
            $('.completionStatus').each(function() {
                var aimID = $(this).data('aim-id');
                updateDisplay(aimID);
            });


            $(document).on('change', '.completionStatus', function() {
                var aimID = $(this).data('aim-id');
                updateDisplay(aimID);
            });

            $(document).on('change', '.aimType', function() {
                var aimID = $(this).data('aim-id');
                updateDisplay(aimID);
            });

            //add event handler for outcome changes
            $(document).on('change', '.outcome', function() {
                var aimID = $(this).closest('select').attr('id').replace('outcome_', '');
                updateDisplay(aimID);
            });
        });
    })(jQuery);
</script>

</html>