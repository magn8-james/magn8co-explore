<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;



$cont = $scdb->get_results("SELECT * FROM onboarding_contact_details WHERE leadID = '".$id."'", ARRAY_A)[0];
$add = $scdb->get_results("SELECT * FROM onboarding_address WHERE leadID = '".$id."'", ARRAY_A)[0];
$emp = $scdb->get_results("SELECT * FROM onboarding_employment WHERE leadID = '".$id."'", ARRAY_A)[0];
$eth = $scdb->get_results("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '".$id."'", ARRAY_A)[0];
//$hs = $scdb->get_results("SELECT * FROM assessment_housing_situation WHERE leadID = '".$id."'", ARRAY_A)[0];
$lldd = $scdb->get_results("SELECT * FROM onboarding_lldd_health WHERE leadID = '".$id."'", ARRAY_A)[0];
$ec = $scdb->get_results("SELECT * FROM onboarding_emergency_contact WHERE leadID = '".$id."'", ARRAY_A)[0];
$dec = $scdb->get_results("SELECT * FROM onboarding_declaration WHERE leadID = '".$id."'", ARRAY_A)[0];
$pa = $scdb->get_results("SELECT * FROM onboarding_prior_attainments WHERE leadID = '".$id."'", ARRAY_A)[0];
$res = $scdb->get_results("SELECT * FROM onboarding_residence_eligibility WHERE leadID = '".$id."'", ARRAY_A)[0];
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

class GeneratePDF {
	public function generate($data, $id){
		$filename = $id."_TVCA_Paperwork.pdf";
		$pdf = new Pdf('blank_paperwork/TVCA_Paperwork.pdf');
        $pdf->fillForm($data)
            ->flatten()
            ->saveAs('uploaded_docs/'.$filename);
			return $filename;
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
	'ec_tel' => $ec_tel
];

if($emp['employmentCode'] == 10){ 
	$empl = $scdb->get_results("SELECT * FROM onboarding_employed WHERE leadID = '".$id."'", ARRAY_A)[0];
    $emp_data = [
        'emp_'.$empl['employmentLength'] => 'On',
        'el_'.$empl['hoursWorked'] => 'On'
    ];
} else {
	$ue = $scdb->get_results("SELECT * FROM onboarding_unemployed WHERE leadID = '".$id."'", ARRAY_A)[0];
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
	
//var_dump($data);

$pdf = new GeneratePDF;
$response = $pdf->generate($data, $id);

$filename = $id."_TVCA_Paperwork.pdf";

$check = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '".$id."' AND docName = '".$filename."'");
if(!$check){
	$inserted = $scdb->insert('learner_docs',['leadID' => $id, 'docName' => $filename, 'displayName' => 'TVCA Paperwork', 'fileType' => '53', 'agentID' => $auid]);
}
header('Location: view-learner.php');
?>