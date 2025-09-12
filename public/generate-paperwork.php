<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;


$cont = $scdb->get_results("SELECT * FROM onboarding_contact_details WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$add = $scdb->get_results("SELECT * FROM onboarding_address WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$emp = $scdb->get_results("SELECT * FROM onboarding_employment WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$employed = $scdb->get_results("SELECT * FROM onboarding_employed WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$unemployed = $scdb->get_results("SELECT * FROM onboarding_unemployed WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$eth = $scdb->get_results("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$ld = $scdb->get_results("SELECT * FROM onboarding_lldd_health WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$dec = $scdb->get_results("SELECT * FROM onboarding_declaration WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$pa = $scdb->get_results("SELECT * FROM onboarding_prior_attainments WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$res = $scdb->get_results("SELECT * FROM onboarding_residence_eligibility WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$title = $scdb->get_results("SELECT * FROM titles WHERE ID = '" . $cont['titleID'] . "'", ARRAY_A)[0];


// COURSES

$course = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '" . $id . "' AND active = 1 ORDER BY ID ASC", ARRAY_A)[0];
$cohort = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $course['cohortID'] . "'", ARRAY_A)[0];
$aim = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $cohort['aimID'] . "'", ARRAY_A)[0];
$venue = $scdb->get_results("SELECT * FROM venues WHERE ID = '" . $cohort['deliveryPostcode'] . "'", ARRAY_A)[0];

$course_2 = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '" . $id . "' AND active = 1 ORDER BY ID ASC", ARRAY_A)[1];
$cohort_2 = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $course_2['cohortID'] . "'", ARRAY_A)[0];
$aim_2 = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $cohort_2['aimID'] . "'", ARRAY_A)[0];
$venue_2 = $scdb->get_results("SELECT * FROM venues WHERE ID = '" . $cohort_2['deliveryPostcode'] . "'", ARRAY_A)[0];


if ($ld['lldd'] == 1) {
	$llddY = 'On';
	$llddN = '';
} else {
	$llddY = '';
	$llddN = 'On';
}

if ($dec['post'] == 1) {
	$optPost = 'On';
} else {
	$optPost = '';
}
if ($dec['phone'] == 1) {
	$optPhone = 'On';
} else {
	$optPhone = '';
}
if ($dec['email'] == 1) {
	$optEmail = 'On';
} else {
	$optEmail = '';
}
if ($dec['text'] == 1) {
	$optText = 'On';
} else {
	$optText = '';
}
if ($dec['optCourses'] == 1) {
	$optCourses = 'On';
} else {
	$optCourses = '';
}
if ($dec['optResearch'] == 1) {
	$optResearch = 'On';
} else {
	$optResearch = '';
}
if ($pa['level2Maths'] == 1) {
	$mathsY = 'On';
	$mathsN = '';
} else {
	$mathsY = '';
	$mathsN = 'On';
}

if ($cont['gender'] == 'M') {
	$male = 'On';
} else {
	$male = '';
}
if ($cont['gender'] == 'F') {
	$female = 'On';
} else {
	$female = '';
}

if ($res['ukNational'] == 1) {
	$ukNational = 'On';
} else {
	$ukNational = '';
}
if ($res['livingInUK'] == 1) {
	$livingInUK = 'On';
} else {
	$livingInUK = '';
}
if ($res['ukNational'] == 0) {
	$ukNationalN = 'On';
} else {
	$ukNationalN = '';
}
if ($res['livingInUK'] == 0) {
	$livingInUKN = 'On';
} else {
	$livingInUKN = '';
}

if ($emp['employmentCode'] == 11) {
	$emp_11 = 'On';
} else {
	$emp_11 = '';
}
if ($emp['employmentCode'] == 12) {
	$emp_12 = 'On';
} else {
	$emp_12 = '';
}
if ($emp['employmentCode'] == 13) {
	$pei_1 = 'On';
} else {
	$pei_1 = '';
}
if ($emp['employmentCode'] == 80) {
	$emp_80 = 'On';
} else {
	$emp_80 = '';
}
if ($emp['selfEmployed'] == 1) {
	$emp_se = 'On';
} else {
	$emp_se = '';
}
if ($emp['employmentCode'] == 10) {
	$emp_10 = 'On';
} else {
	$emp_10 = '';
}

$benefits = 0;
if ($employed['benefits'] > $benefits) {
	$benefits = $employed['benefits'];
}
if ($unemployed['benefits'] > $benefits) {
	$benefits = $unemployed['benefits'];
}
if ($unemployed['redundacy'] == 1) {
	$oet_1 = 'On';
} else {
	$oet_1 = '';
}


use mikehaertl\pdftk\Pdf;

class GeneratePDF
{
	public function generate($data, $id)
	{
		$filename = $id . "_Paperwork.pdf";
		$pdf = new Pdf('blank_paperwork/ILA_Blank.pdf');
		$pdf->fillForm($data)
			->flatten()
			->saveAs('uploaded_docs/' . $filename);
		return $filename;
	}
}

$pp = $scdb->get_results("SELECT * FROM onboarding_previous_postcodes WHERE leadID = '" . $id . "' ORDER BY ID ASC", ARRAY_A);
$llddp = $scdb->get_results("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND isPrimary = '1'", ARRAY_A)[0];

$lldd_4_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '4'");
if ($lldd_4_check) {
	$lldd_4 = 'On';
} else {
	$lldd_4 = '';
}
$lldd_5_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '5'");
if ($lldd_5_check) {
	$lldd_5 = 'On';
} else {
	$lldd_5 = '';
}
$lldd_6_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '6'");
if ($lldd_6_check) {
	$lldd_6 = 'On';
} else {
	$lldd_6 = '';
}
$lldd_7_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '7'");
if ($lldd_7_check) {
	$lldd_7 = 'On';
} else {
	$lldd_7 = '';
}
$lldd_8_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '8'");
if ($lldd_8_check) {
	$lldd_8 = 'On';
} else {
	$lldd_8 = '';
}
$lldd_9_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '9'");
if ($lldd_9_check) {
	$lldd_9 = 'On';
} else {
	$lldd_9 = '';
}
$lldd_10_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '10'");
if ($lldd_10_check) {
	$lldd_10 = 'On';
} else {
	$lldd_10 = '';
}
$lldd_11_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '11'");
if ($lldd_11_check) {
	$lldd_11 = 'On';
} else {
	$lldd_11 = '';
}
$lldd_12_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '12'");
if ($lldd_12_check) {
	$lldd_12 = 'On';
} else {
	$lldd_12 = '';
}
$lldd_13_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '13'");
if ($lldd_13_check) {
	$lldd_13 = 'On';
} else {
	$lldd_13 = '';
}
$lldd_14_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '14'");
if ($lldd_14_check) {
	$lldd_14 = 'On';
} else {
	$lldd_14 = '';
}
$lldd_15_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '15'");
if ($lldd_15_check) {
	$lldd_15 = 'On';
} else {
	$lldd_15 = '';
}
$lldd_16_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '16'");
if ($lldd_16_check) {
	$lldd_16 = 'On';
} else {
	$lldd_16 = '';
}
$lldd_93_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '93'");
if ($lldd_93_check) {
	$lldd_93 = 'On';
} else {
	$lldd_93 = '';
}
$lldd_94_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '94'");
if ($lldd_94_check) {
	$lldd_94 = 'On';
} else {
	$lldd_94 = '';
}
$lldd_95_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '95'");
if ($lldd_95_check) {
	$lldd_95 = 'On';
} else {
	$lldd_95 = '';
}
$lldd_96_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '96'");
if ($lldd_96_check) {
	$lldd_96 = 'On';
} else {
	$lldd_96 = '';
}
$lldd_97_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '97'");
if ($lldd_97_check) {
	$lldd_97 = 'On';
} else {
	$lldd_97 = '';
}
$lldd_98_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "' AND healthProblemID = '98'");
if ($lldd_98_check) {
	$lldd_98 = 'On';
} else {
	$lldd_98 = '';
}

