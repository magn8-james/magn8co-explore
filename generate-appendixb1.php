<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;

$cus = getCustomer($id);
$res = $scdb->get_results("SELECT * FROM online_residence_eligibility WHERE leadID = '".$id."'", ARRAY_A)[0];
$admin = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$auid."'", ARRAY_A)[0];
$ors = $scdb->get_results("SELECT * FROM online_residency_status WHERE ID = '".$res['residencyStatus']."'", ARRAY_A)[0];
$is = $scdb->get_results("SELECT * FROM online_immigration_status WHERE ID = '".$res['immigrationStatus']."'", ARRAY_A)[0];
$doc = $scdb->get_results("SELECT * FROM online_evidence_status WHERE ID = '".$res['docEvidence']."'", ARRAY_A)[0];
$doc2 = $scdb->get_results("SELECT * FROM online_expire_type WHERE ID = '".$res['docType']."'", ARRAY_A)[0];




if($res['residencyStatus'] == 'B' || $res['residencyStatus'] == 'K'){ $catBK = 'On'; } else { $catBK = ''; }
if($res['residencyStatus'] == 'K'){ $catK = 'On'; } else { $catK = ''; }

if($dec['post'] == 1){ $optPost = 'On'; } else { $optPost = ''; }



use mikehaertl\pdftk\Pdf;

class GeneratePDF {
	public function generate($data, $id){
		$filename = $id."_Appendix_B1.pdf";
		$pdf = new Pdf('blank_paperwork/appendix_b1_referral_residency_check.pdf');
        $pdf->fillForm($data)
            ->flatten()
            ->saveAs('uploaded_docs/'.$filename);
			return $filename;
	}
}


	
	$cust1_data = [
	'firstName' => strtoupper($cus['firstName']),
	'lastName' => strtoupper($cus['lastName']),
	'adminName' => strtoupper($admin['firstName'].' '.$admin['lastName']),
	'dateChecked' => date('d/m/Y'),
	'appendixACategory' => strtoupper($res['residencyStatus'].' - '.$ors['status']),
	'immigrationStatus' => strtoupper($is['status']),
	'immigrationOther' => strtoupper($res['immigrationOther']),
	'documentType' => strtoupper($doc['evidence']),
	'documentOther' => strtoupper($res['docEvidenceOther']),
	'docRef' => strtoupper($res['refNumber']),
	'issueDate' => date('d/m/Y',strtotime($res['dateIssued'])),
	'expiryDate' => date('d/m/Y',strtotime($res['docExpire'])),
	'remarks' => strtoupper($res['docRemarks']),
	'furtherInfo' => strtoupper($res['furtherInfo']),
	'catBK' => $catBK,
	'catK' => $catK,
	'evidence' => strtoupper($doc2['type']),
	'evidenceDoc' => strtoupper($res['docDetails'])
];
	


$data = array_merge($cust1_data);
	
//var_dump($data);

$pdf = new GeneratePDF;
$response = $pdf->generate($data, $id);

$filename = $id."_Appendix_B1.pdf";

$check = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '".$id."' AND docName = '".$filename."'");
if(!$check){
	$inserted = $scdb->insert('learner_docs',['leadID' => $id, 'docName' => $filename, 'fileType' => '5', 'displayName' => 'Appendix B1', 'agentID' => $auid]);
} else {
	$updated = $scdb->query("UPDATE learner_docs SET docName = '".$filename."', fileType = '5' WHERE leadID = '".$id."' AND docName = '".$filename."'");
}
header('Location: get-learner.php?id='.$id);
?>