<?php
function checkHealthProblem($leadID, $healthProblemID)
{
	global $scdb;
	return $scdb->get_var("SELECT 1 FROM onboarding_health_problems WHERE leadID = '$leadID' AND healthProblemID = '$healthProblemID'") ? 'On' : '';
}

$lldd = $scdb->get_results("SELECT * FROM onboarding_lldd_health WHERE leadID = '$id'", ARRAY_A)[0];
$llddType = $lldd['lldd'] == 1 ? 'Yes' : 'No';

$healthProblemIDs = [4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 93, 94, 95, 96, 97, 98];
$healthProblems = [];

foreach ($healthProblemIDs as $problemID) {
	$healthProblems["lldd_$problemID"] = checkHealthProblem($id, $problemID);
}

$llddp = $scdb->get_var("SELECT healthProblemID FROM onboarding_health_problems WHERE leadID = '$id' AND isPrimary = '1'");
$primary = $scdb->get_var("SELECT fe_display FROM ilr_LDDCat WHERE code = '$llddp'");

$lldd_data = array_merge([
	'lldd' => $llddType,
	'llddPrimary' => $primary,
	'ehcp' => $lldd['ehcp'],
	'llddInfo' => $lldd['support']
], $healthProblems);
