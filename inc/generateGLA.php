<?php
include 'load.php';
error_reporting(E_ALL);
ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;
include('inc/paperwork/learner_details.php');
include('inc/paperwork/residential_details.php');
include('inc/paperwork/lldd_details.php');
include('inc/paperwork/criminal_details.php');
include('inc/paperwork/pa_details.php');




//
//
//$emp = $scdb->get_results("SELECT * FROM onboarding_employment WHERE leadID = '".$id."'", ARRAY_A)[0];
//
//
//$dec = $scdb->get_results("SELECT * FROM onboarding_declaration WHERE leadID = '".$id."'", ARRAY_A)[0];
//
//
//
//
//if($dec['post'] == 1){ $cp_post = 'On'; } else { $cp_post = ''; }
//if($dec['phone'] == 1){ $cp_phone = 'On'; } else { $cp_phone = ''; }
//if($dec['email'] == 1){ $cp_email = 'On'; } else { $cp_email = ''; }
//
//$rs = $scdb->get_results("SELECT * FROM relationship_statuses WHERE ID = '".$ec['relationship']."'", ARRAY_A)[0];
//
//
//$ec_name = $ec['firstName'].' '.$ec['lastName'];
//$ec_rs = $rs['status'];
//$ec_tel = $ec['tel'];
//
//
//if($emp['employmentCode'] == 11 || $emp['employmentCode'] == 12){ $emp_11 = 'On'; $emp_11_2 = 'On'; } else { $emp_11 = ''; $emp_11_2 = ''; }
//if($emp['employmentCode'] == 10){ $emp_10 = 'On'; $emp_10_2 = 'On'; } else { $emp_10 = ''; $emp_10_2 = ''; }


use mikehaertl\pdftk\Pdf;

class GeneratePDF {
	public function generate($data, $id){
		$filename = $id."_GLA_Paperwork.pdf";
		$pdf = new Pdf('blank_paperwork/AEB-FCFJ_London_Enrolment_Form.pdf');
        $pdf->fillForm($data)
            ->flatten()
            ->saveAs('uploaded_docs/'.$filename);
			return $filename;
	}
}



//if($emp['employmentCode'] == 10){ 
//	$empl = $scdb->get_results("SELECT * FROM onboarding_employed WHERE leadID = '".$id."'", ARRAY_A)[0];
//    $emp_data = [
//        'emp_'.$empl['employmentLength'] => 'On',
//        'el_'.$empl['hoursWorked'] => 'On'
//    ];
//} else {
//	$ue = $scdb->get_results("SELECT * FROM onboarding_unemployed WHERE leadID = '".$id."'", ARRAY_A)[0];
//	if($ue['benefits'] >= 1){ 
//		$benY = 'On';
//		$benN = '';
//	} else {
//		$benN = 'On';
//		$benY = '';
//	}
//    $emp_data = [
//        'ue_'.$ue['unemploymentLength'] => 'On',
//		'ben_'.$ue['benefits'] => 'On',
//		'ben_Y' => $benY,
//		'ben_N' => $benN
//    ];
//}

	
$data = array_merge($learner_details_data, $res_data, $lldd_data, $criminal_data, $pa_data);
	
//var_dump($data);

$pdf = new GeneratePDF;
$response = $pdf->generate($data, $id);

$filename = $id."_GLA_Paperwork.pdf";

$check = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '".$id."' AND docName = '".$filename."'");
if(!$check){
	$inserted - $scdb->insert('learner_docs',['leadID' => $id, 'docName' => $filename, 'displayName' => 'GLA AEB Paperwork', 'agentID' => $auid]);
} 
header('Location: view-learner.php');
?>