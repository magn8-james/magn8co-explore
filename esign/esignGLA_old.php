<?php
include 'validate.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$doc = $scdb->get_results("SELECT * FROM learner_docs WHERE ID = $id", ARRAY_A)[0];
$lid = $doc['leadID'];

$cont = $scdb->get_results("SELECT * FROM onboarding_contact_details WHERE leadID = '".$lid."'", ARRAY_A)[0];
$add = $scdb->get_results("SELECT * FROM onboarding_address WHERE leadID = '".$lid."'", ARRAY_A)[0];
$sig = $scdb->get_results("SELECT * FROM onboarding_signature WHERE leadID = '" . $lid . "'", ARRAY_A)[0];
$emp = $scdb->get_results("SELECT * FROM onboarding_employment WHERE leadID = '".$lid."'", ARRAY_A)[0];
$eth = $scdb->get_results("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '".$lid."'", ARRAY_A)[0];
//$hs = $scdb->get_results("SELECT * FROM assessment_housing_situation WHERE leadID = '".$lid."'", ARRAY_A)[0];
$lldd = $scdb->get_results("SELECT * FROM onboarding_lldd_health WHERE leadID = '".$lid."'", ARRAY_A)[0];
$ec = $scdb->get_results("SELECT * FROM onboarding_emergency_contact WHERE leadID = '".$lid."'", ARRAY_A)[0];
$dec = $scdb->get_results("SELECT * FROM onboarding_declaration WHERE leadID = '".$lid."'", ARRAY_A)[0];
$pa = $scdb->get_results("SELECT * FROM onboarding_prior_attainments WHERE leadID = '".$lid."'", ARRAY_A)[0];
$res = $scdb->get_results("SELECT * FROM onboarding_residence_eligibility WHERE leadID = '".$lid."'", ARRAY_A)[0];
$title = $scdb->get_results("SELECT * FROM titles WHERE ID = '".$cont['titleID']."'", ARRAY_A)[0];

if($dec['post'] == 1){ $cp_post = 'On'; } else { $cp_post = ''; }
if($dec['phone'] == 1){ $cp_phone = 'On'; } else { $cp_phone = ''; }
if($dec['email'] == 1){ $cp_email = 'On'; } else { $cp_email = ''; }

$rs = $scdb->get_results("SELECT * FROM relationship_statuses WHERE ID = '".$ec['relationship']."'", ARRAY_A)[0];


$ec_name = $ec['firstName'].' '.$ec['lastName'];
$ec_rs = $rs['status'];
$ec_tel = $ec['tel'];

if($cont['gender'] == 'M'){ $male = 'On'; } else { $male = ''; }
if($cont['gender'] == 'F'){ $female = 'On'; } else { $female = ''; }

if($emp['employmentCode'] == 11 || $emp['employmentCode'] == 12){ $emp_11 = 'On'; $emp_11_2 = 'On'; } else { $emp_11 = ''; $emp_11_2 = ''; }
if($emp['employmentCode'] == 10){ $emp_10 = 'On'; $emp_10_2 = 'On'; } else { $emp_10 = ''; $emp_10_2 = ''; }


use mikehaertl\pdftk\Pdf;
use setasign\Fpdi\Fpdi;

class GeneratePDF {
    private $directory = '../uploaded_docs/';
    private $filename;
    private $sigs = [];

    public function generate($data, $lid) {
        $this->filename = $lid . "_Signed_TVCA_Paperwork.pdf";
        $pdf = new Pdf('../blank_paperwork/TVCA_Paperwork_New.pdf');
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
        include '../fpdi/autoload.php';
        include '../portal/vendor/setasign/fpdf/fpdf.php';

        $fileName = '../uploaded_docs/' . $this->filename;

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


$cust1_data = [
	'ULN' => $cont['ulNumber'],
	'title' => $title['title'],
	'Surname' => $cont['lastName'],
	'First Names' => $cont['firstName'],
	'age' => 48,
	'Date of Birth' => date('d/m/Y',strtotime($cont['dob'])),
	'male' => $male,
	'female' => $female,
	'NI Number' => $cont['niNumber'],
	'Current Address' => $add['line1'],
	'Current Address_2' => $add['line2'],
	'Current Address_3' => $add['line3'],
	'Postcode' => $add['postcode'],
	'Email Address' => $cont['email'],
	'Mobile Number' => $cont['mobileTel'],
	'eth_'.$eth['ethnicity'] => 'On',
	'Nationality' => ucwords($res['nationality']),
	'emp_11' => $emp_11,
	'emp_11_2' => $emp_11_2,
	'emp_10' => $emp_10,
	'emp_10_2' => $emp_10_2,
//	'hss_'.$hs['situationID'] => 'On',
	'hss_99' => 'On',
	'lldd_'.$lldd['lldd'] => 'On',
	'res_'.$res['residentLength'] => 'On',
	'lie_'.$res['ukNational'] => 'On',
	'pa_'.$pa['maxLevel'] => 'On',
	'cp_phone' => $cp_phone,
	'cp_post' => $cp_post,
	'cp_email' => $cp_email,
	'ec_name' => $ec_name,
	'ec_rs' => $ec_rs,
	'ec_tel' => $ec_tel,
	'fullName' => $cont['firstName'].' '.$cont['lastName'],
	'sign_date1' => date('d/m/Y'),
	'sign_date2' => date('d/m/Y')
];

if($emp['employmentCode'] == 10){ 
	$empl = $scdb->get_results("SELECT * FROM onboarding_employed WHERE leadID = '".$lid."'", ARRAY_A)[0];
    $emp_data = [
        'emp_'.$empl['employmentLength'] => 'On',
        'el_'.$empl['hoursWorked'] => 'On'
    ];
} else {
	$ue = $scdb->get_results("SELECT * FROM onboarding_unemployed WHERE leadID = '".$lid."'", ARRAY_A)[0];
	if($ue['benefits'] >= 1){ 
		$benY = 'On';
		$benN = '';
	} else {
		$benN = 'On';
		$benY = '';
	}
    $emp_data = [
        'ue_'.$ue['unemploymentLength'] => 'On',
		'ben_'.$ue['benefits'] => 'On',
		'ben_Y' => $benY,
		'ben_N' => $benN
    ];
}


 $data = array_merge($cust1_data, $emp_data);
//$data = [];

$pdf = new GeneratePDF;

$pdf->writeSignature($sig['learnerSignature'], 4, 50, 135, 200, 10);
$pdf->writeSignature($sig['learnerSignature'],  5, 30, 102, 40, 15, false);

$response = $pdf->generate($data, $lid);

$filename = $lid . "_Signed_TVCA_Paperwork.pdf";


$check = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '".$lid."' AND docName = '".$filename."'");
if(!$check){
	$inserted = $scdb->insert('learner_docs',['leadID' => $lid, 'docName' => $filename, 'displayName' => 'TVCA Signed Paperwork']);
}
header('Location: esignCertificate.php');
?>