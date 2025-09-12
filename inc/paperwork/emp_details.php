<?php


function logToFile(...$values)
{
	//define the path to the log file in the root directory
	$logFile = $_SERVER['DOCUMENT_ROOT'] . '/emp_luke.log';

	//open the file for appending. If it doesn't exist, it will be created.
	$fileHandle = fopen($logFile, 'a');

	if ($fileHandle) {
		//loop through each variable and write to the log file
		foreach ($values as $value) {
			//convert the variable to a readable string (for arrays/objects)
			$output = print_r($value, true);
			//write the output to the file, followed by a newline for separation
			fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
		}

		//close the file after writing
		fclose($fileHandle);
	} else {
		//if the file can't be opened, log an error to the default error log
		error_log("Failed to open emp_luke.log for writing.");
	}
}


function getBenefitDescription($benefitCode)
{
	switch ($benefitCode) {
		case 1:
			return 'Job seekers allowance';
		case 4:
			return 'Universal credit';
		case 5:
			return 'Employment & Support Allowance (ESA)';
		case 6:
			return 'Other state benefit';
		default:
			return '';
	}
}

function getHoursWorkedDescription($hoursCode)
{
	switch ($hoursCode) {
		case 5:
			return '0 to 10 hours per week';
		case 6:
			return '11 to 20 hours per week';
		case 7:
			return '21 to 30 hours per week';
		case 8:
			return '31 hours per week or more';
		default:
			return '';
	}
}

function getEmploymentLengthDescription($lengthCode)
{
	switch ($lengthCode) {
		case 1:
			return 'Up to 3 Months';
		case 2:
			return '4 - 6 Months';
		case 3:
			return '7 - 12 Months';
		case 4:
			return 'More than 12 Months';
		default:
			return '';
	}
}

function getUnemploymentLengthDescription($lengthCode)
{
	switch ($lengthCode) {
		case 1:
			return 'Less than 6 months';
		case 2:
			return '6 – 11 months';
		case 3:
			return '12 – 23 months';
		case 4:
			return '24 – 35 months';
		case 5:
			return '36 months or more';
		default:
			return '';
	}
}

$emp = $scdb->get_results("SELECT * FROM onboarding_employment WHERE leadID = '" . $id . "' ORDER BY ID DESC", ARRAY_A);
$emp = isset($emp[0]) ? $emp[0] : null; // Set $emp to null if no data is returned

$emp_data = []; // Initialize $emp_data as an empty array

