<?php
include 'validate.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
$signature = $scdb->get_var("SELECT learnerSignature FROM onboarding_signature WHERE leadID = '" . $doc->leadID . "';");
$lid = $doc->leadID;

use mikehaertl\pdftk\Pdf;
use setasign\Fpdi\Fpdi;

class GeneratePDF 
{
    private $directory = '../uploaded_docs/';
    private $filename;
    private $sigs = [];

    public function generate($docName, $lid) 
    {
        $this->filename = $docName;
        $pdf = new Pdf('../uploaded_docs/' . $docName);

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
        include '../fpdi/autoload.php';
        include '../portal/vendor/setasign/fpdf/fpdf.php';

        $fileName = '../uploaded_docs/' . $this->filename;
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

$pdf = new GeneratePDF;
$pdf->writeSignature($signature, 6, 36, 235, 62, 9);
$pdf->writeSignature($signature, 11, 36, 168, 62, 9);
$response = $pdf->generate($doc->docName, $lid);

$inserted = $scdb->insert('learner_docs',
[
    'leadID' => $lid, 
    'docName' => $doc->docName, 
    'displayName' => 'ESFA Signed Paperwork'
]);

header('Location: esignCertificate.php');
?>