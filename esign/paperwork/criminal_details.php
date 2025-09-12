<?php
$crim = $scdb->get_results("SELECT * FROM onboarding_criminal_convictions WHERE leadID = '" . $lid . "'", ARRAY_A)[0];

if ($crim['hasConvictions'] == 1) {
	$convictions = 'Yes';
	$convictionInfo = unserialize($crim['nature']);
	if ($crim['spent'] == 1) {
		$spent = 'Spent';
	} else {
		$spent = 'Unspent';
	}
} else {
	$convictions = 'No';
	$convictionInfo = '';
	$spent = '';
}

$criminal_data = [
	'criminalConvictions' => $convictions,
	'convictionInfo' => $convictionInfo,
	'spent' => $spent
];
