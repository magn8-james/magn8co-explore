<?php
$cont = $scdb->get_results("SELECT * FROM onboarding_contact_details WHERE leadID = '" . $lid . "'", ARRAY_A)[0];
$add = $scdb->get_results("SELECT * FROM onboarding_address WHERE leadID = '" . $lid . "'", ARRAY_A)[0];
$eth = $scdb->get_results("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '" . $lid . "'", ARRAY_A)[0];
$ethnicity = $scdb->get_var("SELECT fe_display FROM ilr_ethnicity WHERE code = '" . $eth['ethnicity'] . "'");
$title = $scdb->get_results("SELECT * FROM titles WHERE ID = '" . $cont['titleID'] . "'", ARRAY_A)[0];

if ($cont['gender'] == 'M') {
	$gender = 'Male';
} elseif ($cont['gender'] == 'F') {
	$gender = 'Female';
} else {
	$gender = '';
}


//
$startDate = new DateTime(sprintf('%d-%02d-01', $add['year'], $add['month']));
$endDate = new DateTime(); //current date

//calculate the difference between the two dates
$interval = $startDate->diff($endDate);

//generate the formatted string for time at address
$timeAddress = $interval->format('%y years, %m months');

$learner_details_data = [
	'title' => $title['title'],
	'lastName' => ucwords($cont['lastName']),
	'firstName' => ucwords($cont['firstName']),
	'dob' => date('d/m/Y', strtotime($cont['dob'])),
	'gender' => $gender,
	'niNumber' => $cont['niNumber'],
	'emailAddress' => $cont['email'],
	'tel' => $cont['mobileTel'],
	'ethnicity' => $ethnicity,
	'address1' => $add['line1'],
	'address2' => $add['line2'],
	'address3' => $add['line3'],
	'postcode' => $add['postcode'],
	'timeAtAddress' => $timeAddress
];
