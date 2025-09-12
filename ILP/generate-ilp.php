<?php
include 'validate.php'; 
use Dompdf\Dompdf;
use mikehaertl\pdftk\Pdf;
use setasign\Fpdi\Fpdi;

$type = isset($_GET['type']) ? $_GET['type'] : "";

$newFolder = "../uploaded_docs/";
$fileName = $learnerCourse->ID . "_" . $type . "_ILP.pdf";

$courseName = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $learnerCourse->courseID . "';");
$cohortNumber = $scdb->get_var("SELECT cohortNumber FROM course_cohorts WHERE ID = '" . $learnerCourse->cohortID . "';");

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

$learner = $scdb->get_row("SELECT ID, firstName, lastName, dob FROM leads WHERE ID = '" . $learnerCourse->learnerID . "';");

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
                <div style='width: 75%;'><img src='../assets/images/nct-logo.png'></div>
                <div style='width: 25%;'></div>
            </div>
        </header>
        <main>
        <table>
            <thead>
                <tr>
                    <td colspan='2'>Individual Learning Plan</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Learner Name:</td>
                    <td>" . $learner->firstName . " " . $learner->lastName . "</td>
                </tr>
                <tr>
                    <td>Course Name:</td>
                    <td>" . $courseName . "</td>
                </tr>
                <tr>
                    <td>Cohort ID:</td>
                    <td>" . $cohortNumber . "</td>
                </tr>
                <tr>
                    <td>Start Date:</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Learner signature:</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Tutor Signature:</td>
                    <td></td>
                </tr>
            </tbody>
        </table>";

$pageFooter = "
        </main>
    </body>
</html>";

$ratingHeaders = $scdb->get_results("SELECT * FROM course_ilp_headers WHERE courseID = '" . $learnerCourse->courseID . "' AND type = 'rating' AND active = 1;");
$textHeaders = $scdb->get_results("SELECT * FROM course_ilp_headers WHERE courseID = '" . $learnerCourse->courseID . "' AND type = '" . $type . "' AND active = 1;");

$allHeaders = array_merge($ratingHeaders, $textHeaders);
$questionTablesHTML = "";

foreach ($allHeaders as $header)
{
    $questionTablesHTML .= "
        <table style='margin-top:25px;'>
            <thead>
                <tr>
                    <td colspan='2'>" . $header->title . "</td>
                </tr>
                <tr>
                    <td>Question</td>
                    <td>Answer</td>
                </tr>
            </thead>
            <tbody>
    ";

    $answeredQuestions = $scdb->get_results("SELECT * FROM learner_course_ilp lci LEFT JOIN course_ilp ci ON lci.questionID = ci.ID WHERE lci.learnerCourseID = '" . $learnerCourse->ID . "' AND lci.type = '" . $type . "' AND ci.headerID = '" . $header->ID . "';");
    foreach ($answeredQuestions as $answer)
    {
        $question = $scdb->get_var("SELECT title FROM course_ilp WHERE ID = '" . $answer->questionID . "';");
        $questionTablesHTML .= "
        <tr>
            <td>" . $question . "</td>
            <td>" . $answer->answer . "</td>
        </tr>
        ";
    }

    $questionTablesHTML .= "
            </tbody>
        </table>
    ";
}

$html = $pageHeader . $questionTablesHTML . $pageFooter;

$dompdf = new DOMPDF();
$dompdf->setPaper('A4', 'portrait');
$dompdf->load_html($html);
$dompdf->render();
$output = $dompdf->output();
$file = '../uploaded_docs/' . $fileName;
$fpc = file_put_contents($file, $output);

$updated = $scdb->query("UPDATE learner_courses SET " . $type . "ILPDoc = '" . $fileName . "' WHERE ID = '" . $learnerCourse->ID . "';");

// tutorSignature

$newFolder = "../uploaded_docs/";

class GeneratePDF 
{
    private $directory;
    private $filename;
    private $sigs = [];

    public function generate($data) 
    {
        global $fileName;
        global $newFolder;
        global $doc;
        global $details;
        global $scdb;
        $this->directory = $newFolder;
        $this->filename = $fileName;
        $pdf = new Pdf('../uploaded_docs/' . $this->filename);
        $pdf->fillForm($data)
            ->flatten()
            ->saveAs($this->directory . $this->filename);

        if($this->sigs) 
        {
            $this->writeSignatures();
        }

        return $this->filename;
    }

    public function writeSignature($sig, $page = 4, $x = 50, $y = 135, $w = 200, $h = 10, $inline = true) 
    {
        $this->sigs[$page][] = 
        [
            'sig' => $sig,
            'x' => $x,
            'y' => $y,
            'w' => $w,
            'h' => $h,
            'inline' => $inline
        ];
    }

    public function writeSignatures() 
    {
        global $newFolder;
        include '../fpdi/autoload.php';
        include '../portal/vendor/setasign/fpdf/fpdf.php';

        $fileName = $newFolder . $this->filename;
        $pdf = new Fpdi();
        $pageCount = $pdf->setSourceFile($fileName);

        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) 
        {
            $tplIdx = $pdf->importPage($pageNo);
            $pdf->AddPage();
            $pdf->useTemplate($tplIdx);

            if (array_key_exists($pageNo, $this->sigs)) 
            {
                foreach ($this->sigs[$pageNo] as $sig) 
                {
                    extract($sig);
                    $base64_data = substr($sig, strpos($sig, ',') + 1);
                    $image_data = base64_decode($base64_data);
                    $dir = "./files/sig/";

                    if (!file_exists($dir)) 
                    {
                        mkdir($dir, 755, true);
                    }

                    $image = $dir . "test.png";

                    $file = fopen($image, 'w');
                    fwrite($file, $image_data);
                    fclose($file);

                    if($inline) 
                    {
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

$data = [];

$pdf = new GeneratePDF;

$learnerSignature = $scdb->get_row("SELECT learnerSignature FROM onboarding_signature WHERE leadID = '" . $learnerCourse->learnerID . "';")->learnerSignature;
$pdf->writeSignature($learnerSignature, 1, 100, 85, 90, 8.2);
$response = $pdf->generate([]);

switch($type)
{
    case 'start':
        $fileType = 77;
        break;
    case 'middle':
        $fileType = 76;
        break;
    case 'end':
        $fileType = 75;
        break;
}

$inserted = $scdb->insert('learner_docs',
[
    'leadID' => $learnerCourse->learnerID,
    'docName' => $fileName,
    'displayName' => ucfirst($type) . ' ILP',
    'fileType' => $fileType
]);

header("Location: thanks.php");

?>