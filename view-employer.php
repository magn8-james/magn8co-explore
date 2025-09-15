<?php
include 'load.php';
include 'inc/simple-table.php';
include 'send-email.php';

/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$eid = isset($_GET['eid']) ? $_GET['eid'] : 0;

if ($aul == 22) {
    $userEmployer = $scdb->get_var("SELECT employerID FROM admin_users WHERE userID = '" . $auid . "';");

    $subs = $scdb->get_col("SELECT ID FROM employers WHERE parentID = '" . $userEmployer . "';");

    if ($userEmployer != $eid && !in_array($eid, $subs)) {
        header("Location: view-employer.php?eid=" . $userEmployer);
        exit;
    }
}

if (!isset($_COOKIE['activeTabEmp'])) {
    setcookie("activeTabEmp", "overview", time() + 3600, "/");
}

$employer = $scdb->get_row("SELECT * FROM employers WHERE ID = '" . $eid . "';");
$coverage = $scdb->get_results("SELECT * FROM coverages WHERE ID = '" . $employer->coverage . "'", ARRAY_A)[0];

$tna = $scdb->get_row("SELECT * FROM employer_tna WHERE employerID = '" . $eid . "';");
$dueDiligence = $scdb->get_row("SELECT * FROM employer_due_diligence WHERE employerID = '" . $eid . "';");

$employerLevel = $scdb->get_var("SELECT userLevel FROM admin_users WHERE userID = '" . $auid . "';");

