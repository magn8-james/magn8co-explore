<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
$id = isset($_GET['cid']) ? $_GET['cid'] : 0;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

$cohort = $scdb->get_row("SELECT * FROM prison_course_cohorts cc LEFT JOIN prison_courses c ON cc.courseID = c.ID LEFT JOIN prison_cohort_aims ca ON cc.ID = ca.cohortID LEFT JOIN accounts a ON a.ID = ca.tutorID LEFT JOIN prison_aims oa ON oa.ID = ca.aimID WHERE cc.ID = $ccid AND cc.active = 1", ARRAY_A);
$learners = [];

$message = $_GET['message'] ?: '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addNewLearner'] == 'addNewLearner') 
{
    $existing = $scdb->get_row("SELECT firstName, lastName FROM prison_leads WHERE emailAddress = '" . $_POST['email'] . "' OR tel = '" . $_POST['tel'] . "';");
    if (!isset($existing) || $existing == null)
    {
        $scdb->insert('prison_leads', 
        [
            'firstName' => isset($_POST['firstName']) ? $_POST['firstName'] : "",
            'lastName' => isset($_POST['lastName']) ? $_POST['lastName'] : "",
            'prison' => isset($_POST['prison']) ? $_POST['prison'] : 0,
            'address1' => isset($_POST['address1']) ? $_POST['address1'] : "",
            'address2' => isset($_POST['address2']) ? $_POST['address2'] : "",
            'address3' => isset($_POST['address3']) ? $_POST['address3'] : "",
            'postcode' => isset($_POST['postcode']) ? $_POST['postcode'] : "",
            'emailAddress' => isset($_POST['email']) ? $_POST['email'] : "",
            'tel' => isset($_POST['tel']) ? $_POST['tel'] : "",
            'gender' => isset($_POST['gender']) ? $_POST['gender'] : "",
            'dob' => isset($_POST['dob']) ? $_POST['dob'] : "",
            'ni' => isset($_POST['ni']) ? $_POST['ni'] : "",
            'license' => isset($_POST['license']) ? $_POST['license'] : "",
            'vehicle' => isset($_POST['vehicle']) ? $_POST['vehicle'] : "",
            'served' => isset($_POST['served']) ? $_POST['served'] : "",
            'cv' => isset($_POST['cv']) ? $_POST['cv'] : "",
            'unable' => isset($_POST['unable']) ? $_POST['unable'] : "",
            'unableInfo' => isset($_POST['unableInfo']) ? $_POST['unableInfo'] : "",
            'health' => isset($_POST['health']) ? $_POST['health'] : "",
            'releaseDate' => isset($_POST['releaseDate']) ? $_POST['releaseDate']: "",
            'releaseArea' => isset($_POST['releaseArea']) ? $_POST['releaseArea'] : "",
            'releaseType' => isset($_POST['releaseType']) ? $_POST['releaseType'] : "",
            'licenseRestrictions' => isset($_POST['licenseRestrictions']) ? $_POST['licenseRestrictions'] : "",
            'otherQuals' => isset($_POST['otherQuals']) ? $_POST['otherQuals'] : "",
            'workDelay' => isset($_POST['workDelay']) ? $_POST['workDelay'] : "",
            'careerGoals' => isset($_POST['careerGoals']) ? $_POST['careerGoals'] : ""
        ]);

        $newLeadID = $scdb->getInsert_Id();

        $scdb->insert('learner_prison_courses', 
        [
            'learnerID' => $newLeadID,
            'courseID' => $id,
            'cohortID' => $ccid
        ]);
        header("Location: view-prison-cohort.php?cid=" . $id . "&ccid=" . $ccid);
    }
    else
    {
        $newFailMessage = "A learner with that email address or phone number already exists: " . $existing->firstName . " " . $existing->lastName;
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['upload_learners'] == 'upload_learners') 
{
    $fileMimes = array(
        'text/x-comma-separated-values',
        'text/comma-separated-values',
        'application/octet-stream',
        'application/vnd.ms-excel',
        'application/x-csv',
        'text/x-csv',
        'text/csv',
        'application/csv',
        'application/excel',
        'application/vnd.msexcel',
        'text/plain'
    );
	if ($_FILES['fileToUpload']['size'] > 0 && is_uploaded_file($_FILES['fileToUpload']['tmp_name']) && in_array($_FILES['fileToUpload']['type'], $fileMimes))
    {
        $existingLearners = [];
        $file = fopen($_FILES['fileToUpload']['tmp_name'], 'r');
		fgetcsv($file);
        while (($line = fgetcsv($file, 2000, ",")) !== FALSE) 
        {
            if (strpos($line[1], "A") !== false)
            {
                $scdb->insert('prison_leads', 
                [
                    'firstName' => isset($line[2]) ? $line[2] : "",
                    'lastName' => isset($line[3]) ? $line[3] : "",
                    'address1' => isset($line[4]) ? $line[4] : "",
                    'address2' => isset($line[5]) ? $line[5] : "",
                    'address3' => isset($line[6]) ? $line[6] : "",
                    'postcode' => isset($line[7]) ? $line[7] : "",
                    'emailAddress' => isset($line[8]) ? $line[8] : "",
                    'tel' => isset($line[9]) ? $line[9] : "",
                    'gender' => isset($line[10]) ? $line[10] : "",
                    'dob' => isset($line[11]) ? $line[11] : "",
                    'ni' => isset($line[12]) ? $line[12] : "",
                    'license' => isset($line[13]) ? $line[13] : "",
                    'vehicle' => isset($line[14]) ? $line[14] : "",
                    'served' => isset($line[15]) ? $line[15] : "",
                    'cv' => isset($line[16]) ? $line[16] : "",
                    'unable' => isset($line[17]) ? $line[17] : "",
                    'unableInfo' => isset($line[18]) ? $line[18] : "",
                    'health' => isset($line[19]) ? $line[19] : "",
                    'releaseDate' => isset($line[20]) ? $line[20] : "",
                    'releaseArea' => isset($line[21]) ? $line[21] : "",
                    'releaseType' => isset($line[22]) ? $line[22] : "",
                    'licenseRestrictions' => isset($line[23]) ? $line[23] : "",
                    'otherQuals' => isset($line[24]) ? $line[24] : "",
                    'workDelay' => isset($line[25]) ? $line[25] : "",
                    'careerGoals' => isset($line[26]) ? $line[26] : ""
                ]);

                $newLeadID = $scdb->getInsert_Id();

                $scdb->insert('learner_prison_courses', 
                [
                    'learnerID' => $newLeadID,
                    'courseID' => $id,
                    'cohortID' => $ccid
                ]);
            }
            else
            {
                $existing = $scdb->get_row("SELECT ID, firstName, lastName FROM prison_leads WHERE emailAddress = '" . $line[6] . "' OR tel = '" . $line[7] . "';");
                if (!isset($existing) || $existing == null)
                {
                    array_push($existingLearners, $existing->firstName . " " . $existing->lastName);
                    $inCohort = $scdb->get_var("SELECT COUNT(ID) FROM learner_prison_courses WHERE learnerID = " . $existing->ID . " AND cohortID = " . $ccid . ";");
                    if ($inCohort == 0)
                    {
                        $scdb->insert('learner_prison_courses', 
                        [
                            'learnerID' => $existing->ID,
                            'courseID' => $id,
                            'cohortID' => $ccid
                        ]);
                    }
                }
            }
        }
        fclose($file);
	}
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['upload_register'] == 'upload_register') 
{
    $fileMimes = array(
        'text/x-comma-separated-values',
        'text/comma-separated-values',
        'application/octet-stream',
        'application/vnd.ms-excel',
        'application/x-csv',
        'text/x-csv',
        'text/csv',
        'application/csv',
        'application/excel',
        'application/vnd.msexcel',
        'text/plain'
    );
	if ($_FILES['fileToUpload']['size'] > 0 && is_uploaded_file($_FILES['fileToUpload']['tmp_name']) && in_array($_FILES['fileToUpload']['type'], $fileMimes))
    {
        $existingLearners = [];
        $file = fopen($_FILES['fileToUpload']['tmp_name'], 'r');
		fgetcsv($file);
        while (($line = fgetcsv($file, 1000, ",")) !== FALSE) 
        {
            $existing = $scdb->get_row("SELECT ID FROM prison_leads WHERE ID = '" . $line[0] . "';");
            if (isset($existing))
            {
                $date = isset($line[2]) ? strtotime($line[2]) : 0;
                $start = isset($line[3]) ? strtotime($line[3]) : 0;
                $end = isset($line[4]) ? strtotime($line[4]) : 0;
                $scdb->insert('prison_aim_register', 
                [
                    'learnerID' => isset($line[0]) ? $line[0] : "",
                    'cohortAimID' => isset($line[1]) ? $line[1] : "",
                    'sessionDate' => $date,
                    'sessionStart' => $start,
                    'sessionEnd' => $end,
                    'mark' => isset($line[5]) ? $line[5] : "",
                    'lateness' => isset($line[6]) ? $line[6] : "",
                    'reason' => isset($line[7]) ? $line[7] : ""
                ]);
            }
        }
        fclose($file);
	}
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
	<div class="loader">
		<div class="loader__figure"></div>
		<p class="loader__label">View Cohort</p>
	</div>
</div>

<script>
    $(document).ready(function()
    {
        $('a[data-toggle="tab"]').on('show.bs.tab', function(e) 
        {
            localStorage.setItem('activeTab', $(e.target).attr('href'));
        });
        let found = false;
        console.log(Array.from(document.getElementById("myTab").getElementsByTagName('li')));
        Array.from(document.getElementById("myTab").getElementsByTagName('li')).forEach((element) => 
        {
            console.log("#" + element.getElementsByTagName('a')[0].href.split("#")[1]);
            console.log(localStorage.getItem("activeTab"));
            if ("#" + element.getElementsByTagName('a')[0].href.split("#")[1] == localStorage.getItem("activeTab"))
            {
                $('#myTab a[href="#' + element.getElementsByTagName('a')[0].href.split("#")[1] + '"]').tab('show');
                found = true;
            }
        });
        if (!found)
        {
            var activeTab = document.getElementById("myTab").getElementsByTagName('li')[0].getElementsByTagName('a')[0];
            if(activeTab)
            {
                $('#myTab a[href="#' + activeTab.href.split("#")[1] + '"]').tab('show');
            }
        }
    });
</script>

<div id="main-wrapper">
    <?php
    get_topbar();
    get_leftbar();
    ?>
	<div class="page-wrapper">
		<div class="container-fluid">
            <?php
                $crumbs = array("Home=index.php", "HMP Courses=prison-courses.php", "View Course=view-prison-course.php?ccid=" . $id, "View Cohort");
                echo get_breadcrumbs("View Cohort", $crumbs); 
            ?> 

			<!--- PAGE CONTENT --->
			<div class="row">
				<div class="col-12">
                    <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#overview" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Overview</span></a></li>
                        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#registers" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Registers</span></a> </li>
                        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#add" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Add Learners</span></a> </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="overview" role="tabpanel">
                            <?php include('prison-cohort-overview.php');?>
                        </div>
                        
                        <div class="tab-pane" id="registers" role="tabpanel">
                            <?php include('prison-cohort-register.php');?>
                        </div>								

                        <div class="tab-pane" id="add" role="tabpanel">
                            <?php include('prison-cohort-add.php');?>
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
<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
<script>
    $(function () 
    {
        $('.dropify').dropify();

    });
</script>
<script>
    $(function () {
        $('#example').DataTable({
            "order": [
                [0, 'desc']
            ],
            "displayLength": 25,
        });
    });

    $(function () {
        $('#example2').DataTable({
            "order": [
                [0, 'desc']
            ],
            "displayLength": 25,
        });
    });
</script>
</body>

</html>