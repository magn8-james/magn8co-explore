<?php
include 'load.php';
include 'load-assessment.php';
$cus = getCustomer();
if (!$cus) {
	header('Location: assessment-contact-details.php?addlearner=1');
}
$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-other-courses.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$courses = $scdb->get_row("SELECT * FROM onboarding_other_courses WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$currentlyEnrolled = $_POST['other_tc'] == 'Y' ? 1 : 0;
	$details = $_POST['other_tc'] == 'Y' ? $_POST['other_tc_deets'] : NULL;

	$isDifferent = $courses['currentlyEnrolled'] != $currentlyEnrolled || $courses['details'] != $details;

	if ($isDifferent) {
		$inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Updated Other Courses Information", 'userID' => $auid]);
	}

	if ($courses) {
		$scdb->query("UPDATE onboarding_other_courses SET currentlyEnrolled = $currentlyEnrolled, details = '$details' WHERE leadID = $_SESSION[onboardingID]");
	} else {
		$scdb->insert('onboarding_other_courses', [
			'leadID' => $_SESSION['onboardingID'],
			'currentlyEnrolled' => $currentlyEnrolled,
			'details' => $details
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
						<div class="col-sm-6">
							<p class="mt-4"><label>Are you currently enrolled on a training course / working towards a qualification?</label></p>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
								<select class="form-control" name="other_tc" id="other_tc">
									<option value="" selected>--- please select ---</option>
									<option value="Y" <?php echo $courses['currentlyEnrolled'] ? 'selected' : ''; ?>>Yes</option>
									<option value="N" <?php echo !$courses['currentlyEnrolled'] ? 'selected' : ''; ?>>No</option>
								</select>
								<script>
									$("#other_tc").change(function() {
										if ($(this).val() == 'Y') {
											$("#tc_deets").removeClass('hidden');
										} else {
											$("#tc_deets").addClass('hidden');
										}
									});
								</script>
							</div>
						</div>
					</div>

					<div class="form-group row">
						<div class="col-sm-12">
							<div id="tc_deets" <?php echo $courses['currentlyEnrolled'] ? '' : 'class="hidden"'; ?>>
								<label for="email_address" class="col-sm-12 control-label">Please give details</label>
								<div class="input-group">
									<textarea name="other_tc_deets" class="form-control" rows="5" placeholder="please give details here..."><?php echo $courses['details']; ?></textarea>
								</div>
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