if ($cohort_2) {

	$cust1_data = [
		'courseCode' => strtoupper($aim['aimRef']),
		'courseTitle' => strtoupper($aim['aimName']),
		'deliveryLocation' => strtoupper($venue['venueName'] . ' ' . $venue['postcode']),
		'startDate' => date('d/m/Y', strtotime($cohort['start_date'])),
		'endDate' => date('d/m/Y', strtotime($cohort['end_date'])),
		'hpw' => $cohort['hpw'],
		'weeks' => $cohort['weeks'],
		'gla' => $cohort['plh'],
		'courseCode_2' => strtoupper($aim_2['aimRef']),
		'courseTitle_2' => strtoupper($aim_2['aimName']),
		'deliveryLocation_2' => strtoupper($venue_2['venueName'] . ' ' . $venue_2['postcode']),
		'startDate_2' => date('d/m/Y', strtotime($cohort_2['start_date'])),
		'endDate_2' => date('d/m/Y', strtotime($cohort_2['end_date'])),
		'hpw_2' => $cohort_2['hpw'],
		'weeks_2' => $cohort_2['weeks'],
		'gla_2' => $cohort_2['plh'],
		'title' => strtoupper($title['title']),
		'lastName' => strtoupper($cont['lastName']),
		'firstName' => strtoupper($cont['firstName']),
		'dob' => date('d/m/Y', strtotime($cont['dob'])),
		'male' => $male,
		'female' => $female,
		'niNumber' => $cont['niNumber'],
		'address1' => strtoupper($add['line1']),
		'address2' => strtoupper($add['line2']),
		'address3' => strtoupper($add['line3']),
		'postcode' => strtoupper($add['postcode']),
		'postcode_2' => $pp[0]['postcode'],
		'postcode_3' => $pp[1]['postcode'],
		'postcode_4' => $pp[2]['postcode'],
		'emailAddress' => strtoupper($cont['email']),
		'tel' => $cont['mobileTel'],
		'eth_' . $eth['ethnicity'] => 'On',
		'mathsY' => $mathsY,
		'mathsN' => $mathsN,
		'ukY' => $ukNational,
		'nationalY' => $livingInUK,
		'ukN' => $ukNationalN,
		'nationalN' => $livingInUKN,
		'pa_' . $pa['maxLevel'] => 'On',
		'emp_10' => $emp_10,
		'emp_11' => $emp_11,
		'emp_12' => $emp_12,
		'emp_13' => $pei_1,
		'emp_80' => $emp_80,
		'llddY' => $llddY,
		'llddN' => $llddN,
		'lldd_4' => $lldd_4,
		'lldd_5' => $lldd_5,
		'lldd_6' => $lldd_6,
		'lldd_7' => $lldd_7,
		'lldd_8' => $lldd_8,
		'lldd_9' => $lldd_9,
		'lldd_10' => $lldd_10,
		'lldd_11' => $lldd_11,
		'lldd_12' => $lldd_12,
		'lldd_13' => $lldd_13,
		'lldd_14' => $lldd_14,
		'lldd_15' => $lldd_15,
		'lldd_16' => $lldd_16,
		'lldd_93' => $lldd_93,
		'lldd_94' => $lldd_94,
		'lldd_95' => $lldd_95,
		'lldd_96' => $lldd_96,
		'lldd_97' => $lldd_97,
		'lldd_98' => $lldd_98,
		'eii_' . $employed['hoursWorked'] => 'On',
		'lou_' . $unemployed['unemploymentLength'] => 'On',
		'bsi_' . $benefits => 'On',
		'oet_1' => $oet_1,
		'lldd_primary' => $llddp['healthProblemID'],
		'optCourses' => $optCourses,
		'optResearch' => $optResearch,
		'optPhone' => $optPhone,
		'optText' => $optText,
		'optEmail' => $optEmail,
		'optPost' => $optPost
	];
} else {

	$cust1_data = [
		'courseCode' => strtoupper($aim['aimRef']),
		'courseTitle' => strtoupper($aim['aimName']),
		'deliveryLocation' => strtoupper($venue['venueName'] . ' ' . $venue['postcode']),
		'startDate' => date('d/m/Y', strtotime($cohort['start_date'])),
		'endDate' => date('d/m/Y', strtotime($cohort['end_date'])),
		'hpw' => $cohort['hpw'],
		'weeks' => $cohort['weeks'],
		'gla' => $cohort['plh'],
		'title' => strtoupper($title['title']),
		'lastName' => strtoupper($cont['lastName']),
		'firstName' => strtoupper($cont['firstName']),
		'dob' => date('d/m/Y', strtotime($cont['dob'])),
		'male' => $male,
		'female' => $female,
		'niNumber' => $cont['niNumber'],
		'address1' => strtoupper($add['line1']),
		'address2' => strtoupper($add['line2']),
		'address3' => strtoupper($add['line3']),
		'postcode' => strtoupper($add['postcode']),
		'postcode_2' => $pp[0]['postcode'],
		'postcode_3' => $pp[1]['postcode'],
		'postcode_4' => $pp[2]['postcode'],
		'emailAddress' => strtoupper($cont['email']),
		'tel' => $cont['mobileTel'],
		'eth_' . $eth['ethnicity'] => 'On',
		'mathsY' => $mathsY,
		'mathsN' => $mathsN,
		'ukY' => $ukNational,
		'nationalY' => $livingInUK,
		'ukN' => $ukNationalN,
		'nationalN' => $livingInUKN,
		'pa_' . $pa['maxLevel'] => 'On',
		'emp_10' => $emp_10,
		'emp_11' => $emp_11,
		'emp_12' => $emp_12,
		'emp_13' => $pei_1,
		'emp_80' => $emp_80,
		'llddY' => $llddY,
		'llddN' => $llddN,
		'lldd_4' => $lldd_4,
		'lldd_5' => $lldd_5,
		'lldd_6' => $lldd_6,
		'lldd_7' => $lldd_7,
		'lldd_8' => $lldd_8,
		'lldd_9' => $lldd_9,
		'lldd_10' => $lldd_10,
		'lldd_11' => $lldd_11,
		'lldd_12' => $lldd_12,
		'lldd_13' => $lldd_13,
		'lldd_14' => $lldd_14,
		'lldd_15' => $lldd_15,
		'lldd_16' => $lldd_16,
		'lldd_93' => $lldd_93,
		'lldd_94' => $lldd_94,
		'lldd_95' => $lldd_95,
		'lldd_96' => $lldd_96,
		'lldd_97' => $lldd_97,
		'lldd_98' => $lldd_98,
		'eii_' . $employed['hoursWorked'] => 'On',
		'lou_' . $unemployed['unemploymentLength'] => 'On',
		'bsi_' . $benefits => 'On',
		'oet_1' => $oet_1,
		'lldd_primary' => $llddp['healthProblemID'],
		'optCourses' => $optCourses,
		'optResearch' => $optResearch,
		'optPhone' => $optPhone,
		'optText' => $optText,
		'optEmail' => $optEmail,
		'optPost' => $optPost
	];
}

$data = array_merge($cust1_data);

//var_dump($data);

$pdf = new GeneratePDF;
$response = $pdf->generate($data, $id);

$filename = $id . "_Paperwork.pdf";

$check = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '" . $id . "' AND docName = '" . $filename . "'");
if (!$check) {
	$inserted = $scdb->insert('learner_docs', ['leadID' => $id, 'docName' => $filename, 'fileType' => '3', 'displayName' => 'Learner Paperwork', 'agentID' => $auid]);
} else {
	$updated = $scdb->query("UPDATE learner_docs SET docName = '" . $filename . "', fileType = '3' WHERE leadID = '" . $id . "' AND docName = '" . $filename . "'");
}
header('Location: view-learner.php');
