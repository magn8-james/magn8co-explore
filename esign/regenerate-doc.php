<?php
include 'validate.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
use Dompdf\Dompdf;

if ($details->docType == "exit-review") {
    $doc = $scdb->get_row("SELECT * FROM cohort_exit_reviews WHERE ID = '" . $id . "';");
    $filePath = "/portal/" . $doc->filePath;
    $lid = $doc->learnerID;
    $cid = explode("_", explode("/", $doc->filePath)[1])[0];
    $newFolder = "../portal/exit_reviews/";
    $fileName = "_" . $lid . "_exit_review.pdf";
} else {
    $doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
    $filePath = "/uploaded_docs/" . $doc->docName;
    $lid = $doc->leadID;
    $newFolder = "../uploaded_docs/";
    $fileName = "_Signed_Learner_Paperwork.pdf";
}

// RECREATE DOC

$mainCohort = $scdb->get_row("SELECT * FROM course_cohorts cc LEFT JOIN courses c ON cc.courseID = c.ID LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID LEFT JOIN accounts a ON a.ID = ca.tutorID LEFT JOIN our_aims oa ON oa.ID = ca.aimID WHERE ca.ID = " . $cid . ";");

$tutors = [$mainCohort->tutorID, $mainCohort->supportTutorID];

$tutorList = "";
foreach ($tutors as $tutorID) {
    $tutor = $scdb->get_row("SELECT * FROM accounts WHERE ID = " . $tutorID . ";");
    if (strlen($tutorList) != 0) {
        $tutorList .= "<br>";
    }
    $tutorList .= $tutor->firstName . " " . $tutor->lastName;
}

$review = $scdb->get_row("SELECT * FROM cohort_exit_reviews WHERE cohortID = '" . $mainCohort->cohortID . "' AND learnerID = '" . $lid . "';");
$learner = $scdb->get_row("SELECT ID, firstName, lastName, dob FROM leads WHERE ID = '" . $lid . "';");
$tutorName = $scdb->get_row("SELECT firstName, lastName FROM accounts WHERE ID = " . $review->completedBy . ";");
$tutorName = $tutorName->firstName . " " . $tutorName->lastName;

$learningPlan = $review->learningPlan == 1 ? "Yes" : "No";
$needs = $review->needs == 1 ? "Yes" : "No";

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
                background-color: #0C80C0;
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
            <div style='width:100%;float:right;text-align:right;margin-right:50px'>
                <img src='assets/images/b2w-logo.png'>
            </div>
        </header>
        <footer>
            <table style='margin-top:25px;'>
                <thead>
                    <tr>
                        <td colspan='2'>Learner Declaration</td>
                        <td colspan='2'>Tutor Declaration</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Name:</td>
                        <td>" . $learner->firstName . " " . $learner->lastName . "</td>
                        <td>Name:</td>
                        <td>" . $tutorList . "</td>
                    </tr>
                    <tr>
                        <td>Sign:</td>
                        <td></td>
                        <td>Sign:</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Date:</td>
                        <td>" . date("jS F Y", time()) . "</td>
                        <td>Date:</td>
                        <td>" . date("jS F Y", time()) . "</td>
                    </tr>
                </tbody>
            </table>
        </footer>
        <main>";

$pageFooter = "
        </main>
    </body>
</html>";

$detailsHTML = "
<p><strong style='font-size: 24px;'>Learner Exit Review</strong></p>
<table>
    <thead>
        <tr>
            <td colspan='2'>Learner Details</td>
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
            <td>Programme Title</td>
            <td>" . $mainCohort->courseName . "</td>
        </tr>
        <tr>
            <td>Has the learner completed their learning plan?</td>
            <td>" . $learningPlan . "</td>
        </tr>
        <tr>
            <td>In your opinion, has the learner's needs been met?</td>
            <td>" . $needs . "</td>
        </tr>
    </tbody>
</table>
";

$tutorHTML = "
<table style='margin-top: 25px;'>
    <thead>
        <tr>
            <td>Tutor Comments</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>" . $review->tutor . "</td>
        </tr>
    </tbody>
</table>
";

$learnerHTML = "
<table style='margin-top: 25px;'>
    <thead>
        <tr>
            <td colspan='2'>Learner Comments</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Please explain how the programme has supported you to achieve your intended outcome:</td>
            <td>" . $review->support . "</td>
        </tr>
        <tr>
            <td>Do you feel the experience has met your expectations:</td>
            <td>" . $review->expectations . "</td>
        </tr>
        <tr>
            <td>Please list key achievements/qualifications achieved on the course and the support you received:</td>
            <td>" . $review->achievements . "</td>
        </tr>
    </tbody>
</table>
";

$html = $pageHeader . $detailsHTML . $tutorHTML . $learnerHTML . $pageFooter;

$dompdf = new DOMPDF();
$dompdf->setPaper('A4', 'portrait');
$dompdf->load_html($html);
$dompdf->render();
$output = $dompdf->output();
$filepath = generateFile($fileName, "/learner_docs/", $output);
var_dump($filepath);

if ($details->docType == "exit-review") {
    $updated = $scdb->query(
        "UPDATE cohort_exit_reviews SET
    filePath = '" . $filepath . "'
    WHERE ID = '" . $review->ID . "';"
    );
} else {
    $updated = $scdb->query(
        "UPDATE learner_docs SET
    docName = '" . $filepath . "'
    WHERE ID = '" . $id . "';"
    );
}

header('Location: esign-paperwork.php');
