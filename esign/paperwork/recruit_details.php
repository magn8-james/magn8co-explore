<?php
$rec = $scdb->get_results("SELECT * FROM onboarding_recruiter_declaration WHERE leadID = '".$lid."'", ARRAY_A)[0];

$idType = $scdb->get_var("SELECT type FROM identification_proof_documents WHERE ID = '".$rec['identificationID']."'");
$nationID = $scdb->get_var("SELECT nationality FROM nationalities WHERE ID = '".$rec['nationalityID']."'");
$poaType = $scdb->get_var("SELECT type FROM address_proof_documents WHERE ID = '".$rec['proofOfAddressID']."'");
$poeType = $scdb->get_var("SELECT type FROM employment_proof_documents WHERE ID = '".$rec['proofOfEmploymentID']."'");
$pobType = $scdb->get_var("SELECT type FROM benefits_proof_documents WHERE ID = '".$rec['proofOfBenefitsID']."'");

$rec_data = [
	'idType' => $idType,
	'idCountry' => ucwords($nationID),
	'idDigits' => $rec['last4Ref'],
	'poaType' => $poaType,
	'poaTypeOther' => '',
	'poaDate' => date('d/m/Y',$rec['dateOnAddressDocument']),
	'poeType' => $poeType,
	'poeTypeOther' => '',
	'poeDate' => date('d/m/Y',$rec['dateOnEmploymentDocument']),
	'pobType' => $pobType,
	'pobTypeOther' => '',
	'pobDate' => date('d/m/Y',$rec['dateOnBenefitsDocument'])
];
?>