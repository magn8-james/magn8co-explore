<?php
$emp = $scdb->get_results("SELECT * FROM onboarding_employment WHERE leadID = '" . $lid . "' ORDER BY ID DESC", ARRAY_A)[0];
if ($emp['employmentCode'] == 10) {
	$employed = $scdb->get_results("SELECT * FROM onboarding_employed WHERE leadID = '" . $lid . "'", ARRAY_A)[0];

	if ($employed['benefits'] == 1) {
		$bens = 'Job seekers allowance';
	} elseif ($employed['benefits'] == 4) {
		$bens = 'Universal credit';
	} elseif ($employed['benefits'] == 5) {
		$bens = 'Employment & Support Allowance (ESA)';
	} elseif ($employed['benefits'] == 6) {
		$bens = 'Other state benefit';
	} else {
		$bens = '';
	}

	if ($employed['hoursWorked'] == 5) {
		$hpw = '0 to 10 hours per week';
	} elseif ($employed['hoursWorked'] == 6) {
		$hpw = '11 to 20 hours per week';
	} elseif ($employed['hoursWorked'] == 7) {
		$hpw = '21 to 30 hours per week';
	} elseif ($employed['hoursWorked'] == 8) {
		$hpw = '31 hours per week or more';
	} else {
		$hpw = '';
	}

	if ($employed['employmentLength'] == 1) {
		$loe = 'Up to 3 Months';
	} elseif ($employed['employmentLength'] == 2) {
		$loe = '4 - 6 Months';
	} elseif ($employed['employmentLength'] == 3) {
		$loe = '7 - 12 Months';
	} elseif ($employed['employmentLength'] == 4) {
		$loe = 'More than 12 Months';
	} else {
		$loe = '';
	}

	if ($employed['selfEmployed'] == 1) {
		$selfEmployed = 'Yes';
	} else {
		$selfEmployed = 'No';
	}
	if ($employed['lowWage'] == 2) {
		$lowWage = 'Yes';
	} elseif ($employed['lowWage'] == 1) {
		$lowWage = 'No';
	} else {
		$lowWage = '';
	}

	$emp_data = [
		'employmentStatus' => 'Employed',
		'benefits' => $bens,
		'selfEmployed' => $selfEmployed,
		'employerName' => $employed['employerName'],
		'empAddress1' => $employed['line1'],
		'empAddress2' => $employed['line2'],
		'empAddress3' => $employed['line3'],
		'empPostcode' => $employed['postcode'],
		'empLength' => $loe,
		'empHPW' => $hpw,
		'lowWage' => $lowWage
	];
}
if ($emp['employmentCode'] == 11 || $emp['employmentCode'] == 12) {
	$unemployed = $scdb->get_results("SELECT * FROM onboarding_unemployed WHERE leadID = '" . $lid . "'", ARRAY_A)[0];

	if ($unemployed['benefits'] == 1) {
		$bens = 'Job seekers allowance';
	} elseif ($unemployed['benefits'] == 4) {
		$bens = 'Universal credit';
	} elseif ($unemployed['benefits'] == 5) {
		$bens = 'Employment & Support Allowance (ESA)';
	} elseif ($unemployed['benefits'] == 6) {
		$bens = 'Other state benefit';
	} else {
		$bens = '';
	}

	if ($unemployed['unemploymentLength'] == 1) {
		$uel = 'Less than 6 months';
	} elseif ($unemployed['unemploymentLength'] == 2) {
		$uel = '6 – 11 months';
	} elseif ($unemployed['unemploymentLength'] == 3) {
		$uel = '12 – 23 months';
	} elseif ($unemployed['unemploymentLength'] == 4) {
		$uel = '24 – 35 months';
	} elseif ($unemployed['unemploymentLength'] == 5) {
		$uel = '36 months or more';
	} else {
		$uel = '';
	}

	if ($unemployed['workProgramme'] == "1") {
		$workProgramme = 'Yes';
	} else {
		$workPorgramme = 'No';
	}

	$emp_data = [
		'employmentStatus' => 'Unemployed',
		'benefits' => $bens,
		'unempLength' => $uel,
		'workProgramme' => $workProgramme,
		'programmeProvider' => ucwords($unemployed['wpProvider']),
	];
}
