<?php
include 'load.php';

$cus = getCustomer();
if (!$cus) {
	$_SESSION['onboardingID'] = "New";
	header('Location: assessment-contact-details.php?addlearner=1');
}


$conditions =
	[
		'ID' => $_SESSION['onboardingID']
	];

$learner = simpleRow('leads', $conditions);

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-employment-details.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;
$pageTitle = $_SESSION['onboardingID'] == "New" ? "Onboarding Form" : "Edit " . $learner->firstName . " " . $learner->lastName;
$employment = $scdb->get_row("SELECT * FROM onboarding_employment WHERE leadID = " . $_SESSION['onboardingID']);
$employed = $scdb->get_row("SELECT * FROM onboarding_employed WHERE leadID = " . $_SESSION['onboardingID']);
$unemployment = $scdb->get_row("SELECT * FROM onboarding_unemployed WHERE leadID = " . $_SESSION['onboardingID']);
$leadID = $_SESSION['onboardingID'];

//$benefits = $employment->benefits ?? $employed->benefits ?? $unemployment->benefits ?? 0;
$benefits = $employment->employmentCode == '10' ? $employed->benefits : $unemployment->benefits;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {


	//var_dump($_POST);
	$empStat = isset($_POST['employmentStatus']) ? addslashes($_POST['employmentStatus']) : 0;
	$selfEmployed = isset($_POST['selfEmployed']) ? addslashes($_POST['selfEmployed']) : 0;
	$hoursWorked = isset($_POST['workHours']) ? addslashes($_POST['workHours']) : 0;
	$loe = isset($_POST['loe']) ? addslashes($_POST['loe']) : 0;
	$lowWage = isset($_POST['lowWage']) ? addslashes($_POST['lowWage']) : 0;
	$workProgramme = isset($_POST['workProgramme']) ? addslashes($_POST['workProgramme']) : 0;
	$wpProvider = isset($_POST['wpProvider']) ? addslashes($_POST['wpProvider']) : '';
	$jobCoachName = isset($_POST['jobCoachName']) ? addslashes($_POST['jobCoachName']) : '';
	$employerName = isset($_POST['employerName']) ? addslashes($_POST['employerName']) : '';
	$benefits = isset($_POST['benefit']) ? addslashes($_POST['benefit']) : 0;
	$line_1 = isset($_POST['address1']) ? addslashes($_POST['address1']) : "";
	$line_2 = isset($_POST['address2']) ? addslashes($_POST['address2']) : "";
	$line_3 = isset($_POST['address3']) ? addslashes($_POST['address3']) : "";
	$postcode = isset($_POST['postcode']) ? addslashes($_POST['postcode']) : "";
	$lengthUnemployed = isset($_POST['unemploymentDuration']) ? addslashes($_POST['unemploymentDuration']) : "";

	//extra skills ones employed
	$jobTitle = isset($_POST['jobTitle']) ? addslashes($_POST['jobTitle']) : "";
	$planToWork = isset($_POST['planToWork']) ? addslashes($_POST['planToWork']) : "";
	$industryWorkingIn = isset($_POST['industryWorkingIn']) ? addslashes($_POST['industryWorkingIn']) : 0;
	$usualHours = isset($_POST['usualHours']) ? addslashes($_POST['usualHours']) : 0;
	$estimatedCurrentSalary = isset($_POST['estimatedCurrentSalary']) ? addslashes($_POST['estimatedCurrentSalary']) : 0;
	$estimatedCurrentSalaryFrequency = isset($_POST['estimatedCurrentSalaryFrequency']) ? addslashes($_POST['estimatedCurrentSalaryFrequency']) : "";
	$appliedThroughCurEmployer = isset($_POST['appliedThroughCurEmployer']) ? addslashes($_POST['appliedThroughCurEmployer']) : "";

	//extra skills unemployed
	$mostRecentJobTitle = isset($_POST['mostRecentJobTitle']) ? addslashes($_POST['mostRecentJobTitle']) : "";
	$mostRecentIndustryWorkedIn = isset($_POST['mostRecentIndustryWorkedIn']) ? addslashes($_POST['mostRecentIndustryWorkedIn']) : 0;
	$courseHelpNotes = isset($_POST['courseHelpNotes']) ? addslashes($_POST['courseHelpNotes']) : "";
	$unemployedReason = isset($_POST['unemployedReason']) ? addslashes($_POST['unemployedReason']) : "";

	$leadID = $_POST['leadID'];


	//var_dump all variables with labels
	// echo "empStat: ";
	// var_dump($empStat);
	// echo "selfEmployed: ";
	// var_dump($selfEmployed);
	// echo "hoursWorked: ";
	// var_dump($hoursWorked);
	// echo "loe: ";
	// var_dump($loe);
	// echo "lowWage: ";
	// var_dump($lowWage);
	// echo "workProgramme: ";
	// var_dump($workProgramme);
	// echo "wpProvider: ";
	// var_dump($wpProvider);
	// echo "employerName: ";
	// var_dump($employerName);
	// echo "benefits: ";
	// var_dump($benefits);
	// echo "line_1: ";
	// var_dump($line_1);
	// echo "line_2: ";
	// var_dump($line_2);
	// echo "line_3: ";
	// var_dump($line_3);
	// echo "postcode: ";
	// var_dump($postcode);
	// echo "lengthUnemployed: ";
	// var_dump($lengthUnemployed);

	// echo "jobTitle: ";
	// var_dump($jobTitle);
	// echo "planToWork: ";
	// var_dump($planToWork);
	// echo "industryWorkingIn: ";
	// var_dump($industryWorkingIn);
	// echo "usualHours: ";
	// var_dump($usualHours);
	// echo "estimatedCurrentSalary: ";
	// var_dump($estimatedCurrentSalary);
	// echo "estimatedCurrentSalaryFrequency: ";
	// var_dump($estimatedCurrentSalaryFrequency);
	// echo "appliedThroughCurEmployer: ";
	// var_dump($appliedThroughCurEmployer);

	// echo "mostRecentJobTitle: ";
	// var_dump($mostRecentJobTitle);
	// echo "mostRecentIndustryWorkedIn: ";
	// var_dump($mostRecentIndustryWorkedIn);
	// echo "courseHelpNotes: ";
	// var_dump($courseHelpNotes);
	// echo "unemployedReason: ";
	// var_dump($unemployedReason);




	$refPartner = isset($_POST['referralPartner']) ? $_POST['referralPartner'] : '0';
	if ($refPartner == "1") {
		$partnerID = isset($_POST['referral_partner']) ? $_POST['referral_partner'] : '0';
	} else {
		$partnerID = '0';
	}

	// update or insert into onboarding_employment
	$check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_employment WHERE leadID = '" . $leadID . "'");
	if (!$check) {
		$scdb->insert('onboarding_employment', [
			'leadID' => $leadID,
			'employmentCode' => $empStat,
			'planToWork' => $planToWork,
			'selfEmployed' => $selfEmployed,
			'wasReferred' => $refPartner,
			'partnerID' => $partnerID,
			'refPartner' => $refPartner,
			'jobCoachName' => $jobCoachName
		]);
	} else {
		$scdb->query("UPDATE onboarding_employment SET
	        employmentCode = '" . $empStat . "',
	        selfEmployed = '" . $selfEmployed . "',
	        wasReferred = '" . $refPartner . "',
	        partnerID = '" . $partnerID . "',
			planToWork = '" . $planToWork . "',
	        refPartner = '" . $refPartner . "',
			jobCoachName = '" . $jobCoachName . "'
	        WHERE leadID = '" . $leadID . "'");
	}

	if ($empStat == 10) {
		// update or insert into onboarding_employed
		$check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_employed WHERE leadID = '" . $leadID . "'");
		if (!$check) {
			$scdb->insert('onboarding_employed', [
				'leadID' => $leadID,
				'hoursWorked' => $hoursWorked,
				'benefits' => $benefits,
				'selfEmployed' => $selfEmployed,
				'jobTitle' => $jobTitle,
				'line1' => $line_1,
				'line2' => $line_2,
				'line3' => $line_3,
				'postcode' => $postcode,
				'employmentLength' => $loe,
				'employerName' => $employerName,
				'lowWage' => $lowWage,
				'industryWorkingIn' => $industryWorkingIn,
				'usualHours' => $usualHours,
				'estimatedCurrentSalary' => $estimatedCurrentSalary,
				'estimatedCurrentSalaryFrequency' => $estimatedCurrentSalaryFrequency,
				'appliedThroughCurEmployer' => $appliedThroughCurEmployer
			]);
		} else {
			$scdb->query("UPDATE onboarding_employed SET
	            hoursWorked = '" . $hoursWorked . "',
	            benefits = '" . $benefits . "',
	            selfEmployed = '" . $selfEmployed . "',
				line1 = '" . $line_1 . "', 
	            line2 = '" . $line_2 . "', 
	            line3 = '" . $line_3 . "', 
	            postcode = '" . $postcode . "',
				employmentLength = '" . $loe . "',
				employerName = '" . $employerName . "',
				lowWage = '" . $lowWage . "',
				jobTitle = '" . $jobTitle . "',
				industryWorkingIn = '" . $industryWorkingIn . "',
			    usualHours = '" . $usualHours . "',
				estimatedCurrentSalary = '" . $estimatedCurrentSalary . "',
				estimatedCurrentSalaryFrequency = '" . $estimatedCurrentSalaryFrequency . "',
				appliedThroughCurEmployer = '" . $appliedThroughCurEmployer . "'
	            WHERE leadID = '" . $leadID . "'");
		}

		// remove from onboarding_unemployed
		$scdb->query("DELETE FROM onboarding_unemployed WHERE leadID = '" . $leadID . "'");
	} else {
		// update or insert into onboarding_unemployed
		$check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_unemployed WHERE leadID = '" . $leadID . "'");
		if (!$check) {
			$scdb->insert('onboarding_unemployed', [
				'leadID' => $leadID,
				'unemploymentLength' => $lengthUnemployed,
				'benefits' => $benefits,
				'workProgramme' => $workProgramme,
				'wpProvider' => $wpProvider,
				'mostRecentJobTitle' => $mostRecentJobTitle,
				'mostRecentIndustryWorkedIn' => $mostRecentIndustryWorkedIn,
				'courseHelpNotes' => $courseHelpNotes,
				'unemployedReason' => $unemployedReason
			]);
		} else {
			$scdb->query("UPDATE onboarding_unemployed SET
	            unemploymentLength = '" . $lengthUnemployed . "',
	            benefits = '" . $benefits . "',
				workProgramme = '" . $workProgramme . "',
				wpProvider = '" . $wpProvider . "',
				mostRecentJobTitle = '" . $mostRecentJobTitle . "',
				mostRecentIndustryWorkedIn = '" . $mostRecentIndustryWorkedIn . "',
				courseHelpNotes = '" . $courseHelpNotes . "',
				unemployedReason = '" . $unemployedReason . "'
	            WHERE leadID = '" . $leadID . "'");
		}

		// remove from onboarding_employed
		$scdb->query("DELETE FROM onboarding_employed WHERE leadID = '" . $_POST['leadID'] . "'");
	}

	$_SESSION['onboardingID'] = $_POST['leadID'];

	header("Location: " . $next);
}

get_header_top(); ?>

<link rel="stylesheet" href="/dist/css/assessment-modern.css">
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<script src="https://cdn.getaddress.io/scripts/getaddress-autocomplete-1.1.3.min.js"></script>
<?php get_header_end('assessment');




echo '<div class="page-header-container mt-2">
    <h2 class="text-themecolor w600"><b>' . $pageTitle . '</b></h2>
    <a href="get-learner.php?id=' . $learner->ID . '">
        <button type="button" class="btn btn-info back-to-learner-btn">
            <i class="fas fa-user mr-2"></i> Back To Learner
        </button>
    </a>
</div>';



?>
<div class="row mt-2" id="assessment">
	<div class="assessment-nav">
		<?php include 'templates/partial/process.php'; ?>
	</div>
	<div class="col-12 col-md-6">
		<form class="form-horizontal" method="post">
			<input type="hidden" name="leadID" value="<?php echo $_SESSION['onboardingID'] ?>">
			<div class="card">
				<div class="card-body">
					<h2 class="card-title"><?php echo $page->title ?></h2>
					<hr>
					<div class="form-group row mt-2">
						<div class="col-sm-6">
							<label for="jobCoach" class="col-sm-12 control-label"><strong>Job Coach Name</strong></label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
								<input type="text" name="jobCoachName" class="form-control" value="<?php echo $employment->jobCoachName; ?>" placeholder="Name of Job Coach">
							</div>
						</div>
					</div>
					<div class="form-group row mt-2">
						<div class="col-sm-12">
							<label for="employmentStatus" class="col-sm-12 control-label">What is your employment status?</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
								<select class="form-control" name="employmentStatus" id="employmentStatus" required>
									<option value="" <?php echo ($employment->employmentCode == '') ? 'selected' : ''; ?>>--- Please Select ---</option>
									<option value="10" <?php echo ($employment->employmentCode == '10') ? 'selected' : ''; ?>>I am in paid employment</option>
									<option value="11" <?php echo ($employment->employmentCode == '11') ? 'selected' : ''; ?>>I am not in paid employment but looking for work and available to start work</option>
								</select>
							</div>
						</div>
					</div>


					<div id="paidEmploymentSection" class="hidden-section mt-4" style="display: none;">
						<div class="form-group row mt-5">
							<div class="col-sm-6">
								<h3>Employer Details</h3>
							</div>
						</div>
						<div class="form-group row mt-2">
							<div class="col-sm-6">
								<label for="workHours" class="col-sm-12 control-label"><strong>Employer Name</strong></label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
									<input type="text" name="employerName" class="form-control" id="employerName" value="<?php echo $employed->employerName; ?>" placeholder="Name of Employer">
								</div>
							</div>
							<div class="col-sm-6">
								<label for="selfEmployed" class="col-sm-12 control-label"><strong>Are you Self-employed?</strong></label>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="checkbox" name="selfEmployed" id="selfEmployed" value="1" <?php echo ($employment && $employment->selfEmployed == '1') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="selfEmployed">I am self-employed</label>
								</div>
							</div>
						</div>

						<div class="form-group row mt-5">
							<div class="col-sm-6">
								<label for="workHours" class="col-sm-12 control-label"><strong>How many hours per week?</strong></label>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="workHours" id="work0to10" value="5" <?php echo ($employed && $employed->hoursWorked == '5') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="work0to10">0 to 10 hours per week</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="workHours" id="work11to20" value="6" <?php echo ($employed && $employed->hoursWorked == '6') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="work11to20">11 to 20 hours per week</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="workHours" id="work21to30" value="7" <?php echo ($employed && $employed->hoursWorked == '7') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="work21to30">21 to 30 hours per week</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="workHours" id="work31plus" value="8" <?php echo ($employed && $employed->hoursWorked == '8') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="work31plus">31 hours per week or more</label>
								</div>
							</div>
							<div class="col-sm-6">
								<label for="loe" class="col-sm-12 control-label"><strong>How long have you been employed?</strong></label>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="loe" id="loe1" value="1" <?php echo ($employed && $employed->employmentLength == '1') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="loe1">Up to 3 Months</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="loe" id="loe2" value="2" <?php echo ($employed && $employed->employmentLength == '2') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="loe2">4 - 6 Months</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="loe" id="loe3" value="3" <?php echo ($employed && $employed->employmentLength == '3') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="loe3">7 - 12 Months</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="loe" id="loe4" value="4" <?php echo ($employed && $employed->employmentLength == '4') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="loe4">More than 12 Months</label>
								</div>
							</div>
						</div>

						<div class="form-group row mt-2">
							<div class="col-sm-12">
								<label for="tel" class="control-label"><strong>Employer Address</strong></label>
								<p>Please type in the current address or current postcode of your employer in the field below to find your
									address details.</p>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
									<input type="text" class="form-control finder-field" id="findAddress" autocomplete="off" placeholder="Search Address Here...">
								</div>
							</div>
						</div>

						<div class="form-group row">
							<div class="col-sm-6">
								<label for="tel" class="control-label">Address Line 1</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
									<input type="text" class="form-control" name="address1" value="<?php echo $employed->line1; ?>" id="formatted_address_0" placeholder="Address Line 1">
								</div>
							</div>
							<div class="col-sm-6">
								<label for="tel" class="control-label">Address Line 2</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
									<input type="text" class="form-control" name="address2" value="<?php echo $employed->line2; ?>" id="formatted_address_1" placeholder="Address Line 2">
								</div>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-6">
								<label for="tel" class="control-label">Address Line 3</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
									<input type="text" class="form-control" name="address3" value="<?php echo $employed->line3; ?>" id="formatted_address_2" placeholder="Address Line 3">
								</div>
							</div>
							<div class="col-sm-6">
								<label for="tel" class="control-label">Postcode *</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
									<input type="text" class="form-control" name="postcode" value="<?php echo $employed->postcode; ?>" id="postcode" placeholder="Postcode">
								</div>
							</div>
						</div>

						<div id="lowWageSection" class="form-group mt-4">
							<label for="lowWage" class="col-sm-12 control-label"><strong>Are you earning less than the annual salary wage cap?</strong></label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
								<select class="form-control" name="lowWage">
									<option value="" selected>--- please select ---</option>
									<option value="1" <?php echo $employed && $employed->lowWage == "1" ? 'selected' : ''; ?>>No</option>
									<option value="2" <?php echo $employed && $employed->lowWage == "2" ? 'selected' : ''; ?>>Yes</option>
								</select>
							</div>
						</div>


						<!-- skills bootcamp employed -->
						<div class="form-group row skills-bootcamp mt-2">
							<div class="col-sm-6">
								<label for="jobTitle" class="col-sm-12 control-label">Job Title: </label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-briefcase"></i></span></div>
									<input type="text" name="jobTitle" class="form-control" placeholder="Job Title" value="<?php echo $employed->jobTitle ?>">
								</div>
							</div>
							<div class="col-sm-6">
								<label for="industryWorkingIn" class="col-sm-12 control-label">Industry Working In: </label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-industry"></i></span></div>
									<select name="industryWorkingIn" class="form-control">
										<option value="" selected>--- Please Select ---</option>
										<?php
										$industries = $scdb->get_results("SELECT * FROM industries_employment WHERE active = 1;");
										foreach ($industries as $industry) {
											$selected = ($employed->industryWorkingIn == $industry->ID) ? 'selected' : '';
										?>
											<option value="<?php echo $industry->ID; ?>" <?php echo $selected; ?>><?php echo $industry->options; ?></option>
										<?php
										}
										?>
									</select>
								</div>
							</div>
							<div class="col-sm-6 mt-2">
								<label for="usualHours" class="col-sm-12 control-label">How many hours do you usually work per week?</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
									<input type="number" name="usualHours" class="form-control" placeholder="Usual Hours" value="<?php echo $employed->usualHours ?>">
								</div>
							</div>
							<div class="col-sm-6 mt-2">
								<label for="estimatedCurrentSalary" class="col-sm-12 control-label">What is your estimated current salary?</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
									<input type="number" name="estimatedCurrentSalary" class="form-control" placeholder="Estimated Current Salary" value="<?php echo $employed->estimatedCurrentSalary ?>">
								</div>
							</div>
							<div class="col-sm-6 mt-2">
								<label for="appliedThroughCurEmployer" class="col-sm-12 control-label">Have you applied to participate in the course through your current employer? </label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
									<select name="appliedThroughCurEmployer" class="form-control">
										<option value="" <?php echo ($employed->appliedThroughCurEmployer == '') ? 'selected' : ''; ?>>--- Please Select ---</option>
										<option value="Yes" <?php echo ($employed->appliedThroughCurEmployer == 'Yes') ? 'selected' : ''; ?>>Yes</option>
										<option value="No" <?php echo ($employed->appliedThroughCurEmployer == 'No') ? 'selected' : ''; ?>>No</option>
									</select>
								</div>
							</div>
							<div class="col-sm-6 mt-2">
								<label for="estimatedCurrentSalaryFrequency" class="col-sm-12 control-label">Please indicate whether the figure entered above is hourly, weekly, monthly, or yearly:</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
									<select name="estimatedCurrentSalaryFrequency" class="form-control">
										<option value="" <?php echo ($employed->estimatedCurrentSalaryFrequency == '') ? 'selected' : ''; ?>>--- Please Select ---</option>
										<option value="hourly" <?php echo ($employed->estimatedCurrentSalaryFrequency == 'hourly') ? 'selected' : ''; ?>>Hourly</option>
										<option value="weekly" <?php echo ($employed->estimatedCurrentSalaryFrequency == 'weekly') ? 'selected' : ''; ?>>Weekly</option>
										<option value="monthly" <?php echo ($employed->estimatedCurrentSalaryFrequency == 'monthly') ? 'selected' : ''; ?>>Monthly</option>
										<option value="yearly" <?php echo ($employed->estimatedCurrentSalaryFrequency == 'yearly') ? 'selected' : ''; ?>>Yearly</option>
									</select>
								</div>
							</div>


						</div>
					</div>


					<!--unemployed section -->
					<div id="unemployedSection" class="hidden-section mt-4" style="display: none;">
						<div class="form-group row mt-2">
							<div class="col-sm-6">
								<label for="unemploymentDuration" class="col-sm-12 control-label"><strong>I have been unemployed for:</strong></label>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="unemploymentDuration" id="unemployedLess6" value="1" <?php echo ($unemployment && $unemployment->unemploymentLength == '1') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="unemployedLess6">Less than 6 months</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="unemploymentDuration" id="unemployed6to11" value="2" <?php echo ($unemployment && $unemployment->unemploymentLength == '2') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="unemployed6to11">6 – 11 months</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="unemploymentDuration" id="unemployed12to23" value="3" <?php echo ($unemployment && $unemployment->unemploymentLength == '3') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="unemployed12to23">12 – 23 months</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="unemploymentDuration" id="unemployed24to35" value="4" <?php echo ($unemployment && $unemployment->unemploymentLength == '4') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="unemployed24to35">24 – 35 months</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick" type="radio" name="unemploymentDuration" id="unemployed36plus" value="5" <?php echo ($unemployment && $unemployment->unemploymentLength == '5') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="unemployed36plus">36 months or more</label>
								</div>
							</div>
							<div class="col-sm-6">
								<label for="workProgramme" class="col-sm-12 control-label">Are you currently on the Work Programme?</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
									<select class="form-control" name="workProgramme" id="workProgramme">
										<option value="" selected>--- please select ---</option>
										<option value="1" <?php echo ($unemployment && $unemployment->workProgramme == '1') ? 'selected' : null; ?>>Yes</option>
										<option value="0" <?php echo ($unemployment && $unemployment->workProgramme == '0') ? 'selected' : null; ?>>No</option>
									</select>

								</div>
								<div class=" <?php if ($unemployment->workProgramme != 1) { ?>hidden<?php } ?>" id="wpProivider">
									<label for="referralPartner" class="col-sm-12 control-label">Work Programme Provider Name:</label>
									<div class="input-group">
										<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
										<input type="text" name="wpProvider" class="form-control" id="providerName" value="<?php echo $unemployment->wpProvider; ?>" placeholder="Name of Provider">
									</div>
								</div>
							</div>


						</div>

						<div class="form-group row skills-bootcamp">
							<div class="col-sm-6">
								<label for="mostRecentJobTitle" class="col-sm-12 control-label">Most Recent Job Title: </label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-briefcase"></i></span></div>
									<input type="text" name="mostRecentJobTitle" class="form-control" placeholder="Job Title" value="<?php echo $unemployment->mostRecentJobTitle ?>">
								</div>
							</div>

							<div class="col-sm-6">
								<label for="mostRecentIndustryWorkedIn" class="col-sm-12 control-label">Industry Working In: </label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-industry"></i></span></div>
									<select name="mostRecentIndustryWorkedIn" class="form-control">
										<option value="" selected>--- Please Select ---</option>
										<?php
										$industries = $scdb->get_results("SELECT * FROM industries_employment WHERE active = 1;");
										foreach ($industries as $industry) {
											$selected = ($unemployment->mostRecentIndustryWorkedIn == $industry->ID) ? 'selected' : '';
										?>
											<option value="<?php echo $industry->ID; ?>" <?php echo $selected; ?>><?php echo $industry->options; ?></option>
										<?php
										}
										?>
									</select>
								</div>
							</div>
							<div class="col-sm-12 mt-2">
								<label for="courseHelpNotes" class="col-sm-12 control-label mt-1">If unemployed for longer than 12 months, please could you explain how this course will support and benefit you: </label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pen"></i></span></div>
									<input type="text" name="courseHelpNotes" class="form-control" placeholder="notes" value="<?php echo $unemployment->courseHelpNotes ?>">
								</div>
							</div>
							<div class="col-sm-12">
								<label for="unemployedReason" class="col-sm-12 control-label mt-1">Is your unemployment due to any of the following options:</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
									<select name="unemployedReason" class="form-control">
										<option value="" selected>--- Please Select ---</option>
										<option value="attending training" <?php echo ($unemployment->unemployedReason == 'attending training') ? 'selected' : ''; ?>>Attending Training</option>
										<option value="sickness" <?php echo ($unemployment->unemployedReason == 'sickness') ? 'selected' : ''; ?>>Sickness</option>
										<option value="caring responsibilities" <?php echo ($unemployment->unemployedReason == 'caring responsibilities') ? 'selected' : ''; ?>>Caring Responsibilities</option>
										<option value="retired" <?php echo ($unemployment->unemployedReason == 'retired') ? 'selected' : ''; ?>>Retired</option>
										<option value="prisoner" <?php echo ($unemployment->unemployedReason == 'prisoner') ? 'selected' : ''; ?>>Prisoner</option>
									</select>
								</div>
							</div>
						</div>
					</div>

					<hr>

					<!--benefit section -->
					<did="benefit-section">
						<h5 class="mt-4">Please indicate if you are currently in receipt of one of the following benefits:</h5>
						<div class="form-group row mt-2">
							<div class="col-sm-6">
								<div class="form-check d-flex mt-2">
									<input class="jp-tick benefit-checkbox" type="radio" name="benefit" id="none" value="0" <?php echo ($benefits == '0') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="none">None</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick benefit-checkbox" type="radio" name="benefit" id="jobSeekersAllowance" value="1" <?php echo ($benefits == '1') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="jobSeekersAllowance">Job seekers allowance BSI1</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick benefit-checkbox" type="radio" name="benefit" id="employmentSupportAllowance" value="5" <?php echo ($benefits == '5') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="employmentSupportAllowance">Employment & Support Allowance (ESA) BSI5</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick benefit-checkbox" type="radio" name="benefit" id="universalCredit" value="4" <?php echo ($benefits == '4') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="universalCredit">Universal credit BSI4</label>
								</div>
								<div class="form-check d-flex mt-2">
									<input class="jp-tick benefit-checkbox" type="radio" name="benefit" id="otherStateBenefit" value="6" <?php echo ($benefits == '6') ? 'checked' : ''; ?>>
									<label class="form-check d-flex-label" for="otherStateBenefit">Other state benefit BSI6</label>
								</div>
							</div>

						</div>

						</did=>


						<!--referral section -->
						<div class="form-group row mt-2">
							<div class="col-sm-12">
								<label for="referralPartner" class="col-sm-12 control-label">Were you referred by a Referral Partner?</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
									<select class="form-control" name="referralPartner" id="referralPartner">
										<option value="" selected>--- please select ---</option>
										<option value="1" <?php echo ($employment && $employment->wasReferred == '1') ? 'selected' : null; ?>>Yes</option>
										<option value="0" <?php echo ($employment && $employment->wasReferred == '0') ? 'selected' : null; ?>>No</option>
									</select>
								</div>
							</div>
						</div>
						<div id="selectReferralPartner" class="<?php echo ($employment && $employment->wasReferred == '1') ? null : 'hidden'; ?>">
							<div class="form-group row mt-2">
								<div class="col-sm-12">
									<label for="referral_partner" class="col-sm-12 control-label">Which partner referred you?</label>
									<div class="input-group">
										<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
										<select class="form-control" name="referral_partner" id="referral_partner">
											<option value="" selected>--- please select ---</option>
											<?php
											$referralPartners = $scdb->get_results("SELECT * FROM referral_partners WHERE active = 1 ORDER BY partnerName ASC");
											foreach ($referralPartners as $rp) {
											?>
												<option value="<?php echo $rp->ID; ?>" <?php echo ($employment && $employment->partnerID == $rp->ID) ? 'selected' : null; ?>><?php echo $rp->partnerName; ?></option>
											<?php
											}
											?>
										</select>
									</div>
								</div>
							</div>
						</div>
						<script>
							// $("#referralPartner").change(function() {
							// 	if ($(this).val() == 1) {
							// 		$("#selectReferralPartner").removeClass('hidden');
							// 	} else {
							// 		$("#selectReferralPartner").addClass('hidden');
							// 	}
							// });
						</script>


						<hr>

						<div class="form-group row mt-2 skills-bootcamp">
							<div class="col-sm-6">
								<label for="planToWork" class="col-sm-12 control-label">Do you plan to work while on the Bootcamp?</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
									<select name="planToWork" class="form-control ">
										<option value="" <?php echo ($employment->planToWork == '') ? 'selected' : ''; ?>>--- Please Select ---</option>
										<option value="Yes - full-time employment" <?php echo ($employment->planToWork == 'Yes - full-time employment') ? 'selected' : ''; ?>>Yes - full-time employment</option>
										<option value="Yes - part-time employment" <?php echo ($employment->planToWork == 'Yes - part-time employment') ? 'selected' : ''; ?>>Yes - part-time employment</option>
										<option value="Yes - self-employed" <?php echo ($employment->planToWork == 'Yes - self-employed') ? 'selected' : ''; ?>>Yes - self-employed</option>
										<option value="No" <?php echo ($employment->planToWork == 'No') ? 'selected' : ''; ?>>No</option>
									</select>
								</div>
							</div>
						</div>


						<button class="btn btn-md btn-auto bg-blue text-white block mt-4">Submit</button>
				</div>
			</div>
		</form>
	</div>
	<div class="assessment-detail">
		<h3>Note</h3>
		<p>
			Fill in all fields possible. Pressing submit will move you onto the next section. <br>
			All fields marked with a * are mandatory</p>
		<p class="skills-bootcamp mt-2">Anything Highlighted in blue like this are questions specifically for Skills-Bootcamps.</p>

	</div>

	<script>
		document.addEventListener("getaddress-autocomplete-address-selected", function(e) {
			$("#findAddress").val("");
		})
		getAddress.autocomplete(
			'findAddress',
			'dtoken_hEDzcyiWMr10upUnneq6u8TdVbjhcjXFa6eqNECF0mWMiIVFSCaxbY1eyhADhPZyvAn5L8YMvvU9H24HKAa8DYra2ZWtLwk9sL_kAdBlERCcAcOwLh9HdJC7lXMr-kmwuNDmScS5mnoKJwAUGooTCfT63avurJC5E21_fnX80wrbEARER566QUZRj2BB1lwYWYSsd2neHs0vMetEJarCYg',
			/*options*/
			{
				output_fields: {
					line_1: 'formatted_address_0',
					line_2: 'formatted_address_1',
					town_or_city: 'formatted_address_2',
					postcode: 'postcode'
				},
				minimum_characters: 4
			}
		);
		$("#getAddress-autocomplete-container").width("80%")
	</script>

	<script>
		$(document).ready(function() {
			function handleEmploymentSectionVisibility() {
				var selectedValue = $('#employmentStatus').val();
				var paidEmploymentSection = $('#paidEmploymentSection');
				var unemployedSection = $('#unemployedSection');
				var workHoursInputs = $('input[name="workHours"]');
				var unemploymentDurationInputs = $('input[name="unemploymentDuration"]');

				if (selectedValue == '10') {
					paidEmploymentSection.show();
					unemployedSection.hide();
					workHoursInputs.prop('required', true);
					unemploymentDurationInputs.prop('required', false);
				} else if (selectedValue == '11') {
					unemployedSection.show();
					paidEmploymentSection.hide();
					unemploymentDurationInputs.prop('required', true);
					workHoursInputs.prop('required', false);
				} else {
					paidEmploymentSection.hide();
					unemployedSection.hide();
					workHoursInputs.prop('required', false);
					unemploymentDurationInputs.prop('required', false);
				}
			}

			$('#employmentStatus').change(handleEmploymentSectionVisibility);
			handleEmploymentSectionVisibility();

			$("#workProgramme").change(function() {
				if ($(this).val() == 1) {
					$("#wpProivider").removeClass('hidden');
				} else {
					$("#wpProivider").addClass('hidden');
				}
			});

			$("#referralPartner").change(function() {
				if ($(this).val() == 1) {
					$("#selectReferralPartner").removeClass('hidden');
				} else {
					$("#selectReferralPartner").addClass('hidden');
				}
			});
		});
	</script>
</div>
<?php get_footer(); ?>

<style>
	.skills-bootcamp {
		background-color: #e0f7fa;
		border-left: 4px solid #00acc1;
		padding: 15px;
		margin-bottom: 15px;
	}
</style>