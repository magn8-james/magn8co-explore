<?php
include 'validate.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
// SIGN
use mikehaertl\pdftk\Pdf;
use setasign\Fpdi\Fpdi;

if ($details->docType == "exit-review")
{
    $doc = $scdb->get_row("SELECT * FROM cohort_exit_reviews WHERE ID = '" . $id . "';");
    $filePath = $doc->filePath;
    $lid = $doc->learnerID;
    $cid = explode("_", explode("/", $doc->filePath)[1])[0];
    $newFolder = "../portal/exit_reviews/";
    $fileName = "_" . $lid . "_exit_review.pdf";
}
else if ($details->docType == "timesheet")
{
    $doc = $scdb->get_row("SELECT * FROM cohort_timesheets WHERE ID = '" . $id . "';");
    $filePath = $doc->filePath;
    $lid = $doc->learnerID;
    $cid = explode("_", explode("/", $doc->filePath)[1])[0];
    $newFolder = "../portal/timesheets/";
    $fileName = "_" . $lid . "_timesheet.pdf";
}
else
{
    $doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
    $filePath = $doc->docName;
    $lid = $doc->leadID;
    $newFolder = "../uploaded_docs/";
    $fileName = "_Signed_Learner_Paperwork.pdf";
}

$sig = $scdb->get_results("SELECT * FROM onboarding_signature WHERE leadID = '" . $lid . "'", ARRAY_A)[0];

class GeneratePDF {
    private $directory;
    private $filename;
    private $sigs = [];

    public function generate($data, $lid) {
        global $fileName;
        global $newFolder;
        global $details;
        global $scdb;
        $this->directory = $newFolder;
        if ($details->docType == "exit-review")
        {
            $exitFilePath = $scdb->get_var("SELECT filePath FROM cohort_exit_reviews WHERE ID = '" . $details->docID . "';");
            $this->filename = explode("/", $exitFilePath)[1];
            $pdf = new Pdf('../portal/exit_reviews/' . $this->filename);
        }
        else if ($details->docType == "timesheet")
        {
            $timeFilePath = $scdb->get_var("SELECT filePath FROM cohort_timesheets WHERE ID = '" . $details->docID . "';");
            $this->filename = explode("/", $timeFilePath)[1];
            $pdf = new Pdf('../portal/timesheets/' . $this->filename);
        }
        else
        {
            $pdf = new Pdf('../blank_paperwork/ILA_Blank.pdf');
        }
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

if ($details->docType == "exit-review")
{
    $pdf->writeSignature($sig['learnerSignature'], 1, 41.8, 275.5, 66, 9.525);
    $response = $pdf->generate([], $lid);
    $filename = $lid . "_" . $id . "_Signed_Exit_Review.pdf";
    $check = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '".$lid."' AND docName = '".$filename."'");
    if(!$check)
    {
        $inserted = $scdb->insert('learner_docs',
        [
            'leadID' => $lid, 
            'docName' => $filename, 
            'displayName' => 'Learner Signed Exit Review'
        ]);
    }
}
else if ($details->docType == "timesheet")
{
    $pdf->writeSignature($sig['learnerSignature'], 1, 49, 279, 50, 10);
    $response = $pdf->generate([], $lid);
    $timeFilePath = $scdb->get_var("SELECT filePath FROM cohort_timesheets WHERE ID = '" . $details->docID . "';");
    $filename = "../portal/" . $timeFilePath;
    $check = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '" . $lid . "' AND docName = '" . $filename . "';");
    if(!$check)
    {
        $inserted = $scdb->insert('learner_docs',
        [
            'leadID' => $lid, 
            'docName' => $filename, 
            'displayName' => 'Learner Signed Timesheet'
        ]);
    }
}
else
{
    $pdf->writeSignature($sig['learnerSignature'], 4, 45, 175, 280, 20);
    $pdf->writeSignature($sig['learnerSignature'],  4, 45, 238, 280, 20);
    $response = $pdf->generate($data, $lid);
    $filename = $lid . "_Signed_Learner_Paperwork.pdf";
    $check = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '".$lid."' AND docName = '".$filename."'");
    if(!$check)
    {
        $inserted = $scdb->insert('learner_docs',
        [
            'leadID' => $lid, 
            'docName' => $filename, 
            'displayName' => 'Learner Signed Paperwork'
        ]);
    }
}

header('Location: esignCertificate.php');
?>