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

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-equal-opportunities.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;
$pageTitle = $_SESSION['onboardingID'] == "New" ? "Onboarding Form" : "Edit " . $learner->firstName . " " . $learner->lastName;
$contact = $scdb->get_row("SELECT * FROM onboarding_equal_opportunities WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$ethnicity = isset($_POST['ethnicity']) ? addslashes($_POST['ethnicity']) : "";
	$caringResponsibilities = isset($_POST['caringResponsibilities']) ? addslashes($_POST['caringResponsibilities']) : "";
	$isDifferent = !$contact || $contact['ethnicity'] != $ethnicity ||
		$contact['caringResponsibilities'] != $caringResponsibilities;


	if ($isDifferent) {
		$scdb->insert(
			'learner_history',
			[
				'leadID' => $_POST['leadID'],
				'action' => "Updated Equal Opportunities",
				'userID' => $auid
			]
		);
	}

	if ($contact) {
		$scdb->query(
			"UPDATE onboarding_equal_opportunities SET 
			ethnicity = '" . $ethnicity . "', 
			caringResponsibilities = '" . $caringResponsibilities . "'  
			WHERE leadID = '" . $_POST['leadID'] . "'"
		);
	} else {
		$scdb->insert(
			'onboarding_equal_opportunities',
			[
				'leadID' => $_POST['leadID'],
				'caringResponsibilities' => $caringResponsibilities,
				'ethnicity' => $ethnicity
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
get_header_end('assessment'); ?>

<?php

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
			<div class="card">
				<input type="hidden" name="leadID" value="<?php echo $_SESSION['onboardingID'] ?>">
				<div class="card-body">
					<h2 class="card-title"><?php echo $page->title ?></h2>
					<hr>
					<div class="form-group row mt-2">
						<div class="col-sm-12">
							<label for="ethnicity" class="col-sm-12 control-label">Select your ethnicity</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
								<select class="form-control" name="ethnicity" required>
									<option value="" selected>--- please select ---</option>
									<?php $statuses = $scdb->get_results("SELECT * FROM ilr_ethnicity ORDER BY code ASC");
									foreach ($statuses as $stat) {
									?>
										<option value="<?php echo $stat->code; ?>" <?php echo $contact['ethnicity'] == $stat->code ? 'selected' : ''; ?>><?php echo $stat->be_display; ?></option>
									<?php } ?>
								</select>
							</div>
						</div>
					</div>

					<div class="form-group row mt-2 skills-bootcamp">
						<div class="col-sm-12">
							<label for="caringResponsibilities" class="col-sm-12 control-label">Do you have any caring responsibilities?</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user-nurse"></i></span></div>
								<select name="caringResponsibilities" class="form-control">
									<option value="" selected>--- Please Select ---</option>
									<option value="Yes" <?php echo ($contact['caringResponsibilities'] == "Yes") ? 'selected' : ''; ?>>Yes</option>
									<option value="No" <?php echo ($contact['caringResponsibilities'] == "No") ? 'selected' : '' ?>>No</option>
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
		<p>Here at <?php echo company_name(); ?> we have equality, diversity and inclusion at the core of everything we do and work towards.</p>
		<p>We have high expectations from our staff and service users and work with various internal and external groups to consult and develop how we can improve and maintain our approach to equality and diversity.</p>
		<p>It is our aim to ensure nobody receives less favourable treatment because of their gender, sexual orientation, marital status, disability, age, creed, religion, colour, race, nationality or ethnic origin.</p>
		<p>In order to assist us to monitor the effectiveness of our Equal Opportunities Policy, please complete the questions below. If you decline to answer the questions it will not affect your entitlement to participate on our programmes.</p>
		<p class="skills-bootcamp mt-2">Anything Highlighted in blue like this are questions specifically for Skills-Bootcamps.</p>
	</div>
</div>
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