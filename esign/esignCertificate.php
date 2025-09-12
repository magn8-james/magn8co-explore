<?php
include 'validate.php';
include '../send-email.php';

include '../fpdi/autoload.php';
include '../portal/vendor/setasign/fpdf/fpdf.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

if (isset($_GET['docID'])) {
    $learnerSignedDocID = $_GET['docID'];
};


function getOS()
{

    $user_agent = $_SERVER['HTTP_USER_AGENT'];

    $os_platform =   "Bilinmeyen İşletim Sistemi";
    $os_array =   array(
        '/windows nt 10/i'      =>  'Windows 10',
        '/windows nt 6.3/i'     =>  'Windows 8.1',
        '/windows nt 6.2/i'     =>  'Windows 8',
        '/windows nt 6.1/i'     =>  'Windows 7',
        '/windows nt 6.0/i'     =>  'Windows Vista',
        '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
        '/windows nt 5.1/i'     =>  'Windows XP',
        '/windows xp/i'         =>  'Windows XP',
        '/windows nt 5.0/i'     =>  'Windows 2000',
        '/windows me/i'         =>  'Windows ME',
        '/win98/i'              =>  'Windows 98',
        '/win95/i'              =>  'Windows 95',
        '/win16/i'              =>  'Windows 3.11',
        '/macintosh|mac os x/i' =>  'Mac OS X',
        '/mac_powerpc/i'        =>  'Mac OS 9',
        '/linux/i'              =>  'Linux',
        '/ubuntu/i'             =>  'Ubuntu',
        '/iphone/i'             =>  'iPhone',
        '/ipod/i'               =>  'iPod',
        '/ipad/i'               =>  'iPad',
        '/android/i'            =>  'Android',
        '/blackberry/i'         =>  'BlackBerry',
        '/webos/i'              =>  'Mobile'
    );

    foreach ($os_array as $regex => $value) {
        if (preg_match($regex, $user_agent)) {
            $os_platform = $value;
        }
    }
    return $os_platform;
}

/**
 * Kullanicinin kullandigi internet tarayici bilgisini alir.
 * 
 * @since 2.0
 */
function getBrowser()
{
    $user_agent = $_SERVER['HTTP_USER_AGENT'];

    $browser        = "Bilinmeyen Tarayıcı";
    $browser_array  = array(
        '/msie/i'       =>  'Internet Explorer',
        '/firefox/i'    =>  'Firefox',
        '/safari/i'     =>  'Safari',
        '/chrome/i'     =>  'Chrome',
        '/edge/i'       =>  'Edge',
        '/opera/i'      =>  'Opera',
        '/netscape/i'   =>  'Netscape',
        '/maxthon/i'    =>  'Maxthon',
        '/konqueror/i'  =>  'Konqueror',
        '/mobile/i'     =>  'Handheld Browser'
    );

    foreach ($browser_array as $regex => $value) {
        if (preg_match($regex, $user_agent)) {
            $browser = $value;
        }
    }
    return $browser;
}

// Initialize default display name variable
$displayName = "Signed_Certificate"; // Default fallback display name

if ($details->docType == "exit-review") {
    $doc = $scdb->get_row("SELECT * FROM cohort_exit_reviews WHERE ID = '" . $id . "';");
    $filePath = "/portal/" . $doc->filePath;
    $lid = $doc->learnerID;
    $newFolder = "../portal/exit_reviews/";
    $fileName = "_" . $id . "_Signed_Exit_Review_Certificate.pdf";
    $displayName = "Exit_Review_Signed_Certificate";
} else if ($details->docType == "timesheet") {
    $doc = $scdb->get_row("SELECT * FROM cohort_timesheets WHERE ID = '" . $id . "';");
    $filePath = "/portal/" . $doc->filePath;
    $lid = $doc->learnerID;
    $newFolder = "../portal/timesheets/";
    $fileName = "_" . $id . "_signed_timesheet_certificate.pdf";
    $displayName = "Timesheet_Signed_Certificate";
} else if ($details->docType == "Onboarding Paperwork") {
    $doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
    if ($doc->fileType == 48) {
        $filePath =  $doc->docName;
        $lid = $doc->leadID;
        $newFolder = FILEPATH . "/esign_certificates/";
        $fileName = $lid . "_Signed_AEB_GLA_Certificate.pdf";
        $dbFileName = '/esign_certificate/s' . $fileName;
        $displayName = "AEB_GLA_Signed_Certificate";
    }
    if ($doc->fileType == 49) {
        $filePath =  $doc->docName;
        $lid = $doc->leadID;
        $newFolder = FILEPATH . "/esign_certificates/";
        $fileName = $lid . "_Signed_AEB_GMCA_Certificate.pdf";
        $dbFileName = '/esign_certificates/' . $fileName;
        $displayName = "AEB_GMCA_Signed_Certificate";
    }
    if ($doc->fileType == 51) {
        $filePath =  $doc->docName;
        $lid = $doc->leadID;
        $newFolder = FILEPATH . "/esign_certificates/";
        $fileName = $lid . "_Signed_AEB_WMCA_Certificate.pdf";
        $dbFileName = '/esign_certificates/' . $fileName;
        $displayName = "AEB_WMCA_Signed_Certificate";
    }
    if ($doc->fileType == 47) {
        $filePath = $doc->docName;
        $lid = $doc->leadID;
        $newFolder = FILEPATH . "/esign_certificates/";
        $fileName = $lid . "_Signed_DFE_Bootcamp_Certificate.pdf";
        $dbFileName = '/esign_certificates/' . $fileName;
        $displayName = "DFE_Learner_Signed_Certificate";
    }
    if ($doc->fileType == 50) {
        $filePath =  $doc->docName;
        $lid = $doc->leadID;
        $newFolder = FILEPATH . "/esign_certificates/";
        $fileName = $lid . "_Signed_WM_Bootcamp_Certificate.pdf";
        $dbFileName = '/esign_certificates/' . $fileName;
        $displayName = "WM_Bootcamp_Signed_Certificate";
    }
    if ($doc->fileType == 83) {
        $filePath =  $doc->docName;
        $lid = $doc->leadID;
        $newFolder = FILEPATH . "/esign_certificates/";
        $fileName = $lid . "_Signed_ASF_Enrolment_Certificate.pdf";
        $dbFileName = '/esign_certificates/' . $fileName;
        $displayName = "ASF_Enrolment_Signed_Certificate";
    }
} else {
    $doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
    $filePath =  $doc->docName;
    $lid = $doc->leadID;
    $newFolder = FILEPATH . "/esign_certificates/";
    $fileName = $lid . "_Signed_Learner_Certificate.pdf";
    $dbFileName = '/esign_certificates' . $fileName;
    $displayName = "Learner_Signed_Certificate";
}


