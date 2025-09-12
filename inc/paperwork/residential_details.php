<?php
$res = $scdb->get_results("SELECT * FROM onboarding_residence_eligibility WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$immigrationStatus = $scdb->get_var("SELECT immigration_status FROM immigration_statuses WHERE ID = '" . $res['immigrationStatus'] . "'");


if ($res['ukNational'] == 1) {
	$britishCitizen = 'Yes';
} else {
	$britishCitizen = 'No';
}
if ($res['residentLength'] == 'Y') {
	$uk3Years = 'Yes';
} else {
	$uk3Years = 'No';
}

$res_data = [
	'britishCitizen' => $britishCitizen,
	'immigrationStatus' => $immigrationStatus,
	'immigrationOther' => $res['immigrationOther'],
	'rightToWork' => $res['rightToWork'],
	'uk3Years' => $uk3Years,
	'nationality' => $res['nationality']
];
