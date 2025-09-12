<?php
include 'validate.php'; 
use Dompdf\Dompdf;
use mikehaertl\pdftk\Pdf;
use setasign\Fpdi\Fpdi;

$doc = $scdb->get_row("SELECT * FROM cohort_timesheets WHERE ID = '" . $id . "';");
$filePath = "/portal/" . $doc->filePath;
$lid = $doc->learnerID;
$cid = explode("_", explode("/", $doc->filePath)[1])[0];
$newFolder = "../portal/timesheets/";
$fileName = "_" . $lid . "_timesheet.pdf";

$mainCohort = $scdb->get_row("SELECT *, cc.sof AS sof FROM course_cohorts cc LEFT JOIN courses c ON cc.courseID = c.ID LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID LEFT JOIN accounts a ON a.ID = ca.tutorID LEFT JOIN our_aims oa ON oa.ID = ca.aimID WHERE ca.ID = " . $cid . ";");

$funderLogo = $scdb->get_var("SELECT logo FROM funders WHERE ID = '" . $mainCohort->sof . "';");
$funderLogo = $funderLogo != "" ? "<img src='../uploaded_docs/" . $funderLogo . "'>" : "";

$tutors = [$mainCohort->tutorID, $mainCohort->supportTutorID];

$tutorList = "";
foreach ($tutors as $tutorID)
{
    $tutor = $scdb->get_row("SELECT * FROM accounts WHERE ID = " . $tutorID . ";");
    if (strlen($tutorList) != 0)
    {
        $tutorList .= "<br>";
    }
    $tutorList .= $tutor->firstName . " " . $tutor->lastName;
}

$learner = $scdb->get_row("SELECT ID, firstName, lastName, dob FROM leads WHERE ID = '" . $lid . "';");
$timesheet = $scdb->get_row("SELECT * FROM cohort_timesheets WHERE cohortID = '" . $mainCohort->cohortID . "' AND learnerID = '" . $lid . "';");
if (!isset($timesheet))
{
    $inserted = $scdb->insert("cohort_timesheets",
    [
        "learnerID" => $lid,
        "cohortID" => $mainCohort->cohortID,
        "tutor" => $auid,
        "recordedOn" => time()
    ]);
    $timesheet = $scdb->get_row("SELECT * FROM cohort_timesheets WHERE cohortID = '" . $mainCohort->cohortID . "' AND learnerID = '" . $lid . "';");
}

$pageHeader = "
<html>
    <head>
        <style>
            @font-face 
            {
                font-family: 'Lato_Bold';
                src: url('https://the-pbl.com/portal/api/fonts/Lato-Bold.ttf') format('truetype');
                font-weight: bold;
                font-style: normal;
            }
            @font-face 
            {
                font-family: Lato-Black;
                src: url('https://the-pbl.com/portal/api/fonts/Lato-Black.ttf') format('truetype');
            }
            @font-face 
            {
                font-family: 'Lato_Reg';
                src: url('https://the-pbl.com/portal/api/fonts/Lato-Regular.ttf') format('truetype');
                font-weight: normal;
                font-style: normal;
            }
            @page 
            { 
                margin: 100px 0px 40px; 
            }	
            header 
            { 
                position: fixed; top: -100px; left: 0px; right: 0px; height: 130px; 
            }
            footer 
            { 
                position: fixed; 
                bottom: -60px; 
                left: 0px; 
                right: 0px; 
                height: 120px; 
            }
            main 
            {
                margin: 55px 70px 70px;
            }
            .title 
            { 
                font-family:'Lato_Bold', sans serif; 
                font-size:20px;
                font-weight:700;
                line-height:1;
            }
            header 
            { 
                font-family:'Lato_Reg', sans serif; 
                font-size:15px;
                font-weight:400;
                line-height:1; 
            }
            footer 
            { 
                height: 200px;
                font-family:'Lato_Reg', sans serif; 
                font-size:11px;
                font-weight:400;
                text-align:center;
                padding-top:15px; 
            }
            strong 
            {
                font-family:'Lato_Bold', sans serif;
                font-size:18px;
            }
            p 
            { 
                font-family:'Lato_Reg', sans serif; 
                font-size:13px;
                font-weight:400; 
            }
            a 
            { 
                page-break-after: never; 
            }
            table
            {
                width: 100%;
                line-height: 20px;
            }
            tbody tr td
            {
                border: 1px solid #333333;
            }
            tbody tr:nth-child(odd)
            {
                background-color: #EEEEEE;
            }
            thead
            {
                background-color: #211048;
                color: white;
                font-weight: 600;
            }
            td
            {
                padding: 5px;
            }
        </style>
    </head>
    <body>
        <header>
            <div style='width:100%; display: flex;'>
                <div style='width: 25%;'>" . $funderLogo . "</div>
                <div style='width:25%;float:right;text-align:right;margin-right:50px'><img src='../assets/images/nct-logo.png'></div>
            </div>
            <div style='width:100%; display: flex;'>
                <div style='width: 25%;'><h3>" . date("Y", strtotime("-1 year")) . "-" . date("Y") . "</h3></div>
            </div>
        </header>
        <main>";

