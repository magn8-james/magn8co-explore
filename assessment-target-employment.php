<?php
include 'load.php';
include 'load-assessment.php';
$cus = getCustomer();
if (!$cus) {
	header('Location: assessment-contact-details.php?addlearner=1');
}
$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-target-employment.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$target = $scdb->get_col("SELECT employmentTypeID FROM onboarding_target_employment WHERE leadID = $_SESSION[onboardingID]");

$employmentTypes = $scdb->get_results("SELECT * FROM target_employment_types ORDER BY ID ASC", ARRAY_A);
$employmentTypes = array_column($employmentTypes, 'be_display', 'ID');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$newTarget = isset($_POST['employment_types']) ? $_POST['employment_types'] : [];

	$isDifferent = array_diff($target, $newTarget) || array_diff($newTarget, $target);

	if ($isDifferent) {
		$scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Updated Target Employment", 'userID' => $auid]);
	}

	$scdb->query("DELETE FROM onboarding_target_employment WHERE leadID = $_SESSION[onboardingID]");

	foreach ($newTarget as $type) {
		$scdb->insert('onboarding_target_employment', [
			'leadID' => $_SESSION['onboardingID'],
			'employmentTypeID' => $type,
		]);
	}
	header("Location: " . $next);
}
get_header_top();
get_header_end('assessment'); ?>

<?php
$crumbs = array("Home=index.php", "View Learners=latest-learners.php", "View Learner=view-learner.php", "Onboarding");
$buttons = array("Back To Learner=fa-user=view-learner.php");
echo get_breadcrumbs("Onboarding Form", $crumbs, $buttons);
?>
<div class="row mt-2" id="assessment">
	<div class="assessment-nav">
		<?php include 'templates/partial/process.php'; ?>
	</div>
	<div class="col-12 col-md-6">
		<form class="form-horizontal" method="post">
			<div class="card">
				<div class="card-body">
					<h2 class="card-title"><?php echo $page->title ?></h2>
					<hr>
					<div class="form-group row mt-2">
						<div class="col-sm-12">
							<label for="userlevel" class="col-sm-12 control-label">What are your employment objectives when you complete the programme? Please tick all boxes that are appropriate.</label>
						</div>

						<div class="mt-4 row">
							<?php foreach ($employmentTypes as $typeID => $type) { ?>
								<div class="col-6 mt-2">
									<label class="row">
										<div class="col-sm-1 text-right">
											<input type="checkbox" class="jp-tick" value="<?php echo $typeID; ?>" <?php echo in_array($typeID, $target) ? 'checked' : ''; ?> name="employment_types[]">
										</div>
										<div class="col-sm-11">
											<span><?php echo $type; ?></span>
										</div>
									</label>
								</div>
							<?php } ?>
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