if ($employer->parentID != 0) {
    $parentName = $scdb->get_row("SELECT companyName FROM employers WHERE ID = '" . $employer->parentID . "'")->companyName;
    $companyTitle = $parentName . ": " . $employer->companyName;
} else {
    $companyTitle = $employer->companyName;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_activity'] == 'add_activity') {
    $insertArgs =
        [
            'employerID' => $employer->ID,
            'typeID' => $_POST['type'],
            'userID' => $_POST['user'],
            'details' => $_POST['details'],
            'created' => time()
        ];

    $inserted = simpleInsert("employer_activity", $insertArgs);

    header("Location: view-employer.php?eid=" . $employer->ID);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_document'] == 'add_document') {
    if ($_FILES['fileToUpload']['size'] > 0) {
        $fileName = uploadFile($_FILES["fileToUpload"], "/employer_docs/");
        $doc_title = isset($_POST['doc_name']) ? $_POST['doc_name'] : '';
        $expiry = isset($_POST['docExpiry']) ? strtotime($_POST['docExpiry']) : 0;

        $inserted = $scdb->insert(
            'employer_documents',
            [
                'empID' => $eid,
                'docName' => $fileName,
                'displayName' => $doc_title,
                'agentID' => $auid,
                'uploadDate' => date('Y-m-d H:i:s'),
                'expiry' => $expiry,
                'active' => 1
            ]
        );
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateTNA'] == 'updateTNA') {
    $args =
        [
            'orgType' => $_POST['orgType'],
            'levyStatus' => $_POST['levyStatus'],
            'otherLevyInfo' => $_POST['otherLevyInfo'],
            'orgStructure' => $_POST['orgStructure'],
            'pesspa' => $_POST['pesspa'],
            'training' => $_POST['training'],
            'support' => $_POST['support'],
            'provisions' => $_POST['provisions'],
            'needs' => $_POST['needs'],
            'skillsAudit' => $_POST['skillsAudit'],
            'priorities' => $_POST['priorities'],
            'utilised' => $_POST['utilised'],
            'elements' => $_POST['elements'],
            'timeframes' => $_POST['timeframes'],
            'discussed' => $_POST['discussed'],
            'provide' => $_POST['provide'],
            'interested' => $_POST['interested'],
            'aspireED' => $_POST['aspireED'],
            'highlighted' => $_POST['highlighted'],
            'otherInfo' => $_POST['otherInfo'],
            'priorityActivity' => $_POST['priorityActivity'],
            'priorityCurriculum' => $_POST['priorityCurriculum'],
            'priorityDevelopment' => $_POST['priorityDevelopment'],
            'lastUpdate' => time()
        ];

    if (is_object($tna)) {
        $inserted = simpleUpdate("employer_tna", $args, ['employerID' =>  $eid]);
    } else {
        $args["employerID"] = $eid;
        $inserted = simpleInsert("employer_tna", $args);
    }

    header("Location: view-employer.php?eid=" . $employer->ID);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateDueDiligence']) {
    $args =
        [
            'companyName' => $_POST['companyName'],
            'sector' => $_POST['sector'],
            'businessAddress' => $_POST['businessaddress'],
            'website' => $_POST['website'],
            'contactName' => $_POST['contactName'],
            'contactTel' => $_POST['contactTel'],
            'contactEmail' => $_POST['contactEmail'],
            'responsible' => $_POST['responsible'],
            'safeguarding' => $_POST['safeguarding'],
            'safeguardingTraining' => $_POST['safeguardingTraining'],
            'caringResponsibility' => $_POST['caringResponsibility'],
            'DBS' => $_POST['DBS'],
            'childProtection' => $_POST['childProtection'],
            'annualReview' => $_POST['annualReview'],
            'induction' => $_POST['induction'],
            'riskAssessmentReviewed' => $_POST['riskAssessmentReviewed'],
            'riskAssessmentExplained' => $_POST['riskAssessmentExplained'],
            'safePremises' => $_POST['safePremises'],
            'stepsTaken' => $_POST['stepsTaken'],
            'firstAid' => $_POST['firstAid'],
            'incidents' => $_POST['incidents'],
            'arrangements' => $_POST['arrangements'],
            'mentor' => $_POST['mentor'],
            'machinery' => $_POST['machinery'],
            'procedures' => $_POST['procedures'],
            'notices' => $_POST['notices'],
            'additionalInfo' => $_POST['additionalInfo'],
            'rightToWork' => $_POST['rightToWork'],
            'declarations' => $_POST['declarations'],
            // 'declarationDate' => $_POST['declarationDate'],
            'apprenticeTerms' => $_POST['apprentice_terms'],
            'lastUpdate' => time()
        ];

    if ($_POST['updateDueDiligence'] == 'updateDueDiligenceSign') {
        $args["signature"] = $getuser['signature'];
        $args["signedBy"] = $auid;
    }

    if (is_object($dueDiligence)) {
        $inserted = simpleUpdate("employer_due_diligence", $args, ['employerID' =>  $eid]);
    } else {
        $args["employerID"] = $eid;
        $inserted = simpleInsert("employer_due_diligence", $args);
    }

    header("Location: view-employer.php?eid=" . $employer->ID);
}



if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitEmployerLearner'] == 'submitEmployerLearner') {

    $owner = $scdb->get_row("SELECT CONCAT(firstName, ' ', lastName) AS fullName, emailAddress FROM admin_users WHERE userID = '" . $employer->intID . "';");

    $args =
        [
            'firstName' => $_POST['firstName'],
            'lastName' => $_POST['lastName'],
            'emailAddress' => $_POST['emailAddress'],
            'tel' => $_POST['tel'],
            'dob' => date("Y-m-d", strtotime($_POST['dob'])),
            'employerMentor' => $_POST['mentor'],
            'employmentStartDate' => strtotime($_POST['startDate']),
            'learnerEmploymentStatus' => $_POST['employmentStatus'],
            'employmentHours' => $_POST['hours'],
            'employmentExperience' => $_POST['experience'],
            'employmentAdditional' => $_POST['additional'],
            'employerID' => $employer->ID,
            'dateAdded' => date("Y-m-d H:i:s"),
            'statusUpdate' => date("Y-m-d H:i:s"),
            'desiredApprenticeship' => $_POST['desiredApprenticeship'],
            'status' => 1
        ];

    $inserted = simpleInsert("leads", $args);

    //send email to the learners email address containing a link to the bigger online form.
    $secureLink = GenerateSecureLink($inserted->ID);

    //save the secure link to the leads table
    simpleUpdate("leads", ["seclink" => $secureLink], ["ID" => $inserted->ID]);

    //fetch the company name of the employer
    $companyName = $scdb->get_var("SELECT companyName FROM employers WHERE ID = '" . $employer->ID . "';");

    //send application email
    sendApplicationEmail($inserted->ID, $secureLink, $companyName);

    sendOwnerEmail($inserted->ID, $owner->fullName, $owner->emailAddress, $employer->ID);

    header("Location: view-employer.php?eid=" . $employer->ID);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['createStaffAccount']) {
    $contactID = $_POST['createStaffAccount'];
    $contact = $scdb->get_row("SELECT * FROM employer_contacts WHERE ID = '" . $contactID . "';");

    $main = $scdb->get_var("SELECT MIN(ID) FROM employer_contacts WHERE contactEmployer = '" . $employer->ID . "';");
    $finance = $scdb->get_var("SELECT ID FROM employer_contacts WHERE contactEmployer = '" . $employer->ID . "' AND contactRole = 'Finance POC';");

    $mainAccount = $finance ?? $main;
    $isMain = $contactID == $mainAccount ? 1 : 0;

    $firstName = explode(" ", $contact->contactName)[0] ?? "";
    $lastName = explode(" ", $contact->contactName)[1] ?? "";

    // Store plain password before hashing for email
    $plainPassword = $firstName . "123!";
    $newPassword = password_hash($plainPassword, PASSWORD_BCRYPT);

    $args =
        [
            'username' => $contact->contactEmail,
            'password' => $newPassword,
            'userLevel' => 22,
            'firstName' => $firstName,
            'lastName' => $lastName,
            'emailAddress' => $contact->contactEmail,
            'tel' => $contact->contactTel,
            'availableRecruiter' => 0,
            'employerID' => $employer->ID,
            'employerStaff' => $contactID,
            'mainEmployer' => $isMain
        ];

    $inserted = simpleInsert("admin_users", $args);

    // Send welcome email to new staff member
    if ($inserted) {

        $emailResult = newStaffEmail($inserted->ID, $plainPassword);
        if ($emailResult) {
            // Email sent successfully
            $successMessage = "Staff account created and welcome email sent successfully.";
        } else {
            // Email failed but account was created
            $warningMessage = "Staff account created but welcome email failed to send.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['resendAccountEmail']) {
    $contactID = $_POST['resendAccountEmail'];
    $adminUser = $scdb->get_row("SELECT * FROM admin_users WHERE employerStaff = '" . $contactID . "';");
    $plainPassword = $adminUser->firstName . "123!";
    // Resend welcome email to existing staff member
    $emailResult = newStaffEmail($adminUser->userID, $plainPassword);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['moveEmployer']) {
    $parentID = isset($_POST['parent']) ? addslashes($_POST['parent']) : 0;
    $updated = $scdb->query("UPDATE employers SET parentID = '" . $parentID . "' WHERE ID = '" . $employer->ID . "';");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['resetStaffAccount']) {
    $contactID = $_POST['resetStaffAccount'];

    $newPassword = password_hash($_POST['newPassword'], PASSWORD_BCRYPT);

    $args =
        [
            'password' => $newPassword,
            'resetPassword' => 1
        ];

    $inserted = simpleUpdate("admin_users", $args, ["employerStaff" => $contactID]);
}


get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="dist/css/simple-table.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Employer</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $companyTitle);
                bread_button("Delete Employer", "del-employer.php?eid=" . $employer->ID, "fa-trash-alt");
                close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                                    <li class="nav-item"> <a
                                            class="nav-link <?php echo (!isset($_COOKIE['activeTabEmp']) || $_COOKIE['activeTabEmp'] == "overview") ? " active" : "" ?>"
                                            data-toggle="tab" href="#overview" role="tab"><span class="hidden-sm-up"><i
                                                    class="fas fa-clipboard-list"></i></span> <span
                                                class="hidden-xs-down">Employer Overview</span></a></li>

                                    <?php if ($aul != 22) { ?>
                                        <li class="nav-item"> <a
                                                class="nav-link <?php echo ($_COOKIE['activeTabEmp'] == "placements") ? " active" : "" ?>"
                                                data-toggle="tab" href="#placements" role="tab"><span
                                                    class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span
                                                    class="hidden-xs-down">Placements</span></a></li>
                                        <li class="nav-item"> <a
                                                class="nav-link <?php echo ($_COOKIE['activeTabEmp'] == "jobs") ? " active" : "" ?>"
                                                data-toggle="tab" href="#jobs" role="tab"><span class="hidden-sm-up"><i
                                                        class="fas fa-clipboard-list"></i></span> <span
                                                    class="hidden-xs-down">Available Jobs</span></a></li>
                                    <?php } ?>

                                    <?php
                                    if ($employer->parentID == 0) {
                                    ?>
                                        <li class="nav-item"> <a
                                                class="nav-link <?php echo ($_COOKIE['activeTabEmp'] == "subCompanies") ? " active" : "" ?>"
                                                data-toggle="tab" href="#subCompanies" role="tab"><span
                                                    class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span
                                                    class="hidden-xs-down">Sub Employers</span></a></li>
                                    <?php
                                    }
                                    if ($aul != 22) {
                                    ?>
                                        <li class="nav-item"> <a
                                                class="nav-link<?php echo ($_COOKIE['activeTabEmp'] == "activity") ? " active" : "" ?>"
                                                data-toggle="tab" href="#activity" role="tab"><span class="hidden-sm-up"><i
                                                        class="fas fa-clipboard-list"></i></span> <span
                                                    class="hidden-xs-down">Activity</span></a></li>
                                    <?php } ?>

                                    <li class="nav-item">
                                        <a class="nav-link <?php echo ($_COOKIE['activeTabEmp'] == "documents") ? " active" : "" ?>"
                                            data-toggle="tab" href="#documents" role="tab">
                                            <span class="hidden-sm-up"><i class="fas fa-file-alt"></i></span>
                                            <span class="hidden-xs-down">Documents</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link <?php echo ($_COOKIE['activeTabEmp'] == "TNA") ? " active" : "" ?>"
                                            data-toggle="tab" href="#tna" role="tab">
                                            <span class="hidden-sm-up"><i class="fas fa-file-alt"></i></span>
                                            <span class="hidden-xs-down">TNA</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link <?php echo ($_COOKIE['activeTabEmp'] == "dueDilligence") ? " active" : "" ?>"
                                            data-toggle="tab" href="#dueDilligence" role="tab">
                                            <span class="hidden-sm-up"><i class="fas fa-file-alt"></i></span>
                                            <span class="hidden-xs-down">Due Dilligence</span>
                                        </a>
                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane <?php echo (!isset($_COOKIE['activeTabEmp']) || $_COOKIE['activeTabEmp'] == "overview") ? " active" : "" ?>"
                                        id="overview" role="tabpanel">
                                        <?php include('inc/emp_overview.php'); ?>
                                    </div>
                                    <div class="tab-pane <?php echo ($_COOKIE['activeTabEmp'] == "placements") ? " active" : "" ?>"
                                        id="placements" role="tabpanel">
                                        <?php include('inc/emp_placements.php'); ?>
                                    </div>
                                    <div class="tab-pane <?php echo ($_COOKIE['activeTabEmp'] == "jobs") ? " active" : "" ?>"
                                        id="jobs" role="tabpanel">
                                        <?php include('inc/emp_jobs.php'); ?>
                                    </div>

                                    <?php
                                    if ($employer->parentID == 0) {
                                    ?>
                                        <div class="tab-pane <?php echo ($_COOKIE['activeTabEmp'] == "subCompanies") ? " active" : "" ?>"
                                            id="subCompanies" role="tabpanel">
                                            <?php include('inc/emp_sub.php'); ?>
                                        </div>
                                    <?php
                                    }
                                    ?>

                                    <div class="tab-pane <?php echo ($_COOKIE['activeTabEmp'] == "activity") ? " active" : "" ?>"
                                        id="activity" role="tabpanel">
                                        <?php include('inc/emp_activity.php'); ?>
                                    </div>

                                    <div class="tab-pane<?php echo ($_COOKIE['activeTabEmp'] == "documents") ? " active" : "" ?>"
                                        id="documents" role="tabpanel">
                                        <?php include('inc/emp_documents.php'); ?>
                                    </div>

                                    <div class="tab-pane<?php echo ($_COOKIE['activeTabEmp'] == "TNA") ? " active" : "" ?>"
                                        id="tna" role="tabpanel">
                                        <?php include('inc/emp_tna.php'); ?>
                                    </div>

                                    <div class="tab-pane<?php echo ($_COOKIE['activeTabEmp'] == "DueDilligence") ? " active" : "" ?>"
                                        id="dueDilligence" role="tabpanel">
                                        <?php include('inc/emp_due_dilligence.php'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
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
        $(function() {
            $('#example2').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
    <script>
        $(function() {
            $('#example3').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // Handle tab clicks
            $('.nav-link').on('click', function() {
                // Get the tab ID without the '#'
                let tabId = $(this).attr('href').substring(1);
                // Set cookie to expire in 1 hour (3600 seconds)
                document.cookie = "activeTabEmp=" + tabId + "; path=/; max-age=3600";
            });
        });
    </script>
</body>

</html>