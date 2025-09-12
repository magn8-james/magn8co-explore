<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;

$ass = $scdb->get_results("SELECT * FROM assessments WHERE leadID = '".$id."'", ARRAY_A)[0];
$aid = $ass['ID'];

$cont = $scdb->get_results("SELECT * FROM assessment_contacts WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
$add = $scdb->get_results("SELECT * FROM assessment_addresses WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
$emp = $scdb->get_results("SELECT * FROM assessment_employment WHERE assessmentID = '".$aid."'", ARRAY_A)[0];

if($add['line_2'] != ''){ $add2 = ', '.$add['line_2']; } else { $add2 = ''; }
if($add['line_3'] != ''){ $add3 = ', '.$add['line_3']; } else { $add3 = ''; }
$address = $add['line_1'].$add2.$add3;

//$hs = $scdb->get_results("SELECT * FROM assessment_housing_situation WHERE leadID = '".$id."'", ARRAY_A)[0];
$lldd = $scdb->get_results("SELECT * FROM assessment_lldd WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
$ec = $scdb->get_results("SELECT * FROM assessment_emergency_contacts WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
$dec = $scdb->get_results("SELECT * FROM assessment_declaration WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
$pa = $scdb->get_results("SELECT * FROM assessment_prior_attainments WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
$res = $scdb->get_results("SELECT * FROM assessment_residence_eligibility WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
$title = $scdb->get_results("SELECT * FROM titles WHERE ID = '".$cont['titleID']."'", ARRAY_A)[0];

if($dec['contactByPost'] == 1){ $cp_post = 'On'; } else { $cp_post = ''; }
if($dec['contactByPhone'] == 1){ $cp_phone = 'On'; } else { $cp_phone = ''; }
if($dec['contactByEmail'] == 1){ $cp_email = 'On'; } else { $cp_email = ''; }
if($dec['contactByText'] == 1){ $cp_text = 'On'; } else { $cp_text = ''; }
if($dec['contactByPost'] == 0 && $dec['contactByPhone'] == 0 && $dec['contactByEmail'] == 0 && $dec['contactByText'] == 0){ $cp_none = 'On'; } else { $cp_none = ''; }

$rs = $scdb->get_results("SELECT * FROM relationship_statuses WHERE ID = '".$ec['relationship']."'", ARRAY_A)[0];


$ec_name = $ec['firstName'].' '.$ec['lastName'];
$ec_rs = $rs['status'];
$ec_tel = $ec['contactTel'];

if($res['ukNational'] == 1){
	$ukY = 'On';
	$ukN = '';
} else {
	$ukY = '';
	$ukN = 'On';
}
if($res['londonResident'] == 1){
	$londonY = 'On';
	$londonN = '';
} else {
	$londonY = '';
	$londonN = 'On';
}

if($cont['gender'] == 'M'){ $male = 'On'; } else { $male = ''; }
if($cont['gender'] == 'F'){ $female = 'On'; } else { $female = ''; }

if($emp['employmentCode'] == 11 || $emp['employmentCode'] == 12){ $emp_11 = 'On'; $emp_11_2 = 'On'; } else { $emp_11 = ''; $emp_11_2 = ''; }
if($emp['employmentCode'] == 10){ $emp_10 = 'On'; $emp_10_2 = 'On'; } else { $emp_10 = ''; $emp_10_2 = ''; }


use mikehaertl\pdftk\Pdf;

class GeneratePDF {
	public function generate($data, $id){
		$filename = $id."_GLA_Paperwork.pdf";
		$pdf = new Pdf('blank_paperwork/GLA_Paperwork.pdf');
        $pdf->fillForm($data)
            ->flatten()
            ->saveAs('uploaded_docs/'.$filename);
			return $filename;
	}
}


$cust1_data = [
	'ULN' => $cont['learnerNumber'],
	'Title' => $title['title'],
	'LastName' => $cont['lastName'],
	'FirstName' => $cont['firstName'],
	'Age' => 48,
	'DOB' => date('d/m/Y',strtotime($cont['dob'])),
	'Male' => $male,
	'Female' => $female,
	'NIN' => $cont['NINumber'],
	'HomeAddress' => $address,
	'Postcode' => $add['postcode'],
	'EmailAddress' => $cont['emailAddress'],
	'Tel' => $cont['telephoneHome'],
	'Telephone' => $cp_phone,
	'Text' => $cp_text,
	'Email' => $cp_email,
	'Post' => $cp_post,
	'Do not wish to be contacted' => $cp_none,
	'englandY' => $ukY,
	'englandN' => $ukN,
	'londonY' => $londonY,
	'londonN' => $londonN,
	$cont['ethnicity'] => 'On',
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
	'EC_Name' => $ec_name,
	'EC_Relation' => $ec_rs,
	'EC_Tel' => $ec_tel
];

if($emp['employmentCode'] == 10){ 
	$empl = $scdb->get_results("SELECT * FROM assessment_employed WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
    $emp_data = [
        'emp_'.$empl['employmentLength'] => 'On',
        'el_'.$empl['hoursWorked'] => 'On'
    ];
} else {
	$ue = $scdb->get_results("SELECT * FROM assessment_unemployed WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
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

$filename = $id."_GLA_Paperwork.pdf";

$check = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '".$id."' AND docName = '".$filename."'");
if(!$check){
	$inserted - $scdb->insert('learner_docs',['leadID' => $id, 'docName' => $filename, 'displayName' => 'GLA Paperwork', 'fileType' => 10, 'agentID' => $auid]);
} 
header('Location: view-learner.php');
?>