if ($emp) {
	// If employed
	if ($emp['employmentCode'] == 10) {
		$employed = $scdb->get_results("SELECT * FROM onboarding_employed WHERE leadID = '" . $id . "'", ARRAY_A);
		$employed = isset($employed[0]) ? $employed[0] : [];

		$bens = getBenefitDescription(isset($employed['benefits']) ? $employed['benefits'] : '');
		$hpw = getHoursWorkedDescription(isset($employed['hoursWorked']) ? $employed['hoursWorked'] : '');
		$loe = getEmploymentLengthDescription(isset($employed['employmentLength']) ? $employed['employmentLength'] : '');
		$selfEmployed = isset($employed['selfEmployed']) && $employed['selfEmployed'] == 1 ? 'Yes' : 'No';
		$lowWage = isset($employed['lowWage']) ? ($employed['lowWage'] == 2 ? 'Yes' : ($employed['lowWage'] == 1 ? 'No' : '')) : '';
		$industryWorkingIn = $scdb->get_var("SELECT options FROM industries_employment WHERE ID = " . (isset($employed['industryWorkingIn']) ? $employed['industryWorkingIn'] : ''));

		$emp_data = [
			'workOnBootcamp' => isset($emp['planToWork']) ? $emp['planToWork'] : '',
			'employmentStatus' => 'Employed',
			'benefits' => $bens,
			'selfEmployed' => $selfEmployed,
			'employerName' => isset($employed['employerName']) ? $employed['employerName'] : '',
			'empAddress1' => isset($employed['line1']) ? $employed['line1'] : '',
			'empAddress2' => isset($employed['line2']) ? $employed['line2'] : '',
			'empAddress3' => isset($employed['line3']) ? $employed['line3'] : '',
			'empPostcode' => isset($employed['postcode']) ? $employed['postcode'] : '',
			'empLength' => $loe,
			'empHPW' => $hpw,
			'lowWage' => $lowWage,
			'jobTitle' => isset($employed['jobTitle']) ? $employed['jobTitle'] : '',
			'empIndustry' => $industryWorkingIn,
			'empHours' => $hpw,
			'empSalary' => isset($employed['estimatedCurrentSalary']) ? $employed['estimatedCurrentSalary'] : '',
			'salaryFrequency' => isset($employed['estimatedCurrentSalaryFrequency']) ? $employed['estimatedCurrentSalaryFrequency'] : '',
			'withEmployer' => isset($employed['appliedThroughCurEmployer']) ? $employed['appliedThroughCurEmployer'] : ''
		];
	}


	//logToFile($emp_data);


	// If unemployed
	if ($emp['employmentCode'] == 11 || $emp['employmentCode'] == 12) {
		$unemployed = $scdb->get_results("SELECT * FROM onboarding_unemployed WHERE leadID = '" . $id . "'", ARRAY_A);
		$unemployed = isset($unemployed[0]) ? $unemployed[0] : [];

		$recentEmpHistory = $scdb->get_var("SELECT options FROM industries_employment WHERE ID = " . (isset($unemployed['mostRecentIndustryWorkedIn']) ? $unemployed['mostRecentIndustryWorkedIn'] : ''));
		$bens = getBenefitDescription(isset($unemployed['benefits']) ? $unemployed['benefits'] : '');
		$uel = getUnemploymentLengthDescription(isset($unemployed['unemploymentLength']) ? $unemployed['unemploymentLength'] : '');
		$workProgramme = isset($unemployed['workProgramme']) && $unemployed['workProgramme'] == 1 ? 'Yes' : 'No';

		$emp_data = [
			'workOnBootcamp' => isset($emp['planToWork']) ? $emp['planToWork'] : '',
			'employmentStatus' => 'Unemployed',
			'benefits' => $bens,
			'unempLength' => $uel,
			'workProgramme' => $workProgramme,
			'programmeProvider' => isset($unemployed['wpProvider']) ? ucwords($unemployed['wpProvider']) : '',
			'recJobTitle' => isset($unemployed['mostRecentJobTitle']) ? $unemployed['mostRecentJobTitle'] : '',
			'recEmpIndustry' => $recentEmpHistory,
			'courseBenefit' => isset($unemployed['courseHelpNotes']) ? $unemployed['courseHelpNotes'] : '',
			'unempReason' => isset($unemployed['unemployedReason']) ? $unemployed['unemployedReason'] : ''
		];
	}
}

// If $emp_data is still empty, fill it with empty strings to avoid null issues.
if (empty($emp_data)) {
	$emp_data = [
		'workOnBootcamp' => '',
		'employmentStatus' => '',
		'benefits' => '',
		'selfEmployed' => '',
		'employerName' => '',
		'empAddress1' => '',
		'empAddress2' => '',
		'empAddress3' => '',
		'empPostcode' => '',
		'empLength' => '',
		'empHPW' => '',
		'lowWage' => '',
		'jobTitle' => '',
		'empIndustry' => '',
		'empHours' => '',
		'empSalary' => '',
		'salaryFrequency' => '',
		'withEmployer' => '',
		'unempLength' => '',
		'workProgramme' => '',
		'programmeProvider' => '',
		'recJobTitle' => '',
		'recEmpIndustry' => '',
		'courseBenefit' => '',
		'unempReason' => ''
	];
}
