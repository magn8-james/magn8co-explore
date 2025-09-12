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


$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-residence-eligibility.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;
$pageTitle = $_SESSION['onboardingID'] == "New" ? "Onboarding Form" : "Edit " . $learner->firstName . " " . $learner->lastName;

$eligibility = $scdb->get_row("SELECT * FROM onboarding_residence_eligibility WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	//var_dump($_POST);
	$ukNational = isset($_POST['ukNational']) ? addslashes($_POST['ukNational']) : "";
	$immigrationStatus = isset($_POST['immigrationStatus']) ? addslashes($_POST['immigrationStatus']) : 0;
	$immigrationOther = isset($_POST['immigrationOther']) ? addslashes($_POST['immigrationOther']) : "";
	$nationality = isset($_POST['nationality']) ? addslashes($_POST['nationality']) : "";
	$ukResidentLength = isset($_POST['ukResidentLength']) ? addslashes($_POST['ukResidentLength']) : "";
	$rightToWork = isset($_POST['rightToWork']) ? addslashes($_POST['rightToWork']) : "";

	if ($ukNational == 1) {
		$immigrationOther = '';
		$immigrationStatus = 0;
	}

	$isDifferent = $eligibility['ukNational'] != $ukNational || $eligibility['nationality'] != $nationality || $eligibility['residentLength'] != $ukResidentLength;

	if ($isDifferent) {
		$inserted = $scdb->insert(
			'learner_history',
			[
				'leadID' => $_POST['leadID'],
				'action' => "Updated Residence Eligibility",
				'userID' => $auid
			]
		);
	}

	if ($eligibility) {
		$scdb->query(
			"UPDATE onboarding_residence_eligibility SET 
			ukNational = '" . $ukNational . "', 
			nationality = '" . ucwords($nationality) . "', 
			residentLength = '" . $ukResidentLength . "' ,
			immigrationStatus = '" . $immigrationStatus . "',
			immigrationOther = '" . $immigrationOther . "',
			rightToWork = '" . $rightToWork . "'
			WHERE leadID = '" . $_POST['leadID'] . "'"
		);
	} else {
		$scdb->insert(
			'onboarding_residence_eligibility',
			[
				'leadID' => $_POST['leadID'],
				'ukNational' => $ukNational,
				'rightToWork' => $rightToWork,
				'nationality' => ucwords($nationality),
				'residentLength' => $ukResidentLength,
				'immigrationStatus' => $immigrationStatus,
				'immigrationOther' => $immigrationOther
			]
		);
	}

	$_SESSION['onboardingID'] = $_POST['leadID'];

	header("Location: " . $next);
}

get_header_top();
?>


<link rel="stylesheet" href="/dist/css/assessment-modern.css">


<?php
get_header_end('assessment');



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
					<!--
					<div class="form-group row mt-2">
						<div class="col-sm-12">
							<label class="control-label">Are you a British or EEA citizen?</label>
							<div class="row col-sm-12 col-md-6mt-3">
								<input type="radio" class="jp-tick uk_res" value="1" name="ukNational" <?php echo $eligibility['ukNational'] ? 'checked' : ''; ?>>
								<span class="ml-1 control-label">Yes</span>
								<input type="radio" class="jp-tick uk_res ml-5" value="0" name="ukNational" <?php echo !$eligibility['ukNational'] ? 'checked' : ''; ?>>
								<span class="ml-1 control-label">No</span>
							</div>
						</div>
					</div>
-->

					<div class="form-group row">
						<div class="col-sm-12">
							<label class="mt-3">Are you a British or EEA citizen?</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
								<select class="form-control" name="ukNational" id="ukNational" required>
									<option value="">-- please select --</option>
									<option value="1" <?php if ($eligibility['ukNational'] == 1) { ?>selected<?php } ?>>Yes</option>
									<option value="2" <?php if ($eligibility['ukNational'] == 2) { ?>selected<?php } ?>>No</option>
								</select>
								<script>
									$("#ukNational").change(function() {
										if ($(this).val() == 2) {
											$("#immigration").removeClass('hidden');
										} else {
											$("#immigration").addClass('hidden');
											$("#immigrationOther").addClass('hidden');
										}
									});
								</script>
							</div>
						</div>
					</div>

					<div class="form-group row <?php if ($eligibility['ukNational'] != 2) { ?>hidden<?php } ?>" id="immigration">
						<div class="col-sm-12">
							<label class="mt-3">What is your immigration status?</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
								<select class="form-control" name="immigrationStatus" id="immigrationStatus">
									<option value="">-- please select --</option>
									<?php $iss = $scdb->get_results("SELECT * FROM immigration_statuses ORDER BY ID ASC");
									foreach ($iss as $is) { ?>
										<option value="<?php echo $is->ID; ?>" <?php if ($eligibility['immigrationStatus'] == $is->ID) { ?>selected<?php } ?>><?php echo $is->immigration_status; ?></option>
									<?php } ?>
								</select>
								<script>
									$("#immigrationStatus").change(function() {
										if ($(this).val() == 17) {
											$("#immigrationOther").removeClass('hidden');
										} else {
											$("#immigrationOther").addClass('hidden');
										}
									});
								</script>
							</div>
						</div>
					</div>

					<div class="form-group row <?php if ($eligibility['immigrationStatus'] != 17) { ?>hidden<?php } ?>" id="immigrationOther">
						<div class="col-sm-6">
							<label for="first_name" class="col-sm-12 control-label">Enter your immigration status:</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
								<input type="text" name="immigrationOther" class="form-control" id="first_name" value="<?php echo $eligibility['immigrationOther']; ?>" placeholder="What is you Immigration Status?">
							</div>
						</div>
					</div>



					<div class="form-group row">
						<div class="col-sm-12">
							<label class="mt-3">Have you been resident in the UK/EU/EEA for the past 3 years?</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
								<select class="form-control" name="ukResidentLength" required>
									<option value="">-- please select --</option>
									<option value="Y" <?php if ($eligibility['residentLength'] == 'Y') { ?>selected<?php } ?>>Yes</option>
									<option value="N" <?php if ($eligibility['residentLength'] == 'N') { ?>selected<?php } ?>>No</option>
								</select>
							</div>
						</div>
					</div>


					<div class="form-group row">
						<div class="col-sm-12">
							<label class="mt-3">Do you have the right to work in the UK?</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
								<select class="form-control" name="rightToWork" required>
									<option value="">-- please select --</option>
									<option value="Yes" <?php if ($eligibility['rightToWork'] == 'Yes') { ?>selected<?php } ?>>Yes</option>
									<option value="No" <?php if ($eligibility['rightToWork'] == 'No') { ?>selected<?php } ?>>No</option>
								</select>
							</div>
						</div>
					</div>

					<div class="form-group row">
						<div class="col-sm-12">
							<label for="first_name mt-3" class="col-sm-12 control-label">What is your nationality?</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
								<select class="form-control" name="nationality" required>
									<option value="">-- please select --</option>
									<?php nationality_select(strtolower($eligibility['nationality'])); ?>
								</select>
							</div>
						</div>
					</div>

				</div>
			</div>
			<button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>
		</form>
	</div>
	<div class="assessment-detail">
		<h3>Information</h3>
		<p>Fill in all fields possible. Pressing submit will move you onto the next section.</p>
		<p>All fields marked with a * are mandatory</p>
	</div>
</div>
</div>

<?php get_footer(); ?>