$cus = getCustomer($lid);

$deets = $scdb->get_results("SELECT * FROM esign_details WHERE docID = $id AND seclink = $sec", ARRAY_A)[0];
$sig = $scdb->get_results("SELECT * FROM onboarding_signature WHERE leadID = '" . $lid . "'", ARRAY_A)[0];

use mikehaertl\pdftk\Pdf;
use setasign\Fpdi\Fpdi;

class GeneratePDF
{
    private $directory;
    private $filename;
    private $sigs = [];

    public function generate($data, $lid)
    {
        global $newFolder;
        global $fileName;
        $this->directory = $newFolder;
        $this->filename = $fileName;
        $pdf = new Pdf('../blank_paperwork/certificate_template.pdf');
        $pdf->fillForm($data)
            ->flatten()
            ->saveAs($this->directory . $this->filename);

        if ($this->sigs) {
            $this->writeSignatures();
        }

        return $this->filename;
    }

    public function writeSignature($sig, $page = 4, $x = 50, $y = 135, $w = 200, $h = 10, $inline = true)
    {
        $this->sigs[$page][] = [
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

                    if ($inline) {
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

$cust1_data = [
    'reference' => $lid,
    'createDate' => date('d-m-Y H:i:s', strtotime($deets['sentDate'])),
    'sentDate' => date('d-m-Y H:i:s', strtotime($deets['sentDate'])),
    'signedDate' => date('d-m-Y H:i:s', strtotime($deets['signedDate'])),
    'numDocs' => 1,
    'numSigners' => 1,
    'numSignatures' => 2,
    'sendMethod' => 'Adhoc Send',
    'cusName' => $cus['firstName'] . ' ' . $cus['lastName'],
    'emailAddress' => $cus['emailAddress'],
    'tel' => $cus['tel'],
    'reference_2' => $deets['seclink'],
    'viewedDate' => date('d-m-Y H:i:s', strtotime($deets['readDate'])),
    'viewedBy' => 'Link',
    'dateSigned_2' => date('d-m-Y H:i:s', strtotime($deets['signedDate'])),
    'IPAddress' => $_SERVER["REMOTE_ADDR"],
    'device' => getOS(),
    'browser' => getBrowser(),
    'operatingSystem' => getOS(),
    'sigType' => 'Drawn',
    'sendName' => 'magn8 API',
    'sendIP' => '37.220.93.225',
    'timezone' => 'GMT Standard Time'
];

$data = $cust1_data;
//$data = [];

$pdf = new GeneratePDF;


$pdf->writeSignature($sig['learnerSignature'], 1, 55, 227, 70, 24);

$response = $pdf->generate($data, $lid);




$inserted = $scdb->insert('learner_docs', ['leadID' => $lid, 'docName' => $dbFileName, 'displayName' => $displayName, 'fileType' => 91]);
$mainCohortID = $scdb->get_row("SELECT cohortID FROM cohort_timesheets WHERE ID = '" . $details->docID . "';")->cohortID;
$tutor = $scdb->get_row("SELECT tutorID FROM cohort_aims WHERE cohortID = '" . $mainCohortID . "';")->tutorID;

// Refuse to un-comment as this is ridiculous stopping and starting these emails over and over again.
// I had to, sorry alfie :(
if ($details->docType != "timesheet" && $details->docType != "exit-review") {
    sendEsignConfirmationEmail($lid, $tutor);
}

header('Location: thank-you.php');
