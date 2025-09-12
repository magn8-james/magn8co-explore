<?php
include 'validate.php'; 
use Dompdf\Dompdf;
use mikehaertl\pdftk\Pdf;
use setasign\Fpdi\Fpdi;

$doc = $scdb->get_row("SELECT * FROM cohort_exit_reviews WHERE ID = '" . $id . "';");
$filePath = "/portal/" . $doc->filePath;
$lid = $doc->learnerID;
$cid = explode("_", explode("/", $doc->filePath)[1])[0];
$newFolder = "../portal/exit_reviews/";
$fileName = "_" . $lid . "_exit_review.pdf";

// RECREATE DOC

$mainCohort = $scdb->get_row("SELECT *, cc.sof AS sof FROM course_cohorts cc LEFT JOIN courses c ON cc.courseID = c.ID LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID LEFT JOIN accounts a ON a.ID = ca.tutorID LEFT JOIN our_aims oa ON oa.ID = ca.aimID WHERE ca.ID = " . $cid . ";");

$funderLogo = $scdb->get_var("SELECT logo FROM funders WHERE ID = '" . $mainCohort->sof . "';");
$funderLogo = $funderLogo != "" ? "<img src='../uploaded_docs/" . $funderLogo . "'>" : "<h3>" . date("Y", strtotime("-1 year")) . "-" . date("Y") . "</h3>";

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
                <div style='width: 50%; float: right;'><img src='../assets/images/nct-logo.png'></div>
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
$file = PATH . '/portal/exit_reviews/' . $cid . '_' . $lid . '_exit_review.pdf';
$fpc = file_put_contents($file, $output);
$file = 'exit_reviews/' . $cid . '_' . $lid . '_exit_review.pdf';

$updated = $scdb->query("UPDATE cohort_exit_reviews SET
    filePath = '" . $file . "'
    WHERE ID = '" . $review->ID . "';"
);

// tutorSignature

$doc = $scdb->get_row("SELECT * FROM cohort_exit_reviews WHERE ID = '" . $id . "';");
$filePath = "/portal/" . $doc->filePath;
$lid = $doc->learnerID;
$cid = explode("_", explode("/", $doc->filePath)[1])[0];
$newFolder = "../portal/exit_reviews/";
$fileName = "_" . $lid . "_exit_review.pdf";

class GeneratePDF {
    private $directory;
    private $filename;
    private $sigs = [];

    public function generate($data, $lid) 
    {
        global $fileName;
        global $newFolder;
        global $doc;
        global $details;
        global $scdb;
        $this->directory = $newFolder;
        $this->filename = explode("/", $doc->filePath)[1];
        $pdf = new Pdf('../portal/exit_reviews/' . $this->filename);
        $pdf->fillForm($data)
            ->flatten()
            ->saveAs($this->directory . $this->filename);

        if($this->sigs) {
            $this->writeSignatures();
        }

        return $this->filename;
    }

    public function writeSignature($sig, $page = 4, $x = 50, $y = 135, $w = 200, $h = 10, $inline = true) {
        $this->sigs[$page][] = [
            'sig' => $sig,
            'x' => $x,
            'y' => $y,
            'w' => $w,
            'h' => $h,
            'inline' => $inline
        ];
    }

    public function writeSignatures() {
        global $newFolder;
        include '../fpdi/autoload.php';
        include '../portal/vendor/setasign/fpdf/fpdf.php';

        $fileName = $newFolder . $this->filename;

        $pdf = new Fpdi();

        $pageCount = $pdf->setSourceFile($fileName);

        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
            $tplIdx = $pdf->importPage($pageNo);

            $pdf->AddPage();

            $pdf->useTemplate($tplIdx);

            if (array_key_exists($pageNo, $this->sigs)) {

                foreach ($this->sigs[$pageNo] as $sig) {

                    extract($sig);

                    $base64_data = substr($sig, strpos($sig, ',') + 1);

                    $image_data = base64_decode($base64_data);

                    $dir = "./files/sig/";

                    if (!file_exists($dir)) {
                        mkdir($dir, 755, true);
                    }

                    $image = $dir . "test.png";

                    $file = fopen($image, 'w');
                    fwrite($file, $image_data);
                    fclose($file);

                    if($inline) {
                        list($width, $height, $type, $attr) = getimagesize($image);

                        $max_height = $h;
                        $ratio = $max_height / $height;
                        $w = $width * $ratio;

                    }

                    $pdf->Image($image, $x, $y, $w, $h);
                }
            }
        }

        $pdf->Output("F", $this->directory . $this->filename);
        //$pdf->Output("D");
    }
}

//$data = [];

$pdf = new GeneratePDF;

$tutorSignature = $scdb->get_row("SELECT signature FROM accounts WHERE ID = '" . $doc->completedBy . "';")->signature;
$pdf->writeSignature($tutorSignature, 1, 142.169, 275.5, 66.675, 9.525);
$response = $pdf->generate([], $lid);
$filename = $lid . "_" . $cid . "_signed_exit_review.pdf";

header("Location: /esign/esign-paperwork.php");

?>