$pageFooter = "
        </main>
    </body>
</html>";

$detailsHTML = "
<p><strong style='font-size: 24px;'>Learner Timesheet</strong></p>
<table>
    <thead>
        <tr>
            <td colspan='2'>Timesheet Details</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Learner Name:</td>
            <td>" . $learner->firstName . " " . $learner->lastName . "</td>
        </tr>
        <tr>
            <td>DOB:</td>
            <td>" . date("jS F Y", strtotime($learner->dob)) . "</td>
        </tr>
        <tr>
            <td>Learner Signature:</td>
            <td></td>
        </tr>
        <tr>
            <td>Learner Signature Date:</td>
            <td></td>
        </tr>
        <tr>
            <td>Tutor Signature:</td>
            <td></td>
        </tr>
        <tr>
            <td>Tutor Signature Date:</td>
            <td></td>
        </tr>
    </tbody>
</table>
";

$allAims = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $mainCohort->cohortID . "' ORDER BY ID ASC");
$courseStart = 0;
$coursePlannedEnd = 0;
$totalPLH = 0;
foreach ($allAims as $aim)
{
    $totalPLH += $aim->plh;
    if (strtotime($aim->start_date) < $courseStart || $courseStart == 0)
    {
        $courseStart = strtotime($aim->start_date);
    }
    if (strtotime($aim->end_date) < $coursePlannedEnd || $coursePlannedEnd == 0)
    {
        $coursePlannedEnd = strtotime($aim->end_date);
    }
}

$logTopHTML = "
<table style='margin-top:25px;'>
    <thead>
        <tr>
            <td colspan='5'>Timesheet Log</td>
        </tr>
        <tr>
            <td>Date</td>
            <td>Activity</td>
            <td>Feedback</td>
            <td>GLH</td>
            <td>Session Type</td>
        </tr>
    </thead>
    <tbody>
";

$logBottomHTML = "
    </tbody>
</table>
";

$logDataHTML = "";
$totalGLH = 0;
foreach ($allAims as $aim) 
{
    $sessions = $scdb->get_results("SELECT * FROM cohort_aim_register WHERE cohortAimID = '" . $aim->ID . "' AND learnerID = '" . $lid . "';");

    foreach ($sessions as $session) 
    {
        $totalGLH += $session->sessionLength;
        $regDate = $session->regDate;
        $activity = $scdb->get_var("SELECT activity FROM timesheet_feedback WHERE registerID = '" . $session->ID . "';");
        $feedback = $scdb->get_var("SELECT note FROM timesheet_feedback WHERE registerID = '" . $session->ID . "';");
        $mark = $session->attended == "Present" || $session->attended == "Partial Session" ? $session->sessionLength : $session->attended . " Absence";

        $logDataHTML .= "
        <tr>
            <td>" . date("jS F Y", strtotime($regDate)) . "</td>
            <td>" . $activity . "</td>
            <td>" . $feedback . "</td>
            <td>" . $mark . "</td>
            <td>" . $session->sessionType . "</td>
        </tr>
        ";
    }
    array_push($allSessions, $sessions);
}

$courseDetailsHTML = "
<table style='margin-top:25px;'>
    <thead>
        <tr>
            <td colspan='2'>Course Details</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Cohort Number</td>
            <td>" . $mainCohort->cohortNumber . "</td>
        </tr>
        <tr>
            <td>Programme Title</td>
            <td>" . $mainCohort->courseName . "</td>
        </tr>
        <tr>
            <td>Qualification Code</td>
            <td>" . $mainCohort->aimRef . "</td>
        </tr>
        <tr>
            <td>Start Date</td>
            <td>" . date("jS F Y", $courseStart) . "</td>
        </tr>
        <tr>
            <td>Planned End Date</td>
            <td>" . date("jS F Y", $coursePlannedEnd) . "</td>
        </tr>
        <tr>
            <td>Planned GLH</td>
            <td>" . $totalGLH . "/" . $totalPLH . " Hours</td>
        </tr>
        <tr>
            <td>Delivery Location</td>
            <td>" . $mainCohort->cohortLocation . "</td>
        </tr>
        <tr>
            <td>Tutors</td>
            <td>" . $tutorList . "</td>
        </tr>
    </tbody>
</table>
";

$html = $pageHeader . $detailsHTML . $courseDetailsHTML . $logTopHTML . $logDataHTML . $logBottomHTML . $pageFooter;

$dompdf = new DOMPDF();
$dompdf->setPaper('A4', 'portrait');
$dompdf->load_html($html);
$dompdf->render();
$output = $dompdf->output();
$file = PATH . '/portal/timesheets/' . $cid . '_' . $lid . '_timesheet.pdf';
$fpc = file_put_contents($file, $output);
$file = 'timesheets/' . $cid . '_' . $lid . '_timesheet.pdf';

$updated = $scdb->query("UPDATE cohort_timesheets SET
    filePath = '" . $file . "',
    recordedOn = '" . time() . "'
    WHERE ID = '" . $timesheet->ID . "';"
);

header("Location: esign-timesheet.php");

?>