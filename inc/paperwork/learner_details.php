<?php
$cont = $scdb->get_results("SELECT * FROM onboarding_contact_details WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$add = $scdb->get_results("SELECT * FROM onboarding_address WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$eth = $scdb->get_results("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '" . $id . "'", ARRAY_A)[0];

$ethnicity = $scdb->get_var("SELECT fe_display FROM ilr_ethnicity WHERE code = '" . $eth['ethnicity'] . "'");

$title = $scdb->get_results("SELECT * FROM titles WHERE ID = '" . $cont['titleID'] . "'", ARRAY_A)[0];

if ($cont['gender'] == 'M') {
	$gender = 'Male';
} elseif ($cont['gender'] == 'F') {
	$gender = 'Female';
} else {
	$gender = '';
}


$sdate = $add['year'] . '-' . $add['month'] . '-01';
$edate = date('Y-m-01');
$date_diff = abs(strtotime($edate) - strtotime($sdate));
$years = floor($date_diff / (365 * 60 * 60 * 24));
$months = floor(($date_diff - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
$days = floor(($date_diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24) / (60 * 60 * 24));
$timeAddress = sprintf("%d years, %d months", $years, $months);


$learner_details_data = [
	'title' => $title['title'],
	'lastName' => ucwords($cont['lastName']),
	'firstName' => ucwords($cont['firstName']),
	'dob' => date('d/m/Y', strtotime($cont['dob'])),
	'gender' => $gender,
	'niNumber' => $cont['niNumber'],
	'previousName' => $cont['previousNames'],
	'emailAddress' => $cont['email'],
	'tel' => $cont['mobileTel'],
	'ethnicity' => $ethnicity,
	'caringResponsibilities' => $eth['caringResponsibilities'],
	'address1' => $add['line1'],
	'address2' => $add['line2'],
	'address3' => $add['line3'],
	'postcode' => $add['postcode'],
	'timeAtAddress' => $timeAddress
];
