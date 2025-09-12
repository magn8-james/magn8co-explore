<?php
$rec = $scdb->get_results("SELECT * FROM onboarding_recruiter_declaration WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$declaration = $scdb->get_results("SELECT * FROM onboarding_declaration WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$idType = $scdb->get_var("SELECT type FROM identification_proof_documents WHERE ID = '" . $rec['identificationID'] . "'");
$nationID = $scdb->get_var("SELECT nationality FROM nationalities WHERE ID = '" . $rec['nationalityID'] . "'");
$poaType = $scdb->get_var("SELECT type FROM address_proof_documents WHERE ID = '" . $rec['proofOfAddressID'] . "'");
$poeType = $scdb->get_var("SELECT type FROM employment_proof_documents WHERE ID = '" . $rec['proofOfEmploymentID'] . "'");
$pobType = $scdb->get_var("SELECT type FROM benefits_proof_documents WHERE ID = '" . $rec['proofOfBenefitsID'] . "'");
$heardAboutCourse = $scdb->get_var("SELECT options FROM heard_about_course_options WHERE ID = '" . $declaration['courseOptionHeard'] . "'");
$optOut = $declaration['qualitativeInterview'] == "Yes" ? "Learner opted out of contact" : "Learner consents to contact";
$sharePLR = $declaration['sharePLR'] == 1 ? "I wish for my PLR to be shared" : "I wish for my PLR not to be shared";





$rec_data = [
	'idType' => $idType,
	'idCountry' => ucwords($nationID),
	'idDigits' => $rec['last4Ref'],
	'poaType' => $poaType,
	'poaTypeOther' => $rec['otherProofOfAddress'],
	'hearAboutCourse' => $heardAboutCourse,
	'poaDate' => !empty($rec['dateOnAddressDocument']) && $rec['dateOnAddressDocument'] != 0 ? date('d/m/Y', $rec['dateOnAddressDocument']) : '',
	'optOut' => $optOut,
	'poeType' => $poeType,
	'sharePLR' => $sharePLR,
	'poeTypeOther' => $rec['otherProofOfEmployment'],
	'poeDate' => !empty($rec['dateOnEmploymentDocument']) && $rec['dateOnEmploymentDocument'] != 0 ? date('d/m/Y', $rec['dateOnEmploymentDocument']) : '',
	'pobType' => $pobType,
	'pobTypeOther' => $rec['otherProofOfBenefits'],
	'pobDate' => !empty($rec['dateOnBenefitsDocument']) && $rec['dateOnBenefitsDocument'] != 0 ? date('d/m/Y', $rec['dateOnBenefitsDocument']) : ''
];
